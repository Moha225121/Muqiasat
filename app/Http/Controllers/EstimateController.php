<?php

namespace App\Http\Controllers;

use App\Models\Project; // Don't forget to import your Project model
use Illuminate\Http\Request;

class EstimateController extends Controller
{
    
    public function index()
    {
        // Fetch all projects from the database
        $projects = Project::orderBy('created_at', 'desc')->get();

        // Pass the projects to the view
        return view('estimates.index', compact('projects'));
    }

    
}