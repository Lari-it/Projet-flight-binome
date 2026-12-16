<?php
declare(strict_types=1);

class ApiVersionMiddleware
{
    public function before(): void
    {
        $url = Flight::request()->url;
        $version = null;

        if ($url === '/api/v1' || str_starts_with($url, '/api/v1/')) {
            $version = '1';
        } elseif ($url === '/api/v2' || str_starts_with($url, '/api/v2/')) {
            $version = '2';
        }

        if ($version !== null) {
            Flight::response()->header('X-API-Version', $version);
        }
    }
}
