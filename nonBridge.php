<?php

class LingkaranMerah {
    public function gambar() {
        echo "Gambar Lingkaran warna Merah\n";
    }
}

class LingkaranBiru {
    public function gambar() {
        echo "Gambar Lingkaran warna Biru\n";
    }
}

class PersegiMerah {
    public function gambar() {
        echo "Gambar Persegi warna Merah\n";
    }
}

class PersegiBiru {
    public function gambar() {
        echo "Gambar Persegi warna Biru\n";
    }
}

// Pemakaian
$shape = new LingkaranMerah();
$shape->gambar();