<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Helper/functions.php';

use App\Controllers\CapsuleControllers;

$url = $_GET['url'] ?? 'mur';

$capsuleControllers = new CapsuleControllers();

match ($url) {
    'mur' => $capsuleControllers->mur(),
    'detail' => $capsuleControllers->detail(),
    'creer' => $capsuleControllers->creer(),
    default => $capsuleControllers->pageErreur(),
};
