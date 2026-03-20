<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function consultation()
    {
        return view('pages.public.consultation.consultation');
    }
}
