<?php 
//set session
session_start();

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
    <title>Dashboard Pelamar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        body{
            margin:0;
            font-family:Arial,sans-serif;
            background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 45%, #c084fc 100%);
            background-size:cover;
            background-position:center;
            min-height:100vh;
            color:#fdf4ff;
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

        .page{
            max-width:980px;
            margin:auto;
            padding:40px 20px;
        }

        .header{
            margin-bottom:25px;
        }

        .header h1{
            margin:0;
            font-size:36px;
        }

        .welcome{
            color:#fff;
            font-size:18px;
        }

        .card{
            background:rgba(124, 58, 237, 0.4);
            backdrop-filter:blur(12px);
            border-radius:20px;
            padding:30px;
            box-shadow:0 8px 30px rgba(0,0,0,.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card p{
            color:#fff;
        }

        .nav-list{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
            list-style:none;
            padding:0;
            margin-top:20px;
        }

        .nav-list li{
            background:transparent;
        }

        .nav-list a{
            display:block;
            text-decoration:none;
            text-align:center;
            color:#fff;
            background:rgba(255,255,255,.15);
            padding:18px;
            border-radius:15px;
            font-weight:bold;
            transition:.3s;
        }

        .nav-list a:hover{
            background:rgba(124, 58, 237, 0.8);
            transform:translateY(-5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        @media(max-width:680px){
            .nav-list{
                grid-template-columns:1fr;
            }
        }
    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="./index.php">
            ASPMB
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="./index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="./registrasi.php">Registrasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <main class="page">

        <section class="header">
            <div>
                <h1>Dashboard Pelamar</h1>
                <p class="welcome">
                    Selamat Datang
                    <strong><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></strong>
                </p>
            </div>
        </section>

        <section class="card">
            <p>Gunakan menu di bawah untuk mengelola pendaftaran dan dokumen Anda.</p>

            <ul class="nav-list">
                <li><a href="./index.php">🏠 Beranda</a></li>
                <li><a href="./registrasi.php">📝 Registrasi</a></li>
                <li><a href="./dokumen.php">📁 Dokumen</a></li>
                <li><a href="./kelulusan.php">🎓 Kelulusan</a></li>
                <li><a href="../logout.php">🚪 Logout</a></li>
            </ul>
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>