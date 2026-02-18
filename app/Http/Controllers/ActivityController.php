<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Course;
use App\Models\User;
use App\Models\LeadSource;
use App\Models\Activity;
use App\Models\Leadstage;
use App\Models\College;
use App\Models\University;
use App\Models\Customer;
use App\Models\Template;
use App\Models\Response;
use App\Models\ActivityField;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activities = Activity::with('responses')->paginate(10);
        return view('layouts.activity.listactivities', ['activities' => $activities,'mainmenu'=>'settings','submenu'=>'listactivity']);
    
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'activity_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('activities', 'activity_name')->whereNull('deleted_at'),
            ],
        ]);
        $data = new Activity([
            'activity_name' => $validatedData['activity_name'],
            'created_at' => now(),
            'updated_at' => now(),
            
        ]);
        
        $data->save();
        $insertedId = $data->id;

        $responses = $request['responses'];
        if($responses){
            $insertData = [];
            foreach ($responses as $response) {
                $insertData[] = [
                    'response' => $response,
                    'activity' => $insertedId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Response::insert($insertData);
        }
        foreach ($request->label as $index => $label) {
            $values = in_array($request->field_type[$index], ['select', 'checkbox', 'radio']) ? json_encode($request->value[$index] ?? []) : null;
            ActivityField::create([
                'activity_id' => $insertedId,
                'label' => $label,
                'field_type' => $request->field_type[$index],
                'options' => $values,
            ]);
        }
        return response()->json([
            'status' => true,
            'data' => 'Data saved successfully',
            'redirecturl' => '/listactivity'
        ]);
    }

    public function show(Request $request, $id)
    {
        $today = date('Y-m-d');
        $activities = Activity::with('leads')->findOrFail($id);
        $activitYfields  = Activity::with('leads', 'fields')->findOrFail($id);
        $templates = Template::where('activity_id',$id)->get();
        $perPage = 10;
        $page = $request->get('page', 1);
        $leads = $activities->leads()
            ->whereDate('scheduled_date', $today)
            ->where('status', 'Active')
            ->where('agentId', Auth::id())
            ->paginate($perPage, ['*'], 'page', $page);
        
        $due_leads = $activities->leads()
            ->whereDate('scheduled_date','<', $today)
            ->where('status', 'Active')
            ->where('agentId', Auth::id())
            ->paginate($perPage, ['*'], 'page', $page);

            $advanced_leads = $activities->leads()
            ->whereDate('scheduled_date','>', $today)
            ->where('status', 'Active')
            ->where('agentId', Auth::id())
            ->paginate($perPage, ['*'], 'page', $page);

        $leads->appends($request->query());
        $lists = LeadSource::all();
        $leadstages = Leadstage::all();
        $responses = Response::where('activity',$id)->get();
        return view('layouts.user.activitylead', [
            'lists' => $lists,
            'activity' => $activities,
            'activities' => Activity::all(),
            'activitYfields' =>  $activitYfields,
            'leads' => $leads, 
            'templates' => $templates,
            'due_leads' => $due_leads,
            'advanced_leads'=>$advanced_leads,
            'responses' => $responses,
            'leadstages' => $leadstages,
            'mainmenu' => 'activity',
            'submenu' => 'activity_'.$id
        ]);
    }
    public function dueleads(Request $request, $id)
    {
        $today = date('Y-m-d');
        $activities = Activity::with('leads')->findOrFail($id);
        $templates = Template::where('activity_id',$id)->get();

        $activitYfields  = Activity::with('leads','fields')->findOrFail($id);

        $perPage = 10;
        $page = $request->get('page', 1);
        
        $due_leads = $activities->leads()
            ->whereDate('scheduled_date','<', $today)
            ->where('status', 'Active')
            ->where('agentId', Auth::id())
            ->paginate($perPage, ['*'], 'page', $page);

        $due_leads->appends($request->query());
        $lists = LeadSource::all();
        $leadstages = Leadstage::all();
        $responses = Response::where('activity',$id)->get();
        return view('layouts.user.duelead', [
            'lists' => $lists,
            'activity' => $activities,
            'activities' => Activity::all(),
            'activitYfields' =>  $activitYfields,
            'templates' => $templates,
            'due_leads' => $due_leads,
            'responses' => $responses,
            'leadstages' => $leadstages,
            'id' => $id,
            'mainmenu' => 'activity',
            'submenu' => 'activity_'.$id
        ])->render();
    }
    public function advancedleads(Request $request, $id)
    {
        $today = date('Y-m-d');
        $activities = Activity::with('leads')->findOrFail($id);
        $templates = Template::where('activity_id',$id)->get();

        $activitYfields  = Activity::with('leads','fields')->findOrFail($id);
        $perPage = 10;
        $page = $request->get('page', 1);

            $advanced_leads = $activities->leads()
            ->whereDate('scheduled_date','>', $today)
            ->where('status', 'Active')
            ->where('agentId', Auth::id())
            ->paginate($perPage, ['*'], 'page', $page);

        $advanced_leads->appends($request->query());
        $lists = LeadSource::all();
        $leadstages = Leadstage::all();
        $responses = Response::where('activity',$id)->get();
        return view('layouts.user.advancedlead', [
            'lists' => $lists,
            'activity' => $activities,
            'activities' => Activity::all(),
            'activitYfields' =>  $activitYfields,
            'advanced_leads'=>$advanced_leads,
            'templates' => $templates,
            'responses' => $responses,
            'leadstages' => $leadstages,
            'id' => $id,
            'mainmenu' => 'activity',
            'submenu' => 'activity_'.$id
        ])->render();
    }
   
    public function update(Request $request, String $id)
    {
        $validatedData = $request->validate([
            'activity_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('activities', 'activity_name')->ignore($id)->whereNull('deleted_at'),
            ],
        ]);
        // try{
            $res = Activity::findOrFail($id);
            $res->activity_name = $validatedData['activity_name'];
            $res->updated_at = now();
            $res->save();
            
            $responses = $request['responses'];
            $responseId = $request['responseId'];
            $act_res = Response::where('activity',$id)->pluck('id')->toArray();
            foreach ($responseId as $key => $idToUpdate) {
                if (isset($responses[$key])) {
                    Response::where('id', $idToUpdate)
                            ->update(['response' => $responses[$key]]);
                    unset($responses[$key]);
                }
            }
            $idsToDelete = array_diff($act_res, $responseId);
            Response::whereIn('id', $idsToDelete)->delete();
            $insertData = [];
            foreach ($responses as $val) {
                $insertData[] = [
                    'response' => $val, 
                    'activity' => $id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Response::insert($insertData);

            $activity = ActivityField::where('activity_id',$id);
            $activity->delete();
            if(!empty($request->label[0])){
                foreach ($request->label as $index => $label) {
               
                    $values = in_array($request->field_type[$index], ['select', 'checkbox', 'radio']) ? json_encode($request->value[$index] ?? []) : null;
                    ActivityField::create([
                        'activity_id' => $id,
                        'label' => $label,
                        'field_type' => $request->field_type[$index],
                        'options' => $values,
                    ]);
                }
            }
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/listactivity'
            ]);
            
        // }catch(\Throwable $th){
        //     return response()->json([
        //         'status' => false,
        //         'data' => 'Failed to save data',
        //     ], 500);
        // }
    }

    /**
     * Remove the specified resource from storage.
     */
    
    public function destroy($id)
    {
        $res = Activity::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'Activity deleted successfully.');

    }
    public function fetchActivityData($id)
    {
        $activity = Activity::find($id);
        
        if (!$activity) {
            return response()->json(['error' => 'Activity not found'], 404);
        }

        $responses = Response::where('activity', $id)->get();
        
        $fields = ActivityField::where('activity_id', $id)->get();

        return response()->json([
            'activity_name' => $activity->activity_name,
            'responses' => $responses,
            'fields' => $fields
        ]);
    }
}