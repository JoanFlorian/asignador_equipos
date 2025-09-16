<?php
require_once ("../../database/conection.php");
$db = new database();
$con = $db->conectar();
session_start();
?>
<html>
  <head>
    <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect" />
    <link as="style" href="https://fonts.googleapis.com/css2?display=swap&amp;family=Inter%3Awght%40400%3B500%3B700%3B900&amp;family=Noto+Sans%3Awght%40400%3B500%3B700%3B900" onload="this.rel='stylesheet'" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <meta charset="utf-8" />
    <title>Stitch Design</title>
    <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


    <style type="text/tailwindcss">
      :root {
        --dark-blue: #0a1d40;
        --green: #4caf50;
        --neutral-gray: #f5f5f5;
        --white: #ffffff;
        --orange: #ff9800;
        --subtle-gray: #e0e0e0;
        --dark-gray: #1e293b;
        --light-gray: #9ca3af;
        --hover-green: #45a049;
      }
      .bg-dark-blue { background-color: var(--dark-blue); }
      .bg-green { background-color: var(--green); }
      .bg-dark-gray { background-color: var(--dark-gray); }
      .text-green { color: var(--green); }
      .text-orange { color: var(--orange); }
      .text-light-gray { color: var(--light-gray); }
      .border-dark-gray { border-color: var(--dark-gray); }
      .border-green { border-color: var(--green); }
      .hover\:bg-hover-green:hover { background-color: var(--hover-green); }
      .hover\:text-orange:hover { color: var(--orange); }
      .focus\:ring-green:focus { ring-color: var(--green); }
    </style>
  </head>

  <body class="bg-dark-blue" style='font-family: Inter, "Noto Sans", sans-serif;'>
    <div class="relative flex h-auto min-h-screen w-full flex-col bg-dark-blue group/design-root overflow-x-hidden">
      <div class="layout-container flex h-full grow flex-col">
        <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-dark-gray px-10 py-4 shadow-md">
          <div class="flex items-center gap-4 text-white">
            <span class="material-symbols-outlined text-green text-3xl">devices</span>
            <h1 class="text-white text-2xl font-bold leading-tight tracking-[-0.015em]">EquipTrack</h1>
          </div>

          <div class="hidden md:flex items-center gap-8 ml-8">
            <a class="text-neutral-gray hover:text-orange text-base font-medium" href="index.php">Personas</a>
            <a class="text-neutral-gray hover:text-orange text-base font-medium" href="equipos_computo.php">Equipos Computo</a>
            <a class="text-white text-base font-bold" href="#">Asignaciones</a>
          </div>

          <div class="flex flex-1 justify-end gap-4 items-center">
            <button class="relative flex items-center justify-center rounded-full h-10 w-10 bg-dark-gray text-white hover:bg-opacity-80">
              <span class="material-symbols-outlined">notifications</span>
              <span class="absolute top-1 right-1 h-2 w-2 rounded-full bg-orange"></span>
            </button>
            <div class="flex items-center gap-3">
              <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD-L-ucCwGbpyIaSaQ-8tR0qtmGEdeNgvDNDtH_538KjxYuh6bDKRf19ikquhIC73-YntwPjfP1kyI2RgUwgl0Wnp8GxUDicmnbJ5-kITZUzGUiUajDPYltFYn6s6Z-SNku9TdJ7OA6lrBwIQE3_MLq4gReW_K5O3cV8nPMV7e4bSS88IxNPUdPBQFlTWbmaUuBK0bZrbg67LJrpEcDpjx3rFOQYzEy1gPoNQMG3dLQYNg_7SJgq2x3XTs6FZcC6ht3R8Xr4C3hK8Q");'></div>
              <div class="text-white hidden sm:block">
                <p class="font-semibold">Admin</p>
                <p class="text-sm text-light-gray">admin@equiptrack.com</p>
              </div>
            </div>
          </div>
        </header>
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-8">
          <div class="max-w-7xl mx-auto">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
              <h2 class="text-white text-3xl font-bold">Person Management</h2>
              <div class="flex gap-4">
                <form id="insertUsers" enctype="multipart/form-data" method="POST" class="flex gap-4">
                  <input type="file" id="fileInput" name="csv_file" class="hidden" />
                  <input type="submit" id="submitCSV" class="hidden" />
                  <label for="fileInput" class="flex items-center gap-2 min-w-[84px] max-w-[480px] cursor-pointer justify-center overflow-hidden rounded-md h-10 px-4 bg-dark-gray text-white text-sm font-medium hover:bg-opacity-80">
                    <span class="material-symbols-outlined">upload_file</span>
                    <span class="truncate">Importar CSV</span>
                  </label>
                </form>
                <a href="javascript:void(0)" onclick="window.open('asignar_equipo.php','','width=700,height=500,toolbar=NO'); void(null);">
                  <button class="flex items-center gap-2 min-w-[84px] max-w-[480px] cursor-pointer justify-center overflow-hidden rounded-md h-10 px-4 bg-green text-white text-sm font-medium hover:bg-hover-green shadow-sm">
                    <span class="material-symbols-outlined">add</span>
                    <span class="truncate">Añadir Equipo</span>
                  </button>
                </a>
              </div>
            </div>
            <div class="bg-dark-gray rounded-lg shadow-lg p-6">
              <div class="mb-6">
                <label class="sr-only" for="search">Buscar Equipos</label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-light-gray">search</span>
                  </div>
                  <input class="form-input block w-full pl-10 pr-3 py-2 rounded-md text-white bg-[#0f172a] border border-dark-gray focus:outline-none focus:ring-2 focus:ring-green focus:border-transparent placeholder:text-light-gray" id="search" placeholder="Search persons by name, email, or document..." type="search" />
                </div>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-light-gray">
                  <thead class="text-xs text-white uppercase bg-[#0f172a]">
                    <tr>
                      <th class="px-6 py-3 rounded-l-lg" scope="col">
                        <div class="flex items-center gap-1 cursor-pointer">Persona <span class="material-symbols-outlined text-xs">unfold_more</span></div>
                      </th>
                      <th class="px-6 py-3" scope="col">
                        <div class="flex items-center gap-1 cursor-pointer">Tipo equipo <span class="material-symbols-outlined text-xs">unfold_more</span></div>
                      </th>
                      <th class="px-6 py-3" scope="col">
                        <div class="flex items-center gap-1 cursor-pointer">Marca <span class="material-symbols-outlined text-xs">unfold_more</span></div>
                      </th>
                      <th class="px-6 py-3" scope="col">
                        <div class="flex items-center gap-1 cursor-pointer">Modelo <span class="material-symbols-outlined text-xs">unfold_more</span></div>
                      </th>
                      <th class="px-6 py-3" scope="col">
                        <div class="flex items-center gap-1 cursor-pointer">Serial <span class="material-symbols-outlined text-xs">unfold_more</span></div>
                      </th>
                      <th class="px-6 py-3 rounded-r-lg text-center" scope="col">Acciones</th>
                    </tr>
                  </thead>
            
                 <tbody id="contenidoTabla">

                 </tbody>
                </table>
                </div>


            <div id="paginacion"></div>

              
            </div>
          </div>
        </main>
      </div>
    </div>
    <script src="busqueda_asignacion.js"></script>
    <script>
      const formCSV = document.getElementById("insertUsers");
      const fileInput = document.getElementById("fileInput");
        fileInput.addEventListener("change", () => {
        if (fileInput.files.length > 0) {
        formCSV.dispatchEvent(new Event('submit'));
        }
        });
      formCSV.addEventListener("submit", async function (event) {
        event.preventDefault();
        const fileInput = document.getElementById("fileInput");
        const formData = new FormData();
        formData.append("csv_file", fileInput.files[0]);
        try {
          const response = await fetch("registro_equipos.php", {
            method: "POST",
            body: formData,
          });

          const result = await response.json();

          if (result.message) {
            alert(result.message);
            fileInput.value = "";
          } else if (result.error) {
            alert(result.error);
          }
        } catch (error) {
          console.error(error);
          alert("Error al conectar con el servidor.");
        }
      });
    </script>
  </body>
</html>
