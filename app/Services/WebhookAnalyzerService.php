<?php

namespace App\Services;

class WebhookAnalyzerService
{
    public function inferSchema(mixed $data): array
    {
        if (! is_array($data)) {
            return ['_type' => $this->typeName($data)];
        }

        if (array_is_list($data)) {
            return [
                '_type' => 'array',
                '_item' => isset($data[0]) ? $this->inferSchema($data[0]) : ['_type' => 'unknown'],
            ];
        }

        $schema = [];
        foreach ($data as $key => $value) {
            $schema[$key] = is_array($value) ? $this->inferSchema($value) : $this->typeName($value);
        }

        return $schema;
    }

    public function detectDrift(array $baseline, array $current, string $prefix = ''): array
    {
        $drifts = [];

        foreach ($baseline as $key => $expected) {
            $path = $prefix === '' ? (string) $key : "{$prefix}.{$key}";

            if (! array_key_exists($key, $current)) {
                $drifts[] = ['type' => 'MISSING_FIELD', 'path' => $path, 'expected' => $expected, 'actual' => null];

                continue;
            }

            $actual = $current[$key];
            if (is_array($expected) && is_array($actual)) {
                if (($expected['_type'] ?? null) === 'array' && ($actual['_type'] ?? null) === 'array') {
                    if (is_array($expected['_item'] ?? null) && is_array($actual['_item'] ?? null)) {
                        $drifts = array_merge($drifts, $this->detectDrift($expected['_item'], $actual['_item'], "{$path}[]"));
                    }
                } else {
                    $drifts = array_merge($drifts, $this->detectDrift($expected, $actual, $path));
                }
            } elseif ($expected !== $actual) {
                $drifts[] = ['type' => 'TYPE_CHANGED', 'path' => $path, 'expected' => $expected, 'actual' => $actual];
            }
        }

        foreach ($current as $key => $actual) {
            if (! array_key_exists($key, $baseline)) {
                $path = $prefix === '' ? (string) $key : "{$prefix}.{$key}";
                $drifts[] = ['type' => 'NEW_FIELD', 'path' => $path, 'expected' => null, 'actual' => $actual];
            }
        }

        return $drifts;
    }

    public function diffJson(mixed $left, mixed $right, string $prefix = ''): array
    {
        $changes = [];

        if (! is_array($left) || ! is_array($right)) {
            if ($left !== $right) {
                $changes[] = [
                    'kind' => $this->typeName($left) !== $this->typeName($right) ? 'TYPE_CHANGED' : 'MODIFIED',
                    'path' => $prefix ?: 'root',
                    'left' => $left,
                    'right' => $right,
                ];
            }

            return $changes;
        }

        $allKeys = array_unique(array_merge(array_keys($left), array_keys($right)));
        foreach ($allKeys as $key) {
            $path = $prefix === '' ? (string) $key : "{$prefix}.{$key}";
            $inLeft = array_key_exists($key, $left);
            $inRight = array_key_exists($key, $right);

            if (! $inLeft && $inRight) {
                $changes[] = ['kind' => 'ADDED', 'path' => $path, 'left' => null, 'right' => $right[$key]];
            } elseif ($inLeft && ! $inRight) {
                $changes[] = ['kind' => 'REMOVED', 'path' => $path, 'left' => $left[$key], 'right' => null];
            } elseif (is_array($left[$key]) && is_array($right[$key])) {
                $changes = array_merge($changes, $this->diffJson($left[$key], $right[$key], $path));
            } elseif ($left[$key] !== $right[$key]) {
                $kind = $this->typeName($left[$key]) !== $this->typeName($right[$key]) ? 'TYPE_CHANGED' : 'MODIFIED';
                $changes[] = ['kind' => $kind, 'path' => $path, 'left' => $left[$key], 'right' => $right[$key]];
            }
        }

        return $changes;
    }

    public function buildDiagnosticHint(?int $status, ?string $errorMessage, string $targetUrl): ?string
    {
        if ($errorMessage) {
            if (str_contains(strtolower($errorMessage), 'connection') || str_contains(strtolower($errorMessage), 'refused')) {
                return "Server target ({$targetUrl}) tidak merespons. Pastikan service lokal sedang berjalan dan port-nya sesuai.";
            }
            if (str_contains(strtolower($errorMessage), 'timed out')) {
                return "Request ke {$targetUrl} mengalami timeout. Periksa apakah endpoint target melakukan proses sinkron yang lambat.";
            }

            return "Gagal menghubungi target: {$errorMessage}";
        }

        if ($status !== null && $status >= 500) {
            return "Target mengembalikan HTTP {$status} (Server Error). Cek log aplikasi lokal atau stack trace pada response body.";
        }
        if ($status !== null && $status >= 400) {
            return "Target mengembalikan HTTP {$status} (Client Error). Periksa header autentikasi, signature, atau struktur payload JSON.";
        }

        return null;
    }

    private function typeName(mixed $val): string
    {
        return match (true) {
            is_null($val) => 'null',
            is_bool($val) => 'boolean',
            is_int($val) => 'integer',
            is_float($val) => 'float',
            is_string($val) => 'string',
            is_array($val) => 'array',
            default => gettype($val),
        };
    }
}
