<?php
require 'C:/PROJECT/External/System HR/hrms-system-web/vendor/autoload.php';
$start = 1795656000; // 2026-11-26 08:20 WIB
$elapsed = time() - (int) @file_get_contents(''.__DIR__.'/t0');
\Illuminate\Support\Carbon::setTestNow(\Illuminate\Support\Carbon::createFromTimestamp($start + max(0, $elapsed) % 3600, 'Asia/Jakarta'));
