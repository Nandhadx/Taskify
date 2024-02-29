<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Folder;
use App\Models\Project;
use App\Models\TeamUser;
use App\Models\Team;
use App\Models\Projectfiles;
use App\Models\User;
use App\Models\Meeting;
use App\Models\ProjectWorker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProjectInvitation;
use App\Models\Chat_request;
use App\Models\Plan;
use App\Models\PremiumUser;
use App\Models\PremiumUserPlan;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        return view('home');
    }
    public function adminHome(Request $request)
    {
        $user = Auth::user();
        if ($user->type == 'admin') {
            $users = User::where('added_by', $user->id)->get();
            $personproject = Project::where('user_id', $user->id)->get();
            $comprojects = Project::where('user_id', $user->id)->where('status', 2)->count();
            $ongoings = Project::where('user_id', $user->id)->where('status', 1)->count();
            $onholds = Project::where('user_id', $user->id)->where('status', 0)->count();
            $folders = Folder::where('user_id', $user->id)->get();
            $tasks = Project::where('user_id', $user->id)->paginate(10);
            $teams = Team::where('admin_team_id', $user->id)->get();
            $peoples = User::where('added_by', $user->id)->where('type', 2)->get();
            Log::info('Admin user accessing adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return view('adminHome', [
                'folders' => $folders,
                'teams' => $teams,
                'users' => $users,
                'tasks' => $tasks,
                'personproject' => $personproject,
                'comprojects' => $comprojects,
                'ongoings' => $ongoings,
                'onholds' => $onholds,
                'peoples' => $peoples,
            ]);
        } else {
            Log::warning('Unauthorized access to adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return abort(403, 'Unauthorized');
        }
    }



    public function search(Request $request)
    {
        $search = $request['search'] ?? "";

        if ($search != "") {
        } else {
        }
    }

    public function notify(Request $request)
    {
        return view('notification');
    }

    public function getfilter(Request $request)
    {
        return view('filter');
    }

    public function getfilterusers(Request $request)
    {
        return view('getfilteruser');
    }



    public function getProjectsalluser(Request $request)
    {
        $user = Auth::user();
        if ($user->type == 'user') {
            $workers = ProjectWorker::where('user_id', $user->id)
                ->where('admin_id', $user->added_by)
                ->get();
            $projectIds = $workers->pluck('project_id');
            $projects = Project::whereIn('id', $projectIds)->paginate(3);

            if ($request->ajax()) {
                $view = view('userprojects', ['tasks' => $projects])->render();
                $pagination = $projects->links('pagination::bootstrap-4')->toHtml();
                return response()->json(['table' => $view, 'pagination' => $pagination]);
            }
        } else {
            Log::warning('Unauthorized access to adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);

            return abort(403, 'Unauthorized');
        }
    }
    public function getProjectsall(Request $request)
    {
        $user = Auth::user();
        if ($user->type == 'admin') {
            $tasks = Project::where('user_id', $user->id)->paginate(3);
            if ($request->ajax()) {
                $view = view('projects', ['tasks' => $tasks])->render();
                $pagination = $tasks->links('pagination::bootstrap-4')->toHtml();
                return response()->json(['table' => $view, 'pagination' => $pagination]);
            }
        } else {
            Log::warning('Unauthorized access to adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return abort(403, 'Unauthorized');
        }
    }

    public function getProjectssaveall(Request $request)
    {
        $user = Auth::user();
        if ($user->type == 'admin') {
            $tasks = Project::where('user_id', $user->id)
                ->where('status', 1)
                ->paginate(3);
            if ($request->ajax()) {
                $view = view('savedprojects', ['tasks' => $tasks])->render();
                $pagination = $tasks->links('pagination::bootstrap-4')->toHtml();
                return response()->json(['table' => $view, 'pagination' => $pagination]);
            }
        } else {
            Log::warning('Unauthorized access to adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return abort(403, 'Unauthorized');
        }
    }

    public function getProjectsfilter(Request $request)
    {
        $user = Auth::user();
        if ($user->type == 'admin') {
            $tasksQuery = Project::where('user_id', $user->id);
            if ($request->filled('year')) {
                $tasksQuery->whereYear('created_at', $request->year);
            }
            if ($request->filled('month')) {
                $tasksQuery->whereMonth('created_at', $request->month);
            }
            if ($request->filled('status')) {
                $tasksQuery->where('status', $request->status);
            }
            $tasks = $tasksQuery->paginate(3);
            if ($request->ajax()) {
                $view = view('projects', ['tasks' => $tasks])->render();
                $pagination = $tasks->links('pagination::bootstrap-4')->toHtml();
                return response()->json(['table' => $view, 'pagination' => $pagination]);
            }
        } else {
            Log::warning('Unauthorized access to adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return abort(403, 'Unauthorized');
        }
    }

    public function getProjectsfilteruser(Request $request)
    {
        $user = Auth::user();
        if ($user->type == 'user') {
            $tasksQuery = Project::where('user_id', $user->added_by);
            if ($request->filled('year')) {
                $tasksQuery->whereYear('created_at', $request->year);
            }
            if ($request->filled('month')) {
                $tasksQuery->whereMonth('created_at', $request->month);
            }
            if ($request->filled('status')) {
                $tasksQuery->where('status', $request->status);
            }
            $tasks = $tasksQuery->paginate(3);
            if ($request->ajax()) {
                $view = view('projects', ['tasks' => $tasks])->render();
                $pagination = $tasks->links('pagination::bootstrap-4')->toHtml();
                return response()->json(['table' => $view, 'pagination' => $pagination]);
            }
        } else {
            Log::warning('Unauthorized access to adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return abort(403, 'Unauthorized');
        }
    }
    public function projectcomplete(Request $request)
    {
        $user = Auth::user();
        if ($user->type == 'admin') {
            $query = Project::where('user_id', $user->id);
            if ($request->filled('completed')) {
                $query->where('status', 2);
            }
            if ($request->filled('hold')) {
                $query->where('status', 0);
            }

            if ($request->filled('going')) {
                $query->where('status', 1);
            }

            $tasks = $query->paginate(3);
            if ($request->ajax()) {
                $view = view('projects', ['tasks' => $tasks])->render();
                $pagination = $tasks->links('pagination::bootstrap-4')->toHtml();

                return response()->json(['table' => $view, 'pagination' => $pagination]);
            }
        } else {
            Log::warning('Unauthorized access to adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return abort(403, 'Unauthorized');
        }
    }

    public function getProjects(Request $request)
    {
        $user = Auth::user();
        if ($user->type == 'admin') {
            $tasks = Project::where('user_id', $user->id)->paginate(1);
            if ($request->ajax()) {
                $view = view('projects', ['tasks' => $tasks])->render();
                $pagination = $tasks->links('pagination::bootstrap-4')->toHtml();
                return response()->json(['table' => $view, 'pagination' => $pagination]);
            }
        } else {
            Log::warning('Unauthorized access to adminHome', [
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);
            return abort(403, 'Unauthorized');
        }
    }

    public function managerHome(): View
    {
        return view('managerHome');
    }
    public function chat(Request $request, $id)
    {
        return view('chat', [
            'id' => $id,
        ]);
    }

    // public function userchat(Request $request, $id)
    // {
    //     return view('userchat', [
    //         'id' => $id,
    //     ]);
    // }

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

    public function newpeople(Request $request)
    {
        $auth = Auth::user();

        try {
            $request->validate([
                'emails' => 'required|array',
                'usernames' => 'required|array',
            ]);

            $emails = $request->input('emails');
            $usernames = $request->input('usernames');

            foreach ($emails as $key => $email) {
                $user = new User();
                $user->email = $email;
                $user->name = $usernames[$key];
                $user->password = bcrypt($usernames[$key]);
                $user->type = 2;
                $user->added_by = $auth->id;
                $user->save();
            }
            return response()->json([
                'success' => true,
                'message' => 'People saved successfully',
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
                'message' => 'An error occurred while saving the users.',
                'errors' => [],
            ], 500);
        }
    }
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

    public function getProjectDetailsuser($projectId)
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

    public function newproject(Request $request)
    {
        $user = Auth::user();
        try {
            $request->validate([
                'project_name' => 'required',
                'folder_id' => 'required',
            ]);
            $Project = Project::findOrFail($request->input('project_name'));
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

    public function newteamuser(Request $request)
    {
        $user = Auth::user();
        try {
            $request->validate([
                'workerName.*' => 'required|string',
                'workerEmail.*' => 'required|email|unique:users,email',
                'workerDesignation.*' => 'required|string',
                'workerPhone.*' => 'required|string',
                'team_id' => 'required',
            ]);
            for ($i = 0; $i < count($request->input('workerName')); $i++) {
                $worker = new User();
                $worker->name = $request->input('workerName')[$i];
                $worker->email = $request->input('workerEmail')[$i];
                $worker->Designation = $request->input('workerDesignation')[$i];
                $worker->phone = $request->input('workerPhone')[$i];
                $worker->type = 0;
                $worker->added_by = $user->id;
                $worker->password = bcrypt($request->input('workerName')[$i]);
                $worker->save();
                $chat_request = new Chat_request;
                $chat_request->from_user_id = $user->id;
                $chat_request->to_user_id = $worker->id;
                $chat_request->status = 'Approve';
                $chat_request->save();
                $Teamuser = new TeamUser();
                $Teamuser->user_id = $worker->id;
                $Teamuser->team_id = $request->input('team_id');
                $Teamuser->admin_id = $user->id;
                $Teamuser->save();
            }
            return response()->json([
                'success' => true,
                'message' => 'People added to Team saved successfully',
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
    public function projectSave(Request $request)
    {
        $user = Auth::user();
        try {
            DB::beginTransaction();
            $request->validate([
                'projectName' => 'required|string|max:255',
                'projectDetails' => 'required|string',
                'projectCost' => 'required',
                'clientName' => 'required|string',
                'projectLocation' => 'required|string',
                'projectDueDate' => 'required|date',
                'workerName.*' => 'required|string',
                'workerEmail.*' => 'required|email|unique:users,email',
                'workerDesignation.*' => 'required|string',
                'workerPhone.*' => 'required|string',
                'projectAttachment.*' => 'nullable|file|max:4048',
                'folder_id' => 'nullable'
            ]);
            $project = new Project();
            $project->name = $request->input('projectName');
            $project->project_details = $request->input('projectDetails');
            $project->project_cost = $request->input('projectCost');
            $project->client_name = $request->input('clientName');
            $project->project_location = $request->input('projectLocation');
            $project->project_due_date = $request->input('projectDueDate');
            $project->status = $request->input('status');
            $project->user_id = $user->id;
            $project->folder_id = $request->input('folder_id');
            $project->project_code = $this->generateProjectCode();
            $addedFields = implode(', ', $request->input('newfield', []));
            $project->addedfields = $addedFields;
            $project->save();
            if ($project->status == 1) {
                $project->project_start_date = now();
            }
            $project->update();
            if ($request->hasFile('projectAttachment')) {
                foreach ($request->file('projectAttachment') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $file->storeAs('project_attachments', $fileName, 'public');
                    Storage::disk('public')->exists('project_attachments/' . $fileName);
                    $projectFile = new Projectfiles();
                    $projectFile->admin_id = $user->id;
                    $projectFile->project_id = $project->id;
                    $projectFile->project_attachment = $fileName;
                    $projectFile->save();
                }
            }
            $project->files_id = $projectFile->id;
            $project->update();
            for ($i = 0; $i < count($request->input('workerName')); $i++) {
                $worker = new User();
                $worker->name = $request->input('workerName')[$i];
                $worker->email = $request->input('workerEmail')[$i];
                $worker->Designation = $request->input('workerDesignation')[$i];
                $worker->phone = $request->input('workerPhone')[$i];
                $worker->type = 0;
                $worker->added_by = $user->id;
                $worker->password = bcrypt($request->input('workerName')[$i]);
                $worker->save();
                // Mail::to($worker->email)->send(new ProjectInvitation($worker->name, $project->project_code));
                $projectWorker = new ProjectWorker();
                $projectWorker->admin_id = $user->id;
                $projectWorker->user_id = $worker->id;
                $projectWorker->project_id = $project->id;
                $projectWorker->save();
                $chat_request = new Chat_request;
                $chat_request->from_user_id = $user->id;
                $chat_request->to_user_id = $worker->id;
                $chat_request->status = 'Approve';
                $chat_request->save();
            }
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Project saved successfully',
                'errors' => [],
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            $errors = $e->errors();
            Log::error('Validation failed: ' . json_encode($errors));
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('An error occurred: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving the project.',
                'errors' => [],
            ], 500);
        }
    }
    public static function generateProjectCode()
    {
        $prefix = 'PROJ';
        $datePart = now()->format('Ymd');
        $randomPart = mt_rand(1000, 9999);
        return $prefix . '-' . $datePart . '-' . $randomPart;
    }
    // admin
    public function codeverify(Request $request)
    {
        $user = Auth::user();
        return view('mail', ['user' => $user]);
    }


    public function codeverifypost(Request $request)
    {
        $user = Auth::user();
        try {
            $request->validate([
                'code1' => 'required|digits:1',
                'code2' => 'required|digits:1',
                'code3' => 'required|digits:1',
                'code4' => 'required|digits:1',
            ]);
            $enteredCode = $request->input('code1') .
                $request->input('code2') .
                $request->input('code3') .
                $request->input('code4');
            $userCode = $user->register_code;

            if ($enteredCode == $userCode) {
                $user->register_code = NULL;
                $user->update();
                return redirect('/admin/home');
            } else {
                return redirect()->back()->with('error', 'Incorrect verification code');
            }
        } catch (\Exception $e) {
            Log::error('Database error:', ['error' => $e->getMessage()]);
        }
    }

    public function workercodeverify(Request $request)
    {
        $user = Auth::user();
        return view('workermail', ['user' => $user]);
    }

    public function workercodeverifypost(Request $request)
    {
        $user = Auth::user();
        try {
            $request->validate([
                'code1' => 'required|digits:1',
                'code2' => 'required|digits:1',
                'code3' => 'required|digits:1',
                'code4' => 'required|digits:1',
            ]);
            $enteredCode = $request->input('code1') .
                $request->input('code2') .
                $request->input('code3') .
                $request->input('code4');
            $userCode = $user->register_code;
            if ($enteredCode == $userCode) {
                $user->register_code = NULL;
                $user->update();
                return redirect('/home');
            } else {
                return redirect()->back()->with('error', 'Incorrect verification code');
            }
        } catch (\Exception $e) {
            Log::error('Database error:', ['error' => $e->getMessage()]);
        }
    }

    function userchat()
    {
        if (Auth::check()) {

            return view('user_chat');
        }

        return redirect('login')->with('success', 'you are not allowed to access');
    }

    function adminchat()
    {
        if (Auth::check()) {
            return view('admin_chat');
        }

        return redirect('login')->with('success', 'you are not allowed to access');
    }

    function adminteamchat($projectId)
    {
        if (Auth::check()) {
            return view('adminteamchat', [
                'team_id' => $projectId,
            ]);
        }

        return redirect('login')->with('success', 'you are not allowed to access');
    }

    function admingroupchat($projectId)
    {
        if (Auth::check()) {
            return view('admingroupchat', [
                'Projectid' => $projectId,
            ]);
        }

        return redirect('login')->with('success', 'you are not allowed to access');
    }

    function usergroupchat($projectId)
    {
        if (Auth::check()) {
            return view('usergroupchat', [
                'Projectid' => $projectId,
            ]);
        }
        return redirect('login')->with('success', 'you are not allowed to access');
    }

    public function adminprofile(Request $request)
    {
        $user = Auth::user();
        return view('adminprofile', ['user' => $user]);
    }
    public function adminmeeting()
    {
        $user = Auth::user();
        $tasks = Project::where('user_id', $user->id)->get();
        $teams = Team::where('admin_team_id', $user->id)->get();
        $Meetings = Meeting::where('user_id', $user->id)
            ->with('team', 'project')
            ->paginate(10);
        return view('adminmeeting', [
            'Teams' => $teams,
            'Projects' => $tasks,
            'Meetings' => $Meetings,
        ]);
    }
    public function Pricing()
    {
        $user = Auth::user();
        $Plans = Plan::all();
        $PremiumUser = PremiumUser::where('user_id', $user->id)
                ->where('status', 1)
                ->first();
        return view('adminPricing', [
            'PremiumUser' => $PremiumUser,
            'Plans' => $Plans,
            'user' => $user,

        ]);
    }

    public function adminMeetingPost(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'meeting_name' => 'required|string|max:255',
            'meeting_date' => 'required|date',
            'meeting_start_time' => 'required|date_format:H:i',
            'meeting_end_time' => 'required|date_format:H:i|after:meeting_start_time',
        ]);
        $meeting = new Meeting();
        $meeting->meeting_name = $request->meeting_name;
        $meeting->meeting_date = $request->meeting_date;
        $meeting->meeting_start_time = $request->meeting_start_time;
        $meeting->meeting_end_time = $request->meeting_end_time;
        if ($request->has('team_id')) {
            $meeting->team_id = $request->team_id;
            $meeting->project_id = null;
        } elseif ($request->has('project_id')) {
            $meeting->project_id = $request->project_id;
            $meeting->team_id = null;
        } else {
            return response()->json(['message' => 'Either team_id or project_id must be provided'], 422);
        }

        $meeting->user_id = $user->id;
        $meeting->save();

        return response()->json(['message' => 'Meeting created successfully']);
    }

    public function adminvisitor(Request $request)
    {
        $user = Auth::user();
        return view('adminvisitor', ['user' => $user]);
    }
    public function adminvisitorsstore(Request $request)
    {
        $user = Auth::user();
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users'),
            ],
            'designation' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
        ]);
        $visitor = new User();
        $visitor->name = $validatedData['name'];
        $visitor->added_by = $user->id;
        $visitor->email = $validatedData['email'];
        $visitor->designation = $validatedData['designation'];
        $visitor->phone = $validatedData['phone'];
        $visitor->type = 2;
        $visitor->save();
        return response()->json($visitor);
    }

    public function adminvisitors()
    {
        $visitors = User::where('type', 2)->get();
        return response()->json($visitors);
    }

    public function adminvisitorsdelete($id)
    {
        $visitor = User::findOrFail($id);
        $visitor->delete();
        return response()->json(['message' => 'Visitor deleted successfully']);
    }
    public function saveprojects(Request $request)
    {

        return view('savedproject');
    }


    public function adminprofilepost(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'phone' => 'nullable|string|max:20',
            'Designation' => 'nullable|string|max:255',
            'user_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        if ($request->hasFile('user_image')) {
            $imagePath = $request->file('user_image')->store('profile', 'public');
            $user->user_image = Storage::url($imagePath);
        }
        $user->update([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => bcrypt($request->input('name')),
            'Designation' => $request->input('Designation'),
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function monthlyCompletedProjects()
    {
        $userId = auth()->id();
        $monthlyProjects = [];
        for ($i = 0; $i < 3; $i++) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->format('Y-m');

            $completedProjectsCount = Project::where('user_id', $userId)
                ->where('status', 2)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $monthlyProjects[$month] = $completedProjectsCount;
        }
        $response = [
            'months' => array_reverse(array_keys($monthlyProjects)),
            'completedProjects' => array_reverse(array_values($monthlyProjects)),
        ];

        return response()->json($response);
    }

    public function deleteFolder($id)
    {
        $folder = Folder::findOrFail($id);
        $folder->delete();
        return response()->json(['message' => 'Folder deleted successfully']);
    }

    public function ProjectView($id)
    {
        $project = Project::findOrFail($id);
        return view('projectview', ['task' => $project]);
    }
    public function updateFolder(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255'
        ]);
        $folder = Folder::findOrFail($id);
        $folder->name = $validatedData['name'];
        $folder->save();
        return response()->json(['message' => 'Folder updated successfully']);
    }
    public function getProjectCounts()
    {
        $ongoingCount = Project::where('status', 0)->count();
        $upcomingCount = Project::where('status', 1)->count();
        $completedCount = Project::where('status', 2)->count();
        $totalCount = Project::count();
        return response()->json([
            'ongoing_projects_count' => $ongoingCount,
            'upcoming_projects_count' => $upcomingCount,
            'completed_projects_count' => $completedCount,
            'total_projects_count' => $totalCount,
        ]);
    }

//debug routes

// public function addpackagedebug($id)
// {
//     $user = Auth::user();
//     $plan =Plan::findOrFail($id);
//     $planDetailsJson = json_encode($plan);
//     $PremiumUserPlan =new PremiumUserPlan();
//     $PremiumUserPlan->user_id = $user->id;
//     $PremiumUserPlan->plan_details = $planDetailsJson;
//     $PremiumUserPlan->save();
//     $PremiumUser =new PremiumUser();
//     $PremiumUser->user_id = $user->id;
//     $PremiumUser->buyed_plan_id = $PremiumUserPlan->id;
//     $PremiumUser->status = 1;
//     $PremiumUser->expires_at = $plan->expiry_date;
//     $PremiumUser->save();
//     return response()->json([
//         'Planjson' => $planDetailsJson,
//     ]);
// }

}
