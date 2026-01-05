<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (auth()->user()->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        if (auth()->user()->role === 'manager') {
            return redirect()->route('manager.dashboard');
        }

        if (auth()->user()->role === 'member') {
            return redirect()->route('member.dashboard');
        }

        return view('home');
    }
}
