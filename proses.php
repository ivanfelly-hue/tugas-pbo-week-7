<?php
require_once __DIR__ . '/cetak.php';
require_once __DIR__ . '/pembayaran.php';
require_once __DIR__ . '/transferbank.php';
require_once __DIR__ . '/cod.php';
require_once __DIR__ . '/ewallet.php';
require_once __DIR__ . '/qris.php';
require_once __DIR__ . '/virtualaccount.php';

$jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;
$metode = $_POST['metode'] ?? '';

$pembayaran = null;

if ($metode == 'transfer') {
    $pembayaran = new TransferBank($jumlah);
} elseif ($metode == 'cod') {
    $pembayaran = new COD($jumlah);
} elseif ($metode == 'ewallet') {
    $pembayaran = new Ewallet($jumlah);
} elseif ($metode == 'qris') {
    $pembayaran = new QRIS($jumlah);
} elseif ($metode == 'va') {
    $pembayaran = new VirtualAccount($jumlah);
}

if ($pembayaran != null) {
    echo $pembayaran->cetakStruk();
} else {
    echo "<div style='text-align:center; color:#ff4d6d;'><b>Oops!</b> Pilih metode pembayarannya dulu ya sis! 🌸</div>";
}
?>