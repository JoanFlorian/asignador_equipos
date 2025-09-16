<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario Empleado</title>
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

    input {
      width: 100%;
      padding: 10px;
      border: 1px solid #2c3e50;
      border-radius: 5px;
      background-color: #1E2A38;
      color: #fff;
      font-size: 0.95rem;
    }

    input::placeholder {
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

  <form id="employeeForm" name="employeeForm">
      <label for="documento">Documento</label>
      <input type="text" id="doc" name="doc" placeholder="Ingrese documento" required>

    <label for="nombre">Primer Nombre</label>
    <input type="text" id="nombre" name="nombre" placeholder="Ingrese el nombre" required>

    <label for="nombre">Otros Nombres</label>
    <input type="text" id="otros_nombres" name="otros_nombres" placeholder="Ingrese el nombre" required>

    <label for="apellido">Apellidos</label>
    <input type="text" id="apellido" name="apellido" placeholder="Ingrese el apellido" required>

    <label for="apellido">Otros Apellidos</label>
    <input type="text" id="otros_apellidos" name="otros_apellidos" placeholder="Ingrese el apellido" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="Ingrese email">

    <label for="telefono">Teléfono</label>
    <input type="tel" id="telefono" name="telefono" placeholder="Ingrese teléfono">

    <div class="form-buttons">
      <button type="submit" class="btn-save">Guardar</button>
      <button type="button" class="btn-cancel">Cancelar</button>
    </div>
  </form>

  <script>
    const form = document.getElementById("employeeForm");

    form.addEventListener('submit', async function(event){
      event.preventDefault();

      const formData = new FormData();
      formData.append('doc', document.getElementById('doc').value);
      formData.append('primer-nombre', document.getElementById('nombre').value);
      formData.append('otros-nombres', document.getElementById('otros_nombres').value);
      formData.append('primer-apellido', document.getElementById('apellido').value);
      formData.append('otros-apellidos', document.getElementById('otros_apellidos').value);
      formData.append('email', document.getElementById('email').value);
      formData.append('telefono', document.getElementById('telefono').value);

      try {
        const response = await fetch('registro_empleados.php', {
          method: 'POST',
          body: formData,
        });
        const result = await response.json();

        if (result.message){
          alert(result.message);
          window.location.href = "index.php";
          limpiarFormulario()
          form.reset();
        } else if (result.error){
          alert(result.error);
        }
      } catch (error){
        console.error(error);
        alert('Error al conectar con el servidor.');
      }

    function limpiarFormulario() {
    document.getElementById('doc').value = '';
    document.getElementById('nombre').value = '';
    document.getElementById('otros_nombres').value = '';
    document.getElementById('apellido').value = '';
    document.getElementById('otros_apellidos').value = '';
    document.getElementById('email').value = '';
    document.getElementById('telefono').value = '';
    }});
  </script>
</body>
</html>
