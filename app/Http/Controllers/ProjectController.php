<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        // This should automatically be scoped by the TenantScope
        $projects = Project::all();

        return response()->json($projects);
    }
}
