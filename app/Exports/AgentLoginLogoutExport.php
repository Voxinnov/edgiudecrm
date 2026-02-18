<?php 

namespace App\Exports;

use App\Models\AgentLog;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class AgentLoginLogoutExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct($startDate, $endDate, $agentId)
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
        $this->agentId = $agentId;

    }

    public function query()
    {
        $query = AgentLog::select('agent_id', 'login_at', 'logout_at')
            ->with('agent:id,name')
            ->whereHas('agent', function($query) {
                $query->where('type', 'agent');
            });

        // Check for agentId from the users table
        if (!empty($this->agentId)) {
            $query->where('agent_id', $this->agentId);
        }

        // Check for startDate and endDate
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }

        return $query; // Return the final query
    }

    public function map($log): array
    {
        return [
            'Agent Name' => $log->agent->name,
            'Login Time' => $log->login_at ? $log->login_at->format('Y-m-d H:i:s') : 'N/A',
            'Logout Time' => $log->logout_at ? $log->logout_at->format('Y-m-d H:i:s') : 'N/A',
        ];
    }

    public function headings(): array
    {
        return ['Agent Name', 'Login Time', 'Logout Time'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => 'center'],
            ],
            'A2:C1000' => [ // Adjust the range as needed
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
