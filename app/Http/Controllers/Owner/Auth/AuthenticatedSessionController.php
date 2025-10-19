<?php

namespace App\Http\Controllers\Owner\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthenticatedSessionController extends Controller
{
  public function create()
  {
    return view('owner.auth.login');
  }

  public function store(LoginRequest $request)
  {
    $request->authenticate();

    $request->session()->regenerate();

    return redirect()->intended(AppServiceProvider::OWNER_HOME);
  }

  public function destory(Request $request)
  {
    Auth::guard('owners')->logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/owner');
  }
}
