<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // if not log in then redirect to the login page
        if (!Auth::check()) {
            return redirect()->route('userlogin');
        }

        $userRole = Auth::user()->role;


        if (!in_array($userRole, $roles)) {

            if ($userRole === 'admin') {
                return redirect('/admin/dashboard')->with('error', 'Admins cannot access this area.');
            } elseif ($userRole === 'seller') {
                return redirect()->route('SellerHome')->with('error', 'Unauthorized access.');
            } else {
                return redirect()->route('UserHome')->with('error', 'Unauthorized access.');
            }
        }

        return $next($request);
    }
}
