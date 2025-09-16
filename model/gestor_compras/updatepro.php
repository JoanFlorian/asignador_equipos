<?php 
require_once("../../database/conection.php");
$db= new database();    
$con = $db->conectar();
session_start();


if (isset($_POST['actualizar'])) {
    $doc = $_POST['doc_proveedor'];
    $nombre = $_POST['nombre_proveedor'];
    $telefono = $_POST['telefono_proveedor'];
    $correo = $_POST['correo_proveedor'];
    $direccion = $_POST['direccion_proveedor'];
    $estado = $_POST['estado'];

    $update = $con->prepare("UPDATE proveedor 
                             SET nombre = ?, telefono = ?, correo = ?, direccion = ?, id_estado = ? 
                             WHERE doc = ?");
    $update->execute([$nombre, $telefono, $correo, $direccion, $estado, $doc]);

    echo '<script>alert("Proveedor actualizado exitosamente.");</script>';
    echo "<script>window.location='provedores.php'</script>";
}

if (isset($_POST['eliminar'])) {
    $doc = $_POST['doc_proveedor'];

    $delete = $con->prepare("DELETE FROM proveedor WHERE doc = ?");
    $delete->execute([$doc]);

    echo '<script>alert("Proveedor eliminado exitosamente.");</script>';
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
    <?php 
    $sql = $con->prepare("SELECT * FROM proveedor INNER JOIN estado ON estado.id_estado=proveedor.id_estado WHERE doc = ?");
    $sql->execute([$_GET['id']]);
    $fila= $sql->fetch(PDO::FETCH_ASSOC);
    ?>
<form action="" method="POST">
    <label for="nombre">Documento:</label><br>
    <input type="text" name="doc_proveedor" id="doc" value="<?php echo $fila['doc']?>" required><br><br>
    <label for="nombre">Nombre:</label><br>
    <input type="text" name="nombre_proveedor" id="nombre" value="<?php echo $fila['nombre']?>" required><br><br>

    <label for="telefono">Teléfono:</label><br>
    <input type="text" name="telefono_proveedor" id="telefono" value="<?php echo $fila['telefono']?>" required><br><br>

    <label for="correo">Correo electrónico:</label><br>
    <input type="email" name="correo_proveedor" id="correo" value="<?php echo $fila['correo']?>"  required><br><br>

    <label for="direccion">Dirección:</label><br>
    <input type="text" name="direccion_proveedor" id="direccion" value="<?php echo $fila['direccion']?>"><br><br>

    <label for="estado">Estado</label>
    <select name="estado" id="estado" required>
      <?php
      $control = $con -> prepare("SELECT * FROM estado WHERE id_estado >3");
      $control -> execute();
      while ($estado = $control -> fetch(PDO::FETCH_ASSOC)) {
          echo "<option value=". $estado ['id_estado'] . ">" . $estado['estado'] . "</option>";
      }
      ?>
    </select>

    <button type="submit" name="actualizar"  >Actualizar</button>
    <button type="submit" name="eliminar"  >Eliminar</button>

</form>

</body>
</html>