<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackVisitor
{
    public function handle(Request $request, \Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $this->shouldTrack($request, $response)) {
            return;
        }

        try {
            Visitor::query()->create([
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 1000, ''),
                'page_url' => Str::limit($request->url(), 255, ''),
                'referrer' => Str::limit(Str::before((string) $request->headers->get('referer'), '?'), 255, ''),
                'session_id' => $request->hasSession() ? hash_hmac('sha256', $request->session()->getId(), (string) config('app.key')) : null,
                'visited_at' => now(),
            ]);
        } catch (Throwable) {
            // Visitor analytics should never affect the page response.
        }
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $response->getStatusCode() >= 400) {
            return false;
        }

        if ($request->is('admin*', 'livewire*', 'build*', 'css*', 'js*', 'images*', 'storage*', 'favicon.ico', 'robots.txt', 'sitemap.xml')) {
            return false;
        }

        if (preg_match('/\.(?:css|js|map|png|jpe?g|gif|svg|webp|ico|txt|xml|woff2?|ttf|eot)$/i', $request->path())) {
            return false;
        }

        $contentType = (string) $response->headers->get('Content-Type');

        return str_contains($contentType, 'text/html');
    }
}
