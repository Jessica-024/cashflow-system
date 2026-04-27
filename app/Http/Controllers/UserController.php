<?php


namespace App\Http\Controllers;
use App\Models\Users;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request; // ✅ 正确
class UserController extends Controller
{
 public function index()
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    return view('profile', compact('user'));
}
public function budget(Request $request)
{
    if (!Auth::check()) {
        return redirect('/login');
    }

    $user = Auth::user();

    $user->budget_limit = $request->input('budget');
    $user->save();

    return back()->with('success', 'Budget updated!');
}




}
