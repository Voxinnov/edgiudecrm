<?php

namespace App\Http\Controllers;

use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResponseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $responses = Response::paginate(10);
        $parent_res = Response::where('parent',NULL)->get();
        return view('layouts.response.listresponses', ['parent_res'=>$parent_res,'responses' => $responses,'mainmenu'=>'settings','submenu'=>'responses']);
    
    }

    public function store(Request $request)
    {
        $data = new Response([
            'response' => $request['response'],
            'parent' => $request['parent_response'],
            'created_at' => now(),
            'updated_at' => now(),
            
        ]);
        
        $data->save();
        return response()->json([
            'status' => true,
            'data' => 'Data saved successfully',
            'redirecturl' => '/responses'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Response $response)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Response $response)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        try{
            $res = Response::findOrFail($id);
            $res->response = $request->response;
            $res->parent = $request->parent_response;

            $res->updated_at = now();
            $res->save();
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/responses'
            ]);
        }catch(\Throwable $th){
            return response()->json([
                'status' => false,
                'data' => 'Failed to save data',
            ], 500);
        }
    }

    // public function deleteresponse($id)
    // {
    //     Response::where('id', $id)->update([
    //         'is_deleted' => 'Y',
    //     ]);
    //     return redirect()->back()->with('success', 'Activity deleted successfully.');
   
    // }
    public function destroy($id)
    {
        $res = Response::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'Response deleted successfully.');

    }
}
