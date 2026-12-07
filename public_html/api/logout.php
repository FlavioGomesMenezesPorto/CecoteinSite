<?php
require_once __DIR__ . '/../../app/config.php';

require_method('POST');
csrf_require_header();

$_SESSION = [];
session_destroy();

json_response(['status' => 'ok']);
