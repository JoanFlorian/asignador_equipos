<?php
require_once ("database/conection.php");
$db = new database();
$con = $db->conectar();
session_start();

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $rol = $_POST['id_tip_us'] ?? '';
        $doc = $_POST['doc'] ?? '';
        $primer_nombre = $_POST['primer-nombre'] ?? '';
        $otros_nombres = $_POST['otros-nombres'] ?? '';
        $primer_apellido = $_POST['primer-apellido'] ?? '';
        $otros_apellidos = $_POST['otros-apellidos'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($doc=="" || $primer_nombre=="" || $primer_apellido=="" || $email=="" || $password=="") {
            echo json_encode(['error'=>'Campos no diligenciados.']);
            exit;
        }

        if ($password !== $confirm_password) {
            echo json_encode(['error'=>'Las contraseñas no coinciden.']);
            exit;
        }
        $validacion = $con->prepare("SELECT * FROM user WHERE correo = ?");
        $validacion->execute([$email]);
        if ($validacion->rowCount() > 0) {
            echo json_encode(['error'=>'El usuario ya ha sido registrado.']);
            exit;
        }
        if (!isset($_FILES['perfil-photo']) || $_FILES['perfil-photo']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['error'=>'Error al subir la imagen.']);
            exit;
        }

        $fileTMPath = $_FILES['perfil-photo']['tmp_name'];
        $fileName = $_FILES['perfil-photo']['name'];
        $fileSize = $_FILES['perfil-photo']['size'];
        $fileType = $_FILES['perfil-photo']['type'];
        $allowed_types = ["image/jpeg","image/jpg","image/png"];

        if (!in_array($fileType,$allowed_types)) {
            echo json_encode(['error'=>'Solo se permiten archivos JPEG o PNG.']);
            exit;
        }

        if ($fileSize > 200*1024) {
            echo json_encode(['error'=>'El archivo es muy grande. Max 200KB.']);
            exit;
        }

        $directorio = "controller/perfil-photos/";
        $newFileName = uniqid()."-".$fileName;
        $destinyPath = $directorio.$newFileName;

        if (!move_uploaded_file($fileTMPath, $destinyPath)) {
            echo json_encode(['error'=>'Error al mover el archivo.']);
            exit;
        }

        $password_cifrado = password_hash($password, PASSWORD_DEFAULT, ["cost"=>12]);

        $sql = $con->prepare("INSERT INTO user (doc,nombre,otros_nombres,apellido,otros_apellidos,telefono,correo,password,id_tip_user,perfil_img) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $sql->execute([$doc,$primer_nombre,$otros_nombres,$primer_apellido,$otros_apellidos,$telefono,$email,$password_cifrado,$rol,$destinyPath]);

        echo json_encode(['message'=>'Usuario registrado exitosamente.']);
        exit;
    } else {
        echo json_encode(['error'=>'Método no permitido']);
        exit;
    }
} catch(Exception $e) {
    echo json_encode(['error'=>'Error en el servidor: '.$e->getMessage()]);
    exit;
}
?>