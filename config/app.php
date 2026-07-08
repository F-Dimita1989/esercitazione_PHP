<?php

$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

if ($baseUrl === '/') {
	$baseUrl = '';
}

define('BASE_URL', $baseUrl);