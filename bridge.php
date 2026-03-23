<?php

// =====================
// Implementor (Warna)
// =====================
interface Warna {
    public function applyWarna();
}

class Merah implements Warna {
    public function applyWarna() {
        echo "warna Merah";
    }
}

class Biru implements Warna {
    public function applyWarna() {
        echo "warna Biru";
    }
}

// =====================
// Abstraction (Bentuk)
// =====================
abstract class Bentuk {
    protected $warna;

    public function __construct(Warna $warna) {
        $this->warna = $warna;
    }

    abstract public function gambar();
}

// =====================
// Refined Abstraction
// =====================
class Lingkaran extends Bentuk {
    public function gambar() {
        echo "Gambar Lingkaran dengan ";
        $this->warna->applyWarna();
        echo "\n";
    }
}

class Persegi extends Bentuk {
    public function gambar() {
        echo "Gambar Persegi dengan ";
        $this->warna->applyWarna();
        echo "\n";
    }
}

// =====================
// Pemakaian
// =====================
$lingkaranMerah = new Lingkaran(new Merah());
$lingkaranMerah->gambar();

$persegiBiru = new Persegi(new Biru());
$persegiBiru->gambar();

$lingkaranBiru = new Lingkaran(new Biru());
$lingkaranBiru->gambar();