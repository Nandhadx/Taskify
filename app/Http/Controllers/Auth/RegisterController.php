<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use App\Models\PersonalAccess;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationConfirmation;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    // use RegistersUsers;
    // protected $redirectTo = RouteServiceProvider::HOME;
    // public function __construct()
    // {
    //     $this->middleware('guest');
    // }
    // protected function validator(array $data)
    // {
    //     return Validator::make($data, [
    //         'name' => ['required', 'string', 'max:255'],
    //         'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
    //         'Designation' => ['required', 'string'],
    //     ]);
    // }
    // protected function create(array $data)
    // {
    //     return User::create([
    //         'name' => $data['name'],
    //         'email' => $data['email'],
    //         'Designation' => $data['email'],
    //     ]);
    // }


    protected function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users|max:255',
            'Designation' => 'required|string|max:255',
        ]);
        $register_code = $this->generateRandomCode();
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'Designation' => $request->input('Designation'),
            'register_code' => $register_code,
            'password' => bcrypt($request->input('name')),
            'type' => '1',
        ]);
        // Mail::to($user->email)->send(new RegistrationConfirmation($user->email, $register_code));
        if (auth()->attempt(array('email' => $user->email, 'password' => $request->input('name')))) {
            $tokenuser = $this->generateToken();
            $user->token = $tokenuser;
            $user->update();
            $token = $this->generateToken();
            $PersonalAccess = new PersonalAccess;
            $PersonalAccess->user_id = $user->id;
            $PersonalAccess->token = $token;
            $PersonalAccess->save();
            if (auth()->user()->type == 'admin') {
                return redirect()->route('admin.codeverify');
            } else if (auth()->user()->type == 'manager') {
                return redirect()->route('manager.home');
            } else {
                return redirect()->route('home');
            }
        }
    }
    protected function adminsignin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);
        try {
            $register_code = $this->generateRandomCode();
            $user = User::where('email', $request->input('email'))->first();
            Log::error('User: ' . $user);
            if ($user) {
                $user->register_code = $register_code;
                $user->update();
                // Mail::to($user->email)->send(new RegistrationConfirmation($user->email, $register_code));
                if (auth()->attempt(['email' => $user->email, 'password' => $user->name])) {
                    $tokenuser = $this->generateToken();
                    $user->register_code = $register_code;
                    $user->token = $tokenuser;
                    $user->update();
                    Log::error('reachedaftersuth');
                    $token = $this->generateToken();
                    $PersonalAccess = new PersonalAccess;
                    $PersonalAccess->user_id = $user->id;
                    $PersonalAccess->token = $token;
                    $PersonalAccess->save();
                    if (auth()->user()->type == 'admin') {
                        return redirect()->route('admin.codeverify');
                    } elseif (auth()->user()->type == 'manager') {
                        return redirect()->route('manager.home');
                    } else {
                        return redirect()->route('home');
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('Error in adminsignin: ' . $e->getMessage());
        }
    }
    function generateToken($length = 32)
    {
        return bin2hex(random_bytes($length));
    }


    protected function workersignin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        try {
            $register_code = $this->generateRandomCode();
            $user = User::where('email', $request->input('email'))->first();
            Log::error('User: ' . $user);
            if ($user) {
                $user->register_code = $register_code;
                $user->update();
                // Mail::to($user->email)->send(new RegistrationConfirmation($user->email, $register_code));
                if (auth()->attempt(['email' => $user->email, 'password' => $user->name])) {
                    $tokenuser = $this->generateToken();
                    $user->register_code = $register_code;
                    $user->token = $tokenuser;
                    $user->update();
                    Log::error('reachedaftersuth');
                    $token = $this->generateToken();
                    $PersonalAccess = new PersonalAccess;
                    $PersonalAccess->user_id = $user->id;
                    $PersonalAccess->token = $token;
                    $PersonalAccess->save();
                    if (auth()->user()->type == 'user') {
                        return redirect()->route('user.workercodeverify');
                    } else {
                        return redirect()->route('home');
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('Error in workersignin: ' . $e->getMessage());
        }
    }

    protected function visitorsignup(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        try {
            $register_code = $this->generateRandomCode();
            $user = User::where('email', $request->input('email'))->first();
            Log::error('User: ' . $user);
            if ($user) {
                $user->register_code = $register_code;
                $user->update();
                // Mail::to($user->email)->send(new RegistrationConfirmation($user->email, $register_code));
                if (auth()->attempt(['email' => $user->email, 'password' => $user->name])) {
                    $user->register_code = $register_code;
                    Log::error('reachedaftersuth');
                    $token = $this->generateToken();
                    $PersonalAccess = new PersonalAccess;
                    $PersonalAccess->user_id = $user->id;
                    $PersonalAccess->token = $token;
                    $PersonalAccess->save();
                    if (auth()->user()->type == 'manager') {
                        return redirect()->route('login.visitor');
                    } else {
                        return redirect()->route('home');
                    }
                }
            }

        } catch (\Exception $e) {
            Log::error('Error in Visitorsignin: ' . $e->getMessage());
        }
    }

    protected function generateRandomCode()
    {
        return rand(1000, 9999);
    }
}
