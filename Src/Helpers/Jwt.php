<?php
namespace Src\Helpers;
class Jwt {
    public static function base64url($data){
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '='); }
    public static function sign(array $payload, string $secret, string $alg = 'HS256'){
        $header = [
            'typ' => 'JWT',
            'alg' => $alg  ];
        $segments = [];
        $segments[] = self::base64url(json_encode($header));
        $segments[] = self::base64url(json_encode($payload));
        $signature = hash_hmac('sha256', implode('.', $segments), $secret, true);
        $segments[] = self::base64url($signature);
        return implode('.', $segments);}
    public static function verify(string $jwt, string $secret){
        $parts = explode('.', $jwt);
        if(count($parts) != 3) return null;
        list($h, $b, $s) = $parts;
        $check = hash_hmac('sha256', $h.'.'.$b, $secret, true);
        if(!hash_equals($check, base64_decode(strtr($s, '-_', '+/')))){
            return null;  }
        $payload = json_decode(base64_decode(strtr($b, '-_', '+/')), true);
        if(isset($payload['exp']) && time() > $payload['exp']){
            return null; }
        return $payload;
    }
}
