<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Project;
use Illuminate\Http\Request;

class PortofolioApiController extends Controller
{
    public function index()
    {
        // Mengambil data dari database
        $profile = Profile::first();
        $educations = Education::orderBy('sort_order', 'asc')->get();
        $skills = Skill::orderBy('sort_order', 'asc')->get();
        $projects = Project::orderBy('sort_order', 'asc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Diambil',
            'data' => [
                'profile'    => $profile,
                'educations' => $educations,
                'skills'     => $skills,
                'projects'   => $projects,
            ]
        ]);
    }
}