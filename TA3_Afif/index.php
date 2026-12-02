<?php
session_start();

/* ===== MODUL 1: VARIABEL, KONSTANTA, ARRAY ===== */
const BATAS = 5;   // maksimal isi riwayat dan agenda

// nama lokasi => [nama class, deskripsi]
$dataLokasi = [
    'Gerbang Utama'               => ['Fasilitas', 'Pintu masuk utama kampus Undip Tembalang.'],
    'Rektorat'                    => ['Fasilitas', 'Gedung Widya Puraya, pusat administrasi.'],
    'Perpustakaan Pusat'          => ['Fasilitas', 'Koleksi buku dan ruang baca mahasiswa.'],
    'Masjid Kampus'               => ['Fasilitas', 'Pusat kegiatan ibadah di kampus.'],
    'Stadion Undip'               => ['Fasilitas', 'Fasilitas olahraga dan lapangan atletik.'],
    'Fakultas Teknik'             => ['Fakultas',  'Kawasan perkuliahan dan laboratorium teknik.'],
    'Departemen Teknik Komputer'  => ['Fakultas',  'Tempat praktikum Pemrograman Dasar berlangsung.'],
    'Fakultas Ekonomika & Bisnis' => ['Fakultas',  'Gedung perkuliahan FEB Undip.'],
];
// [lokasi A, lokasi B, jarak meter]. Jarak ini perkiraan, ganti dengan data Google Maps.
$dataJalan = [
    ['Gerbang Utama', 'Rektorat', 300], ['Rektorat', 'Perpustakaan Pusat', 250],
    ['Rektorat', 'Masjid Kampus', 400], ['Perpustakaan Pusat', 'Fakultas Teknik', 500],
    ['Perpustakaan Pusat', 'Fakultas Ekonomika & Bisnis', 350], ['Masjid Kampus', 'Stadion Undip', 450],
    ['Fakultas Teknik', 'Stadion Undip', 600], ['Fakultas Ekonomika & Bisnis', 'Masjid Kampus', 300],
    ['Fakultas Teknik', 'Departemen Teknik Komputer', 150],
];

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

/* ===== MODUL 3 dan 4: FUNCTION dan PERULANGAN ===== */
// Rute dengan jarak terpendek (Dijkstra): selalu maju ke titik terdekat yang belum diperiksa
function cariRute($asal, $tujuan, $jalan) {
    $graf = []; $jarak = []; $belum = []; $induk = []; $jalur = [];
    foreach ($jalan as $r) { $graf[$r[0]][$r[1]] = $r[2]; $graf[$r[1]][$r[0]] = $r[2]; }   // jalan dua arah
    foreach ($graf as $titik => $x) { $jarak[$titik] = INF; $belum[$titik] = true; }
    $jarak[$asal] = 0;

    while ($belum) {
        $dekat = null;                                   // 1. cari titik belum diperiksa yang jaraknya terkecil
        foreach ($belum as $titik => $x) {
            if ($dekat === null || $jarak[$titik] < $jarak[$dekat]) $dekat = $titik;
        }
        if ($jarak[$dekat] === INF || $dekat === $tujuan) break;
        unset($belum[$dekat]);
        foreach ($graf[$dekat] as $titik => $meter) {    // 2. apakah lewat titik ini lebih dekat?
            if (isset($belum[$titik]) && $jarak[$dekat] + $meter < $jarak[$titik]) {
                $jarak[$titik] = $jarak[$dekat] + $meter;
                $induk[$titik] = $dekat;
            }
        }
    }
    if ($jarak[$tujuan] === INF) return null;
    for ($t = $tujuan; $t; $t = $induk[$t] ?? null) array_unshift($jalur, $t);   // 3. susun jalur mundur
    return ['jalur' => $jalur, 'jarak' => $jarak[$tujuan]];
}
// Mencetak <option> untuk dropdown
function opsi($daftar, $dipilih = '') {
    foreach ($daftar as $nama => $l) echo '<option' . ($nama === $dipilih ? ' selected' : '') . '>' . htmlspecialchars($nama) . '</option>';
}

/* ===== MODUL 2: PENGKONDISIAN (validasi input dan membaca tombol) ===== */
$daftar = [];   // nama => object Lokasi
foreach ($dataLokasi as $nama => [$kelas, $isi]) $daftar[$nama] = new $kelas($nama, $isi);

$riwayat = new Tumpukan($_SESSION['riwayat'] ?? []);
$agenda  = new Antrean($_SESSION['agenda'] ?? []);
$asal = $tujuan = $pesan = '';
$hasil = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($_POST['aksi'] ?? '') {
        case 'cari':
            $asal = $_POST['asal'] ?? '';
            $tujuan = $_POST['tujuan'] ?? '';
            if (!isset($daftar[$asal]) || !isset($daftar[$tujuan])) $pesan = 'Pilih lokasi asal dan tujuan.';
            elseif ($asal === $tujuan) $pesan = 'Asal dan tujuan tidak boleh sama.';
            elseif (!($hasil = cariRute($asal, $tujuan, $dataJalan))) $pesan = 'Rute tidak ditemukan.';
            else $riwayat->push("$asal ke $tujuan ({$hasil['jarak']} m)");
            break;
        case 'pop':     $riwayat->pop(); break;
        case 'enqueue': $p = $_POST['lokasi'] ?? ''; if (isset($daftar[$p])) $agenda->enqueue($p); break;
        case 'dequeue': $agenda->dequeue(); break;
    }
    $_SESSION['riwayat'] = $riwayat->semua();
    $_SESSION['agenda']  = $agenda->semua();
}

// Mencari logo dan foto otomatis (nama diawali logo-undip / foto-undip, ekstensi bebas)
$logo = basename(glob(__DIR__ . '/logo-undip*')[0] ?? '');
$foto = basename(glob(__DIR__ . '/foto-undip*')[0] ?? '');
?>
<!DOCTYPE html>
<!-- MODUL 8: GUI (HTML + CSS + form PHP) -->
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PetaMaba UNDIP</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:"Segoe UI",system-ui,sans-serif;background:#F2F5FA;color:#1B2A41}
.hero{display:flex;align-items:center;gap:20px;padding:48px 24px 110px;color:#fff;background:linear-gradient(135deg,#0B2545,#13407A) center/cover;box-shadow:inset 0 0 0 999px rgba(11,37,69,.55)}
.logo{width:80px;height:80px;border-radius:50%;background:#fff;padding:6px;object-fit:contain;display:grid;place-items:center;font:800 2.2rem sans-serif;color:#0B2545}
h1{margin:0;font-size:2.4rem}
.hero p{margin:6px 0 0;color:#C9D6EA}
main{max-width:1050px;margin:-70px auto 40px;padding:0 20px;display:grid;grid-template-columns:3fr 2fr;gap:20px;align-items:start}
.kartu{background:#fff;border-radius:20px;padding:24px;box-shadow:0 12px 36px rgba(11,37,69,.1)}
.lebar{grid-column:1/-1}
h2{margin:0 0 14px;font-size:1.1rem}
h2 small{float:right;padding:2px 10px;border-radius:99px;background:#EAF0FB;color:#13407A;font-size:.7rem}
select{width:100%;padding:11px;margin:4px 0 12px;border:1.5px solid #E0E6F0;border-radius:12px;font:inherit}
button{padding:11px 20px;border:0;border-radius:12px;background:#F5B301;color:#0B2545;font:inherit;font-weight:700;cursor:pointer}
.dua{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.baris{display:flex;gap:8px}.baris select{margin:0}
.error{margin-bottom:12px;padding:10px 14px;border-radius:12px;background:#FFF1F1;color:#A32222}
.hasil{margin-top:20px;padding-top:18px;border-top:1px solid #E0E6F0}
.jalur{list-style:none;margin:14px 0 0;padding:0}
.jalur li{position:relative;margin-left:8px;padding:0 0 14px 22px;border-left:2px solid #E0E6F0;font-weight:600;animation:m .4s both;animation-delay:calc(var(--i)*.15s)}
.jalur li::before{content:"";position:absolute;left:-8px;top:2px;width:14px;height:14px;border-radius:50%;background:#13407A}
.jalur li:first-child::before{background:#12A573}
.jalur li:last-child{border-left-color:transparent}.jalur li:last-child::before{background:#F5B301}
@keyframes m{from{opacity:0;transform:translateY(8px)}}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:12px}
.lok{padding:14px;border:1px solid #E0E6F0;border-radius:14px}
.lok p{margin:4px 0 0;color:#66758C;font-size:.85rem}
.badge{display:block;width:max-content;margin-bottom:6px;padding:2px 10px;border-radius:99px;background:#FFEFC2;color:#8A5E00;font-size:.7rem;font-weight:700}
@media(max-width:820px){main{grid-template-columns:1fr}.hero{flex-direction:column;align-items:flex-start}}
</style>
</head>
<body>

<header class="hero" style="<?= $foto ? "background-image:url('" . rawurlencode($foto) . "')" : '' ?>">
    <?php if ($logo): ?><img class="logo" src="<?= rawurlencode($logo) ?>" alt="Logo Undip"><?php else: ?><div class="logo">U</div><?php endif; ?>
    <div><h1>PetaMaba UNDIP</h1><p>Cari rute tercepat dan susun agenda tur kampus Undip Tembalang.</p></div>
</header>

<main>
    <section class="kartu">
        <h2>Cari rute</h2>
        <?php if ($pesan): ?><div class="error"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="aksi" value="cari">
            <div class="dua">
                <div>Dari <select name="asal"><option value="">Pilih asal</option><?php opsi($daftar, $asal) ?></select></div>
                <div>Ke <select name="tujuan"><option value="">Pilih tujuan</option><?php opsi($daftar, $tujuan) ?></select></div>
            </div>
            <button>Temukan rute</button>
        </form>

        <?php if ($hasil): ?>
        <div class="hasil">
            <b><?= $hasil['jarak'] ?> m</b>, sekitar <?= ceil($hasil['jarak'] / 75) ?> menit jalan kaki
            <ol class="jalur">
                <?php foreach ($hasil['jalur'] as $i => $titik): ?><li style="--i:<?= $i ?>"><?= htmlspecialchars($titik) ?></li><?php endforeach; ?>
            </ol>
        </div>
        <?php endif; ?>
    </section>

    <div>
        <section class="kartu" style="margin-bottom:20px">
            <h2>Agenda tur <small>Queue FIFO</small></h2>
            <form method="post" class="baris"><input type="hidden" name="aksi" value="enqueue"><select name="lokasi"><?php opsi($daftar) ?></select><button>Tambah</button></form>
            <ol><?php foreach ($agenda->semua() as $a): ?><li><?= htmlspecialchars($a) ?></li><?php endforeach; ?></ol>
            <?php if ($agenda->semua()): ?><form method="post"><input type="hidden" name="aksi" value="dequeue"><button>Selesai dikunjungi (dequeue)</button></form><?php endif; ?>
        </section>

        <section class="kartu">
            <h2>Riwayat rute <small>Stack LIFO</small></h2>
            <ul><?php foreach (array_reverse($riwayat->semua()) as $r): ?><li><?= htmlspecialchars($r) ?></li><?php endforeach; ?></ul>
            <?php if ($riwayat->semua()): ?><form method="post"><input type="hidden" name="aksi" value="pop"><button>Hapus yang terbaru (pop)</button></form><?php endif; ?>
        </section>
    </div>

    <section class="kartu lebar">
        <h2>Direktori lokasi</h2>
        <div class="grid">
            <?php foreach ($daftar as $l): ?>
            <div class="lok"><span class="badge"><?= $l->getKategori() ?></span><b><?= htmlspecialchars($l->getNama()) ?></b><p><?= htmlspecialchars($l->getDeskripsi()) ?></p></div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

</body>
</html>