<?php
require_once 'vendor/autoload.php';

session_start();

$client = new Google_Client();

// 🔐 Paste your real credentials here
$client->setClientId('102068669851-8ilk36hjtg2svpqmgm2o6ujjr31ujibk.apps.googleusercontent.com');
$client->setClientSecret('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');

$client->setRedirectUri('http://localhost/supportApp/callback.php');

// Request basic profile + email
$client->addScope("email");
$client->addScope("profile");

