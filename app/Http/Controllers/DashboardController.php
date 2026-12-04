<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $applications = auth()->user()->applications()->with('course')->get();
        $reviews      = auth()->user()->reviews()->latest()->get();
        return view('dashboard.index', compact('applications', 'reviews'));
    }
}
