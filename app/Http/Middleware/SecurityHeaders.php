<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gắn các HTTP Security Header bảo vệ toàn website:
 * - Strict CSP dùng cryptographic nonce cho mọi trang công khai (không dùng unsafe-inline)
 * - HSTS & Secure Cookie khi truy cập qua HTTPS (Cloudflare / production)
 * - Chống Clickjacking, MIME-sniffing, rò rỉ Referer & ẩn X-Powered-By
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        View::share('cspNonce', $nonce);

        if ($request->isSecure()) {
            config(['session.secure' => true]);
        }

        /** @var Response $response */
        $response = $next($request);

        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }
        $response->headers->remove('X-Powered-By');

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');

        $adminPath = trim((string) config('cloudinary.admin_path', 'quan-tri-noi-bo-kv'), '/');
        $isAdmin = $adminPath !== '' && str_starts_with(ltrim($request->path(), '/'), $adminPath);

        $scriptSrc = $isAdmin
            ? "'self' 'unsafe-inline'"
            : "'self' 'nonce-{$nonce}'";

        $response->headers->set(
            'Content-Security-Policy',
            "default-src 'self'; "
            . "script-src {$scriptSrc}; "
            . "object-src 'none'; "
            . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; "
            . "font-src 'self' data: https://fonts.gstatic.com; "
            . "img-src 'self' data: blob: https:; "
            . "media-src 'self' https:; "
            . "connect-src 'self'; "
            . "frame-ancestors 'self'; "
            . "base-uri 'self'; "
            . "form-action 'self'"
        );

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
            $cookies = $response->headers->getCookies();
            if (! empty($cookies)) {
                $response->headers->remove('Set-Cookie');
                foreach ($cookies as $c) {
                    $response->headers->setCookie(new Cookie(
                        $c->getName(),
                        $c->getValue(),
                        $c->getExpiresTime(),
                        $c->getPath(),
                        $c->getDomain(),
                        true,
                        $c->isHttpOnly(),
                        $c->isRaw(),
                        $c->getSameSite()
                    ));
                }
            }
        }

        if ($isAdmin) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        } else {
            $response->headers->set('X-Robots-Tag', 'index, follow, max-image-preview:large');
        }

        return $response;
    }
}
