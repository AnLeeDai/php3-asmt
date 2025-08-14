<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppController extends Controller
{
    public function index()
    {
        return view('layout.app');
    }

    public function adminDashboard()
    {
       return view('layout.admin');
    }
}
