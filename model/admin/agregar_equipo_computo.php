<?php
require_once ("../../database/conection.php"); 
$db = new database(); 
$con = $db->conectar(); 
session_start();
$sql_tipo = $con->prepare("SELECT id, nombre_equipo FROM tipo_equipo ORDER BY nombre_equipo ASC");
$sql_tipo->execute();
$tipos = $sql_tipo->fetchAll(PDO::FETCH_ASSOC);
$sql_marca = $con->prepare("SELECT id, nombre FROM marca ORDER BY nombre ASC");
$sql_marca->execute();
$marcas = $sql_marca->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario Equipo de Cómputo</title>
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

  <form id="equipoForm" name="equipoForm">
    <label for="tipo_equipo">Tipo de Equipo</label>
    <select id="tipo_equipo" name="tipo_equipo" required>
      <option value="">Seleccione tipo</option>
      <?php foreach($tipos as $t): ?>
        <option value="<?= htmlspecialchars($t['id']) ?>">
          <?= htmlspecialchars($t['nombre_equipo']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="marca">Marca</label>
    <select id="marca" name="marca" required>
      <option value="">Seleccione marca</option>
      <?php foreach($marcas as $m): ?>
        <option value="<?= htmlspecialchars($m['id']) ?>">
          <?= htmlspecialchars($m['nombre']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="modelo">Modelo</label>
    <input type="text" id="modelo" name="modelo" placeholder="Ingrese modelo" required>

    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" placeholder="Ingrese descripción del equipo"></textarea>

    <label for="stock">Stock</label>
    <input type="number" id="stock" name="stock" placeholder="Ingrese cantidad disponible" required>

    <div class="form-buttons">
      <button type="submit" class="btn-save">Guardar</button>
      <button type="button" class="btn-cancel">Cancelar</button>
    </div>
  </form>

  <script>
    const form = document.getElementById("equipoForm");

    form.addEventListener('submit', async function(event){
      event.preventDefault();

      const formData = new FormData();
      formData.append('tipo_equipo', document.getElementById('tipo_equipo').value);
      formData.append('marca', document.getElementById('marca').value);
      formData.append('modelo', document.getElementById('modelo').value);
      formData.append('descripcion', document.getElementById('descripcion').value);
      formData.append('stock', document.getElementById('stock').value);

      try {
        const response = await fetch('registro_equipos.php', {
          method: 'POST',
          body: formData,
        });
        const result = await response.json();

        if (result.message){
          alert(result.message);
          window.location.href = "equipos_computo.php";
          limpiarFormulario();
        } else if (result.error){
          alert(result.error);
        }
      } catch (error){
        console.error(error);
        alert('Error al conectar con el servidor.');
      }

    function limpiarFormulario() {
      document.getElementById('tipo_equipo').value = '';
      document.getElementById('marca').value = '';
      document.getElementById('modelo').value = '';
      document.getElementById('descripcion').value = '';
      document.getElementById('stock').value = '';
    }});
  </script>
</body>
</html>
