<?php

namespace App\Services;

use ZipArchive;

class ExcelExportService
{
    /**
     * Build a genuine OpenXML (.xlsx) binary from an associative array of sheets:
     * ['Sheet Name' => ['headers' => [...], 'rows' => [[...], ...]]]
     */
    public static function buildXlsx(array $sheets): string
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'rg_xlsx_');
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create Excel archive.');
        }

        $sheetList = [];
        $index = 1;
        foreach ($sheets as $rawName => $sheetData) {
            $safeName = self::sanitizeSheetName((string) $rawName, $index);
            $sheetList[] = [
                'id' => $index,
                'name' => $safeName,
                'headers' => $sheetData['headers'] ?? [],
                'rows' => $sheetData['rows'] ?? [],
            ];
            $index++;
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml($sheetList));
        $zip->addFromString('_rels/.rels', self::rootRelsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml($sheetList));
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml($sheetList));
        $zip->addFromString('xl/styles.xml', self::stylesXml());

        foreach ($sheetList as $sheet) {
            $zip->addFromString(
                'xl/worksheets/sheet' . $sheet['id'] . '.xml',
                self::worksheetXml($sheet['headers'], $sheet['rows'])
            );
        }

        $zip->close();
        $binary = file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $binary === false ? '' : $binary;
    }

    private static function sanitizeSheetName(string $name, int $index): string
    {
        $clean = preg_replace('/[\\\\\/\?\*\[\]:]/', '', $name) ?: ('Sheet' . $index);
        return mb_substr(trim($clean), 0, 31) ?: ('Sheet' . $index);
    }

    private static function xmlEscape(string $value): string
    {
        // Strip invalid XML control chars except tab, LF, CR
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function colLetter(int $colIndex): string
    {
        $letter = '';
        while ($colIndex > 0) {
            $mod = ($colIndex - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $colIndex = intdiv($colIndex - 1, 26);
        }
        return $letter;
    }

    private static function contentTypesXml(array $sheetList): string
    {
        $overrides = '';
        foreach ($sheetList as $s) {
            $overrides .= '<Override PartName="/xl/worksheets/sheet' . $s['id'] . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . $overrides
            . '</Types>';
    }

    private static function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private static function workbookXml(array $sheetList): string
    {
        $sheetsXml = '';
        foreach ($sheetList as $s) {
            $sheetsXml .= '<sheet name="' . self::xmlEscape($s['name']) . '" sheetId="' . $s['id'] . '" r:id="rId' . $s['id'] . '"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $sheetsXml . '</sheets>'
            . '</workbook>';
    }

    private static function workbookRelsXml(array $sheetList): string
    {
        $rels = '';
        foreach ($sheetList as $s) {
            $rels .= '<Relationship Id="rId' . $s['id'] . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $s['id'] . '.xml"/>';
        }
        $styleRelId = count($sheetList) + 1;
        $rels .= '<Relationship Id="rId' . $styleRelId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $rels
            . '</Relationships>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0B1F3A"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    private static function worksheetXml(array $headers, array $rows): string
    {
        $sheetRows = '';
        $rowNum = 1;

        if (!empty($headers)) {
            $sheetRows .= self::buildRowXml($rowNum++, $headers, true);
        }

        foreach ($rows as $row) {
            $sheetRows .= self::buildRowXml($rowNum++, is_array($row) ? array_values($row) : [$row], false);
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<sheetData>' . $sheetRows . '</sheetData>'
            . '</worksheet>';
    }

    private static function buildRowXml(int $rowNum, array $cells, bool $isHeader): string
    {
        $xml = '<row r="' . $rowNum . '">';
        $styleAttr = $isHeader ? ' s="1"' : '';
        foreach ($cells as $idx => $val) {
            $ref = self::colLetter($idx + 1) . $rowNum;
            if (!$isHeader && (is_int($val) || is_float($val))) {
                $xml .= '<c r="' . $ref . '"' . $styleAttr . '><v>' . $val . '</v></c>';
            } else {
                $str = $val === null ? '' : (string) $val;
                $xml .= '<c r="' . $ref . '" t="inlineStr"' . $styleAttr . '><is><t xml:space="preserve">'
                    . self::xmlEscape($str)
                    . '</t></is></c>';
            }
        }
        $xml .= '</row>';
        return $xml;
    }
}
