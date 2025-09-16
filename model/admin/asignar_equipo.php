<?php
require_once ("../../database/conection.php"); 
$db = new database(); 
$con = $db->conectar(); 
session_start();

$sql_persona = $con->prepare("SELECT doc, primer_nombre, primer_apellido FROM persona ORDER BY primer_nombre ASC");
$sql_persona->execute();
$personas = $sql_persona->fetchAll(PDO::FETCH_ASSOC);

$sql_clasificacion = $con->prepare("
  SELECT c.id, te.nombre_equipo AS tipo_equipo, m.nombre AS marca, c.modelo
  FROM clasificacion c
  JOIN tipo_equipo te ON c.tipo_equipo_id = te.id
  JOIN marca m ON c.marca_id = m.id
  ORDER BY te.nombre_equipo, m.nombre, c.modelo ASC
");
$sql_clasificacion->execute();
$clasificaciones = $sql_clasificacion->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Asignación de Equipo</title>
  <style>
    body {
      background-color: #121E2A;
      color: #fff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    form {
      background-color: #1E2A38;
      padding: 30px;
      border-radius: 10px;
      width: 400px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.4);
    }

    label {
      display: block;
      margin-top: 15px;
      margin-bottom: 5px;
      color: #ccc;
      font-size: 0.95rem;
    }

    input, select, textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #2c3e50;
      border-radius: 5px;
      background-color: #1E2A38;
      color: #fff;
      font-size: 0.95rem;
    }

    input::placeholder, textarea::placeholder {
      color: #888;
    }

    .form-buttons {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 25px;
    }

    .btn-save {
      background-color: #28a745;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.2s;
    }
    .btn-save:hover {
      background-color: #218838;
    }

    .btn-cancel {
      background-color: #3a4a5a;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.2s;
    }
    .btn-cancel:hover {
      background-color: #2c3e50;
    }
  </style>
</head>
<body>

  <form id="asignacionForm" name="asignacionForm">
    <!-- Select Persona -->
    <label for="persona_id">Persona</label>
    <select id="persona_id" name="persona_id" required>
      <option value="">Seleccione persona</option>
      <?php foreach($personas as $p): ?>
        <option value="<?= htmlspecialchars($p['doc']) ?>">
          <?= htmlspecialchars($p['doc'].' - '.$p['primer_nombre'].' '.$p['primer_apellido']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <!-- Select Clasificacion -->
    <label for="clasificacion_id">Equipo</label>
    <select id="clasificacion_id" name="clasificacion_id" required>
      <option value="">Seleccione equipo</option>
      <?php foreach($clasificaciones as $c): ?>
        <option value="<?= htmlspecialchars($c['id']) ?>">
          <?= htmlspecialchars($c['tipo_equipo'].' - '.$c['marca'].' - '.$c['modelo']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <!-- Input Serial -->
    <label for="serial">Serial</label>
    <input type="text" id="serial" name="serial" placeholder="Ingrese serial del equipo" required>

    <div class="form-buttons">
      <button type="submit" class="btn-save">Asignar</button>
      <button type="button" class="btn-cancel">Cancelar</button>
    </div>
  </form>

  <script>
    const form = document.getElementById("asignacionForm");

    form.addEventListener('submit', async function(event){
      event.preventDefault();

      const formData = new FormData();
      formData.append('persona_id', document.getElementById('persona_id').value);
      formData.append('clasificacion_id', document.getElementById('clasificacion_id').value);
      formData.append('serial', document.getElementById('serial').value);

      try {
        const response = await fetch('registro_asignacion.php', {
          method: 'POST',
          body: formData,
        });
        const result = await response.json();

        if (result.message){
          alert(result.message);
          window.location.href = "asignaciones.php";
          limpiarFormulario();
        } else if (result.error){
          alert(result.error);
        }
      } catch (error){
        console.error(error);
        alert('Error al conectar con el servidor.');
      }

    function limpiarFormulario() {
      document.getElementById('persona_id').value = '';
      document.getElementById('clasificacion_id').value = '';
      document.getElementById('serial').value = '';
    }});
  </script>
</body>
</html>
