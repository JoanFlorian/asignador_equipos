<?php
require_once ("../../database/conection.php");
$db= new database();    
$con = $db->conectar();
session_start();
 $sql = $con->prepare("SELECT 
        transaction.id_transaction,
        transaction.fecha,
        metodo_pago.metodo_pago,
        estado.estado,
        tip_tran.transaccion,
        SUM(detalle_tran.cantidad * product.costo_u) AS total_compra,
        SUM(detalle_tran.cantidad * product.precio) AS total_venta
    FROM transaction
    INNER JOIN metodo_pago ON transaction.id_meto_pago = metodo_pago.id_meto_pago
    INNER JOIN estado ON transaction.id_estado = estado.id_estado
    INNER JOIN tip_tran ON transaction.id_tip_tran = tip_tran.id_tip_tran
    INNER JOIN detalle_tran ON transaction.id_transaction = detalle_tran.id_tran
    INNER JOIN product ON detalle_tran.id_producto = product.id_producto
    GROUP BY 
        transaction.id_transaction,
        transaction.fecha,
        metodo_pago.metodo_pago,
        estado.estado,
        tip_tran.transaccion
    ORDER BY transaction.fecha DESC
");
    $sql->execute();
    $fila = $sql->fetchAll(PDO::FETCH_ASSOC);
     
?>
<html>
  <head>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="" />
    <link
      rel="stylesheet"
      as="style"
      onload="this.rel='stylesheet'"
      href="https://fonts.googleapis.com/css2?display=swap&amp;family=Noto+Sans%3Awght%40400%3B500%3B700%3B900&amp;family=Work+Sans%3Awght%40400%3B500%3B700%3B900"
    />
    <link rel="stylesheet" href="../../controller/css/indexstyles.css"/>
  <link rel="stylesheet" href="../../controller/css/indexadminstyles.css"/> 

    <title>Stitch Design</title>
    <link rel="icon" type="image/x-icon" href="data:image/x-icon;base64," />

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  </head>
  <body>
    <header>
    <a href="index.php"><h2>Paraiso de mascotas</h2></a>
    <nav class="btons">
        <ul>
            <a href="sales.php"><li>Ventas</li></a>
            <li><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
  <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
</svg></li>      
    </nav>
  </header>
    <div class="relative flex size-full min-h-screen flex-col bg-white group/design-root overflow-x-hidden" style='font-family: "Work Sans", "Noto Sans", sans-serif;'>
      <div class="layout-container flex h-full grow flex-col">
        <div class="px-40 flex flex-1 justify-center py-5">
          <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
            <div class="flex flex-wrap justify-between items-center gap-3 p-4">
  <p class="text-[#141414] tracking-light text-[32px] font-bold leading-tight min-w-72">
    Ventas
  </p>

  <a href="javascript:void(0)" 
     onclick="window.open('sale.php','','width=700,height=500,toolbar=NO'); void(null);" 
     class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
    Crear Venta
  </a>
</div>
            <div class="px-4 py-3 @container">
              <div class="flex overflow-hidden rounded-lg border border-[#e0e0e0] bg-white">
                <table class="flex-1">
                  <thead>
                    
                    <tr class="bg-white">
                    <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-600 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Referencia
                      </th>
                      <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Fecha y Hora
                      </th>
                      <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-240 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Metodo de pago
                      </th>
                      <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-360 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Tipo de transaccion
                      </th>
                      <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-480 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Total
                      </th>
                      <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-600 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Estado
                        </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($fila as $mov){ ?>
                    <tr class="border-t border-t-[#e0e0e0]">
                       <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-840 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal">
                        <?php echo $mov['id_transaction']?>
                      </td>
                      <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal">
                        <?php echo $mov['fecha']; ?>
                    </td>
                    <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal">
                        <?php echo $mov['metodo_pago']; ?>
                    </td>
                    <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal">
                        <?php echo $mov['transaccion']; ?>
                    </td>
                      <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-600 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal"><?php 
            if ($mov['transaccion'] == "Venta") {
                echo $mov['total_venta'];
            } elseif ($mov['transaccion'] == "Compra") {
                echo $mov['total_compra'];
            } else {
                echo 0;
            }
            ?></td>
                      <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal">
                        <?php echo $mov['estado']; ?>
                    </td>
                      <td>
  <a href="javascript:void(0)" 
     onclick="window.open('detalles.php?id=<?php echo $mov['id_transaction'] ?>','Detalle','width=800,height=600,toolbar=NO');" 
     class="inline-flex items-center gap-1 px-3 py-1 text-sm rounded-lg bg-green-500 text-white hover:bg-green-600">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
      <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zm-8 3.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7z"/>
      <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
    </svg>
    Ver Detalle
  </a>
</td>
                    </tr>
                   <?php } ?>
                  </tbody>
                </table>
              </div>
              <style>
                          @container(max-width:120px){.table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120{display: none;}}
                @container(max-width:240px){.table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-240{display: none;}}
                @container(max-width:360px){.table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-360{display: none;}}
                @container(max-width:480px){.table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-480{display: none;}}
                @container(max-width:600px){.table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-600{display: none;}}
                @container(max-width:720px){.table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-720{display: none;}}
                @container(max-width:840px){.table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-840{display: none;}}
                @container(max-width:960px){.table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-960{display: none;}}
              </style>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
