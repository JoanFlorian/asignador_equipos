<?php 
require_once("../../database/conection.php");
$db= new database();    
$con = $db->conectar();
session_start();
if(isset($_POST['crear'])){
    $doc=$_POST['doc_proveedor'];
    $nombre=$_POST['nombre_proveedor'];
    $telefono=$_POST['telefono_proveedor'];
    $correo=$_POST['correo_proveedor'];
    $direccion=$_POST['direccion_proveedor'];
    $estado=$_POST['estado'];

    $crear = $con->prepare("INSERT INTO proveedor (doc, nombre, telefono, correo, direccion, id_estado) VALUES (?, ?, ?, ?, ?, ?)");
    $crear->execute([$doc, $nombre, $telefono, $correo, $direccion, $estado]);
    echo '<script>alert("Proveedor registrado exitosamente.");</script>';
    echo "<script>window.location='provedores.php'</script>";

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../controller/css/updatestyles.css">
</head>
<body>
    <h2>Registro de Proveedores</h2>
<form action="" method="POST">
    <label for="nombre">Documento:</label><br>
    <input type="text" name="doc_proveedor" id="doc" required><br><br>
    <label for="nombre">Nombre:</label><br>
    <input type="text" name="nombre_proveedor" id="nombre" required><br><br>

    <label for="telefono">Teléfono:</label><br>
    <input type="text" name="telefono_proveedor" id="telefono" required><br><br>

    <label for="correo">Correo electrónico:</label><br>
    <input type="email" name="correo_proveedor" id="correo" required><br><br>

    <label for="direccion">Dirección:</label><br>
    <input type="text" name="direccion_proveedor" id="direccion"><br><br>

    <label for="estado">Estado</label>
    <select name="estado" id="estado" required>
      <option value=""> Selecciona una opción </option>
      <?php
      $control = $con -> prepare("SELECT * FROM estado WHERE id_estado >3");
      $control -> execute();
      while ($estado = $control -> fetch(PDO::FETCH_ASSOC)) {
          echo "<option value=". $estado ['id_estado'] . ">" . $estado['estado'] . "</option>";
      }
      ?>
    </select>

    <button type="submit" name="crear"  >Registrar Provedor</button>
</form>

</body>
</html>