<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $careers = Career::with(['employer', 'tags'])->limit(6)->get();

       return view('home', ['careers' => $careers]);
    }
}
