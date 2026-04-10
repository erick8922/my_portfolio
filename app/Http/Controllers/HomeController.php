<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Project; // ← idagdag ito

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function list(){
        $projects = Project::latest()->take(3)->get(); // ← idagdag ito
        return view('home.list', compact('projects')); // ← idagdag ang compact
    }
}
