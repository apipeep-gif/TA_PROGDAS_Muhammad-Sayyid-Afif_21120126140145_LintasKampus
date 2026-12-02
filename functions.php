<?php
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