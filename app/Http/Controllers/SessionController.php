<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function store(Request $request)
    {
        // dd($request->all());
        $validation = $request->validate([
            'name'     => 'required',
            'email'    => 'required|email:exists,users',
            'phone'    => 'required|numeric',
            'password' => 'required|min:8',

        ]);

        $user = User::create([
            'name'     => $validation['name'],
            'email'    => $validation['email'],
            'phone'    => $validation['phone'],
            'password' => $validation['password'],
        ]);
        // dd($user);
        Auth::login($user);

        return redirect()->route('dashboard');
    }
    public function login()
    {
        return view('login');

    }
    public function loginUser(Request $request)
    {
        // dd('login');

        $validate = $request->validate(
            [
                'email'    => 'required|email:exists,users',
                'password' => 'required|min:8'
            ]
            // [
            //    'password' => 'password not match'
            // ]

        );
        if (Auth::attempt($validate)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');

        } else {
            throw ValidationException::withMessages([
                'email' => 'those credentials doesnt match',
            ]);
        }
    }
    public function logOut(){
        // dd('logout success');
        Auth::logout();
        return redirect()->route('login');
    }
}
