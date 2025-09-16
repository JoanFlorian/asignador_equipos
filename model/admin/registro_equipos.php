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

                    $tipo_equipo  = trim($datos[0] ?? '');
                    $marca        = trim($datos[1] ?? '');
                    $modelo       = trim($datos[2] ?? '');
                    $descripcion  = trim($datos[3] ?? '');
                    $stock        = trim($datos[4] ?? '');

                    if (!empty($modelo)) {
                        $check_duplicidad = $con->prepare("SELECT * FROM clasificacion WHERE modelo = ?");
                        $check_duplicidad->execute([$modelo]);

                        if ($check_duplicidad->rowCount() > 0) {
                            $update = $con->prepare("UPDATE clasificacion 
                                SET tipo_equipo_id=?, marca_id=?, descripcion=?, stock_disponible=? 
                                WHERE modelo=?");
                            $update->execute([$tipo_equipo,$marca,$descripcion,$stock,$modelo]);
                        } else {
                            $insert = $con->prepare("INSERT INTO clasificacion (tipo_equipo_id,marca_id,modelo,descripcion,stock_disponible) 
                                VALUES (?,?,?,?,?)");     
                            $insert->execute([$tipo_equipo,$marca,$modelo,$descripcion,$stock]);
                        }
                    }
                }
                $i++;
            }
            echo json_encode(['message' => 'Importación completada']);
            exit;
        }
        elseif(isset($_POST['modelo'])) {
            $tipo_equipo = $_POST['tipo_equipo'] ?? '';
            $marca = $_POST['marca'] ?? '';
            $modelo = $_POST['modelo'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $stock = $_POST['stock'] ?? '';

            if (empty($modelo)) {
                echo json_encode(['error' => 'El modelo es obligatorio.']);
                exit;
            }

            $check_duplicidad = $con->prepare("SELECT * FROM clasificacion WHERE modelo = ?");
            $check_duplicidad->execute([$modelo]);

            if ($check_duplicidad->rowCount() > 0) {
                echo json_encode(['error' => 'El modelo ya existe.']);
                exit;
            } 

            $insert = $con->prepare("INSERT INTO clasificacion (tipo_equipo_id,marca_id,modelo,descripcion,stock_disponible) 
                VALUES (?,?,?,?,?)");     
            $insert->execute([$tipo_equipo,$marca,$modelo,$descripcion,$stock]);
            
            echo json_encode(['message' => 'Equipo agregado exitosamente.']);
            exit;
        }
    }
} catch(Exception $e) {
    echo json_encode(['error'=>'Error en el servidor: '.$e->getMessage()]);
    exit;
}
?>
