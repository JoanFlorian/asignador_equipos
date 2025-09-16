<?php
require_once ("database/conection.php");
$db= new database();
$con = $db->conectar();
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="controller/css/log-instyles.css">
  <title>Log In</title>
</head>
<body>
  <header>
    <h2>Paraiso de mascotas</h2>
    <div class="btons">
      <button class="btn-yellow btntienda">Tienda</button>
      <button class="btn-yellow">Registrarse</button>
      <button class="btn-yellow btn-gray">Iniciar sesión</button>
    </div>
  </header>

  <main>
    <div class="log-in-section">
      <form  class="log-in-formData log-in-form" name="log-in" id="log-in" enctype="multipart/form-data">
        <h1>Registro de Usuario</h1>
        <select name="id_tip_us" id="id_tip_us"  aria-label="Disabled select example">
                <option value=""> Selecciona una opción </option>

                <?php
                
                $control = $con -> prepare("SELECT * FROM tip_user");
                $control -> execute();

                while ($tp = $control -> fetch(PDO::FETCH_ASSOC)) 
                {
                    echo "<option value=". $tp['id_tip_user'] . ">" . $tp['tip_user'] . "</option>";
                }
                ?>

            </select>
        <label for="doc">Documento</label>
        <input type="number" id="doc" name="doc" placeholder="1070599004" required>

        <label for="primer-nombre">Primer Nombre</label>
        <input type="text" id="primer-nombre" name="primer-nombre" placeholder="Juan" required>

        <label for="otros-nombres">Otros Nombres</label>
        <input type="text" id="otros-nombres" name="otros-nombres" placeholder="Andrés" >

        <label for="primer-apellido">Primer Apellido</label>
        <input type="text" id="primer-apellido" name="primer-apellido" placeholder="Pérez" required>

        <label for="otros-apellidos">Otros Apellidos</label>
        <input type="text" id="otros-apellidos" name="otros-apellidos" placeholder="Gómez" >

        <label for="email">Correo Electrónico</label>
        <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com" required>

        <label for="telefono">Teléfono</label>
        <input type="tel" id="telefono" name="telefono" placeholder="(000) 000-0000" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" placeholder="****" required>

        <label for="perfil-photo">Foto de Perfil</label>
        <input type="file" id="perfil-photo" name="perfil-photo" required>

        <label for="confirm_password">Confirmar Contraseña</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="****" required>

        <button type="submit" name="registrar" class="btn-yellow"><strong>Registrarse</strong></button>
        <button class="btn-yellow btn-gray">¿Ya tienes cuenta? Inicia sesión</button>
      </form>
    </div>
  </main>
  <script>
  const form = document.getElementById("log-in");
  form.addEventListener('submit', async function (event){
    event.preventDefault();

    const formData = new FormData();
    formData.append('doc',document.getElementById('doc').value);
    formData.append('id_tip_us',document.getElementById('id_tip_us').value);
    formData.append('primer-nombre',document.getElementById('primer-nombre').value);
    formData.append('otros-nombres',document.getElementById('otros-nombres').value);
    formData.append('primer-apellido',document.getElementById('primer-apellido').value);
    formData.append('otros-apellidos',document.getElementById('otros-apellidos').value);
    formData.append('email',document.getElementById('email').value);
    formData.append('telefono',document.getElementById('telefono').value);
    formData.append('password',document.getElementById('password').value);
    formData.append('confirm_password',document.getElementById('confirm_password').value);
    formData.append('perfil-photo',document.getElementById('perfil-photo').files[0]);

    try{
      const response = await fetch('register.php',{
        method: 'POST',
        body: formData,
      });
      const result = await response.json();

      if (result.message){
        alert(result.message);
        window.location.href = "index.html";
        limpiarFormulario();
      } else if (result.error){
        alert(result.error);
      }
      }
    catch (error){
      console.error(error);
      alert('Error al conectar con el servidor.');

    }
    function limpiarFormulario(){
      document.getElementById('log-in').value = '';
      document.getElementById('doc').value = '';
      document.getElementById('primer-nombre').value = '';
      document.getElementById('otros-nombres').value = '';
      document.getElementById('primer-apellido').value = '';
      document.getElementById('otros-apellidos').value = '';
      document.getElementById('email').value = '';
      document.getElementById('telefono').value = '';
      document.getElementById('password').value = '';
      document.getElementById('confirm_password').value = '';
      document.getElementById('perfil-photo').value = '';
    }
  })
  </script>
</body>
</html>