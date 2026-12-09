<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Spam trap for public storefront forms: they carry a hidden "website" field
 * (HoneypotField.vue) that people never see. Bots that fill it get the usual
 * "thanks" while nothing is stored or sent.
 */
class RejectHoneypot
{
    public const FIELD = 'website';

    public function handle(Request $request, Closure $next): Response
    {
        if (filled($request->input(self::FIELD))) {
            return back()->with('success', 'Thanks! We have received your request.');
        }

        return $next($request);
    }
}
