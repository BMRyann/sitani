<!DOCTYPE html>
<html>
<head>
    <title>Rekap Desa</title>
</head>
<body>

<h3 style="text-align:center;">Rekap Produksi Desa</h3>

<table border="1" width="100%" cellpadding="5">
    <tr>
        <th>No</th>
        <th>Desa</th>
        <th>Petani</th>
        <th>Produksi</th>
    </tr>

    @foreach($rekap as $i => $d)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $d->alamat }}</td>
        <td>{{ $d->total_petani }}</td>
        <td>{{ $d->total_produksi }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>