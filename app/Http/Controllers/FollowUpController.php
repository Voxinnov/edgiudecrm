<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FollowUpsExport;

use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Http\Request;
use App\Models\Activity;

class FollowUpController extends Controller
{
    public function index(Request $request)
{
    $perPage = 10;
    $page = $request->get('page', 1);

    $followups = FollowUp::with(['lead', 'lead.course', 'activity', 'response', 'leadstage', 'user'])
        ->where('updated_by', Auth::id())
        ->orderBy('conducted_date', 'desc') // Sort by conducted_date in descending order
        ->orderBy('nextschedule_date', 'desc') // Then sort by nextschedule_date in descending order
        ->paginate($perPage, ['*'], 'page', $page); // ✅ Removed get()

    $followups->appends($request->query()); // Keep this for preserving filters in pagination

    $activities = Activity::all();

    return view('layouts.user.followups', [
        'followups' => $followups,
        'mainmenu' => 'followups',
        'submenu' => 'followuplist',
        'activities' => $activities,
    ]);
}

    public function store(Request $request)
    {
       
        // Create the follow-up
        $formattedDate = $this->convertDateFormat($request->nextscheduledate);
        $conducted_date = $this->convertDateTimeFormat($request->conducted_date);
        
        $followUp = FollowUp::create([
            'lead_id' => $request->leadid,
            'activity_id' => $request->activity_id,
            'response_id' => $request->response,
            'leadstage_id' => $request->stage,
            'notes' => $request->notes,
            'followup' => $request->followup,
            'nextschedule_date' => $formattedDate,
            'conducted_date' => $conducted_date,
            'extra_info'=>json_encode($request->fields),
            'updated_by' => Auth::id(),
        ]);

        // Update the lead stage
        $lead = Lead::findOrFail($request->leadid);
        $lead->leadstage_id = $request->stage;
        $lead->scheduled_date = $formattedDate;
        $lead->save();

        return response()->json([
            'status' => true,
            'message' => 'Follow-up recorded and lead stage updated successfully.',
            'data' => 'Data saved successfully',
            'redirecturl' => '/activity/' . $request->activity_id,
        ]);
    }
    private function convertDateFormat($date)
    {
        if (!$date) {
            return null;
        }

        $dateObject = \DateTime::createFromFormat('m/d/Y', $date);
        return $dateObject ? $dateObject->format('Y-m-d') : null;
    }
    private function convertDateTimeFormat($datetime)
    {
        if (!$datetime) {
            return null;
        }

        $dateObject = \DateTime::createFromFormat('m/d/Y h:i A', $datetime);
        return $dateObject ? $dateObject->format('Y-m-d H:i:s') : null;
    }
    private function reverseConvertDateFormat($datetime)
    {
        if (!$datetime) {
            return null;
        }
        $dateObject = \DateTime::createFromFormat('Y-m-d', $datetime);
        return $dateObject ? $dateObject->format('m/d/Y') : null;
    }

    public function filterfollowups(Request $request){
        
        $from_date = $this->convertDateFormat($request->query('from_date'));

        $to_date = $this->convertDateFormat($request->query('to_date'));
        $search_query = $request->query('search_query');
        $perPage = 10;

        $page = $request->get('page', 1);
        $query = FollowUp::with(['lead','lead.course', 'activity', 'response', 'leadstage', 'user'])
        ->where('updated_by',Auth::id());
        if ($from_date && $to_date) {
            $query->whereBetween('conducted_date', [$from_date, $to_date]);
        }
        if ($search_query) {
            $query->WhereHas('lead', function ($query) use ($search_query) {
                          $query->where('lead_name', 'like', '%' . $search_query . '%')
                                ->orWhere('reference_number', 'like', '%' . $search_query . '%');
                     
            });
        }
        $followups = $query->paginate($perPage, ['*'], 'page', $page)->appends($request->query());

        $activities = Activity::all();
        return view('layouts.user.followups', [
            'followups' => $followups,
            'mainmenu' => 'followups',
            'from_date' => $this->reverseConvertDateFormat($from_date),
            'to_date' => $this->reverseConvertDateFormat($to_date),
            'search_query'=>$search_query,
            'submenu' => 'followuplist',
            'activities'=>$activities,
        ]);
    }
    public function exportfollowups(Request $request)
    {
        $filename = 'followups_'.date('Ymd_His').'.xlsx';
        $fromDate = $this->convertDateFormat($request->query('start_date'));
        $toDate = $this->convertDateFormat($request->query('to_date'));
        $filters = [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'searchWord' => $request->input('searchWord'),
        ];

        return Excel::download(new FollowUpsExport($filters), $filename);
    }
}
