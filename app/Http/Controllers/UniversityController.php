<?php

namespace App\Http\Controllers;

use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UniversityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = 10;

        $page = $request->get('page', 1);

        $universities = University::paginate($perPage, ['*'], 'page', $page);
        $universities->appends($request->query());
        return view('layouts.university.listuniversity', [
            'universities' => $universities,
            'mainmenu' => 'university',
            'submenu' => 'listuniversity'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.university.adduniversity',[
            'universities' => '',
            'mainmenu' => 'university',
            'submenu' => 'adduniversity'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'university_name' => ucfirst($request->input('university_name'))
        ]);
        $data = $request->validate([
            'university_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('universities', 'university_name')->whereNull('deleted_at'), 
            ],
            'short_name' => 'nullable|string|max:100',
        ]);
    
        $university = new University([
            'university_name' => $data['university_name'],
            'short_name' => $data['short_name'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        $university->save();
        return response()->json([
            'status' => true,
            'data' => 'Data saved successfully',
            'redirecturl' => '/listuniversity'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(University $university)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $university_info = [];
        if($id){
            $university_info = University::find($id);
        }
        return view('layouts.university.adduniversity', ['university_info' => $university_info,'mainmenu'=>'university','submenu'=>'adduniversity']);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->merge([
            'university_name' => ucfirst($request->input('university_name'))
        ]);
        $validatedData = $request->validate([
            'university_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('universities', 'university_name')->ignore($id)->whereNull('deleted_at'),
            ],
            'short_name' => 'nullable|string|max:100',
        ]);
    
        try {
            // Find the University record or fail
            $university = University::findOrFail($id);
    
            // Update university details
            $university->university_name = $validatedData['university_name'];
            $university->short_name = $validatedData['short_name'];
            
            // Save changes
            $university->save();
    
            return response()->json([
                'status' => true,
                'data' => 'Data updated successfully',
                'redirecturl' => '/listuniversity',
            ], 200);
    
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'data' => 'Failed to update data: ' . $th->getMessage(), // Provide specific error message
            ], 500);
        }
    }

    public function destroy($id)
    {
        $res = University::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'University deleted successfully.');

    }
    public function search_university(Request $request)
    {
        $query = $request->input('list_search');

        if ($query) {
            $results = University::where('university_name', 'like', '%' . $query . '%')
                            ->orwhere('short_name', 'like', '%' . $query . '%')
                            ->paginate(10); 
        } else {
            $results = University::paginate(10);
        }
        return view('layouts.university.listuniversity', [
            'universities' => $results,
            'mainmenu' => 'university',
            'submenu' => 'listuniversity'
        ]);
    }
}
