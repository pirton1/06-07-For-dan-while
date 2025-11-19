<html>
<head>
    <title>Hitung Saldo Akhir</title>
</head>
<body>

<h2>Hitung Saldo Akhir Tabungan</h2>

<form method="post" action="">
    Saldo Awal: <input type="number" name="saldo_awal" required> <br><br>
    Lama Menabung (bulan): <input type="number" name="bulan" required> <br><br>
    <input type="submit" value="Hitung">
</form>

<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $saldo = $_POST['saldo_awal'];
    $bulan = $_POST['bulan'];

    echo "<h3>Perhitungan:</h3>";

    for ($i = 1; $i <= $bulan; $i++) {

        if ($saldo < 1100000) {
            $bunga = 0.03;
        } else {
            $bunga = 0.04;
        }

        $saldo = $saldo + ($saldo * $bunga);

        $saldo = $saldo - 9000;

        echo "Bulan $i : Rp " . number_format($saldo, 0, ',', '.') . "<br>";
    }

    echo "<hr>";
    echo "<h3>Saldo Akhir Setelah $bulan Bulan:</h3>";
    echo "<b>Rp " . number_format($saldo, 0, ',', '.') . "</b>";
}
?>

</body>
</html>
