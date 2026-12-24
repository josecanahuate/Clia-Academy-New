<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Ajuste extends Model
{
    public const LOGOS = [
        'logo_principal' => ['etiqueta' => 'Logo principal (menú y correos)', 'defecto' => 'assets/images/clia/clia_logo.png'],
        'logo_icono' => ['etiqueta' => 'Ícono (menú contraído y pestaña)', 'defecto' => 'assets/images/clia/jaguar_logo.png'],
        'logo_banner' => ['etiqueta' => 'Banner (panel)', 'defecto' => 'assets/images/clia/banner_clia.png'],
    ];

    protected $primaryKey = 'clave';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['clave', 'valor'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('ajustes'));
        static::deleted(fn () => Cache::forget('ajustes'));
    }

    public static function logo(string $clave): string
    {
        $valores = Cache::rememberForever('ajustes', fn () => static::query()->pluck('valor', 'clave')->all());

        return empty($valores[$clave])
            ? asset(self::LOGOS[$clave]['defecto'])
            : Storage::disk('public')->url($valores[$clave]);
    }
}
