<?php
require_once ("../../database/conection.php");
$db = new database();
$con = $db->conectar();
session_start();
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_FILES['csv_file']['tmp_name'])) {
            $file = $_FILES['csv_file']['tmp_name'];
            $tipo   = $_FILES['csv_file']['type'];
            $tamanio= $_FILES['csv_file']['size'];
            $lineas = file($file);
            
            $i = 0;
            foreach ($lineas as $linea) {
                $cantidad_registros = count($lineas);
                $cantidad_regist_Agregado = $cantidad_registros - 1;

                if ($i != 0) { 
                    $datos = explode(";", $linea);

                    $doc            = trim($datos[0] ?? '');
                    $primer_nombre  = trim($datos[1] ?? '');
                    $otros_nombres  = trim($datos[2] ?? '');
                    $primer_apellido= trim($datos[3] ?? '');
                    $otros_apellidos= trim($datos[4] ?? '');
                    $email          = trim($datos[5] ?? '');
                    $telefono       = trim($datos[6] ?? '');
                    if (!empty($doc) && !empty($email)) {
                        $check_duplicidad = $con->prepare("SELECT * FROM persona WHERE doc = ? OR email = ?");
                        $check_duplicidad->execute([$doc,$email]);

                        if ($check_duplicidad->rowCount() > 0) {
                            $update = $con->prepare("UPDATE persona 
                                SET primer_nombre=?, otros_nombres=?, primer_apellido=?, otros_apellidos=?, telefono=? 
                                WHERE doc=? OR email=?");
                            $update->execute([$primer_nombre,$otros_nombres,$primer_apellido,$otros_apellidos,$telefono,$doc,$email]);
                        } else {
                            $insert = $con->prepare("INSERT INTO persona (doc,primer_nombre,otros_nombres,primer_apellido,otros_apellidos,telefono,email) 
                                VALUES (?,?,?,?,?,?,?)");     
                            $insert->execute([$doc,$primer_nombre,$otros_nombres,$primer_apellido,$otros_apellidos,$telefono,$email]);
                        }
                    }
                }
                $i++;
            }
        echo json_encode(['message' => 'Importación completada']);
        exit;
        }
        elseif(isset($_POST['doc'])) {
            $doc = $_POST['doc'] ?? '';
            $primer_nombre = $_POST['primer-nombre'] ?? '';
            $otros_nombres = $_POST['otros-nombres'] ?? '';
            $primer_apellido = $_POST['primer-apellido'] ?? '';
            $otros_apellidos = $_POST['otros-apellidos'] ?? '';
            $email = $_POST['email'] ?? '';
            $telefono = $_POST['telefono'] ?? '';

            if (empty($doc) || empty($email)) {
                echo json_encode(['error' => 'Documento y correo son obligatorios.']);
                exit;
            }

            $check_duplicidad = $con->prepare("SELECT * FROM persona WHERE doc = ? OR email = ?");
            $check_duplicidad->execute([$doc,$email]);

            if ($check_duplicidad->rowCount() > 0) {
                echo json_encode(['error' => 'El documento o correo ya existe.']);
                exit;
            } 

            $insert = $con->prepare("INSERT INTO persona (doc,primer_nombre,otros_nombres,primer_apellido,otros_apellidos,telefono,email) 
                VALUES (?,?,?,?,?,?,?)");     
            $insert->execute([$doc,$primer_nombre,$otros_nombres,$primer_apellido,$otros_apellidos,$telefono,$email]);
            
            echo json_encode(['message' => 'Empleado agregado exitosamente.']);
            exit;

        }

    }
} catch(Exception $e) {
    echo json_encode(['error'=>'Error en el servidor: '.$e->getMessage()]);
    exit;
}
?>
