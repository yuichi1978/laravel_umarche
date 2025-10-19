<?php

namespace App\Http\Controllers\Owner\Auth;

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
    if ($request->user('owners')->hasVerifiedEmail()) {
      return redirect()->intended(AppServiceProvider::OWNER_HOME . '?verified=1');
    }

    if ($request->user('owners')->markEmailAsVerified()) {
      event(new Verified($request->user('owners')));
    }

    return redirect()->intended(AppServiceProvider::OWNER_HOME . '?verified=1');
  }
}
