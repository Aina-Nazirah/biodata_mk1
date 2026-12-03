<?php
$conn = mysqli_connect("localhost", "root", "", "biodata_db");

if (!$conn) {
    die("Sambungan gagal");
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM biodata WHERE id = $id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Paparan Biodata</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 50px; }
        .box { background: white; padding: 20px; border-radius: 8px; width: 400px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        p { line-height: 1.6; }
        a { display: inline-block; margin-top: 15px; color: #007BFF; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Maklumat Biodata Pelajar</h2>
        <?php if ($row) { ?>
            <p><strong>Nama:</strong> <?php echo $row['nama']; ?></p>
            <p><strong>No. Kad Pengenalan:</strong> <?php echo $row['nokp']; ?></p>
            <p><strong>Program:</strong> <?php echo $row['program']; ?></p>
            <p><strong>Alamat:</strong> <?php echo nl2br($row['alamat']); ?></p>
        <?php } else { ?>
            <p>Tiada data.</p>
        <?php } ?>
        <br>
        <a href="index.php">&larr; Masukkan Biodata Lain</a>
    </div>
</body>
</html>

<?php mysqli_close($conn); ?>