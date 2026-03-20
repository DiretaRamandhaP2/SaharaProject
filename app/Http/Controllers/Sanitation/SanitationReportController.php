<?php

namespace App\Http\Controllers\Sanitation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SanitationReportController extends Controller
{
    public function sanitationReport()
    {
        return view('pages.public.sanitation-report.sanitation-report');
    }
}
