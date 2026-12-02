<?php
/* ===== MODUL 5 dan 6: OOP (class, constructor, inheritance, polymorphism) ===== */
class Lokasi {
    protected $nama;
    protected $deskripsi;
    public function __construct($nama, $deskripsi) { $this->nama = $nama; $this->deskripsi = $deskripsi; }
    public function getNama()      { return $this->nama; }
    public function getDeskripsi() { return $this->deskripsi; }
    public function getKategori()  { return "Lokasi"; }          // akan ditimpa class turunan
}
class Fakultas  extends Lokasi { public function getKategori() { return "Akademik"; } }
class Fasilitas extends Lokasi { public function getKategori() { return "Fasilitas Umum"; } }

/* ===== MODUL 7: STACK (LIFO) dan QUEUE (FIFO) ===== */
class Tumpukan {   // Stack: yang terakhir masuk, keluar duluan
    private $isi;
    public function __construct($isi = []) { $this->isi = $isi; }
    public function push($data) { if (count($this->isi) >= BATAS) array_shift($this->isi); $this->isi[] = $data; }
    public function pop()       { return array_pop($this->isi); }
    public function semua()     { return $this->isi; }
}
class Antrean {    // Queue: yang pertama masuk, keluar duluan
    private $isi;
    public function __construct($isi = []) { $this->isi = $isi; }
    public function enqueue($data) { if (count($this->isi) < BATAS && !in_array($data, $this->isi)) $this->isi[] = $data; }
    public function dequeue()      { return array_shift($this->isi); }
    public function semua()        { return $this->isi; }
}