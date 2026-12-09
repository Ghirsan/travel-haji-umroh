<?php

namespace App\Http\Middleware;

use App\Models\AgentProfile;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CaptureReferralCode
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ref = $request->query('ref');

        if (is_string($ref) && filled($ref)) {
            $normalized = strtoupper(trim($ref));
            $exists = AgentProfile::query()
                ->where('referral_code', $normalized)
                ->where('is_active', true)
                ->exists();

            if ($exists) {
                $request->session()->put('referral_code', $normalized);
            }
        }

        return $next($request);
    }
}
