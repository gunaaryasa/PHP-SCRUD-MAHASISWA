<?php
$host       = "localhost";
$user       = "root";
$pass       = "";
$db         = "mahasiswa";

$koneksi    = mysqli_connect($host,$user,$pass,$db);
if (!$koneksi){ // cek koneksi
    die("Tidak terkoneksi");  
}
$nim        = "";
$nama       = "";
$angkatan   = "";
$foto       = "";
$status     = "";
$prodi      = "";
$error      = "";
$sukses     = "";

if(isset($_GET['op'])){
    $op = $_GET['op'];
}else{
    $op = "";
}
if($op == 'delete'){
    $id = $_GET['id'];
    $sql1 = "delete from mahasiswa where id = '$id'";
    $q1 = mysqli_query($koneksi,$sql1);
    if($q1){
        $sukses = "Berhasil hapus data";
    }else{
        $error = "Gagal melakukan hapus data";
    }
}

if($op == 'edit'){
    $id = $_GET['id'];
    $sql1 = "select * from mahasiswa where id = '$id'";
    $q1 = mysqli_query($koneksi,$sql1);
    $r1 = mysqli_fetch_array($q1);
    $nama = $r1 ['nama'];
    $nim = $r1 ['NIM'];
    $prodi = $r1 ['prodi'];
    $angkatan = $r1 ['angkatan'];
    $foto = $r1['foto'];
    $status = $r1 ['status'];

    if($nim == ''){
        $error = "Data tidak Ditemukan";
    }
}

if(isset($_POST['simpan'])){ // untuk create
    $nama           = $_POST['nama'];
    $nim            = $_POST['nim'];
    $prodi          = $_POST['prodi'];
    $angkatan       = $_POST['angkatan'];
    $foto           = $_POST["foto"];
    $status         = $_POST['status'];

    if($nama && $nim && $prodi && $angkatan && $foto && $status){
        if($op == 'edit'){
            $sql1 = "update mahasiswa set nama = '$nama',nim = '$nim',prodi = '$prodi', angkatan = '$angkatan',foto = '$foto',status = '$status'where id = '$id'";
            $q1 = mysqli_query($koneksi, $sql1);
            if($q1){
                $sukses = "Data Berhasil di Update";
            }else{
                $error = "Data tidak Berhasil di update";
            }
        }else{
            $sql1 = "insert into mahasiswa (nama,nim,prodi,angkatan,foto,status) values ('$nama','$nim','$prodi','$angkatan','$foto','$status')";
            $q1 =  mysqli_query($koneksi,$sql1);
            if($q1){
            $sukses = "Berhasil memasukan data";
            }else{
            $error  = "Gagal memasukan data";
            }
        }
    }else{
        $error = "Silahkan masukkan datanya";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
    .mx-auto {
        width: 800px
    }

    .card {
        margin-top: 10px;
    }
    </style>

</head>

<body>
    <div class="mx-auto">
        <!-- untuk memasukan data -->
        <div class="card">
            <div class="card-header">
                Create / Edit Data
            </div>
            <div class="card-body">
                <?php 
                if($error){
                ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error ?>
                </div>
                <?php
                }
                ?>
                <?php 
                if($sukses){
                ?>
                <div class="alert alert-success" role="alert">
                    <?php echo $sukses ?>
                </div>
                <?php
                }
                ?>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="nama" class="form-label">NAMA</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="<?php echo $nama ?>">
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM,</label>
                        <input type="number" class="form-control" id="nim" name="nim" placeholder="<?php echo $nim ?>">
                    </div>
                    <div class="mb-3">
                        <label for="Prodi" class="form-label">PRODI</label>
                        <select class="form-select" aria-label="Default select example" name="prodi">
                            <option selected>- Prodi -</option>
                            <option value="Sistem Informasi" <?php if($status == "Sistem Informasi") echo "selected"?>>
                                Sistem Informasi</option>
                            <option value="Bisnis Digital" <?php if($status == "Bisnis Digital") echo "selected"?>>
                                Bisnis Digital</option>
                            <option value="Sistem Komputer" <?php if($status == "Sistem Komputer") echo "selected"?>>
                                Sistem Komputer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="angkatan" class="form-label">ANGKATAN</label>
                        <input type="number" class="form-control" id="angkatan" name="angkatan"
                            placeholder="<?php echo $angkatan ?>">
                    </div>
                    <div class="mb-3">
                        <label for="Foto" class="form-label">FOTO</label>
                        <input class="form-control" type="file" name="foto" id="formFile"
                            placeholder="<?php echo $foto?>">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">STATUS</label>
                        <select class="form-select" aria-label="Default select example" name="status">
                            <option selected>- Status -</option>
                            <option value="Aktif" <?php if($status == "Aktif") echo "selected"?>>Aktif</option>
                            <option value="Tidak Aktif" <?php if($status == "Tidak Aktif") echo "selected"?>>Tidak Aktif
                            </option>
                        </select>
                    </div>
            </div>
            <div class="col-12">
                <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary" />
                </form>
            </div>
        </div>
        <!-- untuk mengeluarkan data -->
        <div class="card">
            <div class="card-header text-white bg-secondary">
                Data Mahasiswa
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nama</th>
                            <th scope="col">NIM</th>
                            <th scope="col">Prodi</th>
                            <th scope="col">Angkatan</th>
                            <th scope="col">Foto</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    <tbody>
                        <?php
                                $sql2 = "select * from mahasiswa order by id";
                                $q2 = mysqli_query($koneksi,$sql2);
                                $urut = 1;
                                while($r2 = mysqli_fetch_array($q2)){
                                    $id = $r2['id'];
                                    $nama = $r2['nama'];
                                    $nim = $r2['NIM'];
                                    $prodi = $r2['prodi'];
                                    $angkatan = $r2['angkatan'];
                                    $foto = $r2['foto'];
                                    $status = $r2['status'];
                                    ?>
                        <tr>
                            <th scope="row"><?php echo $urut++?></th>
                            <td scope="row"><?php echo $nama ?></td>
                            <td scope="row"><?php echo $nim ?></td>
                            <td scope="row"><?php echo $prodi ?></td>
                            <td scope="row"><?php echo $angkatan ?></td>
                            <td scope="row"><?php echo $foto ?></td>
                            <td scope="row"><?php echo $status ?></td>
                            <td scope="row">
                                <a href="index.php?op=edit&id=<?php echo $id ?>"><button type="button" class="btn btn-warning">Edit</button></a>
                                <a href="index.php?op=delete&id=<?php echo $id ?>" onclick="return confirm('Yakin hapus data?')"><button type="button" class="btn btn-danger">Delete</button></a>
                            </td>
                        </tr>
                        <?php

                                }
                            ?>
                    </tbody>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</body>

</html>