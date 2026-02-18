<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Traits\TimezoneTrait;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AgentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): view
    {
        $lists_info = User::where('type', 'agent')
                    ->paginate(5);
        return view('layouts.agent.listagent', ['lists_info' => $lists_info,'mainmenu'=>'agent','submenu'=>'listagent']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.agent.addagent', ['lists_info' => '','mainmenu'=>'agent','submenu'=>'addagent']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'agentname' => 'required|string|max:255',
            'agentemail' => [
                'required',
                'email',
                Rule::unique('users', 'email')->whereNull('deleted_at'), 
            ],
            'phonenumber' => [
                'required',
                Rule::unique('users', 'phonenumber')->whereNull('deleted_at'),
            ],
            'agentpassword' => 'required|min:8',
        ]);
        try{    
            $lists = new User([
                'name' => $data['agentname'],
                'password' => $data['agentpassword'],
                'phonenumber' => $data['phonenumber'],
                'email' => $data['agentemail'], 
                'type' => 'agent',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $lists->save();
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/listagent'
            ]);
        }catch (\Throwable $th) {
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
            $lists_info = User::find($id);
        }
        return view('layouts.agent.addagent', ['lists_info' => $lists_info,'mainmenu'=>'list','submenu'=>'addlist']);

    }

    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'agentname' => 'required|string|max:255',
            'agentemail' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id),
            ],
            'phonenumber' => [
                'required',
                'string',
                'max:15',
                Rule::unique('users', 'phonenumber')->ignore($id),
            ],
            'agentpassword' => 'required|min:8', 
        ]);
    
        try {
            $user = User::findOrFail($id);
            $user->name = $validatedData['agentname'];
            $user->email = $validatedData['agentemail'];
            $user->phonenumber = $validatedData['phonenumber'];
            
            if ($request->filled('agentpassword')) {
                $newPassword = $validatedData['agentpassword'];
    
                if (!Str::startsWith($newPassword, '$2y$')) {
                    $user->password = $newPassword; 
                }
            }
            $user->save();
    
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/listagent'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to save data: ' . $th->getMessage(), 
            ], 500);
        }
    }
    
    public function search_agent(Request $request)
    {
        $search = $request->input('list_search');

        if ($search) {
            $results = User::where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%')
                      ->orWhere('phonenumber', 'like', '%' . $search . '%');
            })
            ->paginate(10);

        } else {
            $results = Users::paginate(10);
        }
        return view('layouts.agent.listagent', ['lists_info' => $results,'mainmenu'=>'list','submenu'=>'list']);

    }
    public function destroy($id)
    {
        $res = User::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'Agent deleted successfully.');

    }
}
