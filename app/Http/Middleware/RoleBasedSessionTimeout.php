<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleBasedSessionTimeout
{
    public function handle(Request $request, Closure $next)
    {
        $timeouts = [
            'super_admin' => 20,
            'admin'       => 20,
            'alumni'      => 120, // default
        ];

        $user = null;
        $role = null;
        $guard = null;

        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            $role = $user->role; 
            $guard = 'web';
        } elseif (Auth::guard('alumni')->check()) {
            $user = Auth::guard('alumni')->user();
            $role = 'alumni';
            $guard = 'alumni';
        }

        if ($user) {
            $timeout = $timeouts[$role] ?? 120;

            $lastActivity = session('last_activity_time');
            if ($lastActivity && (time() - $lastActivity) > ($timeout * 60)) {
                Auth::guard($guard)->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Sesi Anda telah berakhir karena tidak ada aktivitas selama ' . $timeout . ' menit.');
            }

            session(['last_activity_time' => time()]);
        }

        return $next($request);
    }
}
