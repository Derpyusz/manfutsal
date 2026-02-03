<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function dashboard()
    {
        return view('customer.dashboard');
    }
    
    public function lapanganIndex()
    {
        return view('customer.lapangan.index');
    }
    
    public function bookingIndex()
    {
        return view('customer.booking.index');
    }
    
    public function activityIndex()
    {
        return view('customer.activity.index');
    }
}
