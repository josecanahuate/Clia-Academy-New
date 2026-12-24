<?php

namespace App\Enums;

/** Pasos del proceso de matrícula. El valor es el id de la tabla `estados`. */
enum EstadoMatricula: int
{
    case Registrado = 1;
    case PruebaDisponible = 2;
    case FormularioHabilitado = 3;
    case FormularioEnviado = 4;
    case Matriculado = 5;

    public function nombre(): string
    {
        return match ($this) {
            self::Registrado => 'Creación de Usuario',
            self::PruebaDisponible => 'Prueba Psicológica',
            self::FormularioHabilitado => 'Firma de Contrato',
            self::FormularioEnviado => 'Envío de Formulario',
            self::Matriculado => 'Matriculado',
        };
    }

    /** Lo que falta para avanzar, en lenguaje del administrador. */
    public function pendiente(): string
    {
        return match ($this) {
            self::Registrado => 'Prueba pendiente',
            self::PruebaDisponible => 'Contrato pendiente',
            self::FormularioHabilitado => 'Formulario pendiente',
            self::FormularioEnviado => 'Por aprobar',
            self::Matriculado => 'Matriculado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Registrado => 'gray',
            self::PruebaDisponible, self::FormularioHabilitado => 'amarillo',
            self::FormularioEnviado => 'celeste',
            self::Matriculado => 'verde',
        };
    }
}
