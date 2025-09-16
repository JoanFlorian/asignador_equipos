<?php
session_start();
require_once("../database/conection.php");
$con = new database();
$sql = $con->conectar();

if (isset($_POST['inicio'])) {
    $email = $_POST['email'];
    $contrasena = $_POST['password']; 
    $user = $sql->prepare("SELECT * FROM user INNER JOIN tip_user ON user.id_tip_user = tip_user.id_tip_user WHERE correo ='$email'");
    $user->execute();
    $fila = $user->fetch();

    if ($fila) {
        if (password_verify($contrasena, $fila['password'])) {
            $_SESSION['correo'] = $fila['correo'];
            $_SESSION['tipo'] = $fila['id_tip_user'];

            if ($_SESSION['tipo'] == 1) {
                header("Location: ../model/admin/productos.php");
                exit();
            } elseif ($_SESSION['tipo'] == 2) {
                header("Location: ../model/vendedor/sales.php");
                exit();
            } elseif ($_SESSION['tipo'] == 3) {
                header("Location: ../model/gestor_compras/proveedores.php");
                exit();
            } else {
                echo '<script>alert("ROL NO ENCONTRADO"); window.location="../index.html";</script>';
                exit();
            }
        } else {
            echo '<script>alert("CONTRASEÑA INCORRECTA"); window.location="../index.html";</script>';
            exit();
        }
    } else {
        echo '<script>alert("USUARIO NO ENCONTRADO"); window.location="../index.html";</script>';
        exit();
    }
}
?>
