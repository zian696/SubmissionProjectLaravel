<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
</head>
<body>
    <h2>Data Barang</h2>

    @if(session('success'))
        <p style="color: green;"><b>{{ session('success') }}</b></p>
    @endif

    <a href="/barang/create">+ Tambah Data</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori Barang</th>
            <th>Status</th>
            <th>Tanggal Dibuat</th>
        </tr>
        @foreach($barang as $no => $item)
        <tr>
            <td>{{ $no + 1 }}</td>
            <td>{{ $item->kode_barang }}</td>
            <td>{{ $item->nama_barang }}</td>
            <td>{{ $item->kategori_barang }}</td>
            <td>
                @if($item->status == 'Aktif')
                    <span style="color: green;">{{ $item->status }}</span>
                @else
                    <span style="color: red;">{{ $item->status }}</span>
                @endif
            </td>
            <td>{{ $item->created_at }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>