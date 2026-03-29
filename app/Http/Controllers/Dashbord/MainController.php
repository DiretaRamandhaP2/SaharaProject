<?php

namespace App\Http\Controllers\Dashbord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function publicDashboard()
    {
        return view('pages.public.dashboard');
    }

    public function adminFaskesDashboard()
    {
        return view('pages.admin-faskes.dashboard');
    }

    public function superAdminDashboard(){
        return view('pages.super-admin.dashboard');
    }
}
