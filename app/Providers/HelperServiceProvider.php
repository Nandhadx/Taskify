<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\PremiumUser;
use App\Models\PremiumUserPlan;

class HelperServiceProvider extends ServiceProvider
{
    public function register()
    {
    }
    public function boot()
    {
        if (!function_exists('isPremiumUser')) {
            function isPremiumUser()
            {
                $user = Auth::user();
                if ($user) {
                    $premiumUser = PremiumUser::where('user_id', $user->id)
                        ->where('status', 1)
                        ->first();

                    if ($premiumUser) {
                        return true;
                    }
                }

                return false;
            }
        }

        if (!function_exists('premiumpackage')) {
            function premiumpackage()
            {
                $user = Auth::user();
                if ($user) {
                    $premiumPackage = PremiumUserPlan::where('user_id', $user->id)
                        ->first();

                    return $premiumPackage;
                }
                return null;
            }
        }
    }
}
