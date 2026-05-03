<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'educations' => Education::count(),
            'skills'     => Skill::count(),
            'projects'   => Project::count(),
            'messages'   => Contact::count(),
        ];
        $profile  = Profile::first();
        $messages = Contact::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'profile', 'messages'));
    }
}