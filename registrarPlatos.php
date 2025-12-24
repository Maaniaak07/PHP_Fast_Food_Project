<?php
    require_once('./controladores/funciones.php');
    $db = conexion('localhost', 'restaurant', 'root', '');
    //var_dump($db);
    //exit;

    $nombre = '';
    $descripcion = '';
    $precio = '';
    $discount_id = '';
    $category_id = '';
    $errores = [];
    if($_POST){
        //dd($_POST);
        // dd($_FILES);
        // var_dump($_POST);
        // var_dump($_POST['first_name']);
        // $nombre = $_POST['first_name'];
        // var_dump($nombre);
        // exit;
        $nombre = $_POST['name'];
        $descripcion = $_POST['description'];
        $precio = $_POST['price'];
        $discount_id = $_POST['discount_id'];
        $category_id = $_POST['category_id'];
        $errores = validarRegistroPlatos($_POST);
        //var_dump($errores);
        //exit;
        if(count($errores) === 0){
            $imagen = cargarImagen($_FILES);
            guardarPlatos($db, 'dishes',$_POST, $imagen);
            header('location: administrarGeneral.php');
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
        <div class="container ">
            <div class="heading_container">
                <h2 class="text-light text-bg-dark">
                    Registrar Platos
                </h2>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form_container">
                        
                        <form action="" method="post" enctype="multipart/form-data">
                            <div class="mb-3 pt-3">
                                <input type="text" class="form-control" placeholder="Nombre del Plato..."
                                    name="name">
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Descripcion del Plato..."
                                    name="description">
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Ingrese su precio..."
                                    name="price">
                            </div>
                            <select class="form-select form-select-lg rounded p-2" aria-label="Small select example" name="discount_id">
                                <option selected>Seleccione un descuento...</option>
                                <option value="1">Sin Descuento</option>
                                <option value="2">10%</option>
                                <option value="3">15%</option>
                                <option value="4">20%</option>
                            </select>
                            <select class="form-select form-select-lg rounded p-2" aria-label="Small select example" name="category_id">
                                <option selected>Seleccione una categoría...</option>
                                <option value="2">Comida Rápida</option>
                                <option value="3">Pizza</option>
                                <option value="4">Pasta</option>
                            </select>
                            <div class="mb-3 mt-3">
                                <label for="formFile" class="form-label" style="color:white">Ingrese una imagen del plato:</label>
                                <input class="form-control" type="file" id="formFile" name="imagen">
                            </div>
                            <div class="btn_box">
                            <button type="submit" class=" btn btn-warning">Registrar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>