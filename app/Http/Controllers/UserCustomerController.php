<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\College;
use App\Models\University;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class UserCustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activities = Activity::all();
        $customer_lists = Customer::with(['course', 'college', 'university','user']) ->withTrashed()->paginate(10);
        // $customer_lists = Customer::with(['course', 'college', 'university','user'])->paginate(10);
        return view('layouts.user.customers', ['activities'=>$activities,'customer_lists' => $customer_lists,'mainmenu'=>'customers','submenu'=>'customers']);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::all();
        $colleges = College::all();
        $universities = University::all();
        $activities = Activity::all();
        return view('layouts.user.addcustomer',['activities'=>$activities,'courses'=>$courses,'colleges'=>$colleges,'universities'=>$universities,'customer_info' => '','mainmenu'=>'customers','submenu'=>'addcustomer']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // try{
            $data = $request->validate([
                'customer_name' => 'required',
                'customer_email' => 'required|email',
                'customer_phone' => 'required',
                'course_admitted' => 'required',
                'college_admitted' => 'required',
                'university_admitted' => 'required',
                'p_address1' => 'required',
                'p_state' => 'required',
                'p_city' => 'required',
                'p_country' => 'required',
                'p_pincode' => 'required',
                'c_address1' => 'required',
                'c_state' => 'required',
                'c_city' => 'required',
                'c_country' => 'required',
                'c_pincode' => 'required',
            ]);
            
            $res = new Customer([
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'course_admitted' => $data['course_admitted'],
                'college_admitted' => $data['college_admitted'],
                'university_admitted' => $data['university_admitted'],
                'p_address1' => $data['p_address1'],
                'p_address2' => $request->input('p_address2'),
                'p_state' => $data['p_state'],
                'p_city' => $data['p_city'],
                'p_country' => $data['p_country'],
                'p_pincode' => $data['p_pincode'],
                'c_address1' => $data['c_address1'],
                'c_address2' => $request->input('c_address2'),
                'c_state' => $data['c_state'],
                'c_city' => $data['c_city'],
                'c_country' => $data['c_country'],
                'c_pincode' => $data['c_pincode'],
                'fee_paid'  => $request->input('fee_paid'),
                'created_at' => now(),
                'created_by' => Auth::id(),
                'updated_at' => now(),
                'updated_by' => Auth::id(),
                
            ]);
            
            $res->save();
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/user/customers'
            ]);
        // }catch(\Throwable $th){
            return response()->json([
                'status' => false,
                'data' => 'Failed to save data',
            ], 500);
        // }
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        $courses = Course::all();
        $colleges = College::all();
        $universities = University::all();
        $customer_info = Customer::find($id);
        $activities = Activity::all();
        return view('layouts.user.addcustomer',['activities'=>$activities,'customer_info'=>$customer_info,'courses'=>$courses,'colleges'=>$colleges,'universities'=>$universities,'mainmenu'=>'customers','submenu'=>'addcustomer']);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {
        // try{
            $res = Customer::findOrFail($id);
            if($res->email!=$request->email){
                $existingMail = Customer::where('email', $request->email)->first();
                if ($existingMail) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Email already exists',
                        'redirecturl' => '/user/customers'
                    ], 409); // 409 Conflict
                }
            }
            if($res->phone!=$request->phone){
                $existingPhone = Customer::where('phone', $request->phone)->first();
                if ($existingPhone) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Phone Number already exists',
                        'redirecturl' => '/user/customers'
                    ], 409); // 409 Conflict
                }
            }

            $res->customer_name = $request->customer_name;
            $res->customer_email = $request->customer_email;
            $res->customer_phone = $request->customer_phone;
            $res->course_admitted = $request->course_admitted;
            $res->college_admitted = $request->college_admitted;
            $res->university_admitted = $request->university_admitted;
            $res->p_address1 = $request->p_address1;
            $res->p_address2 = $request->p_address2;
            $res->p_state = $request->p_state;
            $res->p_city = $request->p_city;
            $res->p_country = $request->p_country;
            $res->p_pincode = $request->p_pincode;
            $res->c_address1 = $request->c_address1;
            $res->c_address2 = $request->c_address2;
            $res->c_state = $request->c_state;
            $res->c_city = $request->c_city;
            $res->c_country = $request->c_country;
            $res->c_pincode = $request->c_pincode;
            $res->c_country = $request->c_country;
            $res->fee_paid = $request->fee_paid;

            $res->updated_at = now();
            $res->updated_by = Auth::id();
            $res->save();
            return response()->json([
                'status' => true,
                'message' => 'Data Updated successfully',
                'redirecturl' => '/user/customers',
            ]);
        // }catch(\Throwable $th){
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Failed to save data',
        //     ], 500);
        // }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        $lead = Customer::findOrFail($id);
        $lead->delete();

        return redirect()->back()->with('success', 'Customer deleted successfully.');
    }
    public function search_customer(Request $request)
    {
        $query = $request->input('list_search');

        if ($query) {
            $results = Customer::where('customer_name', 'like', '%' . $query . '%')
                            ->orwhere('customer_email', 'like', '%' . $query . '%')
                            ->orwhere('customer_phone', 'like', '%' . $query . '%')
                            ->paginate(10); 
        } else {
            $results = Customer::paginate(10);
        }
        return view('layouts.user.customers', ['customer_lists' => $results,'mainmenu'=>'customers','submenu'=>'customers']);

    }
}
