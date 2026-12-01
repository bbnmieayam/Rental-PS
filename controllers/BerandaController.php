<?php
require_once 'models/RuanganPs.php';
require_once 'models/Transaksi.php';

function beranda() {
    $daftar_ruangan = ambil_semua_ruangan();
    foreach ($daftar_ruangan as $i => $r) {
    $daftar_ruangan[$i]['pemakaian'] = ambil_pemakaian_sekarang($r['id_ruangan']);
    $daftar_ruangan[$i]['jadwal']    = array_slice(ambil_jadwal_ruangan($r['id_ruangan']), 0, 3);
    }
    
    require 'views/layout/header.php';
    require 'views/user/beranda.php';
    require 'views/layout/footer.php';
}

