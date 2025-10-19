<?php

namespace App\Http\Controllers\Owner\Auth;

use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request)
    {
        if ($request->user('owners')->hasVerifiedEmail()) {
            return redirect()->intended(AppServiceProvider::OWNER_HOME);
        }

        $request->user('owners')->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
