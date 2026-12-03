<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "biodata_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Sambungan gagal: " . mysqli_connect_error());
}

if (isset($_POST['hantar'])) {
    $nama = $_POST['nama'];
    $nokp = $_POST['nokp'];       // Pastikan nama ni sama dengan name="nokp" dalam index.php
    $program = $_POST['program']; // Pastikan sama dengan name="program"
    $alamat = $_POST['alamat'];   // Pastikan sama dengan name="alamat"

    $sql = "INSERT INTO biodata (nama, nokp, program, alamat) VALUES ('$nama', '$nokp', '$program', '$alamat')";

    if (mysqli_query($conn, $sql)) {
        $last_id = mysqli_insert_id($conn);
        header("Location: papar.php?id=$last_id");
        exit();
    } else {
        echo "Ralat: " . $sql . "<br>" . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>