<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\College;
use App\Models\University;
use App\Models\PaymentHistory;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
   
    public function index()
    {
        $customer_lists = Customer::with(['course', 'college', 'university','user'])->paginate(10);
        return view('layouts.customer.customers', ['customer_lists' => $customer_lists,'mainmenu'=>'customers','submenu'=>'customers']);

    }

    public function create()
    {
        $courses = Course::all();
        $colleges = College::all();
        $universities = University::all();
        return view('layouts.customer.addcustomer',['courses'=>$courses,'colleges'=>$colleges,'universities'=>$universities,'customer_info' => '','mainmenu'=>'customers','submenu'=>'addcustomers']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('customers', 'customer_email')->whereNull('deleted_at'), // Ignore soft-deleted records
            ],
            'customer_phone' => [
                'required',
                'string',
                'max:15', // Adjust max length based on your phone number format
                Rule::unique('customers', 'customer_phone')->whereNull('deleted_at'), // Ignore soft-deleted records
            ],
            'course_admitted' => 'required|string|max:255',
            'college_admitted' => 'required|string|max:255',
            'university_admitted' => 'required|string|max:255',
            'p_address1' => 'required|string|max:255',
            'p_state' => 'required|string|max:255',
            'p_city' => 'required|string|max:255',
            'p_country' => 'required|string|max:255',
            'p_pincode' => 'required|string|max:20',
            'c_address1' => 'required|string|max:255',
            'c_state' => 'required|string|max:255',
            'c_city' => 'required|string|max:255',
            'c_country' => 'required|string|max:255',
            'c_pincode' => 'required|string|max:20',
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

        PaymentHistory::create([
            'amount_paid' => $request->input('fee_paid'),
            'customer_id' =>  $res->id,
            'paid_at' => Carbon::now()->format('Y-m-d'),
            'created_by' => Auth::id(),
            'created_at' =>now(),
        ]);

        return response()->json([
            'status' => true,
            'data' => 'Data saved successfully',
            'redirecturl' => '/customers'
        ]);
        return response()->json([
            'status' => false,
            'data' => 'Failed to save data',
        ], 500);
    }

    public function edit(String $id)
    {
        $courses = Course::all();
        $colleges = College::all();
        $universities = University::all();
        $customer_info = Customer::find($id);
        return view('layouts.customer.addcustomer',['customer_info'=>$customer_info,'courses'=>$courses,'colleges'=>$colleges,'universities'=>$universities,'mainmenu'=>'customers','submenu'=>'addcustomers']);

    }

    public function update(Request $request, string $id)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => [
                'required',
                'email',
                Rule::unique('customers', 'customer_email')->ignore($id)->whereNull('deleted_at'),
            ],
            'customer_phone' => [
                'required',
                'string',
                'digits:15',
                Rule::unique('customers', 'customer_phone')->ignore($id)->whereNull('deleted_at'),
            ],
            'course_admitted' => 'required|string',
            'college_admitted' => 'required|string',
            'university_admitted' => 'required|string',
            'p_address1' => 'required|string|max:255',
            'p_address2' => 'nullable|string|max:255',
            'p_state' => 'required|string|max:100',
            'p_city' => 'required|string|max:100',
            'p_country' => 'required|string|max:100',
            'p_pincode' => 'required|string|max:20',
            'c_address1' => 'required|string|max:255',
            'c_address2' => 'nullable|string|max:255',
            'c_state' => 'required|string|max:100',
            'c_city' => 'required|string|max:100',
            'c_country' => 'required|string|max:100',
            'c_pincode' => 'required|string|max:20',
            'fee_paid' => 'nullable|numeric',
        ]);
    
        try {
            // Find the Customer record or fail
            $customer = Customer::findOrFail($id);
    
            // Update customer details
            $customer->customer_name = $validatedData['customer_name'];
            $customer->customer_email = $validatedData['customer_email'];
            $customer->customer_phone = $validatedData['customer_phone'];
            $customer->course_admitted = $validatedData['course_admitted'];
            $customer->college_admitted = $validatedData['college_admitted'];
            $customer->university_admitted = $validatedData['university_admitted'];
            $customer->p_address1 = $validatedData['p_address1'];
            $customer->p_address2 = $validatedData['p_address2'];
            $customer->p_state = $validatedData['p_state'];
            $customer->p_city = $validatedData['p_city'];
            $customer->p_country = $validatedData['p_country'];
            $customer->p_pincode = $validatedData['p_pincode'];
            $customer->c_address1 = $validatedData['c_address1'];
            $customer->c_address2 = $validatedData['c_address2'];
            $customer->c_state = $validatedData['c_state'];
            $customer->c_city = $validatedData['c_city'];
            $customer->c_country = $validatedData['c_country'];
            $customer->c_pincode = $validatedData['c_pincode'];
            $customer->fee_paid = $validatedData['fee_paid'];
    
            // Update timestamps and user
            $customer->updated_at = now();
            $customer->updated_by = Auth::id();
    
            // Save changes
            $customer->save();
    
            return response()->json([
                'status' => true,
                'message' => 'Data updated successfully',
                'redirecturl' => '/customers',
            ], 200);
    
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update data: ' . $th->getMessage(), // Provide specific error message
            ], 500);
        }
    }
    public function destroy($id)
    {
        $res = Customer::findOrFail($id);
        $res->delete();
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
        return view('layouts.customer.customers', ['customer_lists' => $results,'mainmenu'=>'customers','submenu'=>'customers']);

    }
}
