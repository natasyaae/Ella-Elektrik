<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Produk</title>
</head>
<body>
    <form action="simpan.php" method="post">
        <label for="nama_produk">Nama Produk</label><br>
        <input type="text" id="nama_produk" name="nama_produk"><br><br>

        <label for="kategori">Pilih kategori:</label><br>
        <select id="kategori" name="kategori">
            <option value="Lampu">Lampu</option>
            <option value="Kabel">Kabel</option>
            <option value="Alat Rumah Tangga">Alat Rumah Tangga</option>
            <option value="Lainnya">lainnya</option>
        </select><br><br>

        <label for="harga">Harga (Rp)</label><br>
        <input type="text" id="harga" name="harga"><br><br>

        <label for="stok">Jumlah Stok</label><br>
        <input type="text" id="stok" name="stok"><br><br>

        <label>Pilih garansi:</label><br>
        <input type="checkbox" name="garansi[]" value="Garansi 1 Tahun"> Garansi 1 Tahun<br>
        <input type="checkbox" name="garansi[]" value="Garansi 2 Tahun"> Garansi 2 Tahun<br><br>

        <label for="deskripsi">Deskripsi Produk</label><br>
        <textarea id="deskripsi" name="deskripsi"></textarea><br><br>

        <label>Pilih metode_pembayaran:</label><br>
        <input type="radio" name="metode_pembayaran" value="Cash" checked> Cash<br><br>

        <button type="submit">Simpan Data</button>
    </form>
</body>
</html>
