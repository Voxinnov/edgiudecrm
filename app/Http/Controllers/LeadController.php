<?php

namespace App\Http\Controllers;
use Carbon\Carbon;

use Illuminate\Http\Request;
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
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    
public function index(Request $request){
    // if(Auth::check()) {
        $perPage = 10;

        $page = $request->get('page', 1);

        $leads = Lead::with('user', 'course', 'followUps.activity', 'followUps.response', 'followUps.leadstage','followUps.user')
            //  ->where('status','Active')
             ->orderBy('id', 'desc')  
             ->paginate($perPage, ['*'], 'page', $page);
        $leads->appends($request->query());

        $agents = User::where('type','agent')->get();
        $lists = LeadSource::all();
        $activities = Activity::all();
        $leadstages = Leadstage::all();
        // dd($leads);
        return view('layouts.lead.listleads', [
            'leads' => $leads,
            'lists' => $lists,
            'agents' =>$agents,
            'activities'=>$activities,
            'leadstages' => $leadstages,
            'mainmenu' => 'leads',
            'submenu' => 'listlead'
        ]);
    // }else{
    //     return redirect('/');
    // }
}
public function filterleads(Request $request){
    $listId = $request->query('listId');
    $agentId = $request->query('agentId');
    $stageId = $request->query('stageId');
    $activityId = $request->query('activityId');
    $search_date = $request->query('shdate');
    $leadstatus = $request->query('leadstatus');
    $createddateRange = $request->query('createddateRange');
    $startDate = null;
    $endDate = null;
    $schedule_start = null;
    $schedule_end = null;
    $search_query = $request->query('search_query');
    $perPage = 10;

    // Start building the query
    $query = Lead::with(['user', 'course','followUps.activity', 'followUps.response', 'followUps.leadstage','followUps.user'])->where('status', 'Active');

    // Apply filters based on query parameters
    if ($listId && $listId !== 'all') {
        $query->where('listId', $listId);
    }
    if ($agentId && $agentId !== 'all') {
        $query->where('agentId', $agentId);
    }
    if ($stageId && $stageId !== 'all') {
        $query->where('leadstage_id', $stageId);
    }
    if ($activityId && $activityId !== 'all') {
        $query->where('activity_id', $activityId);
    }
    if ($leadstatus && $leadstatus !== 'all') {
        $query->where('status', $leadstatus);
    }
    if ($search_query) {
        $query ->where('lead_name', 'like', '%' . $search_query . '%')
            ->orwhere('email', 'like', '%' . $search_query . '%')
            ->orwhere('phone', 'like', '%' . $search_query . '%');
    }
   if (!empty($search_date) && str_contains($search_date, ' - ')) {
    $schedule_dates = explode(' - ', $search_date);

    if (count($schedule_dates) === 2) {
        try {
            $schedule_start = Carbon::createFromFormat('m/d/Y', trim($schedule_dates[0]))->startOfDay();
            $schedule_end = Carbon::createFromFormat('m/d/Y', trim($schedule_dates[1]))->endOfDay();

            $query->whereBetween('scheduled_date', [$schedule_start, $schedule_end]);
        } catch (\Exception $e) {
            \Log::error('Invalid date format: ' . $search_date);
        }
    }
}

    if ($createddateRange) {
        list($startDate, $endDate) = explode(' - ', $createddateRange);
        if ($startDate && $endDate) {
            // Adjusting the format to match MM/DD/YYYY
            $startDate = Carbon::createFromFormat('m/d/Y', trim($startDate))->startOfDay();
            $endDate = Carbon::createFromFormat('m/d/Y', trim($endDate))->endOfDay();
    
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }
    }
    
    // Get the filtered leads
    $leads = $query->orderBy('id', 'desc')->paginate($perPage)->appends($request->except('page'));
    
    $agents = User::where('type','agent')->get();
    $lists = LeadSource::all();
    $activities = Activity::all();
    $leadstages = Leadstage::all();

    return view('layouts.lead.listleads', [
        'leads' => $leads,
        'lists' => $lists,
        'agents' =>$agents,
        'activities'=>$activities,
        'leadstages' => $leadstages,
        'selected_list' => $listId,
        'selected_agent' => $agentId,
        'selected_activity' => $activityId,
        'selected_stage' => $stageId,
        'selected_status' => $leadstatus,
        'search_date' => $search_date,
        'createddateRange' => $createddateRange,
        'mainmenu' => 'leads',
        'submenu' => 'listlead'
    ]);
}
    public function create($id=null)
    {
        $agents = User::where('type','agent')->get();
        $courses = Course::all();
        $colleges = College::all();
        $universities = University::all();
        $activities = Activity::all();
        $leadstages = Leadstage::all();
        $lists = LeadSource::all();
        return view('layouts.lead.addlead', ['colleges'=>$colleges,'universities'=>$universities,'activities'=>$activities,'leadstages'=>$leadstages,'agents'=>$agents,'courses' => $courses,'lists' => $lists,'mainmenu'=>'leads','submenu'=>'addlead']);

    }
    public function store(Request $request)
    {
        if ($request->hasFile('leadfile') && $request->has('agentId')) {
            $lastLead = Lead::orderBy('id', 'desc')->first();
            if ($lastLead) {
                $lastReferenceNumber = (int) str_replace('Lead-', '', $lastLead->reference_number);
                $newReferenceNumber = ($lastReferenceNumber + 1);
            } else {
                $newReferenceNumber = 1;
            }
            $listId = $request->input('listId');
            $agentId = $request->input('agentId');
            $activity = $request->input('activity');
            $lead_stage = $request->input('lead_stage');
            $sh_date = $request->input('sdate1');
            $scheduledate = $request->filled('sdate') ? Carbon::createFromFormat('m/d/Y', $request['sdate'])->format('Y-m-d') : null;

            // Get file from request
            $file = $request->file('leadfile');

            // save file in public/leads folder
            $filePath = $file->store('leads', 'public');

            // Read the CSV file line by line
            $csvLines = file($file->path());
            
            // comment this line if your CSV file contains no headers
            unset($csvLines[0]);
            $uniqueData = [];
            $mailids=[];
            $ph_nos= [];
            foreach ($csvLines as $line) {
                $data = str_getcsv($line);
                
                // Check for duplicate data
                $existingLead = Lead::where('email', $data[1])
                ->orWhere('phone', $data[2])
                ->first();
                if (!$existingLead) {
                    $course_suggested = Course::where('course_name', $data[12])->first();
                    $college = College::where('college_name', $data[13])->first();
                    $university = University::where('university_name', $data[14])->first();
                    // Add data to the uniqueData array
                    if($course_suggested && $college && $university && !in_array($data[1], $mailids) && !in_array($data[2], $ph_nos) ){
                        $uniqueData[] = [
                            'reference_number' => 'Lead-'.str_pad((int)$newReferenceNumber, 7, '0', STR_PAD_LEFT),
                            'lead_name' => $data[0],
                            'email' => $data[1],
                            'phone' => $data[2],
                            'alternate_phone' => $data[3],
                            'address1' => $data[4],
                            'address2' => $data[5],
                            'district' => $data[6],
                            'state' => $data[7],
                            'country' => $data[8],
                            'pincode' => $data[9],
                            'source' => $data[10],
                            'course_looking_for' => $data[11],
                            'course_suggested' => $course_suggested->id,
                            'agentId' => $agentId,
                            'college_id' => $college->id,
                            'university_id' => $university->id,
                            'listId' => $listId,
                            'activity_id' =>$activity,
                            'leadstage_id' => $lead_stage,
                            'scheduled_date' =>$scheduledate,
                            'status' => 'Active',
                            'created_at' => now(),
                            'created_by' => Auth::id(),
                            'updated_at' => now(),
                            'updated_by' => Auth::id(),
                            
                        ];
                    }
                    $mailids[]=$data[1];
                    $ph_nos[]=$data[2];
                    $newReferenceNumber++;
                }
                
            }
            
            // Insert unique data into the database
            Lead::insert($uniqueData);
            return response()->json(['status'=>true,'message' => 'CSV data imported successfully','redirecturl'=>'listleads'], 200);
        } else {
            $lastLead = Lead::orderBy('id', 'desc')->first();
            if ($lastLead) {
                // Extract the numeric part and increment it
                $lastReferenceNumber = (int) str_replace('Lead-', '', $lastLead->reference_number);
                $newReferenceNumber = 'Lead-' . str_pad((int)$lastReferenceNumber+1, 7, '0', STR_PAD_LEFT);
            } else {
                // If no leads exist, start with Lead-0000001
                $newReferenceNumber = 'Lead-0000001';
            }
            $data = $request->validate([
                'lead_name' => 'required|string|max:255',
                'email' => [
                    'nullable',
                    'email',
                    Rule::unique('leads', 'email')->whereNull('deleted_at'),
                ],
                'phone' => [
                      'required',
                       'string', // Allow different formats
                           'min:10', // Optional: Minimum length (adjust as needed)
                        'max:20', // Optional: Maximum length (adjust as needed)
                     Rule::unique('leads', 'phone')->whereNull('deleted_at'),
                    ],
                
            ]);
            
            $course = new Lead([
                'lead_name' => $data['lead_name'],
                'reference_number' => $newReferenceNumber,
                'email' => $data['email'],
                'phone' => $data['phone'],
                'alternate_phone' => $request['alternate_phone'],
                'district' => $request['district'],
                'address1' => $request['address1'],
                'address2' => $request['address2'],
                'state' => $request['state'],
                'country' => $request['country'],
                'pincode' => $request['pincode'],
                'source' => $request['source'],
                'scheduled_date' => $request->filled('sdate') ? Carbon::createFromFormat('m/d/Y', $request['sdate'])->format('Y-m-d') : null,
                'course_looking_for' => $request['course_looking_for'],
                'course_suggested' => $request['course_suggested'],
                'listId' => $request['listId'],
                'agentId' => $request['agentId'],
                'college_id' => $request['college_id'],
                'university_id' => $request['university_id'],
                'activity_id' =>$request['activity'],
                'leadstage_id' => $request['lead_stage'] ?? 1,
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => Auth::id(),
                'created_by' => Auth::id(),
            ]);
            
            $course->save();
            return response()->json(['status' => true,'message' =>'Data saved Successfully','redirecturl'=>'/listleads'], 200);
        }
    }
    public function edit(string $id)
    {
        $agents = User::where('type','agent')->get();
        $courses = Course::all();
        $colleges = College::all();
        $universities = University::all();
        $lists = LeadSource::all();
        $activities = Activity::all();
        $leadstages = Leadstage::all();
        $lead_info = [];
        if($id){
            $lead_info = Lead::find($id);
        }
        return view('layouts.lead.editlead', ['colleges'=>$colleges,'universities'=>$universities,'activities'=>$activities,'leadstages'=>$leadstages,'lists'=>$lists,'courses'=>$courses,'agents' => $agents,'lead_info' => $lead_info,'mainmenu'=>'leads','submenu'=>'addlead']);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'lead_name' => 'required|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('leads', 'email')->ignore($id)->whereNull('deleted_at'),
            ],
            'phone' => [
                'required',
                  'min:8', // Optional: Minimum length (adjust as needed)
                  'max:20', // Optional: Maximum length (adjust as needed)
                Rule::unique('leads', 'phone')->ignore($id)->whereNull('deleted_at'),
            ],
            'alternate_phone' => 'nullable|string|max:20',
            'address1' => 'nullable|string|max:255',
            'address2' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'pincode' => 'nullable|numeric',
            'source' => 'nullable|string|max:255',
            'course_looking_for' => 'nullable|string|max:255',
            'course_suggested' => 'nullable|string|max:255',
            'agentId' => 'nullable|exists:users,id',
            'listId' => 'nullable|exists:lists,id',
            'activity' => 'nullable|exists:activities,id',
            'college_id' => 'nullable|exists:colleges,id',
            'university_id' => 'nullable|exists:universities,id',
            'lead_stage' => 'nullable|exists:leadstages,id',
            'sdate' => 'nullable|date_format:m/d/Y', // Optional date format validation
        ]);

        try {
            // Find the Lead record or fail
            $lead = Lead::findOrFail($id);

            // Update lead details
            $lead->lead_name = $validatedData['lead_name'];
            $lead->email = $validatedData['email'];
            $lead->phone = $validatedData['phone'];
            $lead->alternate_phone = $validatedData['alternate_phone'];
            $lead->address1 = $validatedData['address1'];
            $lead->address2 = $validatedData['address2'];
            $lead->country = $validatedData['country'];
            $lead->state = $validatedData['state'];
            $lead->district = $validatedData['district'];
            $lead->pincode = $validatedData['pincode'];
            $lead->source = $validatedData['source'];
            $lead->course_looking_for = $validatedData['course_looking_for'];
            $lead->course_suggested = $validatedData['course_suggested'];
            $lead->agentId = $validatedData['agentId'];
            $lead->listId = $validatedData['listId'];
            $lead->activity_id = $validatedData['activity'];
            $lead->college_id = $validatedData['college_id'];
            $lead->university_id = $validatedData['university_id'];
            $lead->leadstage_id = $validatedData['lead_stage'];
            $lead->scheduled_date = isset($validatedData['sdate']) ? Carbon::createFromFormat('m/d/Y', $validatedData['sdate'])->format('Y-m-d') : null;
            $lead->updated_by = Auth::id();

            // Save changes
            $lead->save();

            return response()->json([
                'status' => true,
                'message' => 'Data updated successfully',
                'redirecturl' => '/listleads',
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update data: ' . $th->getMessage(), // Provide specific error message
            ], 500);
        }
    }

    public function destroy($id)
    {
        $res = Lead::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'Lead deleted successfully.');

    }
    public function changeagent(Request $request){
        $leadId = $request['leadId'];
        $changeagentId = $request['changeagentId'];
        $lead = Lead::findOrFail($leadId);
        $lead->agentId = $request->changeagentId;
        $lead->save();
        return response()->json([
            'status' => true,
            'message' => 'Data Updated successfully',
            'redirecturl' => 'listleads',
        ]);
    }
    public function changelead(Request $request){
        $leadId = $request['leadId'];
        $changeleadId = $request['changeleadId'];
        $lead = Lead::findOrFail($leadId);
        $lead->leadstage_id = $request->changeleadId;
        $lead->save();
        return response()->json([
            'status' => true,
            'message' => 'Data Updated successfully',
            'redirecturl' => 'listleads',
        ]);
    }
    public function changeactivity(Request $request){
        $leadId = $request['leadId'];
        $changeactivityId = $request['changeactivityId'];
        $lead = Lead::findOrFail($leadId);
        $lead->activity_id = $request->changeactivityId;
        $lead->save();
        return response()->json([
            'status' => true,
            'message' => 'Data Updated successfully',
            'redirecturl' => 'listleads',
        ]);
    }
    public function changestatus(Request $request){
        $leadId = $request['leadId'];
        $lead = Lead::findOrFail($leadId);
        $lead->status = $request->status;
        $lead->save();
        return response()->json([
            'status' => true,
            'message' => 'Data Updated successfully',
            'redirecturl' => 'listleads',
        ]);
    }
    public function changemassagent(Request $request){
        $leadids = $request['leadids'];
        $lidagent = $request['lidagent'];
        // Bulk update leads with the specified IDs
        Lead::whereIn('id', $leadids)->update(['agentId' => $lidagent]);
        return response()->json([
            'status' => true,
            'message' => 'Data Updated successfully',
            'redirecturl' => 'listleads',
        ]);
    }
    public function changemassactivity(Request $request){
        $leadids = $request['leadids'];
        $activities = $request['activities'];
        // Bulk update leads with the specified IDs
        Lead::whereIn('id', $leadids)->update(['activity_id' => $activities]);
        return response()->json([
            'status' => true,
            'message' => 'Data Updated successfully',
            'redirecturl' => 'listleads',
        ]);
    }
    public function changemasslead(Request $request){
        $leadids = $request['leadids'];
        $lidstage = $request['lidstage'];
        // Bulk update leads with the specified IDs
        Lead::whereIn('id', $leadids)->update(['leadstage_id' => $lidstage]);
        return response()->json([
            'status' => true,
            'message' => 'Data Updated successfully',
            'redirecturl' => 'listleads',
        ]);
    }
    public function changemassstatus(Request $request){
        $leadids = $request['leadids'];
        $status = $request['status'];
        // Bulk update leads with the specified IDs
        Lead::whereIn('id', $leadids)->update(['status' => $status]);
        return response()->json([
            'status' => true,
            'message' => 'Data Updated successfully',
            'redirecturl' => 'listleads',
        ]);
    }
    public function massdelete(Request $request)
    {
        $leadids = $request->input('leadids');
    
        Lead::whereIn('id', $leadids)->delete();
    
        return response()->json([
            'status' => true,
            'message' => 'Data Deleted Successfully',
            'redirecturl' => 'listleads',
        ]);
    }
    
    public function changetocustomer(Request $request, string $id){
        $lead = Lead::findOrFail($id);
        $lead->status = 'Customer';
        $lead->save();

        //save customer details 

        $customer = new Customer();
        $customer->lead_id = $lead->id;
        $customer->customer_name = $lead->lead_name;
        $customer->customer_email = $lead->email;
        $customer->customer_phone = $lead->phone;
        $customer->p_address1 = $lead->address1;
        $customer->p_address2 = $lead->address2;
        $customer->p_state = $lead->state;
        $customer->p_city = $lead->city;
        $customer->p_country = $lead->country;
        $customer->p_pincode = $lead->pincode;
        $customer->course_admitted = $lead->course_suggested;
        $customer->university_admitted = $lead->university_id;
        $customer->college_admitted = $lead->college_id; 
        $customer->created_by = Auth::id();
        $customer->updated_by = Auth::id();
        $customer->save();
        return response()->json([
            'status' => true,
            'message' => 'Data Updated successfully',
            'redirecturl' => 'listleads',
        ]);
    }
    public function getLeadsComparisonData()
    {
        $endYear = date('Y');      
        $startYear = $endYear - 1;
        $data = [];

        // Loop through each month and fetch leads count for each year
        for ($year = $startYear; $year <= $endYear; $year++) {
            
            for ($month = 1; $month <= 12; $month++) {
                $startDate = Carbon::create($year, $month, 1)->startOfMonth();
                $endDate = Carbon::create($year, $month, 1)->endOfMonth();

                $leadsCount = Lead::whereBetween('created_at', [$startDate, $endDate])
                    ->count();

                $data[$year][$month] = $leadsCount;
            }
        }

        $labels = [];
        $datasets = [];
        $cnt=0;
        for ($year = $startYear; $year <= $endYear; $year++) {
            
            $backgroundColor = "rgba(" . rand(0, 255) . "," . rand(0, 255) . "," . rand(0, 255) . ", 0.4)";
            $borderColor = "rgba(" . rand(0, 255) . "," . rand(0, 255) . "," . rand(0, 255) . ", 1)";
    
            $yearData = [
                'label' => 'Year ' . $year,
                'data' => [],
                'backgroundColor' => $backgroundColor, // Example color
                'borderColor' => $borderColor, // Example color
                'borderWidth' => 1,
            ];

            for ($month = 1; $month <= 12; $month++) {
                if($cnt==0)
                $labels[] = Carbon::create($year, $month, 1)->format('M');
                $yearData['data'][] = $data[$year][$month];
            }

            $datasets[] = $yearData;
            $cnt++;
        }

        return response()->json([
            'labels' => $labels,
            'datasets' => $datasets,
        ]);
    }
    public function leadlist(){
        $agents = User::where('type','agent')->get();
        $lists = LeadSource::all();
        $activities = Activity::all();
        $leadstages = Leadstage::all();
        return view('layouts.lead.leadexport', [
            'lists' => $lists,
            'agents' =>$agents,
            'activities'=>$activities,
            'leadstages' => $leadstages,
            'mainmenu' => 'Reports',
            'submenu' => 'export'
        ]);
    }
}
