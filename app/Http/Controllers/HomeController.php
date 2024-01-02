<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Folder;
use App\Models\Project;
use App\Models\TeamUser;
use App\Models\Team;
<<<<<<< Updated upstream
=======
use App\Models\Projectfiles;
use App\Models\Plan;
use App\Models\User;
use App\Models\ProjectWorker;
>>>>>>> Stashed changes
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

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
    public function index(): View
    {
        return view('home');
    }
    public function adminHome(): View
    {
        $user = Auth::user();
        if ($user->type == 'admin') {
            $folders = Folder::where('user_id', $user->id)->get();
            $teams = Team::where('admin_team_id', $user->id)->get();
            $default = Plan::where('id', '1')->first();
            $projectCount = Project::where('user_id', $user->id)->count();
            $teamCount = Team::where('admin_team_id', $user->id)->count();
            $foldersCount = Folder::where('user_id', $user->id)->count();
            $workersCount = User::where('added_by', $user->id)->count();
            Log::info('Admin user accessing adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return view('adminHome', [
                'folders' => $folders,
                'teams' => $teams,
<<<<<<< Updated upstream
=======
                'users' => $users,
                'tasks' => $tasks,
                'default' => $default,

                'projectCount' => $projectCount,
                'teamCount' => $teamCount,
                'foldersCount' => $foldersCount,
                'workersCount' => $workersCount,
>>>>>>> Stashed changes
            ]);
        } else {
            Log::warning('Unauthorized access to adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return abort(403, 'Unauthorized');
        }
    }
    // chat
    public function chat(): View
    {
        return view('chat');
    }
    public function managerHome(): View
    {
        return view('managerHome');
    }

    public function newfolder(Request $request)
    {
        $user = Auth::user();
        try {
            $request->validate([
                'folderName' => 'required|string|max:255',
            ]);

            $folder = new Folder();
            $folder->name = $request->input('folderName');
            $folder->user_id = $user->id;
            $folder->save();

            return response()->json([
                'success' => true,
                'message' => 'Folder saved successfully',
                'errors' => [],
            ]);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            Log::error('Validation failed: ' . json_encode($errors));
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422);
        } catch (\Exception $e) {
            Log::error('An error occurred: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving the folder.',
                'errors' => [],
            ], 500);
        }
    }
    public function newteam(Request $request)
    {
        $user = Auth::user();
        try {
            $request->validate([
                'teamName' => 'required|string|max:255',
            ]);
            $folder = new Team();
            $folder->name = $request->input('teamName');
            $folder->admin_team_id = $user->id;
            $folder->save();
            return response()->json([
                'success' => true,
                'message' => 'Team saved successfully',
                'errors' => [],
            ]);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            Log::error('Validation failed: ' . json_encode($errors));
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422);
        } catch (\Exception $e) {
            Log::error('An error occurred: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving the folder.',
                'errors' => [],
            ], 500);
        }
    }
<<<<<<< Updated upstream
=======
    public function getProjectDetails($projectId)
    {
        try {
            $project = Project::findOrFail($projectId);
            return response()->json([
                'projectName' => $project->name,
                'project_details' => $project->project_details,
                'project_code' => $project->project_code,
                'project_location' => $project->project_location,
                'project_cost' => $project->project_cost,
                'client_name' => $project->client_name,
                'project_due_date' => $project->project_due_date,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Project not found'], 404);
        }
    }
>>>>>>> Stashed changes
    public function newproject(Request $request)
    {
        $user = Auth::user();
        try {
            $request->validate([
                'project_name' => 'required',
                'folder_id' => 'required',
            ]);
            $Project = Project::find($request->input('project_name'));
            $Project->folder_id = $request->input('folder_id');
            $Project->update();
            return response()->json([
                'success' => true,
                'message' => 'project saved successfully',
                'errors' => [],
            ]);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            Log::error('Validation failed: ' . json_encode($errors));
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422);
        } catch (\Exception $e) {
            Log::error('An error occurred: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving the folder.',
                'errors' => [],
            ], 500);
        }
    }
}
