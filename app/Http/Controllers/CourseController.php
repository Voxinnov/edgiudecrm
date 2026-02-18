<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\College;
use App\Models\University;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    
    public function index()
    {
        $course_info = Course::paginate(10);
        return view('layouts.course.listcourse', ['course_info' => $course_info,'mainmenu'=>'courses','submenu'=>'courselist']);
    
    }

    public function create()
    {
        $colleges = College::all();
        $universities = University::all();
        return view('layouts.course.addcourse', ['colleges'=>$colleges,'universities'=>$universities,'course_info' => '','mainmenu'=>'courses','submenu'=>'courseadd']);

    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_name' => 'required',
            'duration' => 'required',
            'fees' => 'required',
        ]);
        try{
            $lists = new Course([
                'course_name' => $data['course_name'],
                'duration' => $data['duration'],
                'fees' => $data['fees'],
                'created_at' => now(),
                'updated_at' => now(),
                
            ]);
            
            $lists->save();
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/listcourse'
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
        $course_info = [];
        if ($id) {
            $course_info = Course::find($id);
        }
        return view('layouts.course.addcourse', ['course_info'=>$course_info,'mainmenu'=>'courses','submenu'=>'courseadd']);

    }

    public function update(Request $request, string $id)
    {
        try{
            $res = Course::findOrFail($id);
            $res->course_name = $request->course_name;
            $res->duration = $request->duration;
            $res->fees = $request->fees;
            $res->updated_at = now();
            $res->save();
            return response()->json([
                'status' => true,
                'data' => 'Data saved successfully',
                'redirecturl' => '/listcourse'
            ]);
        }catch(\Throwable $th){
            return response()->json([
                'status' => false,
                'data' => 'Failed to save data',
            ], 500);
        }
    }

    public function destroy($id)
    {
        $res = Course::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'Course deleted successfully.');

    }
    public function search_course(Request $request)
    {
        $query = $request->input('list_search');

        if ($query) {
            $results = Course::where('course_name', 'like', '%' . $query . '%')
                            ->paginate(10); 
        } else {
            $results = Course::paginate(10);
        }
        return view('layouts.course.listcourse', ['course_info' => $results,'mainmenu'=>'courses','submenu'=>'courselist']);

    }
}
