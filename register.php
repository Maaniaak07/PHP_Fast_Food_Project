<?php
    require_once('./controladores/funciones.php');
    $db = conexion('localhost', 'restaurant', 'root', '');
    //var_dump($db);
    //exit;

    $nombre = '';
    $apellido = '';
    $email = '';
    $clave = '';
    $confirmar = '';
    $errores = [];
    if($_POST){
        //dd($_POST);
        // dd($_FILES);
        // var_dump($_POST);
        // var_dump($_POST['first_name']);
        // $nombre = $_POST['first_name'];
        // var_dump($nombre);
        // exit;
        $nombre = $_POST['first_name'];
        $apellido = $_POST['last_name'];
        $email = $_POST['email'];
        $clave = $_POST['password'];
        $confirmar = $_POST['confirm_password'];
        $errores = validarRegistro($_POST);
        // var_dump($errores);
        // exit;
        if(count($errores) === 0){
            guardarUsuario($db, 'users',$_POST);
            enviarCorreo($_POST);
            header('location: login.php');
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
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <!-- nice select  -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css"
        integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ=="
        crossorigin="anonymous" />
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
        <div class="container">
            <div class="heading_container">
                <h2 class="text-light text-bg-dark">
                    Crea tu cuenta en Feane
                </h2>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form_container">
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
                            <div class="mb-3 pt-3">
                                <input type="text" class="form-control" placeholder="Ingresa tu Nombre..."
                                    name="first_name">
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Ingresa tu Apellido..."
                                    name="last_name">
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Ingrese tu email..."
                                    name="email">
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" placeholder="Ingresa una Contraseña..."
                                    name="password">
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" placeholder="Confirma la Contraseña..."
                                    name="confirm_password">
                            </div>
                            <div class="btn_box">
                            <button type="submit" class=" btn btn-warning">Registrarse</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>