<?php
require_once __DIR__ . '/../../app/config.php';

require_method('GET');

json_response(['role' => $_SESSION[session_role_key()] ?? null]);
