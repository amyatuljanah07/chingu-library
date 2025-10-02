<?php

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;



class AuthController extends Controller
{
    public function showLoginByRole($role) {
        if(!in_array($role, ['Admin','Petugas','Anggota'])) abort(404);
        return view('auth.login', compact('role'));
    }

    public function login(Request $request) {
        $credentials = $request->only('username','password');
        $role = $request->input('role');

        $user = User::where('username', $credentials['username'])
                    ->where('role', $role)->first();

        if($user && Hash::check($credentials['password'], $user->password_hash)) {
            Auth::login($user);
            return redirect()->route('dashboard');
        }

        return back()->with('error','Username / Password salah')->with('role',$role);
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('home');
    }
}

