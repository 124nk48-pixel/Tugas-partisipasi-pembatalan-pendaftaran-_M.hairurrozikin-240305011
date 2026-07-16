<?php 
//hubungkan php dengan database
require "koneksi.php";

function buatAkun($data){
    global $koneksi;
    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $data['username'])));
    $password = trim(mysqli_real_escape_string($koneksi, $data['password']));
    $email = strtolower(trim(mysqli_real_escape_string($koneksi, $data['email'])));
    $peran = "pelamar";

    if($username === '' || $password === '' || $email === ''){
        return -2;
    }

    if($username === $password){
        return -3;
    }

    //cek apakah username sudah terdaftar atau tidak
    $queryCekUser = "SELECT username FROM tbl_user WHERE LOWER(username) = '$username'";
    $cekUser = mysqli_query($koneksi, $queryCekUser);

    if(mysqli_num_rows($cekUser) != 0){
        return -1;
    }else{
        //enkripsi password
        $password = password_hash($password, PASSWORD_DEFAULT);

        //kirim data ke database
        $queryBuatAkun = "INSERT INTO tbl_user (username, password, email, peran)
                        VALUES('$username','$password','$email','$peran')";
                        mysqli_query($koneksi, $queryBuatAkun);
        $hasil = mysqli_affected_rows($koneksi);

        if($hasil > 0){
            return 1;
        }

    }
}

function login($akun){
    global $koneksi;
    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $akun['username'])));
    $password = trim($akun['password']);

    //cek username 
    $cekLoginUser = "SELECT username, password, peran FROM tbl_user WHERE LOWER(username) = '$username'";
    $hasilCekLoginUser = mysqli_query($koneksi, $cekLoginUser);

    if(mysqli_num_rows($hasilCekLoginUser) != 1){ 
        return -1; //usernamenya salah
    }

    $cekPassword = mysqli_fetch_assoc($hasilCekLoginUser);  
    $storedPassword = $cekPassword['password'];

    if(password_verify($password, $storedPassword) || ($password !== '' && $storedPassword === $password)){
        if($cekPassword['peran'] == 'pelamar'){
            return 1;
        }else{
            return 2;
        }
    }else{
        return 0; //username benar, password salah
    }
}

function cekRegistrasi($username){
    global $koneksi;
    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $username)));

    $query = "SELECT username FROM tbl_registrasi WHERE LOWER(username) = '$username'";
    $result = mysqli_query($koneksi, $query);

    if(!$result){
        return 0;
    }

    return mysqli_num_rows($result);
}

function registrasiPelamar($data){
    global $koneksi;

    if(empty($data['username']) && session_status() === PHP_SESSION_NONE){
        session_start();
    }

    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $data['username'] ?? ($_SESSION['username'] ?? ''))));
    $namaDepan = trim(mysqli_real_escape_string($koneksi, $data['namaDepan'] ?? ''));
    $namaBelakang = trim(mysqli_real_escape_string($koneksi, $data['namaBelakang'] ?? ''));
    $tempatLahir = trim(mysqli_real_escape_string($koneksi, $data['tempatLahir'] ?? ''));
    $tglLahir = trim(mysqli_real_escape_string($koneksi, $data['tglLahir'] ?? ''));
    $jenisKelamin = trim(mysqli_real_escape_string($koneksi, $data['jenisKelamin'] ?? ''));
    $nisn = trim(mysqli_real_escape_string($koneksi, $data['nisn'] ?? ''));
    $agama = trim(mysqli_real_escape_string($koneksi, $data['agama'] ?? ''));
    $sekolahAsal = trim(mysqli_real_escape_string($koneksi, $data['sekolahAsal'] ?? ''));
    $alamat = trim(mysqli_real_escape_string($koneksi, $data['alamat'] ?? ''));
    $telpon = trim(mysqli_real_escape_string($koneksi, $data['telpon'] ?? ''));

    $namaAyah = trim(mysqli_real_escape_string($koneksi, $data['namaAyah'] ?? ''));
    $pekerjaanAyah = trim(mysqli_real_escape_string($koneksi, $data['pekerjaanAyah'] ?? ''));
    $penghasilanAyah = trim(mysqli_real_escape_string($koneksi, $data['penghasilanAyah'] ?? ''));

    $namaIbu = trim(mysqli_real_escape_string($koneksi, $data['namaIbu'] ?? ''));
    $pekerjaanIbu = trim(mysqli_real_escape_string($koneksi, $data['pekerjaanIbu'] ?? ''));
    $penghasilanIbu = trim(mysqli_real_escape_string($koneksi, $data['penghasilanIbu'] ?? ''));

    if($username === ''){
        return 0;
    }

    $query = "INSERT INTO tbl_registrasi (username, namaDepan, namaBelakang, tempatLahir, tglLahir, jenisKelamin, `NISN`, agama, sekolahAsal, alamat, telpon)
              VALUES ('{$username}', '{$namaDepan}', '{$namaBelakang}', '{$tempatLahir}', '{$tglLahir}', '{$jenisKelamin}', '{$nisn}', '{$agama}', '{$sekolahAsal}', '{$alamat}', '{$telpon}')";
    mysqli_query($koneksi, $query);
    $idRegis = mysqli_insert_id($koneksi);

    $queryOrtu = "INSERT INTO tbl_orangtua (idRegis, namaAyah, pekerjaanAyah, penghasilanAyah, namaIbu, pekerjaanIbu, penghasilanIbu)
                  VALUES ('{$idRegis}', '{$namaAyah}', '{$pekerjaanAyah}', '{$penghasilanAyah}', '{$namaIbu}', '{$pekerjaanIbu}', '{$penghasilanIbu}')";

    mysqli_query($koneksi, $queryOrtu);

    return mysqli_affected_rows($koneksi);
}

function registrasi($data){
    return registrasiPelamar($data);
}

function updateRegistrasiPelamar($data){
    global $koneksi;

    $idRegis = (int)($data['idRegis'] ?? 0);
    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $data['username'] ?? '')));
    $namaDepan = trim(mysqli_real_escape_string($koneksi, $data['namaDepan'] ?? ''));
    $namaBelakang = trim(mysqli_real_escape_string($koneksi, $data['namaBelakang'] ?? ''));
    $tempatLahir = trim(mysqli_real_escape_string($koneksi, $data['tempatLahir'] ?? ''));
    $tglLahir = trim(mysqli_real_escape_string($koneksi, $data['tglLahir'] ?? ''));
    $jenisKelamin = trim(mysqli_real_escape_string($koneksi, $data['jenisKelamin'] ?? ''));
    $nisn = trim(mysqli_real_escape_string($koneksi, $data['nisn'] ?? ''));
    $agama = trim(mysqli_real_escape_string($koneksi, $data['agama'] ?? ''));
    $sekolahAsal = trim(mysqli_real_escape_string($koneksi, $data['sekolahAsal'] ?? ''));
    $alamat = trim(mysqli_real_escape_string($koneksi, $data['alamat'] ?? ''));
    $telpon = trim(mysqli_real_escape_string($koneksi, $data['telpon'] ?? ''));

    $namaAyah = trim(mysqli_real_escape_string($koneksi, $data['namaAyah'] ?? ''));
    $pekerjaanAyah = trim(mysqli_real_escape_string($koneksi, $data['pekerjaanAyah'] ?? ''));
    $penghasilanAyah = trim(mysqli_real_escape_string($koneksi, $data['penghasilanAyah'] ?? ''));

    $namaIbu = trim(mysqli_real_escape_string($koneksi, $data['namaIbu'] ?? ''));
    $pekerjaanIbu = trim(mysqli_real_escape_string($koneksi, $data['pekerjaanIbu'] ?? ''));
    $penghasilanIbu = trim(mysqli_real_escape_string($koneksi, $data['penghasilanIbu'] ?? ''));

    if($idRegis <= 0 || $username === ''){
        return 0;
    }

    $cekRegistrasi = mysqli_query($koneksi, "SELECT idRegis FROM tbl_registrasi WHERE idRegis = '{$idRegis}' AND LOWER(username) = '{$username}'");
    if(!$cekRegistrasi || mysqli_num_rows($cekRegistrasi) === 0){
        return 0;
    }

    $query = "UPDATE tbl_registrasi SET
                namaDepan = '{$namaDepan}',
                namaBelakang = '{$namaBelakang}',
                tempatLahir = '{$tempatLahir}',
                tglLahir = '{$tglLahir}',
                jenisKelamin = '{$jenisKelamin}',
                `NISN` = '{$nisn}',
                agama = '{$agama}',
                sekolahAsal = '{$sekolahAsal}',
                alamat = '{$alamat}',
                telpon = '{$telpon}'
              WHERE idRegis = '{$idRegis}' AND LOWER(username) = '{$username}'";
    $resultRegistrasi = mysqli_query($koneksi, $query);

    $cekOrtu = mysqli_query($koneksi, "SELECT idRegis FROM tbl_orangtua WHERE idRegis = '{$idRegis}'");
    if($cekOrtu && mysqli_num_rows($cekOrtu) > 0){
        $queryOrtu = "UPDATE tbl_orangtua SET
                        namaAyah = '{$namaAyah}',
                        pekerjaanAyah = '{$pekerjaanAyah}',
                        penghasilanAyah = '{$penghasilanAyah}',
                        namaIbu = '{$namaIbu}',
                        pekerjaanIbu = '{$pekerjaanIbu}',
                        penghasilanIbu = '{$penghasilanIbu}'
                      WHERE idRegis = '{$idRegis}'";
    } else {
        $queryOrtu = "INSERT INTO tbl_orangtua (idRegis, namaAyah, pekerjaanAyah, penghasilanAyah, namaIbu, pekerjaanIbu, penghasilanIbu)
                      VALUES ('{$idRegis}', '{$namaAyah}', '{$pekerjaanAyah}', '{$penghasilanAyah}', '{$namaIbu}', '{$pekerjaanIbu}', '{$penghasilanIbu}')";
    }

    $resultOrtu = mysqli_query($koneksi, $queryOrtu);

    return ($resultRegistrasi !== false && $resultOrtu !== false) ? 1 : 0;
}

function updateRegistrasi($data){
    return updateRegistrasiPelamar($data);
}

function hapusPendaftaran($username){
    global $koneksi;

    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $username)));

    if($username === ''){
        return 0;
    }

    $cekRegistrasi = mysqli_query($koneksi, "SELECT idRegis FROM tbl_registrasi WHERE LOWER(username) = '{$username}'");
    if(!$cekRegistrasi || mysqli_num_rows($cekRegistrasi) === 0){
        return 0;
    }

    $rowRegistrasi = mysqli_fetch_assoc($cekRegistrasi);
    $idRegis = (int)($rowRegistrasi['idRegis'] ?? 0);

    if($idRegis <= 0){
        return 0;
    }

    mysqli_query($koneksi, 'START TRANSACTION');

    $hapusOrtu = mysqli_query($koneksi, "DELETE FROM tbl_orangtua WHERE idRegis = '{$idRegis}'");
    $hapusReg = mysqli_query($koneksi, "DELETE FROM tbl_registrasi WHERE idRegis = '{$idRegis}' AND LOWER(username) = '{$username}'");

    if($hapusOrtu && $hapusReg){
        mysqli_query($koneksi, 'COMMIT');
        return 1;
    }

    mysqli_query($koneksi, 'ROLLBACK');
    return 0;
}

function tampilPendaftar($username){
    global $koneksi;

    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $username)));

    $query = "SELECT r.idRegis, r.username, r.namaDepan, r.namaBelakang, r.tempatLahir, r.tglLahir, r.jenisKelamin, r.NISN AS nisn, r.agama, r.sekolahAsal, r.alamat, r.telpon, o.namaAyah, o.pekerjaanAyah, o.penghasilanAyah, o.namaIbu, o.pekerjaanIbu, o.penghasilanIbu
              FROM tbl_registrasi r
              LEFT JOIN tbl_orangtua o ON o.idRegis = r.idRegis
              WHERE LOWER(r.username) = '$username'
              ORDER BY r.idRegis DESC";

    $result = mysqli_query($koneksi, $query);
    $data = [];

    if($result && mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            if(!array_key_exists('nisn', $row) && array_key_exists('NISN', $row)){
                $row['nisn'] = $row['NISN'];
            }
            $data[] = $row;
        }
    }

    return $data;
}
?>