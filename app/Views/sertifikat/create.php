<!DOCTYPE html>
<html>
<head>
    <title>Tambah Sertifikat</title>
</head>
<body>

<h1>Tambah Sertifikat</h1>

<form action="/sertifikat/store" method="post">

    <p>Nomor Sertifikat</p>
    <input type="text" name="nomor_sertifikat">

    <p>Nama Peserta</p>
    <input type="text" name="nama_peserta">

    <p>Nama Pelatihan</p>
    <input type="text" name="nama_pelatihan">

    <p>Tanggal Pelatihan</p>
    <input type="date" name="tanggal_pelatihan">

    <p>Penyelenggara</p>
    <input type="text" name="penyelenggara">

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

</body>
</html>