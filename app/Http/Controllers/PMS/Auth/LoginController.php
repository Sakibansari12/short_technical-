<?php

namespace App\Http\Controllers\PMS\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Mail\ForgotPasswordEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;



class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('pms.dashboard');
        }
        return view('pms.auth.login');
    }



   

   

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {

            $user = Auth::guard('admin')->user();
            if ($user->status == 0) {

                Auth::guard('admin')->logout();
                return back()->withErrors(['email' => 'Your account is inactive.']);
            }
            Session::put('last_activity', time());
            session()->flash('success', 'You have logged in successfully!');
            $intendedUrl = Session::get('intended_url');
            Session::forget('intended_url');
            return redirect()->to($intendedUrl ?? route('pms.dashboard'));
            
            
            
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }


    public function logout()
    {
        Auth::guard('admin')->logout();
        Session::flush();
        return redirect()->route('pms.login')->with('success', 'You have been logged out.');
    }

   
}
