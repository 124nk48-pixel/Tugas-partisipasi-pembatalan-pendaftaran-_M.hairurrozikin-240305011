<?php 
//set session
session_start();
require "../fungsi.php";

if(!isset($_SESSION['login'])){
    header("location: ../login.php");
}else if($_SESSION['login'] && $_SESSION['peran'] != 'pelamar'){
    echo "<script>
        alert('Anda tidak diijinkan mengakses halaman ini');
        document.location.href = '../panitia/index.php';
        </script>";
    }

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Siswa Baru</title>
</head>
<body>
    <h1>Formulir Pendaftaran Siswa Baru</h1>

    <?php 
    echo "Selamat Datang <strong>" . $_SESSION['username'] . "</strong>";
    ?>
    <div>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="#">Registrasi</a></li>
            <li><a href="dokumen.php">Dokumen</a></li>
            <li><a href="kelulusan.php">Kelulusan</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div>
        <hr>
        <p>Silahkan ubah data anda!!</p>
        <?php 
            $username = $_SESSION['username'];
            //var_dump(cekRegistrasi($username));

            $dtPendaftar = tampilPendaftar($username);
            foreach($dtPendaftar as $pendaftar):
                      
        ?>
        <form action="" method="POST">
            <input type="hidden" name="username" value="<?= $username; ?>">
            <input type="hidden" name="idRegistrasi" value="<?= $pendaftar['idRegistrasi']; ?>">

            <fieldset>
                <legend>Biodata Calon Siswa</legend>

                <label for="namaDepan">Nama Depan</label>
                <input type="text" name="namaDepan" id="namaDepan" value="<?=  $pendaftar['namaDepan']; ?>">

                <label for="namaBelakang">Nama Belakang</label>
                <input type="text" name="namaBelakang" id="namaBelakang" value="<?=  $pendaftar['namaBelakang']; ?>"> <br><br>

                <label for="tempatLahir">Tempat Lahir</label>
                <input type="text" name="tempatLahir" id="tempatLahir" value="<?=  $pendaftar['tempatLahir']; ?>"> <br><br>

                <label for="tglLahir">Tanggal Lahir</label>
                <input type="date" name="tglLahir" id="tglLahir" value="<?=  $pendaftar['tglLahir']; ?>"> <br><br>

                <label for="jenisKelamin">Jenis Kelamin</label>
                <input type="radio" name="jenisKelamin" id="Laki-laki" value="Laki-laki" <?= $pendaftar['jenisKelamin'] == 'Laki-laki' ? 'checked': ''; ?>>
                <label for="Laki-laki">Laki-laki</label>
                <input type="radio" name="jenisKelamin" id="Perempuan" value="Perempuan" <?= $pendaftar['jenisKelamin'] == 'Perempuan' ? 'checked': ''; ?>>
                <label for="Perempuan">Perempuan</label> <br><br>

                <label for="nisn">NISN</label>
                <input type="text" name="nisn" id="nisn" maxlength="10" value="<?=  $pendaftar['nisn']; ?>"> <br><br>

                <label for="agama">Agama</label>
                <select name="agama" id="agama">
                    <option value="">Pilih salah Satu</option>
                    <option value="Islam" <?= $pendaftar['agama'] == 'Islam' ? 'selected': ''; ?>>Islam</option>
                    <option value="Hindu"<?= $pendaftar['agama'] == 'Hindu' ? 'selected': ''; ?>>Hindu</option>
                    <option value="Protestan" <?= $pendaftar['agama'] == 'Protestan' ? 'selected': ''; ?>>Protestan</option>
                    <option value="Katholik" <?= $pendaftar['agama'] == 'Katholik' ? 'selected': ''; ?>>Katholik</option>
                    <option value="Budha" <?= $pendaftar['agama'] == 'Budha' ? 'selected': ''; ?>>Budha</option>
                </select> <br><br>

                <label for="asalSekolah">Asal Sekolah</label>
                <input type="text" name="sekolahAsal" id="asalSekolah" value="<?=  $pendaftar['sekolahAsal']; ?>"> <br><br>

                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat"><?=  $pendaftar['alamat']; ?></textarea> <br><br>

                <label for="telpon">Telpon/WA</label>
                <input type="text" name="telpon" id="telpon" value="<?=  $pendaftar['telpon']; ?>">
            </fieldset>

            <fieldset>
                <legend>Data Orang Tua</legend>

                <label for="namaAyah">Nama Ayah </label>
                <input type="text" name="namaAyah" id="namaAyah" value="<?=  $pendaftar['namaAyah']; ?>"> <br><br>

                <label for="pekerjaanAyah">Pekerjaan Ayah </label>
                <input type="text" name="pekerjaanAyah" id="pekerjaanAyah" value="<?=  $pendaftar['pekerjaanAyah']; ?>"> <br><br>

                <label for="penghasilanAyah">Penghasilan Ayah </label>
                <input type="number" name="penghasilanAyah" id="penghasilanAyah" value="<?=  $pendaftar['penghasilanAyah']; ?>"><br><br>

                <label for="namaIbu">Nama Ibu </label>
                <input type="text" name="namaIbu" id="namaIbu" value="<?=  $pendaftar['namaIbu']; ?>"> <br><br>

                <label for="pekerjaanIbu">Pekerjaan Ibu </label>
                <input type="text" name="pekerjaanIbu" id="pekerjaanIbu" value="<?=  $pendaftar['pekerjaanIbu']; ?>"> <br><br>

                <label for="penghasilanIbu">Penghasilan Ibu </label>
                <input type="number" name="penghasilanIbu" id="penghasilanIbu" value="<?=  $pendaftar['penghasilanIbu']; ?>"> <br><br>

            </fieldset>

            <input type="submit" name="editregistrasi" value="Edit Data">
            <input type="button" value="Batal">
            

        </form>

        <?php
        endforeach;
        ?>
        
        
        <?php 
        //cek apakah tombol Edit Registrasi diklik
            if(isset($_POST['editregistrasi'])){
                //var_dump($_POST);
                //var_dump(editRegistrasi($_POST));
                
                
                
                if(editRegistrasi($_POST) == 1){

                    echo "<script>
                        alert('Data berhasil diubah');
                        document.location.href = 'registrasi.php';
                        </script>";
                }else{
                    echo "<script>
                        alert('Error!!! Data Gagal diubah');
                        
                        </script>";
                }

                
                
                
            }
        ?>
            
    
    </div>
    
    
</body>
</html>