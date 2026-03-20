<?php

namespace App\Http\Controllers\NutritionModule;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NutritionModuleController extends Controller
{
    public function nutrition()
    {
        return view('pages.public.nutrition-module.nutrition');
    }
}
