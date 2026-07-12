<?php

namespace App\Services;

use RuntimeException;

class PesertaFileReader
{
    /**
     * @return array{0: list<string>, 1: list<list<string>>} [header, rows]
     */
    public static function read(string $path, string $extension): array
    {
        $extension = strtolower($extension);

        return match ($extension) {
            'csv', 'txt' => self::readCsv($path),
            'xlsx' => self::readXlsx($path),
            'xls' => throw new RuntimeException('Format .xls lama tidak didukung. Simpan sebagai .xlsx atau ekspor ke CSV.'),
            default => throw new RuntimeException('Format file tidak didukung. Gunakan CSV atau XLSX.'),
        };
    }

    /**
     * @return array{0: list<string>, 1: list<list<string>>}
     */
    private static function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');
        if ($handle === false) {
            throw new RuntimeException('Gagal membuka file.');
        }

        $header = null;
        $rows = [];

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            if ($header === null) {
                $header = array_map(fn ($h) => trim((string) $h), $row);
                continue;
            }

            if (self::isEmptyRow($row)) {
                continue;
            }

            $rows[] = array_map(fn ($v) => trim((string) $v), $row);
        }

        fclose($handle);

        if ($header === null) {
            throw new RuntimeException('File kosong atau tidak memiliki header.');
        }

        return [$header, $rows];
    }

    /**
     * @return array{0: list<string>, 1: list<list<string>>}
     */
    private static function readXlsx(string $path): array
    {
        if (! class_exists(\ZipArchive::class)) {
            throw new RuntimeException('Import Excel (.xlsx) membutuhkan ekstensi PHP zip. Ekspor file ke CSV lalu unggah ulang.');
        }

        $zip = new \ZipArchive;
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Gagal membuka file Excel.');
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $ss = @simplexml_load_string($sharedXml);
            if ($ss !== false) {
                foreach ($ss->si as $si) {
                    $sharedStrings[] = (string) ($si->t ?? $si->r->t ?? '');
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw new RuntimeException('Sheet Excel tidak ditemukan.');
        }

        $sheet = @simplexml_load_string($sheetXml);
        if ($sheet === false) {
            throw new RuntimeException('Gagal membaca sheet Excel.');
        }

        $matrix = [];
        foreach ($sheet->sheetData->row as $row) {
            $rowIndex = ((int) $row['r']) - 1;
            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];
                if (! preg_match('/^([A-Z]+)/', $ref, $m)) {
                    continue;
                }
                $colIndex = self::columnIndex($m[1]);
                $type = (string) ($cell['t'] ?? '');
                $value = (string) ($cell->v ?? '');

                if ($type === 's') {
                    $value = $sharedStrings[(int) $value] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string) ($cell->is->t ?? '');
                }

                $matrix[$rowIndex][$colIndex] = trim($value);
            }
        }

        if ($matrix === []) {
            throw new RuntimeException('File Excel kosong.');
        }

        ksort($matrix);
        $maxCol = 0;
        foreach ($matrix as $cols) {
            $maxCol = max($maxCol, max(array_keys($cols)));
        }

        $normalized = [];
        foreach ($matrix as $cols) {
            $row = [];
            for ($i = 0; $i <= $maxCol; $i++) {
                $row[] = $cols[$i] ?? '';
            }
            if (! self::isEmptyRow($row)) {
                $normalized[] = $row;
            }
        }

        if ($normalized === []) {
            throw new RuntimeException('File Excel kosong.');
        }

        $header = array_map(fn ($h) => trim((string) $h), array_shift($normalized));

        return [$header, $normalized];
    }

    private static function columnIndex(string $letters): int
    {
        $index = 0;
        foreach (str_split($letters) as $char) {
            $index = ($index * 26) + (ord($char) - 64);
        }

        return $index - 1;
    }

    /**
     * @param  list<string|null>  $row
     */
    private static function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }
}
