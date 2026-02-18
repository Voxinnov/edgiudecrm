<?php

namespace App\Exports;

use App\Models\Lead;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;

use Carbon\Carbon;

class SalesConversionExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        if($startDate && $endDate){
            $startDate = Carbon::createFromFormat('m/d/Y', $startDate)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::createFromFormat('m/d/Y', $endDate)->endOfDay()->format('Y-m-d H:i:s');
        }
        if ($startDate && !$endDate) {
            $endDate = now()->toDateString();
            $startDate = Carbon::createFromFormat('m/d/Y', $startDate)->format('Y-m-d H:i:s');
        }
        
        if ($endDate && !$startDate) {
            $startDate = \Carbon\Carbon::parse($endDate)->startOfDay()->format('Y-m-d H:i:s');
            $endDate = Carbon::createFromFormat('m/d/Y', $endDate)->endOfDay()->format('Y-m-d H:i:s');
        }
        if(!$endDate && !$startDate){
            $endDate = now()->endOfDay()->format('Y-m-d H:i:s');
            $startDate  = \Carbon\Carbon::parse($endDate)->subMonth()->startOfDay()->format('Y-m-d H:i:s');
        }
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Lead::with('customer', 'leadSource', 'user')
             ->whereHas('customer', function ($query) {
                if ($this->startDate && $this->endDate) {
                    $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
                }
            })
            ->get()
            ->map(function ($lead) {
                return [
                    'Lead Name' => $lead->lead_name,
                    'Agent Name' => $lead->user->name ?? 'N/A',
                    'Source' => $lead->leadSource->list_name ?? 'N/A',
                    'Converted Customer' => $lead->customer->customer_name,
                    'Conversion Date' => $lead->customer->created_at,
                ];
            });
    }

    public function headings(): array
    {
        return ['Lead Name', 'Agent Name', 'Source', 'Converted Customer', 'Conversion Date'];
    }

    public function map($item): array
    {
        return [
            $item['Lead Name'],
            $item['Agent Name'],
            $item['Source'],
            $item['Converted Customer'],
            $item['Conversion Date'],
        ];
    }
    public function styles(Worksheet $sheet)
    {
        return [
            1    => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => 'center'],
            ],
            'A2:E1000' => [ // Adjust the range as needed
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
