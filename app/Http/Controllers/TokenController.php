<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PersonalAccess;
class TokenController extends Controller
{
    public function getTokenCount()
    {
        $tokenCount = PersonalAccess::where('user_id', auth()->user()->id)->count();

        return response()->json(['count' => $tokenCount]);
    }

    public function logoutUser()
    {
        auth()->logout();
        return response()->json(['message' => 'Logout successful']);
    }
    public function logoutall()
    {
        $user_id = auth()->user()->id;
        PersonalAccess::where('user_id', $user_id)->delete();
        auth()->logout();
        return redirect()->route('login.admin')->with('message', 'Logout successful');
    }
}
