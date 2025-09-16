<?php
require_once ("../../database/conection.php");
$db= new database();    
$con = $db->conectar();
session_start();

if(isset($_POST['crear_compra'])){
    $fecha = date("Y-m-d H:i:s");
    $proveedor = $_POST['proveedor']; 
    $estado = $_POST['estado'];
    $metodo_pago = $_POST['metodo_pago'];
    $tip_tran = 2; 
    $sql = $con->prepare("INSERT INTO transaction (fecha, id_proveedor, id_estado, id_tip_tran,id_meto_pago) VALUES (?, ?, ?, ?,?)");
    $sql->execute([$fecha, $proveedor, $estado, $tip_tran,$metodo_pago]);
    $id_transaccion = $con->lastInsertId(); 
    if (!empty($_POST['productos']) && !empty($_POST['cantidad'])) {
        foreach ($_POST['productos'] as $index => $id_producto) {
            $cantidad = $_POST['cantidad'][$index];

            if ($id_producto != "" && $cantidad > 0) {
                $detalle = $con->prepare("INSERT INTO detalle_tran (id_tran, id_producto, cantidad) VALUES (?, ?, ?)");
                $detalle->execute([$id_transaccion, $id_producto, $cantidad]);
                $inventario_mov = $con->prepare("INSERT INTO inventario_mov (id_producto, cantidad, fecha, id_tip_tran, id_transaction) VALUES (?, ?, NOW(), ?, ?)");
                $inventario_mov->execute([$id_producto, $cantidad, $tip_tran, $id_transaccion]);
                $inventario = $con->prepare("UPDATE product SET cantidad = cantidad + ? WHERE id_producto = ?");
                $inventario->execute([$cantidad, $id_producto]);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Compra</title>
  <link rel="stylesheet" href="../../controller/css/salestyles.css">
</head>
<body>
  <h2>Registrar Compra</h2>
  <form method="POST" action="" enctype="multipart/form-data">   

    <label for="proveedor">Proveedor</label>
    <select name="proveedor" id="proveedor" required>
      <option value="">Selecciona un proveedor</option>
      <?php
      $control = $con->prepare("SELECT * FROM proveedor");
      $control->execute();
      while ($prov = $control->fetch(PDO::FETCH_ASSOC)) {
          echo "<option value='".$prov['doc']."'>".$prov['nombre']." - ".$prov['doc']."</option>";
      }
      ?>
    </select>

    <label for="estado">Estado</label>
    <select name="estado" id="estado" required>
      <option value=""> Selecciona una opción </option>
      <?php
      $control = $con -> prepare("SELECT * FROM estado");
      $control -> execute();
      while ($estado = $control -> fetch(PDO::FETCH_ASSOC)) {
          echo "<option value=". $estado ['id_estado'] . ">" . $estado['estado'] . "</option>";
      }
      ?>
    </select>
      <label for="metodo_pago">Metodo de Pago</label>
        <select name="metodo_pago" id="metodo_pago" required>
          <option value=""> Selecciona un producto </option>
          <?php
          $producto = $con->prepare("SELECT * FROM metodo_pago");
          $producto->execute();
          while ($pd = $producto->fetch(PDO::FETCH_ASSOC)) {
              echo "<option value=". $pd ['id_meto_pago'] . ">" . $pd['metodo_pago'] . "</option>";
          }
          ?>
        </select>      
    <div id="productos-container">
      <div class="producto-item">
        <label for="productos">Producto:</label>
        <select name="productos[]" required>
          <option value=""> Selecciona un producto </option>
          <?php
          $producto = $con->prepare("SELECT * FROM product");
          $producto->execute();
          while ($pd = $producto->fetch(PDO::FETCH_ASSOC)) {
              echo "<option value=". $pd ['id_producto'] . ">" . $pd['nombre'] . "</option>";
          }
          ?>
        </select>
        
        <label>Cantidad</label>
        <input type="number" name="cantidad[]" min="1" required><br>
      </div>
    </div>
    
    <br>
    <button type="button" onclick="agregarProducto()">➕ Añadir producto</button>
    <br><br>

    <button type="submit" name="crear_compra">Registrar Compra</button>
    <button type="reset">Cancelar</button>
  </form>
  
  <script>
    function agregarProducto() {
      let container = document.getElementById("productos-container");
      let nuevo = container.querySelector(".producto-item").cloneNode(true);
      nuevo.querySelector("select").selectedIndex = 0;
      nuevo.querySelector("input").value = "";
      container.appendChild(nuevo);
    }
  </script>
</body>
</html>
