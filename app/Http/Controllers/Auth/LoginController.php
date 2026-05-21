<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Override method authenticated
     * Method ini otomatis dipanggil setelah login berhasil
     * Redirect berdasarkan role user
     */
    protected function authenticated(Request $request, $user)
    {
        // Cek role dari database
        if ($user->roles == 'admin') {
            // Kalau admin -> ke dashboard admin
            return redirect('/admin/dashboard');
        } else {
            // Kalau customer -> ke dashboard customer
            return redirect('/dashboard');
        }
    }
}