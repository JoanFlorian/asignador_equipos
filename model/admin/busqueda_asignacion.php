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
        SELECT a.id_asignacion, a.serial, a.fecha_asignacion, a.fecha_devolucion, a.observaciones,
               p.doc, CONCAT(p.primer_nombre, ' ', p.primer_apellido) AS persona_nombre,
               t.nombre_equipo AS tipo_equipo, m.nombre AS marca, c.modelo
        FROM asignacion_equipo a
        INNER JOIN persona p ON a.persona_id = p.doc
        INNER JOIN clasificacion c ON a.clasificacion_id = c.id
        INNER JOIN tipo_equipo t ON c.tipo_equipo_id = t.id
        INNER JOIN marca m ON c.marca_id = m.id
        WHERE p.primer_nombre LIKE ? 
           OR p.primer_apellido LIKE ?
           OR a.fecha_asignacion LIKE ?
        ORDER BY a.fecha_asignacion DESC
        LIMIT $empieza, $por_pagina
    ");
    $sql->execute(["%$consulta%", "%$consulta%", "%$consulta%"]);
} else {
    $sql = $con->prepare("
        SELECT a.id_asignacion, a.serial, a.fecha_asignacion, a.fecha_devolucion, a.observaciones,
               p.doc, CONCAT(p.primer_nombre, ' ', p.primer_apellido) AS persona_nombre,
               t.nombre_equipo AS tipo_equipo, m.nombre AS marca, c.modelo
        FROM asignacion_equipo a
        INNER JOIN persona p ON a.persona_id = p.doc
        INNER JOIN clasificacion c ON a.clasificacion_id = c.id
        INNER JOIN tipo_equipo t ON c.tipo_equipo_id = t.id
        INNER JOIN marca m ON c.marca_id = m.id
        ORDER BY a.fecha_asignacion DESC
        LIMIT $empieza, $por_pagina
    ");
    $sql->execute();
}

while ($row = $sql->fetch(PDO::FETCH_ASSOC)) { ?>
    <tr class="bg-dark-gray border-b hover:bg-[#2c3e5a]">
        <td class="px-6 py-4 text-white"><?= htmlspecialchars($row['doc']."-".$row['persona_nombre']) ?></td>
        <td class="px-6 py-4"><?= htmlspecialchars($row['tipo_equipo']) ?></td>
        <td class="px-6 py-4"><?= htmlspecialchars($row['marca']) ?></td>
        <td class="px-6 py-4"><?=  htmlspecialchars($row['modelo']) ?></td>
        <td class="px-6 py-4"><?= htmlspecialchars($row['serial']) ?></td>
        <td class="px-6 py-4">
            <div class="flex items-center justify-center gap-4">
                <button class="font-medium text-orange hover:text-yellow-600 flex items-center gap-1">
                    <span class="material-symbols-outlined text-base">edit</span> Editar
                </button>
            </div>
        </td>
    </tr>
<?php } ?>
