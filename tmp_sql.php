<?php
require 'vendor/autoload.php';
\ = require 'bootstrap/app.php';
\->boot();
\ = DB::connection()->getPdo();
\ = file_get_contents('E:/londo_repos/crmmundoverde-master/database/migrations/2026_05_16_172602_create_provinces_table.php');
echo \->exec(\) ? 'OK' : 'FAIL';
