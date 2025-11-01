<?php

require_once('./LuasLingkaran.php');

use App\Math\LuasLingkaran;

$Lingkaran = new LuasLingkaran(5);
//$Lingkaran->jari = 5;
$Lingkaran->tampil('roda');//panggil method tampil

LuasLingkaran::testing();