<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;

class EmailVerificationPromptController extends Controller
{
  /**
   * Display the email verification prompt.
   */
  public function __invoke(Request $request)
  {
    return $request->user('users')->hasVerifiedEmail()
      ? redirect()->intended(AppServiceProvider::HOME)
      : view('user.auth.verify-email');
  }
}
