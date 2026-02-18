<?php

namespace App\Http\Controllers;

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
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $activities = Activity::all();
        $lead_count = Lead::where('status','Active')->where('agentId',Auth::id())->count();
        $lead_created = Lead::where('status','Active')->where('created_by',Auth::id())->count();
        $customers = Customer::where('created_by',Auth::id())->count();
        $today_leads = Lead::where('status', 'Active')
        ->where('agentId', Auth::id())
        ->whereDate('scheduled_date', Carbon::today())
        ->count();
        $today = date('Y-m-d');
        $due_leads_count = Lead::where('status', 'Active')
            ->whereDate('scheduled_date', '<', $today)
            ->count();
        return view('userdashboard', compact('activities','lead_count','lead_created','customers','today_leads','due_leads_count'));
    }
    public function myleads(Request $request)
    {
        $perPage = 15;
        $followUpsPerPage = 10;
        $page = $request->get('page', 1);

        $leads = Lead::with([
            'user',
            'course',
            'followUps' => function ($query) use ($followUpsPerPage) {
                $query->orderBy('created_at', 'desc')->limit($followUpsPerPage);
            },
            'followUps.activity',
            'followUps.response',
            'followUps.leadstage',
            'followUps.user'
            ])
            ->where([
                ['status', '=', 'Active'],
                ['agentId', '=', auth()->id()],
            ])
             ->orderBy('id', 'desc')  
             ->paginate($perPage, ['*'], 'page', $page);
        $leads->appends($request->query());
        $lists = LeadSource::all();
        $activities = Activity::all();
        $leadstages = Leadstage::all();
        return view('layouts.user.myleads', [
            'leads' => $leads,
            'lists' => $lists,
            'activities'=>$activities,
            'leadstages' => $leadstages,
            'mainmenu' => 'leads',
            'submenu' => 'listlead'
        ]);
    }
    public function filterleads(Request $request){
        $listId = $request->query('listId');
        $stageId = $request->query('stageId');
        $activityId = $request->query('activityId');
        $search_date = $request->query('shdate');
        $search_query = $request->query('search_query');
        $perPage = 10;
    
        // Start building the query
        $query = Lead::with(['user', 'course','followUps.activity', 'followUps.response', 'followUps.leadstage','followUps.user'])->where([
            ['status', '=', 'Active'],
            ['agentId', '=', auth()->id()],
        ]);
    
        // Apply filters based on query parameters
        if ($listId && $listId !== 'all') {
            $query->where('listId', $listId);
        }
        
        if ($stageId && $stageId !== 'all') {
            $query->where('leadstage_id', $stageId);
        }
        if ($activityId && $activityId !== 'all') {
            $query->where('activity_id', $activityId);
        }
        if ($search_query) {
            $query ->where('lead_name', 'like', '%' . $search_query . '%')
                ->orwhere('email', 'like', '%' . $search_query . '%')
                ->orwhere('phone', 'like', '%' . $search_query . '%');
        }
        if ($search_date) {
            $query->where('scheduled_date', Carbon::createFromFormat('m/d/Y', $search_date)->format('Y-m-d'));
        }
        // Get the filtered leads
        $leads = $query->orderBy('id', 'desc')->paginate($perPage)->appends($request->except('page'));
        
        $lists = LeadSource::all();
        $activities = Activity::all();
        $leadstages = Leadstage::all();
    
        return view('layouts.user.myleads', [
            'leads' => $leads,
            'lists' => $lists,
            'activities'=>$activities,
            'leadstages' => $leadstages,
            'selected_list' => $listId,
            'selected_activity' => $activityId,
            'selected_stage' => $stageId,
            'search_date' => $search_date,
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
        return view('layouts.user.addlead', ['colleges'=>$colleges,'universities'=>$universities,'activities'=>$activities,'leadstages'=>$leadstages,'agents'=>$agents,'courses' => $courses,'lists' => $lists,'mainmenu'=>'leads','submenu'=>'addlead']);

    }
    public function store(Request $request)
    {
        // if ($request->hasFile('leadfile') && $request->has('agentId')) {
        //     $listId = $request->input('listId');
        //     $agentId = $request->input('agentId');
        //     $activity = $request->input('activity');
        //     $lead_stage = $request->input('lead_stage');
        //     $sh_date = $request->input('sdate1');
        //     $scheduledate = Carbon::createFromFormat('m/d/Y', $sh_date)->format('Y-m-d');
        //     $file = $request->file('leadfile');
        //     $filePath = $file->store('leads', 'public');
        //     $csvLines = file($file->path());
        //     unset($csvLines[0]);
        //     $uniqueData = [];
        //     $mailids=[];
        //     $ph_nos= [];
        //     foreach ($csvLines as $line) {
        //         $data = str_getcsv($line);
                
        //         $existingLead = Lead::where('email', $data[1])
        //         ->orWhere('phone', $data[2])
        //         ->first();
        //         if (!$existingLead) {
        //             $course_looking_for = Course::where('course_name', $data[9])->first();
        //             $course_suggested = Course::where('course_name', $data[10])->first();
        //             $college = College::where('college_name', $data[11])->first();
        //             $university = University::where('university_name', $data[12])->first();
        //             if($course_looking_for && $course_suggested && $college && $university && !in_array($data[1], $mailids) && !in_array($data[2], $ph_nos) ){
        //                 $uniqueData[] = [
        //                     'lead_name' => $data[0],
        //                     'email' => $data[1],
        //                     'phone' => $data[2],
        //                     'alternate_phone' => $data[3],
        //                     'district' => $data[4],
        //                     'state' => $data[5],
        //                     'country' => $data[6],
        //                     'pincode' => $data[7],
        //                     'source' => $data[8],
        //                     'course_looking_for' => $course_looking_for->id,
        //                     'course_suggested' => $course_suggested->id,
        //                     'agentId' => $agentId,
        //                     'college_id' => $college->id,
        //                     'university_id' => $university->id,
        //                     'listId' => $listId,
        //                     'activity_id' =>$activity,
        //                     'leadstage_id' => $lead_stage,
        //                     'scheduled_date' =>$scheduledate,
        //                     'status' => 'Active',
        //                     'created_at' => now(),
        //                     'created_by' => Auth::id(),
        //                     'updated_at' => now(),
        //                     'updated_by' => Auth::id(),
                            
        //                 ];
        //             }
        //             $mailids[]=$data[1];
        //             $ph_nos[]=$data[2];
        //         }
                
        //     }
        //     Lead::insert($uniqueData);
        //     return response()->json(['status'=>true,'message' => 'CSV data imported successfully','redirecturl'=>'user/listleads'], 200);
        // } else {
            $lastLead = Lead::orderBy('id', 'desc')->first();
            if ($lastLead) {
                $lastReferenceNumber = (int) str_replace('Lead-', '', $lastLead->reference_number);
                $newReferenceNumber = 'Lead-' . str_pad((int)$lastReferenceNumber+1, 7, '0', STR_PAD_LEFT);
            } else {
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
                'leadstage_id' => $request['lead_stage'],
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => Auth::id(),
                'created_by' => Auth::id(),
            ]);
            
            $course->save();
            return response()->json(['status' => true,'message' =>'Data saved Successfully','redirecturl'=>'/user/listleads'], 200);
        // }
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
        return view('layouts.user.editlead', ['colleges'=>$colleges,'universities'=>$universities,'activities'=>$activities,'leadstages'=>$leadstages,'lists'=>$lists,'courses'=>$courses,'agents' => $agents,'lead_info' => $lead_info,'mainmenu'=>'leads','submenu'=>'addlead']);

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
                'string',
                'max:20',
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
            // $lead->agentId = $validatedData['agentId'];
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
                'redirecturl' => '/user/listleads',
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update data: ' . $th->getMessage(), // Provide specific error message
            ], 500);
        }
    }
    public function listleads(Request $request){
            $perPage = 10;
            $followUpsPerPage = 10;
            $page = $request->get('page', 1);
    
            $leads = Lead::with([
                'user',
                'course',
                'followUps' => function ($query) use ($followUpsPerPage) {
                    $query->orderBy('created_at', 'desc')->limit($followUpsPerPage);
                },
                'followUps.activity',
                'followUps.response',
                'followUps.leadstage',
                'followUps.user'
                ])
                 ->where('status','Active')
                 ->where('created_by',Auth::id())
                 ->orderBy('id', 'desc')  
                 ->paginate($perPage, ['*'], 'page', $page);
            $leads->appends($request->query());
    
            $agents = User::where('type','agent')->get();
            $lists = LeadSource::all();
            $activities = Activity::all();
            $leadstages = Leadstage::all();
            return view('layouts.user.listleads', [
                'leads' => $leads,
                'lists' => $lists,
                'agents' =>$agents,
                'activities'=>$activities,
                'leadstages' => $leadstages,
                'mainmenu' => 'leads',
                'submenu' => 'listleads'
            ]);
    }
    public function showLead($leadId, Request $request)
{
    $followUpsPerPage = 10;

    // Get the specific lead
    $lead = Lead::with([
        'user',
        'course',
        'followUps.activity',
        'followUps.response',
        'followUps.leadstage',
        'followUps.user'
    ])->findOrFail($leadId);

    // Paginate follow-ups
    $followUpsQuery = FollowUp::where('lead_id', $leadId)
        ->orderBy('created_at', 'desc');

    $followUps = $followUpsQuery->paginate($followUpsPerPage);

    return view('layouts.user.lead_detail', [
        'lead' => $lead,
        'followUps' => $followUps
    ]);
}

}
