<?php

namespace App\Http\Controllers;

use App\Models\Template;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $templates = Template::with('activity')->paginate(10);
        return view('layouts.template.templatelist',['templates' => $templates,'mainmenu'=>'template','submenu'=>'listtemplate']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $activities = Activity::all();
        return view('layouts.template.addtemplate',['activities' => $activities,'template_info' => '','mainmenu'=>'template','submenu'=>'addtemplate']);

    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $data = $request->validate([
        'template_name' => [
            'required',
            'string',
            'max:255',
            Rule::unique('templates', 'name')->whereNull('deleted_at'),
        ],
        'message' => 'required|string',
        'template_type' => 'required|exists:activities,id',
    ]);

    // Debugging: Check if data is received correctly
    \Log::info('Validated Data:', $data);

    $res = new Template([
        'name' => $data['template_name'],
        'message' => $data['message'],
        'activity_id' => $data['template_type'],
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $res->save();

    return response()->json(['status' => true, 'message' => 'Template created successfully', 'redirecturl' => '/templatelist'], 200);
}

   public function edit(String $id)
{
    $template = Template::findOrFail($id);

    // Fetch activities (modify as per your database structure)
    $activities = Activity::all(); // Or use a specific query

    return view('layouts.template.addtemplate', [
        'template_info' => $template,
        'mainmenu' => 'template',
        'submenu' => 'addtemplate',
        'activities' => $activities // <-- Pass activities to the view
    ]);
}


    public function update(Request $request, String $id)
    {
        $data = $request->validate([
            'template_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('templates', 'name')->ignore($id)->whereNull('deleted_at'),
            ],
            'message' => 'required',
            'activity_id' => 'required|exists:activities,id',
        ]);
        $template = Template::findOrFail($id);
            $template->name = $data['template_name'];
            $template->message = $data['message'];
            $template->type = $data['template_type'];
            $template->updated_at = now();
            $template->save();
            return response()->json(['status'=>true,'message' => 'Template Updated Successfully','redirecturl'=>'/templatelist'], 200);

    }
    
    public function destroy($id)
    {
        $res = Template::findOrFail($id);
        $res->delete();
        return redirect()->back()->with('success', 'Template deleted successfully.');

    }
}
