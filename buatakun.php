<?php 
require "fungsi.php";
$message = '';

if(isset($_POST['buatakun'])){
    $result = buatAkun($_POST);

    if($result > 0){
        echo "<script>
                alert('Berhasil!!! username didaftarkan')
                document.location.href = 'login.php';
            </script>";
    }else if($result == -1){
        $message = 'Gagal!!! username sudah terdaftar.';
    }else if($result == -3){
        $message = 'Username dan password tidak boleh sama.';
    }else if($result == -2){
        $message = 'Semua field wajib diisi.';
    }else{
        $message = 'Pembuatan Akun Gagal.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISTEM ASPMB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 45%, #c084fc 100%);
            color: #fdf4ff;
        }
        .navbar-custom {
            background: linear-gradient(90deg, #2e1065 0%, #4c1d95 100%) !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .navbar-custom .nav-link {
            color: #fdf4ff !important;
            transition: color 0.3s ease;
        }
        
        .navbar-custom .nav-link:hover {
            color: #ede9fe !important; 
        }

        .register-card {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 24px;
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            margin: 30px auto;
        }

        .register-card input {
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.9);
        }
    </style>
</head>
<body>
    
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold text-white" href="#">
            ASPMB
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        HOME
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="buatakun.php">
                        REGISTRASI
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">
                        LOGIN
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>
<h2 class="text-center mt-4">REGISTRASI AKUN ASPMB</h2>
<section>
    <div class="container">
        <div class="register-card">
            <?php if(!empty($message)) : ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Username</label>
                    <input type="text" class="form-control" id="InputUsername1" aria-describedby="emailHelp" name="username">
                    
                </div>

                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="InputEmail1" aria-describedby="emailHelp" name="email">
                    
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" class="form-control" id="InputPassword1" name="password">
                </div>
                
                <button type="submit" class="btn btn-primary" name="buatakun" style="background: linear-gradient(90deg, #6d28d9 0%, #9333ea 100%); border: none;">Submit</button>
            </form>
        </div>
    </div>
</section>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
