<?php

namespace App\Console\Commands;

use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\CatalogosSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

/** Copia datos y archivos del sistema anterior. El origen solo se lee. */
class ImportarSistemaAnterior extends Command
{
    protected $signature = 'clia:importar
        {--origen=clia_original : Base de datos del sistema anterior (mismo servidor MySQL)}
        {--archivos= : Carpeta storage/app del sistema anterior}
        {--forzar-cambio : Obligar a todos los estudiantes a cambiar su contraseña}';

    protected $description = 'Importa usuarios, formularios, pruebas, mensajes y archivos del sistema anterior';

    private array $avisos = [];

    public function handle(): int
    {
        $destino = config('database.default');
        Config::set('database.connections.anterior', array_merge(config("database.connections.$destino"), ['database' => $this->option('origen')]));

        if (config("database.connections.$destino.database") === $this->option('origen')) {
            $this->error('El origen y el destino no pueden ser la misma base de datos.');

            return self::FAILURE;
        }

        if (User::query()->exists()) {
            $this->error('La base de destino ya tiene usuarios. Ejecute primero "php artisan migrate:fresh".');

            return self::FAILURE;
        }

        $archivos = rtrim($this->option('archivos') ?: base_path('../matricula.clia.academy/matricula.clia.academy/storage/app'), '/\\');
        if (! is_dir($archivos)) {
            $this->error("No existe la carpeta de archivos: $archivos");

            return self::FAILURE;
        }

        $this->callSilent('db:seed', ['--class' => CatalogosSeeder::class, '--force' => true]);
        DB::transaction(fn () => $this->importar(DB::connection('anterior'), $archivos));

        foreach ($this->avisos as $aviso) {
            $this->warn($aviso);
        }
        $this->info('Importación terminada.');

        return self::SUCCESS;
    }

    private function importar($origen, string $archivos): void
    {
        $formularios = $origen->table('formulario_matricula')->orderBy('id')->get();
        $anios = $formularios->pluck('anio_escolar', 'user_id');

        $rolesViejos = $origen->table('model_has_roles')->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->orderBy('roles.id')->get(['model_id', 'roles.name'])->unique('model_id')->pluck('name', 'model_id');
        $roles = Role::pluck('id', 'name');

        $usuarios = $origen->table('users')->orderBy('id')->get();
        foreach ($usuarios as $u) {
            $rol = $rolesViejos[$u->id] ?? 'Estudiante';
            $admin = $rol === 'Administrador';
            DB::table('users')->insert($this->columnas('users', (array) $u) + [
                'activo' => true,
                'must_change_password' => ! $admin && $this->option('forzar-cambio'),
                'anio_matricula' => $admin ? null : ($anios[$u->id] ?? Carbon::parse($u->created_at)->year + 1),
            ]);
            DB::table('model_has_roles')->insert(['role_id' => $roles[$rol], 'model_type' => User::class, 'model_id' => $u->id]);
        }
        $ids = $usuarios->pluck('id')->flip();
        $this->line("Usuarios: {$usuarios->count()}");

        foreach ($formularios as $f) {
            $fila = (array) $f;
            $fila['fecha_nacimiento'] = $this->fecha($f->fecha_nacimiento);
            if ($fila['fecha_nacimiento'] === null) {
                $this->avisos[] = "Formulario {$f->id}: fecha de nacimiento no interpretable («{$f->fecha_nacimiento}»).";
            }
            foreach (['estatus_marital_madre', 'estatus_marital_padre'] as $campo) {
                $fila[$campo] = ['Viuda' => 'Viudo/a', 'Viudo' => 'Viudo/a', 'Soltera' => 'Soltero/a', 'Soltero' => 'Soltero/a'][$fila[$campo]] ?? $fila[$campo];
            }
            DB::table('formulario_matricula')->insert($this->columnas('formulario_matricula', $fila));
        }
        $this->line("Formularios: {$formularios->count()}");

        $this->copiarConArchivo($origen, 'documentos_formulario', 'ruta_documento', 'local', 'documentos', $archivos);
        $this->copiarConArchivo($origen, 'pruebas', 'ruta_prueba', 'local', 'pruebas', $archivos);
        $this->copiarConArchivo($origen, 'anuncios_clia', 'ruta_anuncios', 'public', 'anuncios', $archivos);

        if ($origen->getSchemaBuilder()->hasTable('curso_veranos')) {
            $this->copiarConArchivo($origen, 'curso_veranos', 'ruta_curso', 'public', 'verano', $archivos);
        }

        $hilos = $origen->table('threads')->get();
        $hilos->each(fn ($h) => DB::table('threads')->insert($this->columnas('threads', (array) $h)));
        $hilosIds = $hilos->pluck('id')->flip();
        $valido = fn ($fila) => isset($ids[$fila->user_id], $hilosIds[$fila->thread_id]);

        [$mensajes, $huerfanos] = $origen->table('messages')->get()->partition($valido);
        $mensajes->each(fn ($m) => DB::table('messages')->insert($this->columnas('messages', (array) $m)));

        $participantes = $origen->table('participants')->orderByRaw('deleted_at is not null, id')->get()
            ->filter($valido)->unique(fn ($p) => "{$p->thread_id}-{$p->user_id}");
        $participantes->each(fn ($p) => DB::table('participants')->insert($this->columnas('participants', (array) $p)));

        $this->line("Conversaciones: {$hilos->count()}, mensajes: {$mensajes->count()}, participantes: {$participantes->count()}");
        if ($huerfanos->count()) {
            $this->avisos[] = "Se omitieron {$huerfanos->count()} mensajes de usuarios que ya no existen.";
        }
    }

    /** Copia las filas y sus archivos (los archivos privados dejan de estar en la carpeta pública). */
    private function copiarConArchivo($origen, string $tabla, string $columna, string $disco, string $carpeta, string $raiz): void
    {
        $faltan = 0;
        $filas = $origen->table($tabla)->get();

        foreach ($filas as $registro) {
            $fila = (array) $registro;
            if ($anterior = $fila[$columna]) {
                // "public/pruebas/x" es relativo a storage/app; "anuncios/x" al disco público.
                $fuente = $raiz.'/'.(str_starts_with($anterior, 'public/') ? $anterior : "public/$anterior");
                $fila[$columna] = $carpeta.'/'.basename($anterior);

                if (is_file($fuente)) {
                    Storage::disk($disco)->put($fila[$columna], file_get_contents($fuente));
                } else {
                    $faltan++;
                }
            }
            if ($tabla === 'curso_veranos' && blank($fila['nombre_grado'] ?? null)) {
                $fila['nombre_grado'] = mb_substr(pathinfo($fila['nombre_archivo'], PATHINFO_FILENAME), 0, 100);
            }
            DB::table($tabla)->insert($this->columnas($tabla, $fila));
        }

        $this->line("$tabla: {$filas->count()}");
        if ($faltan) {
            $this->avisos[] = "$tabla: faltan $faltan archivos en el origen.";
        }
    }

    private function columnas(string $tabla, array $fila): array
    {
        static $cache = [];
        $cache[$tabla] ??= array_flip(Schema::getColumnListing($tabla));

        return array_intersect_key($fila, $cache[$tabla]);
    }

    private function fecha(?string $texto): ?string
    {
        $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        $t = mb_strtolower(trim((string) $texto));
        foreach ($meses as $i => $mes) {
            $t = str_replace($mes, (string) ($i + 1), $t);
        }
        $t = preg_replace('/\bdel?\b/', ' ', $t);

        if (preg_match('/^(\d{4})\D+(\d{1,2})\D+(\d{1,2})$/', $t, $m)) {
            [, $a, $mes, $d] = $m;
        } elseif (preg_match('/^(\d{1,2})\D+(\d{1,2})\D+(\d{4})$/', $t, $m)) {
            [, $d, $mes, $a] = $m;
        } else {
            return null;
        }

        return checkdate((int) $mes, (int) $d, (int) $a) ? sprintf('%04d-%02d-%02d', $a, $mes, $d) : null;
    }
}
