<?php
    $id = $_GET['id'];
    require_once('./controladores/funciones.php');
    $db = conexion('localhost', 'restaurant', 'root', '');
    
    if(!isset($_SESSION['nombre'])){
        //dd($_SESSION);
        header('location: login.php');
    }

    $db = conexion('localhost','restaurant','root','');
    $usuario = buscarUsuario($db, 'users', $id);

    $mensajePersonalizado = "";
    $errores = [];

    if($_POST){
        //dd($_POST);
        // dd($_FILES);
        // var_dump($_POST);
        // var_dump($_POST['first_name']);
        // $nombre = $_POST['first_name'];
        // var_dump($nombre);
        // exit;
        $nombre = $usuario['nombre'];
        $apellido = $usuario['apellido'];
        $email = $usuario['email'];
        $mensajePersonalizado = $_POST['mensaje'];
        //dd($mensajePersonalizado);
        $errores = validarMensajePersonalizado($_POST);
        //var_dump($errores);
        //exit;
        if(count($errores) === 0){
            enviarCorreoPersonalizado($nombre,$apellido,$email,$_POST);
            header('location: administrarUsuarios.php');
        }
        
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!-- Site Metas -->
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link rel="shortcut icon" href="images/favicon.png" type="">

    <title> Feane </title>

    <!-- bootstrap core css -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

    <!--owl slider stylesheet -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <!-- nice select  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
    <!-- font awesome style -->
    <link href="css/font-awesome.min.css" rel="stylesheet" />

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet" />
    <!-- responsive style -->
    <link href="css/responsive.css" rel="stylesheet" />
</head>

<body>
    <div class="container-fluid">
        <div class="bg-box">
            <img src="images/hero-bg.jpg" alt="">
        </div>
        <!-- header section strats -->
        <header class="header_section">
            <div class="container">
                <?php require_once('./partials/navbar.php')?>
            </div>
        </header>
        <!-- end header section -->
         <?php
            if(count($errores) > 0):?> 
                <ul class="alert alert-danger">
                    <?php
                    foreach ($errores as $index =>  $error) :?>
                        <li><?=$error ?> </li>      
                    <?php endforeach;?>
                </ul>
            <?php endif?>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="container">
                <div class="heading_container align-items-center">
                    <h2 class="text-light text-bg-dark">
                        Envía un mensaje personalizado
                    </h2>
                </div>
                <div class="row">
                    <div class="col-md-6 pt-5">
                        <div class="form_container">
                            <ul class="list-group pb-4">
                                <li class="list-group-item active" aria-current="true">Usuario</li>
                                <li class="list-group-item">Nombre: <?= $usuario['nombre'] ?></li>
                                <li class="list-group-item">Apellido: <?= $usuario['apellido'] ?></li>
                                <li class="list-group-item">Correo Electrónico: <?= $usuario['email'] ?></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 pt-5 pb-5 form-floating">
                        <textarea class="form-control" placeholder="Deja tu comentario aqui..." id="floatingTextarea2" style="height: 250px" name="mensaje"></textarea>
                    </div>
                    <div class="col-md-12 text-center d-flex justify-content-center">
                        <a href="administrarUsuarios.php" class="btn btn-warning">
                            Volver
                        </a>
                        <div class="btn_box">
                            <button type="submit" class=" btn btn-warning mx-5">Enviar Correo</button>
                        </div>
                    </div>
                </div> 
            </div>
        </form>
    </div>
</body>

</html>