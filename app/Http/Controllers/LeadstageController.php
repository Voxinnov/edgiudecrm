<?php

namespace App\Http\Controllers;

use App\Models\Leadstage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadstageController extends Controller
{
    public function index()
    {
        $leadstages = Leadstage::paginate(10);
        return view('layouts.lead.liststages', ['leadstages' => $leadstages,'mainmenu'=>'settings','submenu'=>'leadstages']);
    
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lead_stage' => [
                'required',
                Rule::unique('leadstages', 'lead_stage')->whereNull('deleted_at'), // Ignore soft-deleted lead stages
            ],
        ]);
        $lead_stage = new Leadstage([
            'lead_stage' => $data['lead_stage'],
            'created_at' => now(),
            'updated_at' => now(),
            
        ]);
        
        $lead_stage->save();
        return response()->json([
            'status' => true,
            'data' => 'Data saved successfully',
            'redirecturl' => '/leadstages'
        ]);
    }

    public function update(Request $request, string $id)
    {
        // Validate incoming request data
        $validatedData =  $request->validate([
            'lead_stage' => [
                'required',
                Rule::unique('leadstages', 'lead_stage')->ignore($id)->whereNull('deleted_at'), // Ignore soft-deleted lead stages
            ],
        ]);

        try {
            // Find the Leadstage record or fail
            $leadstage = Leadstage::findOrFail($id);

            // Update lead stage details
            $leadstage->lead_stage = $validatedData['lead_stage'];
            $leadstage->updated_at = now();

            // Save changes
            $leadstage->save();

            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/leadstages',
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'data' => 'Failed to save data: ' . $th->getMessage(), // Provide specific error message
            ], 500);
        }
    }
    
    public function destroy($id)
    {
        $res = Leadstage::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'Lead stage deleted successfully.');

    }
}
