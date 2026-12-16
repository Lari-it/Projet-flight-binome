<?php
declare(strict_types=1);

class Reponse
{
    public static function ok($data, int $code = 200): void
    {
        Flight::json($data, $code);
    }

    public static function erreur(string $message, int $code): void
    {
        Flight::json(['erreur' => $message], $code);
    }
    public static function erreurV2(string $code, string $message, ?array $champs = null, int $httpStatus = 400): void
    {
        $response = [
            'erreur' => [
                'code' => $code,
                'message' => $message
            ]
        ];
        if ($champs !== null) {
            $response['erreur']['champs'] = $champs;
        }
        Flight::json($response, $httpStatus);
    }
}
