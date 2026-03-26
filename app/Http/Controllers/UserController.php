<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //

    public function index()
    {
        return "Hello Users";
    }

    public function profile($id)
    {
        return view('profile', ['id' => $id]);
    }
}
