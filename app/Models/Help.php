<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\PremiumUser;
use App\Models\PremiumUserPlan;
use App\Models\Folder;
use App\Models\Project;
use App\Models\TeamUser;
use App\Models\Team;
use App\Models\Projectfiles;
use App\Models\User;
use App\Models\Meeting;
use App\Models\ProjectWorker;

class Help extends Model
{
    use HasFactory;

    public static function isPremiumUser($user = null)
    {
        if (!$user) {
            $user = Auth::user();
        }

        if ($user) {
            $premiumUser = PremiumUser::where('user_id', $user->id)
                ->where('status', 1)
                ->first();

            return $premiumUser ? true : false;
        }

        return false;
    }

    public static function premiumpackage($user = null)
    {
        if (!$user) {
            $user = Auth::user();
        }
        if (self::isPremiumUser($user)) {
            $premiumPackage = PremiumUserPlan::where('user_id', $user->id)->first();
            if ($premiumPackage) {
                $premiumPackage->plan_details = json_decode($premiumPackage->plan_details);
            }
            return $premiumPackage;
        }
        return null;
    }

    public static function AllCount($user = null)
    {
        if (!$user) {
            $user = Auth::user();
        }
        if (self::isPremiumUser($user)) {
            $Countproject = Project::where('user_id', $user->id)->count();
            $CountFolder = Folder::where('user_id', $user->id)->count();
            $CountTeam = Team::where('admin_team_id', $user->id)->count();
            $CountProjectWorker = ProjectWorker::where('admin_id', $user->id)->count();
            $CountTeamUser = TeamUser::where('admin_id', $user->id)->count();

            return [
                'projectCount' => $Countproject,
                'folderCount' => $CountFolder,
                'teamCount' => $CountTeam,
                'projectWorkerCount' => $CountProjectWorker,
                'teamUserCount' => $CountTeamUser
            ];

        }

    }
}

