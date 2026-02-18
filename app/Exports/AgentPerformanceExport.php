<?php 

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class AgentPerformanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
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
    // Debugging logs
    \Log::info("Start Date: " . $this->startDate);
    \Log::info("End Date: " . $this->endDate);

   $agents = User::whereHas('leads', function ($query) {
    if ($this->startDate && $this->endDate) {
        $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
    }
})->get();

if ($agents->isEmpty()) {
    \Log::warning("No agents found for the given date range: {$this->startDate} - {$this->endDate}");
}

return $agents->map(function ($agent) {
    $totalLeadsAssigned = (int) $agent->leads()
        ->whereBetween('created_at', [$this->startDate, $this->endDate])
        ->count() ?? 0;

    $totalLeadsConverted = (int) $agent->leads()
        ->where('status', 'Customer')
        ->whereBetween('created_at', [$this->startDate, $this->endDate])
        ->count() ?? 0;

    // Ensure values are numeric and prevent division by zero
    $conversionRate = ($totalLeadsAssigned > 0) 
        ? number_format(($totalLeadsConverted / max($totalLeadsAssigned, 1)) * 100, 2)
        : '0.00';

    return [
        'Agent Name' => $agent->name,
        'Total Leads Assigned' => $totalLeadsAssigned,
        'Total Leads Converted' => $totalLeadsConverted,
        'Conversion Rate (%)' => $conversionRate . '%',
    ];
});

}

    public function headings(): array
    {
        return ['Agent Name', 'Total Leads Assigned', 'Total Leads Converted', 'Conversion Rate (%)'];
    }

   public function map($item): array
{
    // Ensure Conversion Rate is numeric before formatting
    $conversionRate = is_numeric($item['Conversion Rate (%)'] ?? null) 
        ? number_format((float) $item['Conversion Rate (%)'], 2) 
        : '0.00';

    return [
        $item['Agent Name'] ?? 'N/A', // Ensure default value if missing
        $item['Total Leads Assigned'] ?? 0,
        $item['Total Leads Converted'] ?? 0,
        $conversionRate . '%' // Append '%' after formatting
    ];
}


    public function styles(Worksheet $sheet)
    {
        return [
            // Example: apply styles to the first row (headings)
            1    => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
