<?php

namespace App\Http\Controllers;

use App\Models\Source;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = 10;

        $page = $request->get('page', 1);

        $sources = Source::paginate($perPage, ['*'], 'page', $page);
        $sources->appends($request->query());
        return view('layouts.source.listsource', [
            'sources' => $sources,
            'mainmenu' => 'source',
            'submenu' => 'listsource'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.source.addsource',[
            'sources' => '',
            'mainmenu' => 'source',
            'submenu' => 'addsource'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'source_name' => ucfirst($request->input('source_name'))
        ]);
        $data = $request->validate([
            'source_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sources', 'source_name')->whereNull('deleted_at'), 
            ],
        ]);
    
        $source = new Source([
            'source_name' => $data['source_name'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        $source->save();
        return response()->json([
            'status' => true,
            'data' => 'Data saved successfully',
            'redirecturl' => '/admin/source-lists'
        ]);
    }

    public function edit(string $id)
    {
        $source_info = [];
        if($id){
            $source_info = Source::find($id);
        }
        return view('layouts.source.addsource', ['source_info' => $source_info,'mainmenu'=>'source','submenu'=>'addsource']);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->merge([
            'source_name' => ucfirst($request->input('source_name'))
        ]);
        $validatedData = $request->validate([
            'source_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('universities', 'source_name')->ignore($id)->whereNull('deleted_at'),
            ],
            'short_name' => 'nullable|string|max:100',
        ]);
    
        try {
            $source = Source::findOrFail($id);
    
            // Update source details
            $source->source_name = $validatedData['source_name'];
            
            // Save changes
            $source->save();
    
            return response()->json([
                'status' => true,
                'data' => 'Data updated successfully',
                'redirecturl' => '/admin/source-lists',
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
        $res = Source::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'Source deleted successfully.');

    }
    public function search_source(Request $request)
    {
        $query = $request->input('list_source');

        if ($query) {
            $results = Source::where('source_name', 'like', '%' . $query . '%')
                            ->paginate(10); 
        } else {
            $results = Source::paginate(10);
        }
        return view('layouts.source.listsource', [
            'universities' => $results,
            'mainmenu' => 'source',
            'submenu' => 'listsource'
        ]);
    }
}
