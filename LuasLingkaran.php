<?php

namespace App\Math;

class LuasLingkaran {
    public const phi = 3.14;
    protected int $jari;

    public function __construct($IsiJari = 1) {
        $this->jari = $IsiJari;
    }

    public function tampil($nama) {
        $rumus = LuasLingkaran::phi * ($this->jari * $this->jari);
        echo "Lingkaran {$nama} Hasilnya adalah: {$rumus}";
    }

    public static function testing() {
        echo "<br/>";
        echo "ini dari static";
    }

    public function __destruct() {
        echo "dah ah cape";
        echo "<br/>";
    }
}

