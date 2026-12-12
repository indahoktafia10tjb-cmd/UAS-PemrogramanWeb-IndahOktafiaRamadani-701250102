<?php
class Parkir {
    private $plat;
    private $jenis;
    private $jam;

    public function __construct($plat, $jenis, $jam) {
        $this->plat = $plat;
        $this->jenis = $jenis;
        $this->jam = $jam;
    }

    public function getTarif() {
        switch ($this->jenis) {
            case "Motor": return 2000;
            case "Mobil": return 5000;
            case "Truk": return 10000;
            default: return 0;
        }
    }

    public function hitungTotal() {
        if ($this->jam <= 0) return 0;
        if ($this->jenis == "") return 0;
        return $this->getTarif() * $this->jam;
    }

    public function getPlat() { return $this->plat; }
    public function getJenis() { return $this->jenis; }
    public function getJam() { return $this->jam; }
}

$daftarTarif = ["Motor" => 2000, "Mobil" => 5000, "Truk" => 10000];
$hasil = null;
$error = "";

if (isset($_POST['hitung'])) {
    $plat = $_POST['plat'];
    $jenis = $_POST['jenis'];
    $jam = $_POST['jam'];

    if (empty($plat)) {
        $error = "Plat tidak boleh kosong!";
    } else if ($jam <= 0) {
        $error = "Jam harus lebih dari 0!";
    } else if (!isset($daftarTarif[$jenis])) {
        $error = "Jenis kendaraan tidak valid!";
    } else {
        $hasil = new Parkir($plat, $jenis, $jam);
    }
}
?>
<!DOCTYPE html>
<html><head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Sistem Parkir</title>
</head><body class="bg-light">
<div class="container mt-5">
<div class="card p-4 shadow">
<h2 class="text-center">Sistem Pengelolaan Parkir Mobil</h2>
<h5>Daftar Tarif / Jam:</h5>
<ul>
<?php foreach ($daftarTarif as $nama => $harga) { echo "<li>$nama : Rp $harga</li>"; } ?>
</ul>
<form method="post">
Plat: <input class="form-control" name="plat" required><br>
Jenis: <select class="form-control" name="jenis"><option>Motor</option><option>Mobil</option><option>Truk</option></select><br>
Lama (jam): <input class="form-control" type="number" name="jam" required><br>
<button class="btn btn-primary w-100" name="hitung">Hitung</button>
</form>
<?php if ($error != "") echo "<div class='alert alert-danger mt-3'>$error</div>"; ?>
<?php if ($hasil != null) { ?>
<div class="alert alert-success mt-3">
Plat: <?php echo $hasil->getPlat(); ?><br>
Jenis: <?php echo $hasil->getJenis(); ?><br>
Lama: <?php echo $hasil->getJam(); ?> Jam<br>
<h4>Total Bayar: Rp <?php echo $hasil->hitungTotal(); ?></h4>
</div>
<?php } ?>
</div></div></body></html>