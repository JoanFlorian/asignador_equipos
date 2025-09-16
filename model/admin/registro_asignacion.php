<?php
require_once ("../../database/conection.php");
$db = new database();
$con = $db->conectar();
session_start();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
       
        if (isset($_FILES['csv_file']['tmp_name'])) {
            $file = $_FILES['csv_file']['tmp_name'];
            $lineas = file($file);
            
            $i = 0;
            foreach ($lineas as $linea) {
                if ($i != 0) { 
                    $datos = explode(";", $linea);

                    $persona_id      = trim($datos[0] ?? '');
                    $clasificacion_id= trim($datos[1] ?? '');
                    $serial          = trim($datos[2] ?? '');
                    $observaciones   = trim($datos[3] ?? '');

                    if (!empty($persona_id) && !empty($clasificacion_id) && !empty($serial)) {
                        
                        $check_serial = $con->prepare("SELECT * FROM asignacion_equipo WHERE serial = ?");
                        $check_serial->execute([$serial]);

                        if ($check_serial->rowCount() == 0) {
                            $insert = $con->prepare("INSERT INTO asignacion_equipo 
                                (persona_id, clasificacion_id, serial, fecha_asignacion, observaciones) 
                                VALUES (?,?,?,?,?)");     
                            $insert->execute([$persona_id, $clasificacion_id, $serial, date("Y-m-d H:i:s"), $observaciones]);
                        }
                    }
                }
                $i++;
            }
            echo json_encode(['message' => 'Importación de asignaciones completada']);
            exit;
        } 
        
        elseif(isset($_POST['persona_id'])) {
            $persona_id       = $_POST['persona_id'] ?? '';
            $clasificacion_id = $_POST['clasificacion_id'] ?? '';
            $serial           = $_POST['serial'] ?? '';
            $observaciones    = $_POST['observaciones'] ?? '';

            if (empty($persona_id) || empty($clasificacion_id) || empty($serial)) {
                echo json_encode(['error' => 'Todos los campos son obligatorios.']);
                exit;
            }

            
            $check_serial = $con->prepare("SELECT * FROM asignacion_equipo WHERE serial = ?");
            $check_serial->execute([$serial]);

            if ($check_serial->rowCount() > 0) {
                echo json_encode(['error' => 'El serial ya está asignado.']);
                exit;
            } 

            $insert = $con->prepare("INSERT INTO asignacion_equipo 
                (persona_id, clasificacion_id, serial, fecha_asignacion, observaciones) 
                VALUES (?,?,?,?,?)");     
            $insert->execute([$persona_id, $clasificacion_id, $serial, date("Y-m-d H:i:s"), $observaciones]);
            
            echo json_encode(['message' => 'Asignación registrada exitosamente.']);
            exit;
        }
    }
} catch(Exception $e) {
    echo json_encode(['error'=>'Error en el servidor: '.$e->getMessage()]);
    exit;
}
?>
