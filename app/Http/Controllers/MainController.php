<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index(){
        return view('public.main');
    }
    public function contact(){
        return view('public.layouts.contact');
    }

}
