<?php

namespace App\Http\Controllers\Nutrition;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    public function index(){
        return view('pages.admin-faskes.nutritional-validation.validation');
    }
}
