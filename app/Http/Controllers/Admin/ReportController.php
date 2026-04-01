<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $data['title'] = "Sales Report";
        return view('admin.report.report-list',$data);
    }
    public function commissionCollections()
    {
        $data['title'] = "Commission Collections List";
        return view('admin.report.commission-collections-list',$data);
    }
    public function pendingCommissions()
    {
        $data['title'] = "Pending Commission List";
        return view('admin.report.pending-commission-list',$data);
    }
}
