<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    public function login(Request $request)
    {
        $message = [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ];

        $this->validate($request, [
            'email' => 'required',
            'password' => 'required',
        ], $message);

        $email = $request->email;
        $pass = $request->password;
        $remember = $request->boolean('remember');

        if (Auth::attempt(['email' => $email, 'password' => $pass, 'level' => 'administrator'], $remember)) {
            $request->session()->regenerate();
            Session::flash('success', 'Welcome '.Auth::user()->name);

            return redirect()->to('/admin');
        } elseif (Auth::attempt(['email' => $email, 'password' => $pass, 'level' => 'petugas'], $remember)) {
            $request->session()->regenerate();
            Session::flash('success', 'Welcome '.Auth::user()->name);

            return redirect()->to('/admin');
        } elseif (Auth::attempt(['email' => $email, 'password' => $pass, 'level' => 'masyarakat'], $remember)) {
            $request->session()->regenerate();
            Session::flash('success', 'Welcome '.Auth::user()->name);

            return redirect()->to('/');
        }

        return redirect()->back()
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'Email, password, atau level akun tidak sesuai.');
    }
}
