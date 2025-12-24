<?php
    session_start();

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require_once __DIR__ . '/../librerias/PHPMailer-master/src/Exception.php';
    require_once __DIR__ . '/../librerias/PHPMailer-master/src/PHPMailer.php';
    require_once __DIR__ . '/../librerias/PHPMailer-master/src/PHPMailer.php';
    
    function conexion($host,$db,$user,$password){
        try {
            $db = new PDO("mysql:host=$host;dbname=$db", $user, $password);
            return $db;
        }catch (PDOException $error) {
            echo  '<h2 style="color:red;">'.'Ufff ha ocurrido un error: '.$error->getMessage().'</h2>';
        }
    }

    // Función para agregar datos a la tabla usuarios de la base de datos relojes
    function guardarUsuario($db, $tabla,$datos){
        //var_dump($datos); por si deseas ver en que tabla se guarda
        //var_dump($datos); por si deseas ver que datos se estan enviando
        //exit;
        $nombre = $datos['first_name'];
        $apellido = $datos['last_name'];
        $email = $datos['email'];
        $clave = password_hash($datos['password'], PASSWORD_DEFAULT);
        // Perfil : 1 = base 2= supervisor 3 = analista 9= Administrador
        $perfil = 1;
        // 1.- Armar la consulta
        $sql = "insert into $tabla (nombre,apellido,email,clave,perfil) values (:nombre,:apellido,:email,:clave,:perfil)";
        // 2.- Preparar la consulta
        $query = $db->prepare($sql);
        $query->bindValue(':nombre',$nombre);
        $query->bindValue(':apellido',$apellido);
        $query->bindValue(':email',$email);
        $query->bindValue(':clave',$clave);
        $query->bindValue(':perfil',$perfil);
        // 3.- Ejecutar la consulta
        $query->execute();   
    }

    // Función para hacer la busqueda de usuarios
    function buscarUsuarios($db,$tabla){
        // 1.- Armar la consulta
        $sql = "select * from $tabla";
        // 2.- Preparar la consulta
        $query = $db->prepare($sql);
        // 3.- Ejecutar la consulta
        $query->execute();
        // 4.- Traer los datos de la consulta
        $usuarios = $query->fetchAll(PDO::FETCH_ASSOC);
        // var_dump($usuarios);
        // exit;
        return $usuarios;
    }

    // Función para validar los datos del registro de usuario
    function validarRegistro($datos){
        // var_dump($datos);
        // exit;
        $nombre = $datos['first_name'];
        $apellido = $datos['last_name'];
        $email = $datos['email'];
        $clave = $datos['password'];
        $confirmar = $datos['confirm_password'];
        $errores = [];
        if($nombre === ''){
            $errores['nombre'] = 'El campo nombre no puede estar vacío';
        }
        if($apellido === ''){
            $errores['apellido'] = 'El campo apellido no puede estar vacío';
        }
        // Validar: Email --> No debe estar vacio y debe ser un email válido
        // password ---> No debe estar vacío, debe ser número como mínimo 6 dígitos
        // corfirmar ---> No debe estar vacio, debe ser número y como m´nimo 6 digitos.
        // password y confirmar ---> Debe ser iguales
        // Expresiones regulares - regex 
        // método de php. llamado: .test() en JavaScript == preg_match() en PHP

        return $errores;
    }

    function validarMensajePersonalizado($datos){
        $mensajePersonalizado = $datos['mensaje'];
        $errores = [];
        if($mensajePersonalizado === ''){
            $errores['mensaje'] = 'El campo mensaje no puede estar vacío';
        }
        return $errores;
    }

    // Función para ubicar a un solo usuario
    function buscarUsuario($db,$tabla, $id){
        // 1.- Armar la consulta
        $sql = "select * from $tabla where id= $id";
        // 2.- Preparar la consulta
        $query = $db->prepare($sql);
        // 3.- Ejecutar la consulta
        $query->execute();
        // 4.- Traer los datos de la consulta
        $usuario = $query->fetch(PDO::FETCH_ASSOC);
        // var_dump($usuarios);
        // exit;
        return $usuario;
    }

    // Crear una función para ejecutar el vardump()
    function dd($valor){
        echo '<pre>';
            var_dump($valor);
            exit;
        echo '</pre>';
    }

    // Función para validar el iniciar sesión
    function validarIniciar($datos){
        $email = $datos['email'];
        $password = $datos['password'];
        $errores = [];
        if($email === ''){
            $errores['email'] = 'Datos inválidos - Revisar nuevamente';
        }else if (filter_var($email, FILTER_VALIDATE_EMAIL) ==  false){
            $errores['email'] = 'Datos inválidos - Revisar nuevamente';
        }
        if($password === ''){
            $errores['password'] = 'Datos inválidos - Revisar nuevamente';
        }
        return $errores;
    }

    // Función para buscar por email
    function buscarEmail($bd, $tabla, $datos){
        $email = $datos['email'];
        $sql = "SELECT * FROM $tabla WHERE email = '$email'";
        $query = $bd->prepare($sql);
        $query->execute();
        $usuario = $query->fetch(PDO::FETCH_ASSOC);
    
        return $usuario;
    }

    // Función para buscar al usuario por email
    function buscarPorEmail($bd, $tabla, $email){
        $emailRecibido = $email;
        $sql = "select * from $tabla where email= :email";
        
        $query = $bd->prepare($sql);
        $query->bindValue(':email',$emailRecibido);
        
        $query->execute();
        
        $usuario = $query->fetch(PDO::FETCH_ASSOC);
        return $usuario;
    }

    // Activar sesión
    function activarSesion($datos){
        $_SESSION['nombre'] = $datos['nombre'];
        $_SESSION['apellido'] = $datos['apellido'];
        $_SESSION['perfil'] = $datos['perfil'];
        //dd($_SESSION);
    }

    // Función para setear el usuario en las cookies
    function seteoCookies($email){
        // time() + 60 * 60 * 24 * 365 *100
        setcookie('email', $email, time() + 3600 );
    }

    // Función para controlar el acceso al sistema
    function controlAcceso(){
        if(!isset($_COOKIE['email'])){
            return false;
        }else{     
            if(isset($_COOKIE['email'])){
                
                $email = $_COOKIE['email'];
                
                $db = conexion('localhost','restaurant','root','');
                $usuario = buscarPorEmail($db,'users',$email);
                activarSesion($usuario);
                return true;
            }
        }
    }

    // Función para enviar correo electrónico
    function enviarCorreo($datos){
         // dd($datos);
         $nombreCompleto = $datos['first_name'].' '.$datos['last_name'];
         $correo = $datos['email'];

         // dd($correo);
         $mail = new PHPMailer(true);

         try {
            //Server settings
            // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
            $mail->SMTPDebug =0;
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = 'smtp.gmail.com';                     //quien te esta ayudando a enviar el correo
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'Tu correo';                     //SMTP username
            $mail->Password   = 'Tu contraseña de google - Application Password';                               //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
            $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom('Correo al que envías el mensaje', 'Nombres y apellidos a quien envías el mensaje');
            $mail->addAddress($correo, $nombreCompleto);     //Add a recipient
            // $mail->addAddress('ellen@example.com');               //Name is optional
            // $mail->addReplyTo('info@example.com', 'Information');
            // $mail->addCC('cc@example.com');
            // $mail->addBCC('bcc@example.com');

            //Attachments
            // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
            // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = 'Gracias por la confianza';
            $mail->Body    = '
                <html>
                    <h1>Bienvenido a Feane</h1>
                    <h2>Pronto nos comunicaremos con usted.</h2>
                    <p>Gracias por la <b>confianza</b> en nuestros servicios, pronto nos estaremos comunicando con usted.</p>
                    <h2>Listado de platos más comprados:</h2>
                <ul>
                    <li>Hamburguesa</li>
                    <li>Papas fritas</li>
                    <li>Hot dog (perro caliente)</li>
                    <li>Pizza (por porción)</li>
                    <li>Pollo frito</li>
                    <li>Nuggets de pollo</li>
                    <li>Sándwich</li>
                    <li>Tacos (versión rápida / street food)</li>
                    <li>Burritos</li>        
                    <li>Empanadas</li>
                </ul>
                <h5>Disfruta la navidad con la mejor comida... </h5>
                <h5>Saludos cordiales del Grupo Tétanos</h5>
                <h5>Integrantes:</h5>
                <ul>
                    <li>...</li>
                    <li>...</li>
                    <li>...</li>
                    <li>...</li>
                </ul>
                </html>
             ';
             // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

            $mail->send();
            echo 'Correo enviado de manera satisfactoria!!!';
         } catch (Exception $e) {
            echo "Ufff ha ocurrido un: {$mail->ErrorInfo}";
         }
    }

    function enviarCorreoPersonalizado($nombre,$apellido,$correo,$datos){
        $nombreCompleto = $nombre.' '.$apellido;
        $mensaje = $datos['mensaje'];
        //dd($nombreCompleto);
        //dd($correo);
        //dd($mensaje);
        $mail = new PHPMailer(true);

        try {
            $mail->SMTPDebug = 0;
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'Tu correo';
            $mail->Password   = 'Tu contraseña de google - Application Password';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            //$mail->setFrom('Tu correo', 'Nombres y apellidos'); Prueba alternativa
            $mail->setFrom('Correo al que envías el mensaje', 'Nombres y apellidos a quien envías el mensaje');
            $mail->addAddress($correo, $nombreCompleto);

            $mail->isHTML(true);
            $mail->Subject = 'Mensaje personalizado - Feane';

            $mail->Body = "
                <html>
                    <h2>Buen día {$nombre}, este es un mensaje personalizado de Feane</h2>
                    <p>".nl2br(htmlspecialchars($mensaje))."</p>
                    <hr>
                    <small>Enviado desde el sistema Feane</small>
                </html>
            ";

            $mail->send();
            return true;

        } catch (Exception $e) {
            return false;
        }
    }

///////////////////////////FUNCIONES DE PLATOS/////////////////////////////////////
    function guardarPlatos($db, $tabla,$datos,$imagen){
        //var_dump($tabla); 
        //exit;
        $nombre = $datos['name'];
        $descripcion = $datos['description'];
        $precio = $datos['price'];
        $discount_id = $datos['discount_id'];
        $category_id = $datos['category_id'];
        $image = $imagen;
        // Perfil : 1 = base 2= supervisor 3 = analista 9= Administrador
        $perfil = 1;
        // 1.- Armar la consulta
        $sql = "insert into $tabla (name,description,price,discount_id,category_id,image) values (:name,:description,:price,:discount_id,:category_id,:image)";
        // 2.- Preparar la consulta
        $query = $db->prepare($sql);
        $query->bindValue(':name',$nombre);
        $query->bindValue(':description',$descripcion);
        $query->bindValue(':price',$precio);
        $query->bindValue(':discount_id',$discount_id);
        $query->bindValue('category_id',$category_id);
        $query->bindValue(':image',$image);
        // 3.- Ejecutar la consulta
        $query->execute(); 
    }

    //Función para cargar la imagen en nuestro servidor
    function cargarImagen($imagen){
        // dd($imagen['avatar']['name']);
        $imgPlato = $imagen['imagen']['name'];
        //dd($imgPlato);
        $ext = pathinfo($imgPlato,PATHINFO_EXTENSION);
        //dd($ext);
        $archivoOrigen = $imagen['imagen']['tmp_name'];
        //dd($archivoOrigen);
        $nombreArchivo = uniqid('plato-').'.'.$ext;
        //dd($nombreArchivo);
        //dd(uniqid('isil-'));
        //dd(uniqid('CV-'));
        //dd($nombreArchivo);
        $ruta = dirname(__DIR__).'/images/';
        //dd($ruta);
        //dd(dirname(__DIR__).'/images/');
        //dd($imagen);
        $archivoDestino = $ruta.$nombreArchivo;
        //dd($archivoDestino);
        move_uploaded_file($archivoOrigen,$archivoDestino);
        return $nombreArchivo; 
    }

    function buscarPlatos($db,$tabla){
        // 1.- Armar la consulta
        $sql = "select * from $tabla";
        // 2.- Preparar la consulta
        $query = $db->prepare($sql);
        // 3.- Ejecutar la consulta
        $query->execute();
        // 4.- Traer los datos de la consulta
        $platos = $query->fetchAll(PDO::FETCH_ASSOC);
        // var_dump($platos);
        // exit;
        return $platos;
    }

    // Función para validar los datos del registro de usuario
    function validarRegistroPlatos($datos){
        // var_dump($datos);
        // exit;
        $nombre = $datos['name'];
        $descripcion = $datos['description'];
        $precio = $datos['price'];
        $descuento = $datos['discount_id'];
        $categoria = $datos['category_id'];
        $errores = [];
        if($nombre === ''){
            $errores['name'] = 'El campo nombre no puede estar vacío';
        }
        if($precio === ''){
            $errores['price'] = 'El campo precio no puede estar vacío';
        }

        return $errores;
    }

    function buscarPlato($db,$tabla, $id){
        // 1.- Armar la consulta
        $sql = "select * from $tabla where id= $id";
        // 2.- Preparar la consulta
        $query = $db->prepare($sql);
        // 3.- Ejecutar la consulta
        $query->execute();
        // 4.- Traer los datos de la consulta
        $plato = $query->fetch(PDO::FETCH_ASSOC);
        // var_dump($usuarios);
        // exit;
        return $plato;
    }

    function editarPlato($db,$tabla,$datos,$id,$imagen){
        $nombre = $datos['name'];
        $descripcion = $datos['description'];
        $precio = $datos['price'];
        $discount_id = $datos['discount_id'];
        $category_id = $datos['category_id'];
        $image = $imagen;
        // 1.- Armar la consulta
        $sql = "update $tabla set name=:name, description=:description, price=:price, discount_id=:discount_id, category_id=:category_id, image=:image where id= $id";
        // 2.- Preparar la consulta
        $query = $db->prepare($sql);
        $query->bindValue(':name',$nombre);
        $query->bindValue(':description',$descripcion);
        $query->bindValue(':price',$precio);
        $query->bindValue(':discount_id',$discount_id);
        $query->bindValue(':category_id',$category_id);
        $query->bindValue(':image',$image);
        // 3.- Ejecutar la consulta
        $query->execute();
    }

    function eliminarPlato($db,$tabla,$id){
        $sql = "DELETE FROM $tabla WHERE id = :id";
        $query = $db->prepare($sql);
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
    }

    function mostrarPlatos($db, $category_id){
        $sql = "SELECT d.*, c.category
            FROM dishes d
            JOIN categories c ON d.category_id = c.category_id";

        $filtrar = is_int($category_id) && $category_id > 0;

        if ($filtrar) {
            $sql .= " WHERE d.category_id = :category_id";
        }

        $query = $db->prepare($sql);

        if ($filtrar) {
            $query->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        }

        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }


?>