<?php 

namespace App\Exports;

use App\Models\Lead;
use App\Models\Course;
use App\Models\User;
use App\Models\LeadSource;
use App\Models\Activity;
use App\Models\Leadstage;
use App\Models\College;
use App\Models\University;
use App\Models\Customer;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class LeadExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    public function __construct($listId = NULL, $agentId = NULL, $stageId = NULL, $activityId = NULL, $search_date = NULL, $leadstatus = NULL, $createddateRange = NULL, $search_query = NULL)
    {
        $this->listId = $listId;
        $this->agentId = $agentId;
        $this->stageId = $stageId;
        $this->activityId = $activityId;
        $this->search_date = $search_date;
        $this->leadstatus = $leadstatus;
        $this->createddateRange = $createddateRange;
        $this->search_query = $search_query;
    }

    public function query()
    {
        $startDate = null;
        $endDate = null;
        $schedule_start = null;
        $schedule_end = null;
        $query = Lead::with(['user', 'course', 'followUps.activity', 'followUps.response', 'followUps.leadstage', 'followUps.user'])->where('status', 'Active');

        // Apply filters based on query parameters
        if ($this->listId && $this->listId !== 'all') {
            $query->where('listId', $this->listId);
        }
        if ($this->agentId && $this->agentId !== 'all') {
            $query->where('agentId', $this->agentId);
        }
        if ($this->stageId && $this->stageId !== 'all') {
            $query->where('leadstage_id', $this->stageId);
        }
        if ($this->activityId && $this->activityId !== 'all') {
            $query->where('activity_id', $this->activityId);
        }
        if ($this->leadstatus && $this->leadstatus !== 'all') {
            $query->where('status', $this->leadstatus);
        }
        if ($this->search_query) {
            $query->where('lead_name', 'like', '%' . $this->search_query . '%')
                ->orWhere('email', 'like', '%' . $this->search_query . '%')
                ->orWhere('phone', 'like', '%' . $this->search_query . '%');
        }
        if ($this->search_date) {
            list($schedule_start, $schedule_end) = explode(' - ', $this->search_date);
            if ($schedule_start && $schedule_end) {
                $schedule_start = Carbon::createFromFormat('m/d/Y', trim($schedule_start))->startOfDay();
                $schedule_end = Carbon::createFromFormat('m/d/Y', trim($schedule_end))->endOfDay();

                $query->whereBetween('scheduled_date', [$schedule_start, $schedule_end]);
            }
        }
        if ($this->createddateRange) {
            list($startDate, $endDate) = explode(' - ', $this->createddateRange);
            if ($startDate && $endDate) {
                // Adjusting the format to match MM/DD/YYYY
                $startDate = Carbon::createFromFormat('m/d/Y', trim($startDate))->startOfDay();
                $endDate = Carbon::createFromFormat('m/d/Y', trim($endDate))->endOfDay();

                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        }
        $query->orderBy('id', 'desc');

        return $query;
    }

    public function headings(): array
    {
        return ['Lead Name', 'Email', 'Phone Number', 'Suggested Course', 'Assigned Agent', 'Lead Stage', 'Activity', 'Status', 'Created Date'];
    }

    public function map($lead): array
    {
        return [
            $lead->lead_name,
            $lead->email,
            $lead->phone,
            $lead->course->course_name ?? 'N/A',
            $lead->user->name ?? 'N/A',
            $lead->leadstage->lead_stage ?? 'N/A',
            $lead->activity->activity_name ?? 'N/A',
            $lead->status,
            $lead->created_at->format('m/d/Y') // Format created_at as m/d/Y
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style for header row
            1    => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => 'center'],
            ],
            'A2:I1000' => [ // Adjust the range as needed
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
