<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request; // MUHIM

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';


    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin' || $user->role === 'director') {

            return redirect()->route('admin.dashboard');

        }

        return redirect()->route('home.page');
    }


    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
