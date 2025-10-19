<?php

namespace App\Http\Controllers\Admin\Auth;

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
    return $request->user('admin')->hasVerifiedEmail()
      ? redirect()->intended(AppServiceProvider::ADMIN_HOME)
      : view('admin.auth.verify-email');
  }
}
