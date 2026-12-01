<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
</head>
<body>
    <h2>Tambah Data Barang</h2>

    <form action="/barang" method="POST">
        @csrf
        <p>
            Kode Barang:<br>
            <input type="text" name="kode_barang" required>
        </p>
        <p>
            Nama Barang:<br>
            <input type="text" name="nama_barang" required>
        </p>
        <p>
            Kategori Barang:<br>
            <select name="kategori_barang" required>
                <option value="">--Pilih Kategori--</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Alat Tulis">Alat Tulis</option>
                <option value="Perabot">Perabot</option>
                <option value="Pakaian">Pakaian</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </p>

        <p>
            Status:<br>
            <input type="radio" name="status" value="Aktif" required> Aktif
            <input type="radio" name="status" value="Tidak Aktif" required> Tidak Aktif
        </p>

        <button type="submit">Simpan</button>
        <a href="/barang">Kembali</a>
    </form>
</body>
</html>