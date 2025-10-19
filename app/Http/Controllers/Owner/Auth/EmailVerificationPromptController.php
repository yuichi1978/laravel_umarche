<?php

namespace App\Http\Controllers\Owner\Auth;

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
    return $request->user('owners')->hasVerifiedEmail()
      ? redirect()->intended(AppServiceProvider::OWNER_HOME)
      : view('owner.auth.verify-email');
  }
}
