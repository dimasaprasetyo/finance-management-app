<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function doLogin(LoginRequest $request)
    {
        $result = app('LoginService')->execute($request->all());

        if ($result['error'] === null && $result['response_code'] === 200) {

            Auth::attempt($request->only('email', 'password'));
            $request->session()->regenerate();

            return redirect()->route('dashboard-analytics');
        } else {

            $errorMessage = $result['message'];
            return $errorMessage;

            return redirect()
                ->back()
                ->withInput($request->only('email'))
                ->with('error', $errorMessage);
        }
    }
}
