<?php

namespace App\Http\Controllers;

use App\Models\College;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CollegeController extends Controller
{
    public function index(Request $request)
    {
        $perPage = 10;

        $page = $request->get('page', 1);

        $colleges = College::paginate($perPage, ['*'], 'page', $page);
        $colleges->appends($request->query());
        return view('layouts.college.listcollege', [
            'colleges' => $colleges,
            'mainmenu' => 'college',
            'submenu' => 'listcollege'
        ]);
    }

    public function create()
    {
        return view('layouts.college.addcollege',[
            'colleges' => '',
            'mainmenu' => 'college',
            'submenu' => 'addcollege'
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'college_name' => ucfirst($request->input('college_name'))
        ]);

        $data = $request->validate([
            'college_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('colleges', 'college_name')->whereNull('deleted_at'), // Ignore soft-deleted colleges
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('colleges', 'email')->whereNull('deleted_at'), // Ignore soft-deleted colleges
            ],
            'phone' => [
                'required',
                'string',
                'digits:10',
                Rule::unique('colleges', 'phone')->whereNull('deleted_at'), // Ignore soft-deleted colleges
            ],
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
        ]);

        $college = new College([
            'college_name' => $data['college_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'street' => $data['street'],
            'city' => $data['city'],
            'state' => $data['state'],
            'country' => $data['country'],
            'postal_code' => $data['postal_code'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        $college->save();

        return response()->json([
            'status' => true,
            'data' => 'Data saved successfully',
            'redirecturl' => '/listcollege'
        ]);
    }

    public function edit(String $id)
    {
        $college_info = [];
        if($id){
            $college_info = College::find($id);
        }
        return view('layouts.college.addcollege', ['college_info' => $college_info,'mainmenu'=>'college','submenu'=>'addcollege']);

    }

    public function update(Request $request, string $id)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'college_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('colleges', 'email')->ignore($id)->whereNull('deleted_at'),
            ],
            'phone' => [
                'required',
                'string',
                'digits:10',
                Rule::unique('colleges', 'phone')->ignore($id)->whereNull('deleted_at'),
            ],
            'street' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
        ]);

        try {
            // Find the College record or fail
            $college = College::findOrFail($id);

            // Update college details
            $college->college_name = $validatedData['college_name'];
            $college->email = $validatedData['email'];
            $college->phone = $validatedData['phone'];
            $college->street = $validatedData['street'];
            $college->city = $validatedData['city'];
            $college->state = $validatedData['state'];
            $college->country = $validatedData['country'];
            $college->postal_code = $validatedData['postal_code'];

            // Save changes
            $college->save();

            return response()->json([
                'status' => true,
                'data' => 'Data updated successfully',
                'redirecturl' => '/listcollege',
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
        $res = College::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'College deleted successfully.');

    }
    public function search_college(Request $request)
    {
        $search = $request->input('list_search');

        if ($search) {
            $results = College::where(function ($query) use ($search) {
                $query->where('college_name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%')
                      ->orWhere('phone', 'like', '%' . $search . '%');
            })
            ->paginate(10);

        } else {
            $results = College::paginate(10);
        }
        return view('layouts.college.listcollege', [
            'colleges' => $results,
            'mainmenu' => 'college',
            'submenu' => 'listcollege'
        ]);
    }
}
