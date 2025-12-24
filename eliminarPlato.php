<?php
    require_once('./controladores/funciones.php');

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id === 0) {
        header('location: administrarPlatos.php');
        exit;
    }

    $db = conexion('localhost','restaurant','root','');
    $plato = buscarPlato($db, 'dishes', $id);

    if (!$plato) {
        header('location: administrarPlatos.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        eliminarPlato($db, 'dishes', $id);
        header('location: administrarPlatos.php');
        exit;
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
        <div class="container col-md-12 d-flex justify-content-center">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <article class="col-12">
                        <h2 class="text-light text-bg-dark text-center">
                            Detalle del Plato
                        </h2>
                    </article>
                    <form class="col-md-12 text-center pt-3" action="" method="post" enctype="multipart/form-data">
                            <div class="card">
                                <img class="card-img-top" style="width: auto; height: 400px"  src="./images/<?=$plato['image'] ?>" alt="<?=$plato['name'] ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?=$plato['name'] ?></h5>
                                    <p class="card-text"><?php if($plato['description'] === '' || $plato['description'] === null) echo '...'; else echo $plato['description']; ?></p>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Precio: <?=$plato['price'] ?></li>
                                    <li class="list-group-item">Descuento: <?php if($plato['discount_id'] === 1){
                                        echo 'Sin Descuento';
                                        }else if($plato['discount_id'] === 2){
                                            echo '10%';
                                        }else if($plato['discount_id'] === 3){
                                            echo '15%';
                                        }else if($plato['discount_id'] === 4){
                                            echo '20%';
                                        }else{
                                            echo 'Sin Descuento';
                                        }
                                        ?>
                                    </li>
                                    <li class="list-group-item">Categoría: <?php if($plato['category_id'] === 2){
                                        echo 'Comida Rápida';
                                        }else if($plato['category_id'] === 3){
                                            echo 'Pizza';
                                        }else if($plato['category_id'] === 4){
                                            echo 'Pasta';
                                        }
                                        ?>
                                    </li>
                                </ul>
                            </div>
                            <div class="pt-4 d-flex justify-content-between">
                                <a class="btn btn-outline-warning text-center d-block" href="administrarPlatos.php">
                                    Cancelar
                                </a>
                                <button type="submit" class=" btn btn-outline-danger">Eliminar</button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>