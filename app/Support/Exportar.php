<?php

namespace App\Support;

use Barryvdh\DomPDF\Facade\Pdf;
use ZipArchive;

/** Exporta un listado a Excel (.xlsx), PDF o vista de impresión. */
class Exportar
{
    public static function listado(string $formato, string $titulo, array $encabezados, iterable $filas)
    {
        $filas = collect($filas)->map(fn ($f) => array_values($f))->all();
        $nombre = str($titulo)->slug()->append('-'.now()->format('Ymd'))->toString();
        $datos = compact('titulo', 'encabezados', 'filas');

        return match ($formato) {
            'excel' => response()->download(self::xlsx($encabezados, $filas), "$nombre.xlsx")->deleteFileAfterSend(),
            'pdf' => Pdf::loadView('exports.tabla', $datos + ['imprimir' => false])->setPaper('letter', 'landscape')->download("$nombre.pdf"),
            'imprimir' => view('exports.tabla', $datos + ['imprimir' => true]),
            default => abort(404),
        };
    }

    /** Libro mínimo con celdas de texto en línea (un valor que empiece por "=" no se ejecuta como fórmula). */
    private static function xlsx(array $encabezados, array $filas): string
    {
        $xml = fn ($v) => htmlspecialchars(preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', (string) $v), ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $hoja = '';
        foreach ([$encabezados, ...$filas] as $i => $fila) {
            $celdas = '';
            foreach (array_values($fila) as $valor) {
                $celdas .= '<c t="inlineStr"'.($i === 0 ? ' s="1"' : '').'><is><t xml:space="preserve">'.$xml($valor).'</t></is></c>';
            }
            $hoja .= "<row>$celdas</row>";
        }

        $ns = 'http://schemas.openxmlformats.org';
        $cabecera = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $ct = 'application/vnd.openxmlformats-officedocument.spreadsheetml';
        $partes = [
            '[Content_Types].xml' => "<Types xmlns=\"$ns/package/2006/content-types\"><Default Extension=\"rels\" ContentType=\"application/vnd.openxmlformats-package.relationships+xml\"/><Default Extension=\"xml\" ContentType=\"application/xml\"/><Override PartName=\"/xl/workbook.xml\" ContentType=\"$ct.sheet.main+xml\"/><Override PartName=\"/xl/worksheets/sheet1.xml\" ContentType=\"$ct.worksheet+xml\"/><Override PartName=\"/xl/styles.xml\" ContentType=\"$ct.styles+xml\"/></Types>",
            '_rels/.rels' => "<Relationships xmlns=\"$ns/package/2006/relationships\"><Relationship Id=\"rId1\" Type=\"$ns/officeDocument/2006/relationships/officeDocument\" Target=\"xl/workbook.xml\"/></Relationships>",
            'xl/workbook.xml' => "<workbook xmlns=\"$ns/spreadsheetml/2006/main\" xmlns:r=\"$ns/officeDocument/2006/relationships\"><sheets><sheet name=\"Listado\" sheetId=\"1\" r:id=\"rId1\"/></sheets></workbook>",
            'xl/_rels/workbook.xml.rels' => "<Relationships xmlns=\"$ns/package/2006/relationships\"><Relationship Id=\"rId1\" Type=\"$ns/officeDocument/2006/relationships/worksheet\" Target=\"worksheets/sheet1.xml\"/><Relationship Id=\"rId2\" Type=\"$ns/officeDocument/2006/relationships/styles\" Target=\"styles.xml\"/></Relationships>",
            'xl/styles.xml' => "<styleSheet xmlns=\"$ns/spreadsheetml/2006/main\"><fonts count=\"2\"><font/><font><b/></font></fonts><fills count=\"2\"><fill><patternFill patternType=\"none\"/></fill><fill><patternFill patternType=\"gray125\"/></fill></fills><borders count=\"1\"><border/></borders><cellStyleXfs count=\"1\"><xf/></cellStyleXfs><cellXfs count=\"2\"><xf/><xf fontId=\"1\" applyFont=\"1\"/></cellXfs></styleSheet>",
            'xl/worksheets/sheet1.xml' => "<worksheet xmlns=\"$ns/spreadsheetml/2006/main\"><sheetFormatPr defaultRowHeight=\"15\" defaultColWidth=\"24\"/><sheetData>$hoja</sheetData></worksheet>",
        ];

        $ruta = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive;
        $zip->open($ruta, ZipArchive::OVERWRITE);
        foreach ($partes as $archivo => $contenido) {
            $zip->addFromString($archivo, $cabecera.$contenido);
        }
        $zip->close();

        return $ruta;
    }
}
