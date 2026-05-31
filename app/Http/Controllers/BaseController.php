<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class BaseController extends Controller
{
    public function __construct()
    {
        $title = 'Aplikasi SIQURBAN - Langgar Wakaf Nurul Huda';
    
        View::share('title',$title);
    }  
}
