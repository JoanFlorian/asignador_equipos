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
    $sql = $con->prepare("
        SELECT *
        FROM clasificacion c
        INNER JOIN tipo_equipo t ON c.tipo_equipo_id = t.id
        INNER JOIN marca m ON c.marca_id = m.id
        WHERE c.modelo LIKE ? OR m.nombre LIKE ?
        ORDER BY c.id
        LIMIT $empieza, $por_pagina
    ");
    $sql->execute(["%$consulta%","%$consulta%"]);
} else {
    $sql = $con->prepare("
        SELECT *
        FROM clasificacion c
        INNER JOIN tipo_equipo t ON c.tipo_equipo_id = t.id
        INNER JOIN marca m ON c.marca_id = m.id
        ORDER BY c.id
        LIMIT $empieza, $por_pagina
    ");
    $sql->execute();
}

while ($row = $sql->fetch(PDO::FETCH_ASSOC)) { ?>
    <tr class="bg-dark-gray border-b hover:bg-[#2c3e5a]">
        <td class="px-6 py-4"><?= htmlspecialchars($row['nombre_equipo']) ?></td>
        <td class="px-6 py-4 text-white"><?= htmlspecialchars($row['nombre']) ?></td>
        <td class="px-6 py-4"><?= htmlspecialchars($row['modelo']) ?></td>
        <td class="px-6 py-4"><?= htmlspecialchars($row['stock_disponible']) ?></td>
        <td class="px-6 py-4">
            <div class="flex items-center justify-center gap-4">
                <button class="font-medium text-green hover:text-hover-green flex items-center gap-1">
                    <span class="material-symbols-outlined text-base">visibility</span> Ver
                </button>
                <button class="font-medium text-orange hover:text-yellow-600 flex items-center gap-1">
                    <span class="material-symbols-outlined text-base">edit</span> Editar
                </button>
            </div>
        </td>
    </tr>
<?php } ?>
