<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function dashboard(){ return view('dashboard'); }
    public function employees(){ return view('employee.index'); }
    public function departments(){ return view('department.index'); }
    public function attendance(){ return view('attendance.index'); }
    public function logs(){ return view('logs.index'); }
}
