<?php

use Illuminate\Support\Facades\Route;
use App\Models\Transaction;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/login', fn() => view('login'))->name('login');

Route::post('/login', [AuthController::class, 'login']);


Route::get('/summary', [TransactionController::class, 'summary']);


Route::post('/trans', function (Request $request) {

    Transaction::create([
    'type' => $request->type,
    'amount' => $request->amount,
    'description' => $request->description,
    'user_id' => Auth::id(), // ⭐关键
]);

    return redirect('/trans')->with('success', 'Transaction added!');
});


Route::post('/register', function (Request $request) {

    if ($request->password !== $request->confirm_password) {
        return back()->with('error', 'Passwords do not match');
    }

    Users::create([
        'name' => $request->name,

    'email' => $request->email,

        'password' => Hash::make($request->password),
    ]);

    return redirect('/login');
});


Route::get('/trans',[TransactionController::class,'Add']);

Route::post('/profile', [UserController::class,'budget']);

Route::get('/profile', [UserController::class, 'index'])->middleware('auth');

Route::post('/receipt/scan', [TransactionController::class, 'scanReceipt']);

Route::get('/edit/{id}', function ($id) {

    $trans = Transaction::findOrFail($id);

    return view('edit', compact('trans'));
});

Route::post('/update/{id}', function (Request $request, $id) {

    $trans = Transaction::findOrFail($id);

    $trans->update([
        'type' => $request->type,
        'amount' => $request->amount,
        'description' => $request->description,
    ]);

    return redirect('/summary')->with('success', 'Updated successfully!');
});

Route::post('/delete/{id}', function (Request $request, $id) {

    $trans = Transaction::findOrFail($id);

    $trans->delete();

    return redirect('/summary')->with('success', 'deleted successfully!');
});


Route::get('/viewtrans',[TransactionController::class,'view']);
Route::get('pdf/report',[TransactionController::class,'generatereport']);
