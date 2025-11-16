<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);
        $user = User::where('email',$request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error','Invalid credentials');
        }
        // store session
        $request->session()->put('admin_id', $user->id);
        $request->session()->put('admin_name', $user->full_name ?? $user->email);
        return redirect('/admin/dashboard');
    }

    public function logout(Request $request) {
        $request->session()->forget(['admin_id','admin_name']);
        return redirect('/login')->with('success','Logged out');
    }
}
