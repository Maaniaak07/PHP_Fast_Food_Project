<?php
    session_start();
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
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link rel="shortcut icon" href="images/favicon.png" type="">

    <title> Feane </title>

    <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
    <link href="css/responsive.css" rel="stylesheet" />
</head>
<body>
    <main class="container-fluid">
        <div class="bg-box">
            <img src="images/hero-bg.jpg" alt="">
        </div>
        <header class="header_section">
            <div class="container">
                <?php require_once('./partials/navbar.php')?>
            </div>
        </header>
        <section class="row">
            <article class="col-12">
            <h2 class="display-4 text-white bg text-center pt-5 pb-4">Administrar Usuarios</h2>
            </article>
            <article class="col-12">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>Identificación</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Correo electrónico</th>
                            <th>Enviar correo</th>    
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $id => $usuario) :?>
                            <tr>
                                <td><?= $usuario['id'] ?></td>
                                <td><?= $usuario['nombre']?></td>
                                <td><?= $usuario['apellido']?></td>
                                <td><?= $usuario['email']?></td>
                                <td><a href="correoPersonalizado.php?id=<?= $usuario['id'];?>" class="btn btn-sm btn-warning">Enviar correo</a></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </article>
        </section>
    </main>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>