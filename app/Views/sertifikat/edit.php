<!DOCTYPE html>
<html>
<head>
    <title>Edit Sertifikat</title>
</head>
<body>

<h1>Edit Sertifikat</h1>

<form action="/sertifikat/update/<?= $sertifikat['id'] ?>" method="post">

    <p>Nomor Sertifikat</p>
    <input type="text"
           name="nomor_sertifikat"
           value="<?= $sertifikat['nomor_sertifikat'] ?>">

    <p>Nama Peserta</p>
    <input type="text"
           name="nama_peserta"
           value="<?= $sertifikat['nama_peserta'] ?>">

    <p>Nama Pelatihan</p>
    <input type="text"
           name="nama_pelatihan"
           value="<?= $sertifikat['nama_pelatihan'] ?>">

    <p>Tanggal Pelatihan</p>
    <input type="date"
           name="tanggal_pelatihan"
           value="<?= $sertifikat['tanggal_pelatihan'] ?>">

    <p>Penyelenggara</p>
    <input type="text"
           name="penyelenggara"
           value="<?= $sertifikat['penyelenggara'] ?>">

    <br><br>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>