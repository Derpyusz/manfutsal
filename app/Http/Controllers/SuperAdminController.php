<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        return view('superadmin.dashboard');
    }
    
    public function hakAksesIndex()
    {
        return view('superadmin.hak-akses.index');
    }
    
    public function settingIndex()
    {
        return view('superadmin.setting.index');
    }
    
    public function activityIndex()
    {
        return view('superadmin.activity.index');
    }
}
