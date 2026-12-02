<?php
class Pegawai {
    private $nip;
    private $nama;
    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }
    // Final method: tidak boleh di-override oleh child class
    final public function getNip() {
        return $this->nip;
    }
    public function getNama() {
        return $this->nama;
    }
    public function setNama($nama) {
        $this->nama = $nama;
    }
    public function getJenis() {
        return "Pegawai";
    }
    public function hitungGaji() {
        return 0;
    }
}
// Child class 1
class PegawaiTetap extends Pegawai {
    public function getJenis() {
        return "Tetap";
    }
    public function hitungGaji() {
        return 6000000;
    }
}

// Child class 2
class PegawaiKontrak extends Pegawai {
    public function getJenis() {
        return "Kontrak";
    }

    public function hitungGaji() {
        return 4000000;
    }
}
// Final class: tidak boleh diwariskan
final class LaporanPegawai {
    // Polymorphism: menerima Pegawai dan semua turunannya
    public function tampilkan(Pegawai $pegawai) {
        echo "NIP : " . $pegawai->getNip() . "<br>";
        echo "Nama : " . $pegawai->getNama() . "<br>";
        echo "Jenis : " . $pegawai->getJenis() . "<br>";
        echo "Gaji : Rp " . number_format(
            $pegawai->hitungGaji(), 0, ',', '.'
        );
        echo "<hr>";
    }
}
// Simpan objek dalam array
$data = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];
$laporan = new LaporanPegawai();
foreach ($data as $pegawai) {
    $laporan->tampilkan($pegawai);
}