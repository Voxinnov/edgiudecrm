<?php

use Illuminate\Support\Facades\Route;
//use Illuminate\Support\Facades\Hash;
// use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\CourseController;
// use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SourceController;
use App\Http\Controllers\CollegeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\ListController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\LeadstageController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\UserCustomerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
//use App\Models\User;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/login', [AuthenticationController::class, 'login'])->name('login');
Route::get('/reload-captcha', [AuthenticationController::class, 'reloadCaptcha'])->name('reload-captcha');
Route::get('/',[AuthenticationController::class, 'index'])->name('login');
Route::post('post-login', [AuthenticationController::class, 'postLogin'])->name('login.post'); 
Route::post('/logout',[AuthenticationController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function(){
    Route::get('/lists',[ListController::class, 'index'])->name('lists.index');
    Route::post('/savelist',[ListController::class, 'store'])->name('list.savelist');
    Route::get('/createlist',[ListController::class, 'create']);
    Route::get('/editlist/{id}',[ListController::class, 'edit']);
    Route::post('/updatelist/{id}', [ListController::class, 'update'])->name('list.update');
    Route::get('/deletelist/{id}',[ListController::class, 'destroy']);
    Route::get('/listsearch', [ListController::class, 'listsearch'])->name('listsearch');
    Route::get('/deleteactivity/{id}',[ActivityController::class, 'destroy']);

    Route::get('/admin',[AuthenticationController::class, 'admin'])->name('admin');
    Route::get('/listagent',[AgentController::class, 'index'])->name('agent.index');
    Route::post('/saveagent',[AgentController::class, 'store'])->name('agent.saveagent');
    Route::get('/createagent',[AgentController::class, 'create']);
    Route::get('/editagent/{id}',[AgentController::class, 'edit']);
    Route::post('/updateagent/{id}', [AgentController::class, 'update'])->name('agent.update');
    Route::get('/deleteagent/{id}',[AgentController::class, 'destroy']);
    Route::get('/search_agent', [AgentController::class, 'search_agent'])->name('agent.search_agent');

    // Route::get('/admin/company', [CompanyController::class, 'create'])->name('company.create');
    // Route::get('/admin/company-lists', [CompanyController::class, 'index'])->name('company.index');
    // Route::post('/admin/company-add', [CompanyController::class, 'store'])->name('company.store');
    // Route::get('/admin/company/{id}/edit', [CompanyController::class, 'edit'])->name('company.edit');
    // Route::get('/admin/company/{id}', [CompanyController::class, 'destroy'])->name('company.deletecompany');
    // Route::post('/admin/company/{id}', [CompanyController::class, 'update'])->name('company.update');
    // Route::get('/search_company', [CompanyController::class, 'search_company'])->name('company.search_company');

    // Route::get('/admin/source', [SourceController::class, 'create'])->name('source.create');
    // Route::get('/admin/source-lists', [SourceController::class, 'index'])->name('source.index');
    // Route::post('/admin/source-add', [SourceController::class, 'store'])->name('source.store');
    // Route::get('/admin/source/{id}/edit', [SourceController::class, 'edit'])->name('source.edit');
    // Route::get('/admin/source/{id}', [SourceController::class, 'destroy'])->name('source.deletecompany');
    // Route::post('/admin/source/{id}', [SourceController::class, 'update'])->name('source.update');
    // Route::get('/search_source', [SourceController::class, 'search_source'])->name('source.search_source');

    Route::get('/agent', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/leadsfilter',[UserController::class, 'filterleads'])->name('user.filterleads');
    Route::get('/user/leadlist', [UserController::class, 'myleads'])->name('user.myleads');
    Route::get('/user/addleads', [UserController::class, 'create'])->name('user.addleads');
    Route::post('/user/savelead',[UserController::class, 'store'])->name('user.savelead');
    Route::get('/user/listleads', [UserController::class, 'listleads'])->name('user.listleads');
    Route::post('/user/updatelead/{id}',[UserController::class, 'update'])->name('user.updatelead');
    Route::get('/user/editlead/{id}',[UserController::class, 'edit']);

    Route::get('/user/customers',[UserCustomerController::class, 'index'])->name('usercreatedcustomer.index');
    Route::get('/user/addcustomer',[UserCustomerController::class, 'create'])->name('usercreatedcustomer.create');
    Route::post('/user/savecustomer',[UserCustomerController::class, 'store'])->name('usercreatedcustomer.store');
    Route::get('/user/customeredit/{id}',[UserCustomerController::class, 'edit'])->name('usercreatedcustomer.edit');
    Route::post('/user/updatecustomers/{id}',[UserCustomerController::class, 'update'])->name('usercreatedcustomer.update');
    Route::get('/user/deletecustomers/{id}',[UserCustomerController::class, 'deletecustomers'])->name('usercreatedcustomer.deletecustomer');
    Route::get('/user/search_customer', [UserCustomerController::class, 'search_customer'])->name('usercreatedcustomer.search_customer');

    Route::get('/addleads',[LeadController::class, 'create'])->name('lead.create');
    Route::get('/listleads',[LeadController::class, 'index'])->name('lead.index');
    Route::get('/leadsfilter',[LeadController::class, 'filterleads'])->name('lead.filterleads');
    Route::post('/savelead',[LeadController::class, 'store'])->name('lead.savelead');
    Route::post('/updatelead/{id}',[LeadController::class, 'update'])->name('lead.updatelead');
    Route::get('/editlead/{id}',[LeadController::class, 'edit']);
    Route::get('/deletelead/{id}',[LeadController::class, 'destroy'])->name('lead.deletelead');
    Route::post('/changeagent',[LeadController::class, 'changeagent'])->name('lead.changeagent');
    Route::post('/changelead',[LeadController::class, 'changelead'])->name('lead.changelead');
    Route::post('/changeactivity',[LeadController::class, 'changeactivity'])->name('lead.changeactivity');
    Route::post('/changestatus',[LeadController::class, 'changestatus'])->name('lead.changestatus');
    Route::post('/changemassagent',[LeadController::class, 'changemassagent'])->name('lead.changemassagent');
    Route::post('/changemasslead',[LeadController::class, 'changemasslead'])->name('lead.changemasslead');
    Route::post('/changemassactivity',[LeadController::class, 'changemassactivity'])->name('lead.changemassactivity');
    Route::post('/changemassstatus',[LeadController::class, 'changemassstatus'])->name('lead.changemassstatus');
    Route::post('/massdelete',[LeadController::class, 'massdelete'])->name('lead.massdelete');

    Route::post('/changetocustomer/{id}',[LeadController::class, 'changetocustomer'])->name('lead.changetocustomer');
    Route::get('/leads/comparison-data', [LeadController::class, 'getLeadsComparisonData'])->name('leads.comparison.data');

    Route::get('/listuniversity',[UniversityController::class, 'index'])->name('university.index');
    Route::get('/adduniversity',[UniversityController::class, 'create'])->name('university.create');
    Route::post('/saveuniversity',[UniversityController::class, 'store'])->name('university.store');
    Route::get('/edituniversity/{id}',[UniversityController::class, 'edit']);
    Route::post('/updateuniversity/{id}', [UniversityController::class, 'update'])->name('university.update');
    Route::get('/deleteuniversity/{id}',[UniversityController::class, 'destroy']);
    Route::get('/search_university', [UniversityController::class, 'search_university'])->name('university.search_university');

    Route::get('/listcollege',[CollegeController::class, 'index'])->name('college.index');
    Route::get('/addcollege',[CollegeController::class, 'create'])->name('college.create');
    Route::post('/savecollege',[CollegeController::class, 'store'])->name('college.store');
    Route::get('/editcollege/{id}',[CollegeController::class, 'edit']);
    Route::post('/updatecollege/{id}', [CollegeController::class, 'update'])->name('college.update');
    Route::get('/deletecollege/{id}',[CollegeController::class, 'destroy']);
    Route::get('/search_college', [CollegeController::class, 'search_college'])->name('college.search_college');

    Route::get('/addcourse',[CourseController::class, 'create'])->name('course.create');
    Route::get('/listcourse',[CourseController::class, 'index'])->name('course.index');
    Route::post('/savecourse',[CourseController::class, 'store'])->name('course.store');
    Route::get('/editcourse/{id}',[CourseController::class, 'edit']);
    Route::post('/updatecourse/{id}', [CourseController::class, 'update'])->name('course.update');
    Route::get('/deletecourse/{id}',[CourseController::class, 'destroy']);
    Route::get('/search_course', [CourseController::class, 'search_course'])->name('course.search_course');

    // Route::get('/listemployees', [EmployeeController::class, 'index'])->name('employees.index');
    // Route::get('/addemployees',[EmployeeController::class, 'create'])->name('employees.create');
    // Route::post('/saveemployee', [EmployeeController::class, 'store'])->name('employees.store');
    // Route::get('/editemployee/{id}',[EmployeeController::class, 'edit'])->name('employees.edit');
    // Route::post('/updateemployee/{id}',[EmployeeController::class, 'update'])->name('employees.update');
    // Route::get('/deletemployee/{id}',[EmployeeController::class, 'deletemployee']);
    
    Route::get('/settings',[SettingController::class, 'edit'])->name('settings.edit');
    Route::get('/user/settings',[SettingController::class, 'userSettings'])->name('settings.usersettings');

    Route::post('/savesettings',[SettingController::class, 'update'])->name('settings.update');
    Route::post('/saveUserSettings',[SettingController::class, 'saveUserSettings'])->name('usersettings.userupdate');


    Route::get('activity/{id}', [ActivityController::class, 'show'])->name('activity.show');
    Route::get('/listactivity',[ActivityController::class, 'index'])->name('activity.index');
    Route::post('/saveactivity',[ActivityController::class, 'store'])->name('activity.store');
    Route::post('/updateactivity/{id}',[ActivityController::class, 'update'])->name('activity.update');
    Route::get('/deleteactivity/{id}',[ActivityController::class, 'destroy'])->name('activity.deleteactivity');
    Route::get('/fetch-activity-data/{id}', [ActivityController::class, 'fetchActivityData'])->name('activity.fetchdata');
    Route::get('/dueleads/{id}', [ActivityController::class, 'dueleads'])->name('activity.dueleads');
    Route::get('/advancedleads/{id}', [ActivityController::class, 'advancedleads'])->name('activity.advancedleads');

    Route::get('/leadstages',[LeadstageController::class, 'index'])->name('leadstage.index');
    Route::post('/saveleadstage',[LeadstageController::class, 'store'])->name('leadstage.store');
    Route::post('/updateleadstage/{id}',[LeadstageController::class, 'update'])->name('leadstage.update');
    Route::get('/deleteleadstage/{id}',[LeadstageController::class, 'destroy'])->name('leadstage.deleteleadstage');

    Route::get('/responses',[ResponseController::class, 'index'])->name('response.index');
    Route::post('/saveresponse',[ResponseController::class, 'store'])->name('response.store');
    Route::post('/updateresponse/{id}',[ResponseController::class, 'update'])->name('response.update');
    Route::get('/deleteresponse/{id}',[ResponseController::class, 'destroy'])->name('response.deleteresponse');

    Route::get('/customers',[CustomerController::class, 'index'])->name('customer.index');
    Route::get('/addcustomer',[CustomerController::class, 'create'])->name('customer.create');
    Route::post('/savecustomer',[CustomerController::class, 'store'])->name('customer.store');
    Route::get('/customeredit/{id}',[CustomerController::class, 'edit'])->name('customer.edit');
    Route::post('/updatecustomers/{id}',[CustomerController::class, 'update'])->name('customer.update');
    Route::get('/deletecustomers/{id}',[CustomerController::class, 'destroy'])->name('customer.deletecustomer');
    Route::get('/search_customer', [CustomerController::class, 'search_customer'])->name('customer.search_customer');

    Route::get('/templatelist',[TemplateController::class, 'index'])->name('template.index');
    Route::get('/templatecreate',[TemplateController::class, 'create'])->name('template.create');
    Route::post('/templatestore',[TemplateController::class, 'store'])->name('template.store');
    Route::get('/templateedit/{id}',[TemplateController::class, 'edit'])->name('template.edit');
    Route::post('/templateupdate/{id}',[TemplateController::class, 'update'])->name('template.update');
    Route::get('/deletetemplate/{id}',[TemplateController::class, 'destroy'])->name('template.destroy');

    Route::post('/follow-ups', [FollowUpController::class, 'store'])->name('followup.followups');
    Route::get('/user/followups', [FollowUpController::class, 'index'])->name('followup.index');
    Route::get('/user/filterfollowups',[FollowUpController::class, 'filterfollowups'])->name('user.filterfollowups');
    Route::get('/user/exportfollowups',[FollowUpController::class, 'exportfollowups'])->name('followups.export');

    Route::post('/fee/payment', [PaymentController::class, 'store'])->name('payment.store');

    // Reports filter view
    Route::get('/reports/lead-status/filter', [LeadController::class, 'leadlist']);
    Route::get('/reports/filter', [ReportController::class, 'filter'])->name('reports.filter');

    // Reports
    Route::get('/reports/lead-source/export', [ReportController::class, 'exportLeadSourceReport']);
    Route::get('/reports/export/sales-conversion', [ReportController::class, 'exportSalesConversion']);
    Route::get('/reports/lead-status/export', [ReportController::class, 'exportleads']);
    Route::get('/reports/export/agent-performance', [ReportController::class, 'exportSalespersonPerformance']);
    Route::get('/reports/export/lost-lead-report', [ReportController::class, 'exportLostLeads']);
    Route::get('/reports/export/followups', [FollowUpController::class, 'exportfollowups']);
    Route::get('/reports/export/customers', [ReportController::class, 'exportcustomers']);
    Route::get('/reports/export/loginfo', [ReportController::class, 'exportloginfo']);

    /*Route::get('/force-update-admin', function () {
    
        $user = User::find(1);
    
        $user->email = 'admarventures@gmail.com';  // <-- change
        $user->password = Hash::make('AdmarsEdguide@2025'); // <-- change
    
        $user->save();
    
        return "Admin updated successfully!";
    });*/
    


});
