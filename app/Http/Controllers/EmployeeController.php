<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): view
    {
        $employees = Employee::paginate(10);
        return view('layouts.employee.listemployees', ['employees' => $employees,'mainmenu'=>'employees','submenu'=>'listemployee']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id=null)
    {
        $emp = new Employee();
        $employee = [];
        if($id){
            $employee = $emp->getOne($id);
        }

        return view('layouts.employee.addemployees', ['employee' => $employee,'mainmenu'=>'employees','submenu'=>'addemployee']);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $employee = new Employee([
                'employee_name' => $request->input('employeename'),
                'emp_code' => $request->input('empcode'),
                'department' => $request->input('department'),
                'joiningdate' => $request->input('joiningdate'),
                'email' => $request->input('email'),
                'phonenumber' => $request->input('phonenumber'),
                'is_deleted' => false
            ]);
            $employee->save();
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/listemployees'
            ]);
        }catch(\Throwable $th){
            return response()->json([
                'status' => false,
                'data' => 'Failed to save data',
            ], 500);
        }
        

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $emp_info = [];
        if($id){
            $emp_info = Employee::find($id);
        }
        return view('layouts.employee.addemployees', ['employee' => $emp_info,'mainmenu'=>'employees','submenu'=>'addemployee']);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try{
            $res = Employee::findOrFail($id);
            $res->employee_name = $request->employeename;
            $res->emp_code = $request->empcode;
            $res->department = $request->department;
            $res->joiningdate = $request->joiningdate;
            $res->email = $request->email;
            $res->phonenumber = $request->phonenumber;
            $res->updated_at = now();
            $res->save();
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/listemployees'
            ]);
        }catch(\Throwable $th){
            return response()->json([
                'status' => false,
                'data' => 'Failed to save data',
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function deletemployee(string $id)
    {
        Employee::where('id', $id)->update([
            'is_deleted' => true,
        ]);
        return redirect()->route('employees.index')->with('success', 'Employee deleted created successfully.');

    }
}
