<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $jobs = JobListing::open()->latest()->take(3)->get();

        return view('home', compact('jobs'));
    }
}
