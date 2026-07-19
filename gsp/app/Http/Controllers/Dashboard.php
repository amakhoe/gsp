<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class Dashboard extends Controller
{
    //
    public function index_dashboard()
    {
        if(Auth::user()->is_role == 0)
        {
            return view('dash.index');
        }

    }
}
