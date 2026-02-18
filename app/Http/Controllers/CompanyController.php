<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function index()
    {
        $company_info = Company::paginate(10);
        return view('layouts.company.company-list', ['company_info' => $company_info,'mainmenu'=>'company','submenu'=>'listcompany']);
    }

    public function create()
    {
        
        return view('layouts.company.company',['company_info' => '','mainmenu'=>'company','submenu'=>'addcompany']);
    }

    public function store(Request $request)
    {
        $logoPath = '';
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_email' => [
                'required',
                'email',
                Rule::unique('companies', 'company_email')->whereNull('deleted_at'), 
            ],
            'company_contact_number' => [
                'required',
                Rule::unique('companies', 'company_contact_number')->whereNull('deleted_at'),
            ],
            'country' => 'required|string',
            'state' => 'required|string',
            'city' => 'required|string',
            'pincode' => 'required|numeric',
            'company_logo' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
            if($request->hasFile('company_logo'))
            $logoPath = $request->file('company_logo')->store('logos', 'public');
            
            $company = new Company([
                'company_name' => $data['company_name'],
                'company_logo' => $logoPath,
                'company_contact_number' => $data['company_contact_number'],
                'company_email' => $data['company_email'],
                'country' => $data['country'],
                'state' => $data['state'],
                'city' => $data['city'],
                'pincode' => $data['pincode'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $company->save();

            return response()->json(['status'=>true,'message' => 'Company created successfully','redirecturl'=>'/admin/company-lists'], 200);
        
    }
    public function edit(string $id)
    {
        $company_info = [];
        if($id){
            $company_info = Company::find($id);
        }
        return view('layouts.company.company', ['company_info' => $company_info,'mainmenu'=>'company','submenu'=>'addcompany']);

    }
    public function update(Request $request, string $id)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('companies', 'company_email')->ignore($id)->whereNull('deleted_at'),
            ],
            'company_contact_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('companies', 'company_contact_number')->ignore($id)->whereNull('deleted_at'),
            ],
            'country' => 'required|string',
            'state' => 'required|string',
            'city' => 'required|string',
            'pincode' => 'required|numeric',
            'company_logo' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048', // Validate file type and size
        ]);

        try {
            // Find the Company record or fail
            $company = Company::findOrFail($id);

            // Handle company logo upload
            if ($request->hasFile('company_logo')) {
                // Delete the old logo if it exists
                if ($company->company_logo) {
                    Storage::disk('public')->delete($company->company_logo);
                }
                
                // Store the new logo
                $logoPath = $request->file('company_logo')->store('logos', 'public');
                $company->company_logo = $logoPath;
            }

            // Update company details
            $company->company_name = $validatedData['company_name'];
            $company->company_email = $validatedData['company_email'];
            $company->company_contact_number = $validatedData['company_contact_number'];
            $company->country = $validatedData['country'];
            $company->state = $validatedData['state'];
            $company->city = $validatedData['city'];
            $company->pincode = $validatedData['pincode'];

            // Save changes
            $company->save();

            return response()->json([
                'status' => true,
                'message' => 'Company updated successfully',
                'redirecturl' => '/admin/company-lists'
            ], 200);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update company: ' . $th->getMessage(), // Provide specific error message
            ], 500);
        }
    }

    public function destroy($id)
    {
        $res = Company::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'Company deleted successfully.');

    }
    public function search_company(Request $request)
    {
        $search = $request->input('list_search');

        if ($search) {
            $results = Company::where(function ($query) use ($search) {
                $query->where('company_name', 'like', '%' . $search . '%')
                      ->orWhere('company_email', 'like', '%' . $search . '%')
                      ->orWhere('company_contact_number', 'like', '%' . $search . '%');
            })
            ->paginate(10); 
        } else {
            $results = Company::paginate(10);
        }
        return view('layouts.company.company-list', ['company_info' => $results,'mainmenu'=>'company','submenu'=>'listcompany']);

    }
}
