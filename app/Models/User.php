<?php

namespace App\Models;

use App\Enums\EstadoMatricula;
use App\Support\CicloEscolar;
use Cmgmyr\Messenger\Traits\Messagable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Messagable, Notifiable;

    protected $fillable = [
        'estado_id', 'grado_id', 'name', 'apellido', 'telefono', 'email',
        'password', 'activo', 'must_change_password', 'anio_matricula',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
            'must_change_password' => 'boolean',
            'anio_matricula' => 'integer',
            'estado_id' => 'integer',
        ];
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class);
    }

    public function grado(): BelongsTo
    {
        return $this->belongsTo(Grado::class);
    }

    public function prueba(): HasOne
    {
        return $this->hasOne(Prueba::class)->latestOfMany();
    }

    public function pruebas(): HasMany
    {
        return $this->hasMany(Prueba::class);
    }

    public function formulario(): HasOne
    {
        return $this->hasOne(FormularioMatricula::class)->latestOfMany();
    }

    public function formularios(): HasMany
    {
        return $this->hasMany(FormularioMatricula::class);
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(DocumentoFormulario::class);
    }

    public function paso(): EstadoMatricula
    {
        return EstadoMatricula::from($this->estado_id);
    }

    public function nombreCompleto(): string
    {
        return trim($this->name.' '.$this->apellido);
    }

    public function esAdministrador(): bool
    {
        return $this->hasRole('Administrador');
    }

    public function scopeEstudiantes(Builder $query): void
    {
        $query->whereHas('roles', fn (Builder $q) => $q->where('name', 'Estudiante'));
    }

    public function scopeAdministradores(Builder $query): void
    {
        $query->whereHas('roles', fn (Builder $q) => $q->where('name', 'Administrador'));
    }

    public function scopeActivos(Builder $query): void
    {
        $query->where('users.activo', true);
    }

    /**
     * Filtros comunes de los listados: anio, grado, estado, buscar, desde, hasta.
     * Si no llega `anio` se aplica $anioPorDefecto; `anio=todos` lo desactiva.
     */
    public function scopeFiltrar(Builder $query, array $f, int|string|null $anioPorDefecto = null): void
    {
        $anio = self::anioSeleccionado($f, $anioPorDefecto);

        $query
            ->when($anio !== 'todos', fn ($q) => $q->where('users.anio_matricula', (int) $anio))
            ->when($f['grado'] ?? null, fn ($q, $v) => $q->where('users.grado_id', (int) $v))
            ->when($f['estado'] ?? null, fn ($q, $v) => $q->where('users.estado_id', (int) $v))
            ->when($f['desde'] ?? null, fn ($q, $v) => $q->whereDate('users.created_at', '>=', $v))
            ->when($f['hasta'] ?? null, fn ($q, $v) => $q->whereDate('users.created_at', '<=', $v))
            ->when(trim((string) ($f['buscar'] ?? '')), function ($q, $texto) {
                // Cada palabra debe aparecer en el nombre, el apellido o el correo.
                foreach (preg_split('/\s+/', $texto) as $palabra) {
                    $like = '%'.addcslashes($palabra, '%_\\').'%';
                    $q->where(fn ($w) => $w->where('users.name', 'like', $like)
                        ->orWhere('users.apellido', 'like', $like)
                        ->orWhere('users.email', 'like', $like));
                }
            });
    }

    public static function anioSeleccionado(array $f, int|string|null $porDefecto = null): string
    {
        $anio = $f['anio'] ?? $porDefecto ?? 'todos';

        return is_numeric($anio) ? (string) (int) $anio : 'todos';
    }

    /** Años disponibles para los selectores de filtro. */
    public static function aniosDisponibles(): array
    {
        return static::query()->whereNotNull('anio_matricula')->distinct()->pluck('anio_matricula')
            ->push(CicloEscolar::entrante())->unique()->sortDesc()->values()->all();
    }
}
