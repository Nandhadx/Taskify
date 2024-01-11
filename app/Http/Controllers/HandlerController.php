<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HandlerController extends Controller
{
    public function login()
    {
        return view('login');
    }
    public function workerlogin()
    {
        return view('workerlogin');
    }

    public function visitorlogin()
    {
        return view('visitlogin');
    }
}
