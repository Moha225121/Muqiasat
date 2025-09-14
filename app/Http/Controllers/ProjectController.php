<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project; // Make sure to import your Project model

class ProjectController extends Controller
{
    // Method to handle the 'projects.view' route
    public function view()
    {
        // Fetch all projects from the database
        $projects = Project::all();

        // Pass the projects variable to the view
        return view('projects.view', compact('projects'));
    }

    // Method to handle the 'projects.compare' route
    public function compare()
    {
        // Fetch all projects from the database
        $projects = Project::all();

        // Pass the projects variable to the view
        return view('projects.compare', compact('projects'));
    }

    // This method will handle the 'projects.report' route
    public function report()
    {
        // Fetch all projects from the database
        $projects = Project::all();

        // Pass the projects variable to the view
        return view('projects.report', compact('projects'));
    }
}