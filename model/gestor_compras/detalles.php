<?php 
require_once ("../../database/conection.php");
$db= new database();    
$con = $db->conectar();
session_start();

$total_general = 0; 

if(isset($_GET['id'])){
    $id=$_GET['id'];
    $sql = $con->prepare("SELECT 
            transaction.id_transaction,
            transaction.fecha,
            product.nombre,
            detalle_tran.cantidad,
            product.precio,
            product.costo_u,
    tip_tran.transaccion
        FROM detalle_tran
        INNER JOIN product ON detalle_tran.id_producto = product.id_producto
        INNER JOIN transaction ON detalle_tran.id_tran = transaction.id_transaction
        INNER JOIN tip_tran ON transaction.id_tip_tran = tip_tran.id_tip_tran
        WHERE transaction.id_transaction = ?");
    $sql->execute([$id]);
    $fila = $sql->fetchAll(PDO::FETCH_ASSOC);
}
?>  

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Detalle de Venta</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
</head>
<body class="bg-gray-100">
  <div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-6 mt-10">
    <h1 class="text-2xl font-bold mb-4">Detalle de Venta</h1>
    
    <?php if (!empty($fila)) { ?>
      <p><strong>Número de factura:</strong> <?php echo $fila[0]['id_transaction']; ?></p>
      <p><strong>Fecha:</strong> <?php echo $fila[0]['fecha']; ?></p>
      
      <table class="w-full mt-4 border border-gray-300 rounded-lg overflow-hidden">
        <thead class="bg-gray-200">
          <tr>
            <th class="px-4 py-2 text-left">Producto</th>
            <th class="px-4 py-2 text-left">Cantidad</th>
            <th class="px-4 py-2 text-left">Costo Unitario</th>
            <th class="px-4 py-2 text-left">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($fila as $mov) { 
          if ($mov['transaccion'] == "Venta") {
            $precio = $mov['precio'];
        } elseif ($mov['transaccion'] == "Compra") {
            $precio = $mov['costo_u'];
        } else {
            $precio = 0;
        }

              $subtotal = $mov['cantidad'] * $precio;
              $total_general += $subtotal;
          ?>
          <tr class="border-t">
            <td class="px-4 py-2"><?php echo $mov['nombre']; ?></td>
            <td class="px-4 py-2"><?php echo $mov['cantidad']; ?></td>
            <td class="px-4 py-2"><?php echo $precio;?></td>
            <td class="px-4 py-2">$<?php echo $subtotal; ?></td>
          </tr>
          <?php } ?>
        </tbody>
        <tfoot class="bg-gray-100 font-bold">
          <tr>
            <td colspan="3" class="px-4 py-2 text-right">Total</td>
            <td class="px-4 py-2">$<?php echo $total_general ?></td>
          </tr>
        </tfoot>
      </table>
    <?php } else { ?>
      <p class="text-red-500">No se encontraron detalles para esta venta.</p>
    <?php } ?>
  </div>
</body>
</html>