<?php
    require_once('./controladores/funciones.php');
    $db = conexion('localhost','restaurant','root','');
    //var_dump($db);
    //exit;
    $email ='';
    $password = '';
    $errores = [];
    if($_POST){
        $password = $_POST['password'];

        //dd($_POST);
        $db = conexion('localhost','restaurant','root','');
        $errores = validarIniciar($_POST);
        //dd($errores);
        if(count($errores) === 0){
            //dd($errores);
            $usuario = buscarPorEmail($db, 'users',$_POST['email']);
            //dd($usuario);
            if($usuario == false){
                $errores['password'] = 'Datos inválidos - Por favor revisar nuevamente';
            }else{
                if(password_verify($password, $usuario['clave'])== false){
                    $errores['password'] = 'Datos inválidos - Por favor revisar';
                    //dd($errores);
                }else{
                    // Meter al usuario en session - cookies
                    //dd($usuario);
                    activarSesion($usuario);
                    if($_POST['recordarme']){
                        seteoCookies($usuario['email']);
                        //var_dump($_COOKIE); para comprobar que estamos guardando en cookies
                        //exit;
                    }
                    header('location: index.php');
                }
            }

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
        <div class="container">
            <div class="heading_container">
                <h2 class="text-light text-bg-dark">
                    Inicia Sesión en Feane
                </h2>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form_container">
                        <form action="" method="post">
                            <div class="mb-3 pt-3">
                                <input type="text" class="form-control" placeholder="Correo Electrónico" name="email">
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" placeholder="Contraseña" name="password">
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" name="recordarme">
                                <label class="text-light text-bg-dark">Recordarme</label>
                            </div>
                            <div class="btn_box">
                                <button type="submit" class="btn btn-warning">Ingresar</button>
                            </div>
                            <div class="pt-3 mb-3">
                                <a href="register.php" class="text-warning text-bg-dark">¿No tienes una cuenta?</a>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="map_container ">
                        <div id="googleMap"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>