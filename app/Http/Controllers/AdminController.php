<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $applications = \App\Models\Application::with(['user', 'course'])->latest()->get();
        return view('admin.index', compact('applications'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:new,in_progress,completed']);
        $app = \App\Models\Application::findOrFail($id);
        $app->update(['status' => $request->status]);
        return back()->with('success', 'Статус обновлён');
    }
}
