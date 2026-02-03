<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function dashboard()
    {
        return view('manager.dashboard');
    }
    
    public function bookingIndex()
    {
        return view('manager.booking.index');
    }
    
    public function keuanganIndex()
    {
        return view('manager.keuangan.index');
    }
    
    public function activityIndex()
    {
        return view('manager.activity.index');
    }
}
