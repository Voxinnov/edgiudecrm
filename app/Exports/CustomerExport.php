<?php

namespace App\Exports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;

use Carbon\Carbon;

class CustomerExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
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
        return Customer::with(['course', 'college', 'university'])
        ->when($this->startDate && $this->endDate, function ($query) {
            return $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        })
        ->get();
    }
    public function headings(): array
    {
        return [
            'Customer Name', 
            'Email', 
            'Phone', 
            'Course', 
            'Course Duration',
            'Course Fee',
            'Fee Paid',
            'College', 
            'University', 
            'Address', 
            'Added By', 
            'Created At', 
            
        ];
    }

    public function map($customer): array
    {
        return [
            $customer->customer_name,
            $customer->customer_email,
            $customer->customer_phone,
            $customer->course->course_name ?? 'N/A',
            $customer->course->duration ?? 'N/A' ,
            $customer->course->fees ?? 'N/A',
            $customer->fee_paid ?? 'N/A',
            $customer->college->college_name ?? 'N/A',
            $customer->university->university_name ?? 'N/A',
            $customer->p_address1 . ', ' . $customer->p_city . ', ' . $customer->p_country,
            $customer->user->name ?? 'N/A',
            $customer->created_at,
            
        ];
    }
    public function styles(Worksheet $sheet)
    {
        return [
            1    => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => 'center'],
            ],
            'A2:L1000' => [
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
