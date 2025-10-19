<?php

namespace App\Http\Middleware;

use App\Providers\AppServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
  private const GUARD_USER = 'users';
  private const GUARD_OWNER = 'owners';
  private const GUARD_ADMIN = 'admins';

  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   */
  public function handle(Request $request, Closure $next, string ...$guards): Response
  {
    $guards = empty($guards) ? [null] : $guards;

    foreach ($guards as $guard) {
      if (Auth::guard($guard)->check()) {
        // ガードごとに適切なダッシュボードへリダイレクト
        return match ($guard) {
          self::GUARD_OWNER => redirect(AppServiceProvider::OWNER_HOME),
          self::GUARD_ADMIN => redirect(AppServiceProvider::ADMIN_HOME),
          default => redirect(AppServiceProvider::HOME),
        };
      }
    }

    return $next($request);
  }
}
