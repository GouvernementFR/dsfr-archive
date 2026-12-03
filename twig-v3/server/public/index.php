<?php

use App\Kernel;
use App\Release\DsfrRelease;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

require_once dirname(__DIR__).'/vendor/autoload_runtime.php';

return function (array $context, Request $request) {
    $appEnv = $context['APP_ENV'] ?? '';
    if ($appEnv === '') {
        $appEnv = 'dev';
    }
    $appDebug = array_key_exists('APP_DEBUG', $context) ? (bool) $context['APP_DEBUG'] : false;
    $context['APP_ENV'] = $appEnv;

    try {
        $release = DsfrRelease::resolve(dirname(__DIR__), $context, $request);
    } catch (HttpExceptionInterface $exception) {
        $headers = [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'no-store',
        ];
        $origin = $context['CORS_ALLOW_ORIGIN_'.strtoupper($appEnv)] ?? '';
        if ($origin !== '') {
            $headers['Access-Control-Allow-Origin'] = $origin;
        }

        return new Response($exception->getMessage(), $exception->getStatusCode(), $headers);
    }

    return new Kernel($appEnv, $appDebug, $release);
};
