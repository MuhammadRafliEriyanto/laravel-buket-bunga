<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // Method index untuk menampilkan dashboard user
    public function index()
    {
        return view('user.dashboard'); // pastikan view user/dashboard.blade.php ada
    }
}
