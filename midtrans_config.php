<?php
require_once 'vendor/autoload.php';

define('MIDTRANS_SERVER_KEY', 'SB-Mid-server-XXXX');
define('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-XXXX');

\Midtrans\Config::$serverKey = MIDTRANS_SERVER_KEY;
\Midtrans\Config::$isProduction = false;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;