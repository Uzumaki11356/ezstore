<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;

class AdminLoginController extends Controller
{

    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {

        $admin=Admin::where('username',$request->username)

        ->where('password',$request->password)

        ->first();

        if($admin){

            session(['admin'=>$admin->id]);

            return redirect('/admin/dashboard');

        }

        return back()

        ->with('error','Wrong Username or Password');

    }

    public function logout()
    {

        session()->forget('admin');

        return redirect('/');

    }

}
