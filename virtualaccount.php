<?php
require_once 'pembayaran.php';
require_once 'cetak.php';

class VirtualAccount extends Pembayaran implements Cetak {
    public function prosesPembayaran() {
        return $this->validasi() ? "Berhasil" : "Gagal";
    }

    public function cetakStruk() {
        $rincian = $this->hitungTotal();
        return "<div style='text-align: center;'>
                    <h3 style='color: #ff4d6d;'>🎀 STRUK VIRTUAL ACCOUNT 🎀</h3>
                    <hr style='border: 1px dashed #ffafcc; margin: 10px 0;'>
                    <p>Harga Awal : Rp " . number_format($rincian['harga_awal'], 0, ',', '.') . "</p>
                    <p>Diskon 10% : - Rp " . number_format($rincian['diskon'], 0, ',', '.') . "</p>
                    <p>Pajak 11% : + Rp " . number_format($rincian['pajak'], 0, ',', '.') . "</p>
                    <h2 style='color: #ff758f; margin-top: 10px;'>Total: Rp " . number_format($rincian['total_akhir'], 0, ',', '.') . "</h2>
                </div>";
    }
}
?>