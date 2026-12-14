<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Autorise l'accès uniquement aux utilisateurs ayant l'un des rôles indiqués.
 * Exemple dans les routes : ->middleware('role:enseignant') ou 'role:admin,enseignant'
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Compte désactivé par l'administrateur : on le déconnecte
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Votre compte a été désactivé. Contactez l\'administrateur.',
            ]);
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Accès refusé : cette page est réservée à un autre rôle.');
        }

        return $next($request);
    }
}
