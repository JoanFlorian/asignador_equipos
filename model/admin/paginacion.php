<?php
require_once ("../../database/conection.php");
$db = new database();
$con = $db->conectar();
session_start();

$por_pagina = 6;
$pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;
$consulta = isset($_POST['consulta']) ? trim($_POST['consulta']) : "";

if ($consulta != "") {
    $total_sql = $con->prepare("SELECT COUNT(*) as total FROM persona
                                WHERE primer_nombre LIKE ? 
                                OR doc LIKE ?");
    $total_sql->execute(["%$consulta%", "%$consulta%"]);
} else {
    $total_sql = $con->prepare("SELECT COUNT(*) as total FROM persona");
    $total_sql->execute();
}

$total_registros = $total_sql->fetch()['total'];
$total_paginas = ceil($total_registros / $por_pagina);
?>

<nav class="flex items-center justify-end pt-4">
  <ul class="inline-flex items-center -space-x-px">
    <?php if ($pagina > 1) { ?>
      <li>
        <a href="#" onclick="buscardatos('<?= $consulta ?>', <?= $pagina - 1 ?>)"
           class="px-3 py-2 leading-tight text-light-gray bg-dark-gray border border-dark-gray rounded-l-lg hover:bg-[#2c3e5a]">
          Anterior
        </a>
      </li>
    <?php } ?>

    <?php for ($i = 1; $i <= $total_paginas; $i++) { ?>
      <li>
        <a href="#" onclick="buscardatos('<?= $consulta ?>', <?= $i ?>)"
           class="px-3 py-2 <?= $i == $pagina ? 'bg-green text-white border-green' : 'bg-dark-gray text-light-gray border-dark-gray hover:bg-[#2c3e5a]' ?>">
          <?= $i ?>
        </a>
      </li>
    <?php } ?>

    <?php if ($pagina < $total_paginas) { ?>
      <li>
        <a href="#" onclick="buscardatos('<?= $consulta ?>', <?= $pagina + 1 ?>)"
           class="px-3 py-2 leading-tight text-light-gray bg-dark-gray border border-dark-gray rounded-r-lg hover:bg-[#2c3e5a]">
          Siguiente
        </a>
      </li>
    <?php } ?>
  </ul>
</nav>
