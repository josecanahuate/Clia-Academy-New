<?php

namespace Database\Seeders;

use App\Models\SeccionInformativa;
use Illuminate\Database\Seeder;

class SeccionesSeeder extends Seeder
{
    public function run(): void
    {
        $secciones = [
            'documentos_requeridos' => ['Documentos Requeridos del Estudiante', [
                'Copia de cédula del estudiante por ambas caras.', 'Dos fotos digitales tipo carnet.', 'Certificado de buena salud.',
                'Créditos (Duplicado Modelo F). Para estudiantes a partir de Segundo Grado.',
                'Copia de boletines del colegio de procedencia (estudiantes de Primaria).',
                'Copia de evaluación del curso anterior (estudiantes de PreKinder y Kinder, si aplica).',
                'Carta de Paz y Salvo (escuela anterior).', 'Carta de Buena Conducta (escuela anterior).', 'Copia de cédula del acudiente.',
                'El estudiante debe realizar la Prueba Psicológica (el informe lo adjunta el Colegio).',
                'En caso de que aplique: informe de diagnóstico y recomendaciones para el Colegio.',
                'Prueba de admisión (Primaria).', 'Entrevista del acudiente con la directora.',
                'Firma de contrato (en el Colegio, al entregar los documentos completos).', 'Pago completo de matrícula.', 'Curso de verano obligatorio.',
            ]],
            'nota_documentos' => ['Nota importante', [
                'Toda la documentación deberá entregarse en la oficina del colegio en un folder. No se aceptarán expedientes incompletos.',
                'Sin estos documentos y la firma del contrato, el proceso de matrícula no se considerará finalizado.',
            ]],
            'informacion_bancaria' => ['Información Bancaria', ['Banco General', 'Servicios Estelares S.A.', 'Cuenta Corriente', '03-25-01-111685-5']],
            'contacto' => ['Contacto', ['Dirección: Altos de Panamá Oeste, La Chorrera.', 'Correo: webcliapanama@gmail.com', 'Teléfono: +507 258-7869']],
            'proceso_matricula' => ['Proceso de Matrícula de Estudiantes', [
                'Prueba psicológica: el proceso inicia cuando se realiza y se recibe la prueba. Estará disponible en la sección Prueba.',
                'Firma del contrato: se firma en la oficina administrativa; coordine previamente su visita.',
                'Formulario de matrícula: una vez habilitado, complete los datos del estudiante.',
                'Pago de matrícula: adjunte el comprobante de pago dentro del formulario.',
                'Documentación requerida: entréguela completa en un fólder. No se aceptan expedientes incompletos.',
            ]],
            'aviso_verano' => ['Curso de Verano', [
                'Los estudiantes de Prekínder, Kínder, 1er y 2do grado deben inscribirse en el curso de verano, ya que es obligatorio.',
                'Prekínder y Kínder: B/.150', '1er y 2do Grado: B/.160', 'Formulario de inscripción: https://forms.gle/52tJgzEFgwWRybcX6',
            ]],
        ];

        foreach ($secciones as $clave => [$titulo, $lineas]) {
            SeccionInformativa::query()->firstOrCreate(['clave' => $clave], ['titulo' => $titulo, 'contenido' => implode("\n", $lineas)]);
        }
    }
}
