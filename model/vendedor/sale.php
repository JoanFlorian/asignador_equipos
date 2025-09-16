<?php
require_once ("../../database/conection.php");
$db= new database();    
$con = $db->conectar();
session_start();
if(isset($_POST['crear_venta'])){
    $fecha=date("Y-m-d H:i:s");;
    $metodo_pago=$_POST['metodo_pago'];
    $estado=$_POST['estado'];
    $tip_tran=1;
    $sql= $con->prepare("INSERT INTO transaction (fecha,id_meto_pago,id_estado,id_tip_tran) VALUES('$fecha','$metodo_pago','$estado','$tip_tran')");
    $sql->execute();
    $id_transaccion = $con->lastInsertId(); 
   
    if (!empty($_POST['productos']) && !empty($_POST['cantidad'])) {
        foreach ($_POST['productos'] as $index => $id_producto) {
            $cantidad = $_POST['cantidad'][$index];

            if ($id_producto != "" && $cantidad > 0) {
                $detalle = $con->prepare("INSERT INTO detalle_tran (id_tran, id_producto, cantidad) VALUES (?, ?, ?)");
                $detalle->execute([$id_transaccion, $id_producto, $cantidad]);
                $inventario_mov = $con->prepare("INSERT INTO inventario_mov (id_producto, cantidad, fecha, id_tip_tran, id_transaction) VALUES (?, ?, NOW(), ?, ?)");
                $inventario_mov->execute([$id_producto, $cantidad, $tip_tran, $id_transaccion]);
                $inventario= $con->prepare("UPDATE product SET cantidad = cantidad - ? WHERE id_producto = ?");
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
  <title>Crear venta</title>
  <link rel="stylesheet" href="../../controller/css/salestyles.css">
</head>
<body>
  <h2>Crear venta</h2>
  <form method="POST" action="" enctype="multipart/form-data">   
    <label for="metodo_pago">Metodo de Pago</label>
    <select id="metodo_pago" name="metodo_pago" id="metodo_pago"  aria-label="Disabled select example">
                <option value=""> Selecciona una opción </option>

                <?php
                
                $control = $con -> prepare("SELECT * FROM metodo_pago");
                $control -> execute();

                while ($mp = $control -> fetch(PDO::FETCH_ASSOC)) 
                {
                    echo "<option value=". $mp ['id_meto_pago'] . ">" . $mp['metodo_pago'] . "</option>";
                }
                ?>

            </select>
            
            <label for="estado">Estado</label>
      <select name="estado" id="estado"  aria-label="Disabled select example">
                <option value=""> Selecciona una opción </option>

                <?php
                
                $control = $con -> prepare("SELECT * FROM estado");
                $control -> execute();

                while ($estado = $control -> fetch(PDO::FETCH_ASSOC)) 
                {
                    echo "<option value=". $estado ['id_estado'] . ">" . $estado['estado'] . "</option>";
                }
                ?>

            </select>
            
    <div id="productos-container">
      <div class="producto-item">
            <label for="productos">Producto:</label>
      <select name="productos[]" id="productos"  aria-label="Disabled select example">
                <option value=""> Selecciona una opción </option>

                <?php
                
                $producto = $con -> prepare("SELECT * FROM product");
                $producto -> execute();

                while ($pd = $producto -> fetch(PDO::FETCH_ASSOC)) 
                {
                    echo "<option value=". $pd ['id_producto'] . ">" . $pd['nombre'] . "</option>";
                }
                ?>

            </select>
      <label>Cantidad</label>
      <input type="number" name="cantidad[]" ><br>
      </div>
    </div>
    
    <br>
    <button type="button" onclick="agregarProducto()">➕ Añadir producto</button>
    <br><br>


      <button type="submit" name="crear_venta">Crear Venta</button>
      <button type="submit" name="cancelar">Cancelar</button>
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

