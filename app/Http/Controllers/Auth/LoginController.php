<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(Request $request)
    {
        
        if($request->email=="admin@bnu.edu.pk"){
            session(['Login_Role' => 'Admin']);
            return view('admin.dashboard');
        }else if($request->email=="hr@bnu.edu.pk"){
            session(['Login_Role' => 'Manager']);
           return view('manager.dashboard');
        }else if($request->email=="faculty@bnu.edu.pk"){
            session(['Login_Role' => 'Faculty']);
           return view('faculty.dashboard');
        }else if($request->email=="hod@bnu.edu.pk"){
            session(['Login_Role' => 'Department']);
           return view('department.dashboard');
        }else if($request->email=="dean@bnu.edu.pk"){
            session(['Login_Role' => 'Dean']);
           return view('dean.dashboard');
        }else if($request->email=="qa@bnu.edu.pk"){
            session(['Login_Role' => 'Quality']);
           return view('quality.dashboard');
        }else if($request->email=="finance@bnu.edu.pk"){
            session(['Login_Role' => 'Finance']);
           return view('finance.dashboard');
        }
        
        
    }

   

}
