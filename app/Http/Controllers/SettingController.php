<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Activity;

use App\Models\Company;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\AuthRequest;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;
use Auth;

class SettingController extends Controller
{

    public function edit(String $id=NULL)
    {
        $user_info = User::find(Auth::id())->where('type', 'admin')->first();
        $company_info = Company::first();
        return view('layouts.settings.settings', ['user_info' => $user_info,'company_info' => $company_info]);
    }
    public function update(Request $request)
    {
        $user = Auth::user();
        $rules = [];

        if ($user->email != $request->email) {
            $rules['email'] = 'required|string|email|unique:users,email';
        }
        if ($request->filled('password')) {
            
            if (!Hash::check($request->password, $user->password)) {
                $rules['password'] = 'required|string|min:8';
            }
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'errors' => $validator->errors()->toArray(),
            ]);
        }
        if ($user->email != $request->email) {
            $user->email = $request->email;
        }
        if ($request->filled('password') && !(!Hash::check($request->password, $user->password))) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        $company = \App\Models\Company::first() ?? new \App\Models\Company();

        if($request->hasFile('company_logo')){
            $logoPath = $request->file('company_logo')->store('logos', 'public');
            $company->company_logo = $logoPath;
        }
        $company->company_name = $request->company_name;
        $company->company_email = $request->company_email;
        $company->company_contact_number = $request->company_contact_number;
        $company->save();

        return response()->json([ 
            'status'=>1,
            'data'=>'Data Saved successfully',
            'redirect'=>'',
        ]);
    }
    public function userSettings(){
        $user_info = User::find(Auth::id())->first();
        $activities = Activity::all();
        return view('layouts.user.usersettings', ['user_info' => $user_info,'activities' =>  $activities]);
    }
    public function saveUserSettings(){
        $user = Auth::user();
        $rules = [];

        if ($user->email != $request->email) {
            $rules['email'] = 'required|string|email|unique:users,email';
        }
        if ($request->filled('password')) {
            
            if (!Hash::check($request->password, $user->password)) {
                $rules['password'] = 'required|string|min:8';
            }
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'errors' => $validator->errors()->toArray(),
            ]);
        }
        if ($user->email != $request->email) {
            $user->email = $request->email;
        }
        if ($request->filled('password') && !(!Hash::check($request->password, $user->password))) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return response()->json([ 
            'status'=>1,
            'data'=>'Data Saved successfully',
            'redirect'=>'',
        ]);
    }
}
