<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request;
class RoleMiddleware {
    public function handle(Request $request, Closure $next, string ...$roles) {
        $user = $request->user();
        if (!$user || !$user->is_active || !in_array($user->role, $roles, true)) abort(403, 'Access denied for your role.');
        return $next($request);
    }
}
