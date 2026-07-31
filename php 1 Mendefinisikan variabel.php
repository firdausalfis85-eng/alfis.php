<?php
// 1. Mendefinisikan variabel
$nama = "Budi";
$umur = 20;

// 2. Kondisi (If-Else)
if ($umur >= 17) {
    $status = "Sudah memiliki KTP";
} else {
    $status = "Belum memiliki KTP";
}

// 3. Array (Daftar data)
$hobi = ["Membaca", "Koding", "Bermain Musik"];

// 4. Menampilkan output HTML
echo "<h1>Halo, " . $nama . "!</h1>";
echo "<p>Umur: " . $umur . " tahun (" . $status . ")</p>";

echo "<h3>Daftar Hobi:</h3>";
echo "<ul>";
// Pengulangan (Loop) untuk menampilkan isi array
foreach ($hobi as $item) {
    echo "<li>" . $item . "</li>";
}
echo "</ul>";
?>
