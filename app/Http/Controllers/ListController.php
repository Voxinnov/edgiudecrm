<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeadSource;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Traits\TimezoneTrait;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class ListController extends Controller
{

    public function index(): view
    {
        $lists_info = LeadSource::paginate(10);
        return view('layouts.list.list', ['lists_info' => $lists_info,'mainmenu'=>'list','submenu'=>'list']);
    }

    public function create()
    {
        return view('layouts.list.addlist', ['lists_info' => '','mainmenu'=>'list','submenu'=>'addlist']);
    }

    public function store(Request $request)
    {
         $request->merge([
            'listname' => ucfirst($request->input('listname'))
        ]);
        $data = $request->validate([
            'listname' => [
                'required',
                'string',
                'max:255',
                Rule::unique('lists', 'list_name')->whereNull('deleted_at'),
            ],
        ]);
        try {
            $lists = new LeadSource([
                'list_name' => $data['listname'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $lists->save();
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/lists' 
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to save data',
                'error' => $th->getMessage() 
            ], 500);
        }
    }

    public function edit(string $id)
    {
        $lists_info = [];
        if($id){
            $lists_info = LeadSource::find($id);
        }
        return view('layouts.list.addlist', ['lists_info' => $lists_info,'mainmenu'=>'list','submenu'=>'addlist']);

    }

    public function update(Request $request, string $id)
    {
        $request->merge([
            'listname' => ucfirst($request->input('listname'))
        ]);
        $validatedData = $request->validate([
            'listname' => [
                'required',
                'string',
                'max:255',
                Rule::unique('lists', 'list_name')->ignore($id)->whereNull('deleted_at') // Ignore soft-deleted records and current record
            ],
        ]);
    
        try {
            // Find the LeadSource record or fail
            $list = LeadSource::findOrFail($id);
    
            // Update the record with validated data
            $list->list_name = $validatedData['listname'];
            $list->save();
    
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/lists'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to save data: ' . $th->getMessage(), // Provide specific error message
            ], 500);
        }
    }

    public function listsearch(Request $request)
    {
        $query = $request->input('list_search');

        if ($query) {
            $results = LeadSource::where('list_name', 'like', '%' . $query . '%')
                            ->paginate(10); 
        } else {
            $results = LeadSource::paginate(10);
        }
        return view('layouts.list.list', ['lists_info' => $results,'mainmenu'=>'list','submenu'=>'list']);

    }
    public function destroy($id)
    {
        $res = LeadSource::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'Lead source deleted successfully.');

    }
}
