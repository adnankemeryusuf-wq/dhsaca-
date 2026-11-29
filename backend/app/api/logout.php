<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
Auth::logout();
json_out(['message' => 'Signed out.']);
