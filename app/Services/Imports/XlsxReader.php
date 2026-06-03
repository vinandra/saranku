<?php

namespace App\Services\Imports;

use RuntimeException;
use ZipArchive;

class XlsxReader
{
    private const NS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    /**
     * @return array<int, array<int, string>>
     */
    public function readRows(string $path): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("File tidak ditemukan: {$path}");
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException("Gagal membuka file Excel: {$path}");
        }

        $sharedStrings = $this->readSharedStrings($zip);
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');

        if ($sheetXml === false) {
            $zip->close();
            throw new RuntimeException('Sheet pertama tidak ditemukan di file Excel.');
        }

        $rows = $this->parseSheet($sheetXml, $sharedStrings);
        $zip->close();

        return $rows;
    }

    /**
     * @return array<int, string>
     */
    private function readSharedStrings(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($xml === false) {
            return [];
        }

        $document = new \SimpleXMLElement($xml);
        $document->registerXPathNamespace('m', self::NS);
        $strings = [];

        foreach ($document->xpath('//m:si') ?: [] as $si) {
            $si->registerXPathNamespace('m', self::NS);
            $parts = [];
            foreach ($si->xpath('.//m:t') ?: [] as $textNode) {
                $parts[] = (string) $textNode;
            }
            $strings[] = implode('', $parts);
        }

        return $strings;
    }

    /**
     * @param  array<int, string>  $sharedStrings
     * @return array<int, array<int, string>>
     */
    private function parseSheet(string $sheetXml, array $sharedStrings): array
    {
        $document = new \SimpleXMLElement($sheetXml);
        $document->registerXPathNamespace('m', self::NS);
        $rowMap = [];

        foreach ($document->xpath('//m:row') ?: [] as $row) {
            $rowNumber = (int) ($row['r'] ?? 0);
            $cells = [];

            $row->registerXPathNamespace('m', self::NS);
            foreach ($row->xpath('m:c') ?: [] as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $type = (string) ($cell['t'] ?? '');
                $value = '';

                if ($type === 'inlineStr') {
                    $cell->registerXPathNamespace('m', self::NS);
                    $textParts = [];
                    foreach ($cell->xpath('.//m:t') ?: [] as $textNode) {
                        $textParts[] = (string) $textNode;
                    }
                    $value = implode('', $textParts);
                } else {
                    $cell->registerXPathNamespace('m', self::NS);
                    $vNodes = $cell->xpath('m:v');
                    $raw = isset($vNodes[0]) ? (string) $vNodes[0] : '';

                    if ($type === 's' && $raw !== '') {
                        $value = $sharedStrings[(int) $raw] ?? '';
                    } else {
                        $value = $raw;
                    }
                }

                $cells[$this->columnIndex($ref)] = trim($value);
            }

            if ($cells !== []) {
                $maxColumn = max(array_keys($cells));
                $normalized = [];
                for ($i = 0; $i <= $maxColumn; $i++) {
                    $normalized[] = $cells[$i] ?? '';
                }
                $rowMap[$rowNumber] = $normalized;
            }
        }

        ksort($rowMap);

        return array_values($rowMap);
    }

    private function columnIndex(string $cellReference): int
    {
        if (! preg_match('/^([A-Z]+)/', $cellReference, $matches)) {
            return 0;
        }

        $index = 0;
        foreach (str_split($matches[1]) as $char) {
            $index = $index * 26 + (ord($char) - 64);
        }

        return $index - 1;
    }
}
