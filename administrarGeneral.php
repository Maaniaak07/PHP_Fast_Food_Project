<?php
    $error = [];
    require_once('./controladores/funciones.php');
    if(!isset($_SESSION['nombre'])){
        header('location: login.php');
    }else{
        if($_SESSION['perfil'] !== 9){
            $error['perfil'] = 'No tienes permiso de Administrador';
        }
    }
    $db = conexion('localhost','restaurant','root','');
    $usuarios = buscarUsuarios($db, 'users');
  
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link rel="shortcut icon" href="images/favicon.png" type="">

    <title>Menú Administrador - Feane</title>

    <!-- bootstrap core css -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
    <!-- font awesome style -->
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <!-- Custom styles -->
    <link href="css/style.css" rel="stylesheet" />
    <link href="css/responsive.css" rel="stylesheet" />

    <style>
        .admin-section {
            min-height: 100vh;
            padding: 100px 0;
            position: relative;
        }

        .admin-title {
            font-family: 'Dancing Script', cursive;
            font-size: 4rem;
            color: #ffffff;
            text-align: center;
            margin-bottom: 60px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .admin-card {
            background: #ffffff;
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .admin-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(255,193,7,0.3);
        }

        .admin-icon {
            font-size: 80px;
            margin-bottom: 30px;
            color: #222831;
        }

        .admin-card h3 {
            font-size: 1.5rem;
            color: #222831;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .admin-btn {
            background: #007bff;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-weight: 500;
            border: none;
        }

        .admin-btn:hover {
            background: #0056b3;
            color: white;
            text-decoration: none;
            transform: scale(1.05);
        }

        .bg-box {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .bg-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.4);
        }

        @media (max-width: 768px) {
            .admin-title {
                font-size: 2.5rem;
            }
            
            .admin-card {
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-box">
        <img src="images/hero-bg.jpg" alt="">
    </div>

    <!-- header section -->
    <header class="header_section">
        <div class="container">
            <?php require_once('./partials/navbar.php')?>
        </div>
    </header>

    <!-- Admin Menu Section -->
    <section class="admin-section">
        <div class="container-fluid ">
            <h1 class="admin-title">Menú Administrador</h1>
            
            <div class="row grid justify-content-center">
                <!-- Registrar Plato -->
                <div class="col-lg-4 col-md-6 mb-4 p-4">
                    <div class="admin-card">
                        <div>
                            <div class="admin-icon">
                                <i class="fa fa-plus-circle" aria-hidden="true"></i>
                            </div>
                            <h3>Registrar Platos</h3>
                        </div>
                        <a href="registrarPlatos.php" class="admin-btn">Ir a algún lugar</a>
                    </div>
                </div>

                <!-- Administrador Platos -->
                <div class="col-lg-4 col-md-6 mb-4 p-4">
                    <div class="admin-card">
                        <div>
                            <div class="admin-icon">
                                <i class="fa fa-cutlery" aria-hidden="true"></i>
                            </div>
                            <h3>Administrador Platos</h3>
                        </div>
                        <a href="administrarPlatos.php" class="admin-btn">Ir a algún lugar</a>
                    </div>
                </div>

                <!-- Administrar Usuarios -->
                <div class="col-lg-4 col-md-6 mb-4 p-4">
                    <div class="admin-card">
                        <div>
                            <div class="admin-icon">
                                <i class="fa fa-user" aria-hidden="true"></i>
                            </div>
                            <h3>Administrar Usuarios</h3>
                        </div>
                        <a href="administrarUsuarios.php" class="admin-btn">Ir a algún lugar</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <!-- Bootstrap js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>