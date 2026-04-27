<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

public function logout(Request $request)
{
    Auth::logout(); // 🔥 清除 login session

    $request->session()->invalidate(); // 清 session
    $request->session()->regenerateToken(); // 防 CSRF

    return redirect('/login');
}

public function login(Request $request)
{
    $user = Users::where('email', $request->email)
        ->orWhere('name', $request->email)
        ->first();

    if ($user && Hash::check($request->psw, $user->password)) {

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/summary'); // 改这里

        }

    return back()->with('error', 'Invalid login');
}}
