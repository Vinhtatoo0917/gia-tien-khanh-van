<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tường lửa ứng dụng nhẹ (WAF):
 * Chặn tức thì các bot quét lỗ hổng (.env, .git, wp-admin, phpmyadmin...),
 * tấn công dò đường dẫn (../) và chuỗi SQLi / XSS phổ biến trước khi chạm vào database.
 */
class BlockSuspiciousRequests
{
    private const BLOCKED_PATHS = [
        '.env', '.git', '.htaccess', '.htpasswd', 'wp-admin', 'wp-login', 'wp-content',
        'xmlrpc.php', 'phpmyadmin', 'pma', 'adminer', 'composer.json', 'composer.lock',
        'package.json', 'vendor/', 'storage/', 'artisan', 'server-status', 'cgi-bin',
    ];

    private const BAD_PATTERNS = [
        '../', '..\\', '%2e%2e', '<script', 'javascript:', 'union select',
        'union all select', 'information_schema', 'sleep(', 'benchmark(',
        'eval(', 'base64_decode(', 'php://', 'expect://',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $path = strtolower(ltrim($request->path(), '/'));

        foreach (self::BLOCKED_PATHS as $blocked) {
            if ($path === $blocked || str_starts_with($path, $blocked) || str_contains($path, '/' . $blocked)) {
                abort(403, 'Truy cập bị từ chối.');
            }
        }

        $rawTarget = strtolower(urldecode($request->getRequestUri()));
        foreach (self::BAD_PATTERNS as $pattern) {
            if (str_contains($rawTarget, $pattern)) {
                abort(403, 'Yêu cầu không hợp lệ.');
            }
        }

        return $next($request);
    }
}
