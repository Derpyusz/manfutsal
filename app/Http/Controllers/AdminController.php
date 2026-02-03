<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }
    
    public function userIndex()
    {
        return view('admin.user.index');
    }
    
    public function lapanganIndex()
    {
        return view('admin.lapangan.index');
    }
    
    public function bookingIndex()
    {
        return view('admin.booking.index');
    }
    
    public function keuanganIndex()
    {
        return view('admin.keuangan.index');
    }
    
    public function activityIndex()
    {
        return view('admin.activity.index');
    }
}
