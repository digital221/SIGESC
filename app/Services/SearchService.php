<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SearchService
{
    /**
     * Apply search filters to a query
     */
    public static function applyFilters(Builder $query, Request $request, array $config): Builder
    {
        // Apply text search
        if ($request->filled('search') && isset($config['searchFields'])) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm, $config) {
                foreach ($config['searchFields'] as $field) {
                    if (str_contains($field, '.')) {
                        // Relation field
                        [$relation, $relationField] = explode('.', $field, 2);
                        $q->orWhereHas($relation, function ($relationQuery) use ($relationField, $searchTerm) {
                            $relationQuery->where($relationField, 'like', "%{$searchTerm}%");
                        });
                    } else {
                        // Direct field
                        $q->orWhere($field, 'like', "%{$searchTerm}%");
                    }
                }
            });
        }

        // Apply filters
        if (isset($config['filters'])) {
            foreach ($config['filters'] as $filterName => $filterConfig) {
                if ($request->filled($filterName)) {
                    $value = $request->input($filterName);

                    if (isset($filterConfig['callback'])) {
                        // Custom callback
                        $filterConfig['callback']($query, $value);
                    } elseif (isset($filterConfig['field'])) {
                        // Simple field filter
                        $query->where($filterConfig['field'], $value);
                    } elseif (isset($filterConfig['relation'])) {
                        // Relation filter
                        $query->whereHas($filterConfig['relation'], function ($q) use ($filterConfig, $value) {
                            $q->where($filterConfig['relationField'], $value);
                        });
                    }
                }
            }
        }

        // Apply date filters
        if ($request->filled('date_from')) {
            $dateField = $config['dateField'] ?? 'created_at';
            $query->where($dateField, '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $dateField = $config['dateField'] ?? 'created_at';
            $query->where($dateField, '<=', $request->date_to . ' 23:59:59');
        }

        return $query;
    }

    /**
     * Get search configuration for users
     */
    public static function getUsersConfig(): array
    {
        return [
            'searchFields' => ['name', 'email', 'phone', 'position'],
            'filters' => [
                'role' => ['field' => 'role'],
                'status' => [
                    'callback' => function ($query, $value) {
                        $isActive = $value === 'active';
                        $query->where('is_active', $isActive);
                    }
                ]
            ],
            'dateField' => 'created_at'
        ];
    }

    /**
     * Get search configuration for citizens
     */
    public static function getCitizensConfig(): array
    {
        return [
            'searchFields' => [
                'first_name',
                'last_name',
                'citizen_code',
                'registration_number',
                'email',
                'passport_number',
                'phone'
            ],
            'filters' => [
                'passport_status' => [
                    'callback' => function ($query, $value) {
                        switch ($value) {
                            case 'valid':
                                $query->where('passport_expiry', '>', now()->addMonths(6));
                                break;
                            case 'expiring':
                                $query->whereBetween('passport_expiry', [now(), now()->addMonths(6)]);
                                break;
                            case 'expired':
                                $query->where('passport_expiry', '<', now());
                                break;
                        }
                    }
                ],
                'has_cards' => [
                    'callback' => function ($query, $value) {
                        if ($value === 'yes') {
                            $query->has('consularCards');
                        } elseif ($value === 'no') {
                            $query->doesntHave('consularCards');
                        }
                    }
                ]
            ],
            'dateField' => 'created_at'
        ];
    }

    /**
     * Get search configuration for consular cards
     */
    public static function getConsularCardsConfig(): array
    {
        return [
            'searchFields' => [
                'card_number',
                'citizen.first_name',
                'citizen.last_name',
                'citizen.citizen_code',
                'citizen.email'
            ],
            'filters' => [
                'status' => ['field' => 'status'],
                'card_type' => ['field' => 'card_type']
            ],
            'dateField' => 'created_at'
        ];
    }

    /**
     * Get search configuration for print jobs
     */
    public static function getPrintJobsConfig(): array
    {
        return [
            'searchFields' => [
                'job_name',
                'user.name',
                'printer.name'
            ],
            'filters' => [
                'status' => ['field' => 'status'],
                'printer_id' => ['field' => 'printer_id'],
                'user_id' => ['field' => 'user_id']
            ],
            'dateField' => 'created_at'
        ];
    }

    /**
     * Export search results to various formats
     */
    public static function export(Builder $query, string $format, array $columns = []): mixed
    {
        $data = $query->get();

        switch ($format) {
            case 'csv':
                return self::exportToCsv($data, $columns);
            case 'excel':
                return self::exportToExcel($data, $columns);
            case 'pdf':
                return self::exportToPdf($data, $columns);
            default:
                return $data;
        }
    }

    /**
     * Export to CSV
     */
    private static function exportToCsv($data, array $columns): string
    {
        $output = fopen('php://temp', 'r+');

        // Add headers
        if (!empty($columns)) {
            fputcsv($output, array_values($columns));
        }

        // Add data
        foreach ($data as $row) {
            $csvRow = [];
            foreach (array_keys($columns) as $field) {
                $csvRow[] = data_get($row, $field);
            }
            fputcsv($output, $csvRow);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }

    /**
     * Export to Excel (placeholder - would need PhpSpreadsheet)
     */
    private static function exportToExcel($data, array $columns): array
    {
        // This would require PhpSpreadsheet package
        return $data->toArray();
    }

    /**
     * Export to PDF (placeholder - would need DomPDF or similar)
     */
    private static function exportToPdf($data, array $columns): array
    {
        // This would require PDF generation package
        return $data->toArray();
    }
}
