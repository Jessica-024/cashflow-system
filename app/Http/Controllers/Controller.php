<?php
namespace App\Http\Controllers;
use Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


abstract class Controller
{
     public function index()
    {
        return view('index');
    }
       public function Userstore(Users $table)
{
        $table->name();
        $table->string('email'); // income or expense
        $table->string('password');
        $table->timestamps();
}
}
