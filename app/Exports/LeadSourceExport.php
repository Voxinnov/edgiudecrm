<?php 

namespace App\Exports;

use App\Models\Lead;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class LeadSourceExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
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

    public function query()
    {
        $query = Lead::with('leadSource')
            ->selectRaw('COALESCE(listId, "Others") as listId, COUNT(*) as total')
            ->groupBy('listId');
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }
        return $query;
    }

       public function query1()
{
    return Lead::with('leadSource')
        ->selectRaw('COALESCE(listId, "Others") as listId, COUNT(*) as total')
        ->whereBetween('created_at', [$this->startDate, $this->endDate])
        ->whereNull('deleted_at') // Ensuring deleted records are ignored
        ->groupBy('listId')
        ->orderByRaw('COUNT(*) DESC'); // Order by total count instead of leads.id
}

    public function headings(): array
    {
        return ['Source', 'Total Leads'];
    }

    public function map($lead): array
    {
        $leadSource = $lead->leadSource && $lead->leadSource->list_name 
        ? $lead->leadSource->list_name 
        : ($lead->listId ? $lead->listId : 'Unknown');
        return [
            $leadSource,
            $lead->total
        ];
    }
    public function styles(Worksheet $sheet)
    {
        return [
            1    => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => 'center'],
            ],
            'A2:B1000' => [ 
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
