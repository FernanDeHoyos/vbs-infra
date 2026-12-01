<?php

use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$site = dirname(__DIR__);
$shared = $site.'/vbs-app';
$state = $site.'/.vbs-deploy';
$pointer = $state.'/current';
$release = trim(@file_get_contents($pointer) ?: '');
$valid = preg_match('/\A[a-f0-9]{40}-[0-9]+-[0-9]+\z/', $release) === 1;
$base = $valid ? $state.'/releases/'.$release : $shared;

if (is_file($maintenance = $shared.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $base.'/vendor/autoload.php';

$app = require $base.'/bootstrap/app.php';
$app->useEnvironmentPath($shared);
$app->useStoragePath($shared.'/storage');
$app->usePublicPath(__DIR__);

if ($valid) {
    $app->booted(function () use ($app, $release): void {
        $app->make(Vite::class)->useManifestFilename("manifest-{$release}.json");
    });

    header('X-VBS-Release: '.$release);
}

$app->handleRequest(Request::capture());
