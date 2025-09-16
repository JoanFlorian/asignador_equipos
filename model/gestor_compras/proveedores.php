<?php
require_once ("../../database/conection.php");
$db= new database();    
$con = $db->conectar();
session_start();
 $sql = $con->prepare("SELECT * FROM proveedor
    INNER JOIN estado ON proveedor.id_estado = estado.id_estado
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
            <a href="proveedores.php"><li>Proveedores</li></a>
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
    Proveedores
  </p>

  <!-- Contenedor para los dos botones -->
  <div class="flex gap-3">
    <a href="javascript:void(0)" 
       onclick="window.open('compra.php','','width=700,height=500,toolbar=NO'); void(null);" 
       class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Crear Compra
    </a>

    <a href="javascript:void(0)" 
       onclick="window.open('proveedor.php','','width=700,height=500,toolbar=NO'); void(null);" 
       class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Crear Proveedor
    </a>
  </div>
</div>
            <div class="px-4 py-3 @container">
              <div class="flex overflow-hidden rounded-lg border border-[#e0e0e0] bg-white">
                <table class="flex-1">
                  <thead>
                    
                    <tr class="bg-white">
                    <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-600 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Doc
                      </th>
                      <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Nombre
                      </th>
                      <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-240 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Telefono
                      </th>
                      <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-360 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Correo
                      </th>
                      <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-480 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Direccion
                      </th>
                      <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-600 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Estado
                        </th>
                        <th class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-600 px-4 py-3 text-left text-[#141414] w-[400px] text-sm font-medium leading-normal">
                        Accion
                        </th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($fila as $mov){ ?>
                    <tr class="border-t border-t-[#e0e0e0]">
                       <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-840 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal">
                        <?php echo $mov['doc']?>
                      </td>
                      <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal">
                        <?php echo $mov['nombre']; ?>
                    </td>
                    <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal">
                        <?php echo $mov['telefono']; ?>
                    </td>
                    <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal">
                        <?php echo $mov['correo']; ?>
                    </td>
                      <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-600 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal"><?php echo $mov['direccion']?></td>
                      <td class="table-04545b9f-d0f1-484e-a4f1-9a0380c2eca9-column-120 h-[72px] px-4 py-2 w-[400px] text-[#757575] text-sm font-normal leading-normal">
                        <?php echo $mov['estado']; ?>
                    </td>
                      <td style="text-align:center;">
  <div style="display: flex; justify-content: center; align-items: center; gap: 12px;">
    <a href="javascript:void(0)" 
       onclick="window.open('updatepro.php?id=<?php echo $mov['doc'] ?>','','width=700,height=500, toolbar=NO'); void(null);">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" 
           class="bi bi-pen" viewBox="0 0 16 16" style="cursor:pointer;">
        <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 
                 1.708l-.149.148a1.5 1.5 0 0 1-.059 
                 2.059L4.854 14.854a.5.5 0 0 
                 1-.233.131l-4 1a.5.5 0 0 
                 1-.606-.606l1-4a.5.5 0 0 
                 1 .131-.232l9.642-9.642a.5.5 
                 0 0 0-.642.056L6.854 4.854a.5.5 
                 0 1 1-.708-.708L9.44.854A1.5 1.5 
                 0 0 1 11.5.796a1.5 1.5 0 0 
                 1 1.998-.001m-.644.766a.5.5 
                 0 0 0-.707 0L1.95 11.756l-.764 
                 3.057 3.057-.764L14.44 3.854a.5.5 
                 0 0 0 0-.708z"/>
      </svg>
    </a>
    <a href="#">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" 
           class="bi bi-trash" viewBox="0 0 16 16" style="cursor:pointer;">
        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 
                 0 0 1-1 0V6a.5.5 0 0 
                 1 .5-.5m2.5 0a.5.5 0 0 
                 1 .5.5v6a.5.5 0 0 1-1 
                 0V6a.5.5 0 0 1 .5-.5m3 
                 .5a.5.5 0 0 0-1 0v6a.5.5 
                 0 0 0 1 0z"/>
        <path d="M14.5 3a1 1 0 0 1-1 
                 1H13v9a2 2 0 0 1-2 2H5a2 
                 2 0 0 1-2-2V4h-.5a1 1 0 
                 0 1-1-1V2a1 1 0 0 
                 1 1-1H6a1 1 0 0 1 1-1h2a1 
                 1 0 0 1 1 1h3.5a1 1 0 
                 1 1 1 1zM4.118 4 4 
                 4.059V13a1 1 0 0 0 1 
                 1h6a1 1 0 0 0 1-1V4.059L11.882 
                 4zM2.5 3h11V2h-11z"/>
      </svg>
    </a>

  </div>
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
