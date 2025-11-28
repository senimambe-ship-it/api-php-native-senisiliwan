<?php
namespace Src\Middlewares;use Src\Helpers\Response;use Src\Helpers\Jwt;
class AuthMiddleware {
    public static function user(array $cfg) {
        $hdr = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!preg_match('/Bearer\s+(.*)/', $hdr, $m)) {
            return Response::jsonError(401, 'Missing token'); }
        $jwt = $m[1];
        $pl = Jwt::verify($jwt, $cfg['app']['jwt_secret']);
        if (!$pl) {
            return Response::jsonError(401, 'Invalid/expired token');}
        return $pl;
    }
    public static function admin(array $cfg) {
        $pl = self::user($cfg);
        if (!$pl) return null;
        if (($pl['role'] ?? '') !== 'admin') {
            return Response::jsonError(403, 'Forbidden');
        }
        return $pl;
    }
}
