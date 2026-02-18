<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use Auth;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\Course;
use App\Models\Customer;
use App\Models\University;
use App\Models\AgentLog;

class AuthenticationController extends Controller
{
    public function index()
    {

        return view('login');
    } 
    public function admin()
    {
        $lead_count = Lead::where('status','Active')->count();
        $agent_count = User::where('type','agent')->count();
        $list_count = LeadSource::count();
        $course_count = Course::count();
        $customer_count = Customer::count();
        $university_count = University::count();
        return view('layouts.dashboard',['lead_count'=>$lead_count,'agent_count'=>$agent_count,'list_count'=>$list_count,'course_count'=>$course_count,'customer_count'=>$customer_count,'university_count'=>$university_count,]);
    }   
   
    public function registration()
    {
        return view('auth.register');
    } 
         
    public function reloadCaptcha(){
        return response()->json(['captcha'=>captcha_img('math')]);
    }
    public function postLogin(Request $request)
    {
        $messages = [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
        ];
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ], $messages);
        if(!$validator->passes()){
            return response()->json([
               'status'=>0, 
               'errors'=>$validator->errors()->toArray(),
            ]);
        }
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');
        if (Auth::attempt($credentials,$remember)) {
            $user = Auth::user();
            AgentLog::create([
                'agent_id' => $user->id,  
                'login_at' => now(),     
            ]);
            if ($user->type === 'admin') {
                return response()->json([ 
                    'status'=>1,
                    'data'=>'Login successfully',
                    'redirect'=>'/admin',
                    ]);
            }elseif ($user->type === 'agent') {
                return response()->json([ 
                    'status'=>1,
                    'data'=>'Login successfully',
                    'redirect'=>'/agent',
                    ]);
            }else{
                return response()->json([ 
                    'status'=>1,
                    'data'=>'Login Failed',
                    'redirect'=>'/',
                    ]);
            }
        } else {
            return response()->json([ 
                'status'=>false,
                'message'=>'Invalid Credentials',
             ],401);
        }

        
    }
     
    public function postRegistration(Request $request)
    {  
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'confirm_password' => 'required|min:6|same:password',
        ]);
  
        if ($validator->fails()){
            return response()->json([
                    "status" => false,
                    "errors" => $validator->errors()
                ]);
        }
  
        $data = $request->all();
        $user = $this->create($data);
  
        Auth::login($user);
  
        return response()->json([
            "status" => true, 
            "redirect" => url("dashboard")
        ]);
        
    }
    
    public function dashboard()
    {
        if(Auth::check()){
            return view('dashboard');
        }
    
        return redirect("login")->withSuccess('Opps! You do not have access');
    }
      
    public function create(array $data)
    {
      return User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password'])
      ]);
    }
   
    public function logout(Request $request)
    {
        $agentLog = AgentLog::where('agent_id', Auth::id())->latest()->first();

        if ($agentLog) {
            // Update the logout time for this log
            $agentLog->update([
                'logout_at' => now(), // Set logout time to the current time
            ]);
        }
        Auth::logout();
        return redirect('/');
    }
}
