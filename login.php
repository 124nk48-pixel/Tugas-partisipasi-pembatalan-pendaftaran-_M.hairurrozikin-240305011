<?php 
    session_start();
    require "fungsi.php";
    $errorMessage = '';

    if(isset($_POST['login'])){
        $loginResult = login($_POST);

        if($loginResult == 1){
            $_SESSION['login'] = true;
            $_SESSION['username'] = strtolower(trim($_POST['username']));
            $_SESSION['peran'] = 'pelamar';
            header('Location: pelamar/index.php');
            exit;
        }else if($loginResult == 2){
            $_SESSION['login'] = true;
            $_SESSION['username'] = strtolower(trim($_POST['username']));
            $_SESSION['peran'] = 'panitia';
            header('Location: panitia/index.php');
            exit;
        }else if($loginResult == -1){
            $errorMessage = 'Username tidak terdaftar.';
        }else{
            $errorMessage = 'Password Anda salah!';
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

        .login-box {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 24px;
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .login-box input {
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
<div class="container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 80vh; font-family: Arial, sans-serif;">
    <div class="login-box" style="width: 100%; max-width: 420px;">
        <h2 class="text-center mb-3">LOGIN</h2>
        <p class="text-center mb-4">silahkan masukkan username dan password!</p>

    <?php if(!empty($errorMessage)) : ?>
        <div class="alert alert-danger" role="alert" style="margin-bottom: 15px;">
            <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" style="display: flex; flex-direction: column; gap: 10px;">
        
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" style="padding: 10px; border-radius: 5px; border: 1px solid #ccc;">

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" style="padding: 10px; border-radius: 5px; border: 1px solid #ccc;">

        <input type="submit" name="login" value="Login" style="margin-top: 15px; padding: 10px; background: linear-gradient(90deg, #6d28d9 0%, #9333ea 100%); color: white; border: none; border-radius: 5px; cursor: pointer;">
    </form>
    </div>
</div>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>