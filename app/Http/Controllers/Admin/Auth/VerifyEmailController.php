<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class VerifyEmailController extends Controller
{
  /**
   * Mark the authenticated user's email address as verified.
   */
  public function __invoke(EmailVerificationRequest $request)
  {
    if ($request->user('admin')->hasVerifiedEmail()) {
      return redirect()->intended(AppServiceProvider::ADMIN_HOME . '?verified=1');
    }

    if ($request->user('admin')->markEmailAsVerified()) {
      event(new Verified($request->user('admin')));
    }

    return redirect()->intended(AppServiceProvider::ADMIN_HOME . '?verified=1');
  }
}
