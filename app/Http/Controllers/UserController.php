<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
//        $user = User::with('posts')->get(); this is the question
        $users = User::with(['posts'])->paginate(20);
        return response()->json($users);
    }
}
