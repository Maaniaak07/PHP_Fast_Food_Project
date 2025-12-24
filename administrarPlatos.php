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
  $platos = buscarPlatos($db, 'dishes');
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
    <main class="container-fluid">
      <!-- Aquí debemos colocar el partials del header -->
    <div class="bg-box">
            <img src="images/hero-bg.jpg" alt="">
        </div>
        <!-- header section strats -->
        <header class="header_section">
            <div class="container">
                <?php require_once('./partials/navbar.php')?>
            </div>
        </header>
    <!--Listado de nuestros usuarios-->
      <section class="row">
        <article class="col-12">
          <h2 class="display-4 text-white bg text-center pt-5">Administrar Platos</h2>
        </article>
        <?php require_once('./partials/navBar.php') ?>
      <?php 
        if(count($error) > 0):?>
          <h2 class="alert alert-danger text-center p-5 w-100"><?=$error['perfil']; exit()?> </h2>
          
        <?php endif;?>
        <article class="col-12 pt-4">
            <!-- Aquí debemos llamar al programa para registrar usuarios -->
            <table class="table table-dark">
                <thead class="text-center">
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Descripcion</th>
                        <th>Precio</th>
                        <th>Descuento</th>
                        <th>Categoría</th>
                        <th>Ver</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php foreach ($platos as $id => $plato) :?>
                        <tr>
                            <td><?= $plato['id'] ?></td>
                            <td><?= $plato['name']?></td>
                            <td><?php if($plato['description'] === null || $plato['description'] === '') echo "..."; else echo $plato['description']; ?></td>
                            <td><?= $plato['price']?></td>
                            <td><?php if($plato['discount_id'] === 1){
                                echo "Sin descuento";
                            }else if($plato['discount_id'] === 2){
                                echo "10%";
                            }else if($plato['discount_id'] === 3){
                                echo "15%";
                              
                            }else if($plato['discount_id'] === 4){
                                echo "20%";
                            }else{
                                echo "Sin descuento";
                            }
                            ?>
                            </td>
                            <td><?php if($plato['category_id'] === 2){
                                echo "Comida Rápida";
                            }else if($plato['category_id'] === 3){
                                echo "Pizza";
                            }else if($plato['category_id'] === 4){
                                echo "Pasta";
                            }
                            ?>
                            </td>
                            <!-- Envío de ID por Query String -->
                            <td><a href="detallePlato.php?id=<?= $plato['id'];?>"><ion-icon name="eye-outline" size="large"></ion-icon></a></td>
                            <!-- Envío de ID por Query String -->
                            <td><a href="editarPlato.php?id=<?= $plato['id'];?>"><ion-icon name="build-outline" size="large"></ion-icon></a></td>
                            <!-- Envío de ID por Query String -->
                            <td><a href="eliminarPlato.php?id=<?= $plato['id'];?>"><ion-icon name="trash-outline" size="large"></ion-icon></a></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </article>
      </section>
    </main>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/ionicons@5.2.3/dist/ionicons.js"></script>
</body>
</html>