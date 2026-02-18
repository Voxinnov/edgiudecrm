<?php

namespace App\Http\Controllers;

use App\Exports\LeadSourceExport;
use App\Exports\LeadStatusExport;
use App\Exports\SalesConversionExport;
use App\Exports\AgentPerformanceExport;
use App\Exports\LostLeadExport;
use App\Exports\LeadExport;
use App\Exports\CustomerExport;
use App\Exports\AgentLoginLogoutExport;
use App\Models\User;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // Lead Source Report Export
    public function exportLeadSourceReport(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('to_date');
        return Excel::download(new LeadSourceExport($startDate, $endDate), 'lead_source_report.xlsx');
    }

    // Lead Status Report Export
    public function exportLeadStatus(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('to_date');
        return Excel::download(new LeadStatusExport($startDate, $endDate), 'lead_status_report.xlsx');
    }

    // Sales Conversion Report Export
    public function exportSalesConversion(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('to_date');
        return Excel::download(new SalesConversionExport($startDate, $endDate), 'sales_conversion_report.xlsx');
    }

    // Salesperson Performance Report Export
    public function exportSalespersonPerformance(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('to_date');
        return Excel::download(new AgentPerformanceExport($startDate, $endDate), 'agent_performance_report.xlsx');
    }

    // Lost Leads Report Export
    public function exportLostLeads(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('to_date');

        return Excel::download(new LostLeadExport($startDate, $endDate), 'lost_lead_report.xlsx');
    
    }
    // Leads Status Report Export
    public function exportleads(Request $request)
    {
        $listId = $request->query('listId');
        $agentId = $request->query('agentId');
        $stageId = $request->query('stageId');
        $activityId = $request->query('activityId');
        $search_date = $request->query('shdate');
        $leadstatus = $request->query('leadstatus');
        $createddateRange = $request->query('createddateRange');
        $search_query = $request->query('search_query');
        return Excel::download(new LeadExport($listId, $agentId,$stageId,$activityId,$search_date,$leadstatus,$createddateRange,$search_query), 'lead_report.xlsx');
    
    }
    public function exportcustomers(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('to_date');

        return Excel::download(new CustomerExport($startDate, $endDate), 'customer_report.xlsx');
    
    }
    public function exportloginfo(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('to_date');
        $agentId = $request->input('agentId');

        return Excel::download(new AgentLoginLogoutExport($startDate, $endDate, $agentId), 'agent_login_report.xlsx');
    
    }
    public function filter(Request $request)
    {
        $type = $request->query('type');

        // Add logic to handle different report types
        if ($type == 'lead-source') {
            $url = '/reports/lead-source/export';
            $subhead = "Lead Source Report";
            $submenu = 'leadsource';
            $data = '';
        } elseif ($type == 'sales-conversion') {
            $url = '/reports/export/sales-conversion';
            $subhead = "Lead Conversion Report";
            $submenu = 'conversion';
            $data = '';
        } elseif ($type == 'agent-performance') {
            $url = '/reports/export/agent-performance';
            $subhead = "Agent Performance Report";
            $submenu = 'agentperformance';
            $data = '';
        } elseif ($type == 'lost-lead-report') {
            $url = '/reports/export/lost-lead-report';
            $subhead = "Lost Lead Report";
            $submenu = 'lostleads';
            $data = '';
        } elseif ($type == 'followups') {
            $url = '/reports/export/followups';
            $subhead = "FollowUps report";
            $submenu = 'followupsreport';
            $data = '';
        } elseif ($type == 'customers') {
            $url = '/reports/export/customers';
            $subhead = "Customer Report";
            $submenu = '';
            $data = '';
        } elseif ($type == 'login') {
            $url = '/reports/export/loginfo';
            $subhead = "Login Report";
            $submenu = '';
            $data = User::where('type','agent')->get();

        } else {
            $url = '';
            $subhead = "";
            $submenu = '';
            $data = '';

        }
        return view('layouts.reports.datefilter', [
            'url' => $url,
            'subhead' => $subhead,
            'mainmenu' => 'reports',
            'submenu' => $submenu,
            'data' => $data,
        ]);
    }

}
