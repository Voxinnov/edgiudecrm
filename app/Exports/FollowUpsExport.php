<?php

namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;

use App\Models\FollowUp;
use Carbon\Carbon;

class FollowUpsExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles, ShouldAutoSize
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

  public function collection()
{
    $query = FollowUp::with(['lead', 'activity', 'response']);

    $search_query = $this->filters['searchWord'] ?? null;
    $startDate = null;
    $endDate = null;

    // Search filter
    if (!empty($search_query)) {
        $query->whereHas('lead', function ($q) use ($search_query) {
            $q->where('lead_name', 'like', '%' . $search_query . '%')
              ->orWhere('reference_number', 'like', '%' . $search_query . '%');
        });
    }

    // Validate and format 'fromDate'
    if (!empty($this->filters['fromDate']) && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $this->filters['fromDate'])) {
        try {
            $startDate = Carbon::createFromFormat('m/d/Y', $this->filters['fromDate'])->format('Y-m-d');
        } catch (\Exception $e) {
            $startDate = null; // If invalid format, reset to null
        }
    }

    // Validate and format 'toDate'
    if (!empty($this->filters['toDate']) && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $this->filters['toDate'])) {
        try {
            $endDate = Carbon::createFromFormat('m/d/Y', $this->filters['toDate'])->format('Y-m-d');
        } catch (\Exception $e) {
            $endDate = null; // If invalid format, reset to null
        }
    }

    // Set default dates if one is missing
    if ($startDate && !$endDate) {
        $endDate = now()->toDateString(); // Default to today
    }
    if (!$startDate && $endDate) {
        $startDate = Carbon::parse($endDate)->subYear()->toDateString(); // Default to 1 year before 'toDate'
    }

    // Apply date filter only if both dates exist
    if ($startDate && $endDate) {
        $query->whereBetween('conducted_date', [$startDate, $endDate]);
    }

    return $query->get();
}


    public function headings(): array
    {
        return [
            'Lead Name',
            'Activity Name',
            'Response',
            'Conducted Date',
            'Follow Up',
            'Next Schedule Date',
        ];
    }

  public function map($followUp): array
{
    return [
        $followUp->lead->lead_name ?? 'N/A',
        $followUp->activity->activity_name ?? 'N/A',
        $followUp->response->response ?? 'N/A',
        $followUp->conducted_date ? $followUp->conducted_date->format('Y-m-d') : 'N/A',
        $followUp->followup,
        $followUp->nextschedule_date ? $followUp->nextschedule_date->format('Y-m-d') : 'N/A',
    ];
}


    public function title(): string
    {
        return 'Follow Ups';
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            // Style for header row
            1    => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => 'center'],
            ],
            'A2:F1000' => [ // Adjust the range as needed
                'alignment' => ['horizontal' => 'left'],
            ],
        ];
    }

}
