<?php
require_once ("../../database/conection.php");
$db = new database();
$con = $db->conectar();
session_start();

$por_pagina = 6; 
$pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;
$empieza = ($pagina - 1) * $por_pagina;

$consulta = isset($_POST['consulta']) ? trim($_POST['consulta']) : "";

if ($consulta != "") {
    $sql = $con->prepare("SELECT * FROM persona 
                          WHERE primer_nombre LIKE ? 
                          OR doc LIKE ? 
                          ORDER BY persona.doc
                          LIMIT $empieza, $por_pagina");
    $sql->execute(["%$consulta%", "%$consulta%"]);
} else {
    $sql = $con->prepare("SELECT * FROM persona 
                          ORDER BY persona.doc 
                          LIMIT $empieza, $por_pagina");
    $sql->execute();
}

while ($row = $sql->fetch(PDO::FETCH_ASSOC)) { ?>
    <tr class="bg-dark-gray border-b hover:bg-[#2c3e5a]">
        <td class="px-6 py-4 text-white"><?= htmlspecialchars($row['primer_nombre']) ?></td>
        <td class="px-6 py-4"><?= htmlspecialchars($row['primer_apellido']) ?></td>
        <td class="px-6 py-4"><?= htmlspecialchars($row['doc']) ?></td>
        <td class="px-6 py-4"><?= htmlspecialchars($row['email']) ?></td>
        <td class="px-6 py-4"><?= htmlspecialchars($row['telefono']) ?></td>
        <td class="px-6 py-4">
        <div class="flex items-center justify-center gap-4">
        <button class="font-medium text-green hover:text-hover-green flex items-center gap-1"><span class="material-symbols-outlined text-base">visibility</span> View Loans</button>
        <button class="font-medium text-orange hover:text-yellow-600 flex items-center gap-1"><span class="material-symbols-outlined text-base">edit</span> Edit</button>
        </div>
        </td>
    </tr>
<?php } ?>
