<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Biodata</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 50px; }
        .box { background: white; padding: 20px; border-radius: 8px; width: 400px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #007BFF; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Borang Biodata Pelajar</h2>
        <form action="proses.php" method="POST">
            <label>Nama:</label>
            <input type="text" name="nama" required>

            <label>No. Kad Pengenalan:</label>
            <input type="text" name="nokp" required>

            <label>Program:</label>
            <input type="text" name="program" required>

            <label>Alamat:</label>
            <textarea name="alamat" rows="3" required></textarea>

            <button type="submit" name="hantar">Hantar</button>
        </form>
    </div>
</body>
</html>