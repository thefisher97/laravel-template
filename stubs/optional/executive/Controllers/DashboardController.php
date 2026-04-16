<?php

namespace App\Http\Controllers\Executive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the portal landing page.
     */
    public function index()
    {
        return view('executive.dashboard');
    }
}
