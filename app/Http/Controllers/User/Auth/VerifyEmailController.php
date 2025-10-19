<?php

namespace App\Http\Controllers\User\Auth;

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
    if ($request->user('users')->hasVerifiedEmail()) {
      return redirect()->intended(AppServiceProvider::HOME . '?verified=1');
    }

    if ($request->user('users')->markEmailAsVerified()) {
      event(new Verified($request->user('users')));
    }

    return redirect()->intended(AppServiceProvider::HOME . '?verified=1');
  }
}
