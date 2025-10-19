<?php

namespace App\Http\Controllers\Owner\Auth;

use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ConfirmablePasswordController extends Controller
{
  public function show(Request $request)
  {
    return view('owner.auth.confirm-password');
  }

  public function store(Request $request)
  {
    if (! Auth::guard('owner')->validate([
      'email' => $request->user()->email,
      'password' => $request->password,
    ])) {
      throw ValidationException::withMessages([
        'password' => __('auth.password'),
      ]);
    }


    $request->session()->put('auth.password_confirmed_at', time());

    return redirect()->intended(AppServiceProvider::OWNER_HOME);
  }
}
