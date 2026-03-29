<?php

namespace App\Http\Controllers\Sanitation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EnvironmentalSanitationController extends Controller
{
    public function index(){
        return view('pages.admin-faskes.sanitation.environmental-sanitation');
    }
}
