<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class BulkImportService
{
    /**
     * Parse rows from an uploaded .csv, .txt, or .xlsx file.
     *
     * @return array<int, array<int, string>>
     */
    public static function parseSpreadsheetFile(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if ($ext === 'xlsx' && class_exists(\ZipArchive::class)) {
            return self::parseXlsx($path);
        }

        $rows = [];
        if (($handle = fopen($path, 'r')) !== false) {
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) > 0) {
                    $rows[] = array_map(fn ($v) => trim((string) $v), $row);
                }
            }
            fclose($handle);
        }

        return $rows;
    }

    /**
     * Lightweight native .xlsx reader using ZipArchive + SimpleXML.
     *
     * @return array<int, array<int, string>>
     */
    private static function parseXlsx(string $path): array
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml !== false) {
            $xml = @simplexml_load_string($ssXml);
            if ($xml && isset($xml->si)) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $text = '';
                        foreach ($si->r as $r) {
                            $text .= (string) ($r->t ?? '');
                        }
                        $sharedStrings[] = $text;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheetXml === false) {
            return [];
        }

        $xml = @simplexml_load_string($sheetXml);
        if (!$xml || !isset($xml->sheetData->row)) {
            return [];
        }

        $rows = [];
        foreach ($xml->sheetData->row as $rowNode) {
            $row = [];
            foreach ($rowNode->c as $cell) {
                $ref = (string) $cell['r'];
                $colIdx = self::columnIndexFromRef($ref);
                $type = (string) $cell['t'];
                $val = isset($cell->v) ? (string) $cell->v : '';
                if ($type === 's' && isset($sharedStrings[(int) $val])) {
                    $val = $sharedStrings[(int) $val];
                } elseif ($type === 'inlineStr' && isset($cell->is->t)) {
                    $val = (string) $cell->is->t;
                }
                while (count($row) < $colIdx) {
                    $row[] = '';
                }
                $row[$colIdx] = trim($val);
            }
            if (count(array_filter($row, fn ($v) => $v !== '')) > 0) {
                $rows[] = array_values($row);
            }
        }

        return $rows;
    }

    private static function columnIndexFromRef(string $ref): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($ref));
        $idx = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $idx = $idx * 26 + (ord($letters[$i]) - 64);
        }
        return max(0, $idx - 1);
    }

    /**
     * Extract unique valid emails from selected array, pasted text, and/or CSV/Excel file.
     *
     * @param  array<int, string>  $selectedEmails
     * @return array<int, string>
     */
    public static function collectUniqueEmails(array $selectedEmails, ?string $pastedText, ?UploadedFile $file): array
    {
        $emails = [];

        foreach ($selectedEmails as $em) {
            $em = strtolower(trim((string) $em));
            if (filter_var($em, FILTER_VALIDATE_EMAIL)) {
                $emails[$em] = true;
            }
        }

        if ($pastedText) {
            preg_match_all('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $pastedText, $matches);
            foreach ($matches[0] ?? [] as $em) {
                $em = strtolower(trim($em));
                if (filter_var($em, FILTER_VALIDATE_EMAIL)) {
                    $emails[$em] = true;
                }
            }
        }

        if ($file) {
            foreach (self::parseSpreadsheetFile($file) as $row) {
                foreach ($row as $cell) {
                    preg_match_all('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', (string) $cell, $matches);
                    foreach ($matches[0] ?? [] as $em) {
                        $em = strtolower(trim($em));
                        if (filter_var($em, FILTER_VALIDATE_EMAIL)) {
                            $emails[$em] = true;
                        }
                    }
                }
            }
        }

        return array_keys($emails);
    }
}
