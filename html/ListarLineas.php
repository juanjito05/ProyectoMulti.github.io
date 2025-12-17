<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Centímetro</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>

 <nav class="navbar navbar-expand-lg bg-dark p-3" data-bs-theme="dark">
  <div class="container-fluid">
    <img src="../imgs/image1.png" alt="Bootstrap" width="170" height="70">
    <a class="navbar-brand" href="#"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto me-5">
        <li class="nav-item">
          <div id="idioma">
            <div id="idioma-actual">
              Español
            </div>
            <ul id="lista-idiomas" class="toggle">
              <li class="opcion"><span>Español</span></li>
              <li class="opcion"><span>English</span></li>
            </ul>
          </div>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#"></a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Metro de Málaga
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Quienes somos</a></li>
            <li><a class="dropdown-item" href="#">Dónde estamos</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Usar el Metro
          </a>
          <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="./ListarLineas.php">Líneas y mapas</a></li>
            <li><a class="dropdown-item" href="./ListadoTrenes.html">Trenes</a></li>
            <li><a class="dropdown-item" href="#">Billetes y tarifas</a></li>
          </ul>
        </li>
         <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Idiomas
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Español</a></li>
            <li><a class="dropdown-item" href="#">Ingles</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>
   <?php
    include '../php/Listado.php';
    $listado = new Listado();
    $lineas = $listado->obtenerListado("lineas");
    ?>

  <div class="body">

     <h2 style="font-weight: bold;" class="fw-bold">LINEAS</h2>
<table class="table">
  <thead class="table-light">
    <th>ID</th><th>Nombre</th>
  </thead>
  <tbody>
    <?php foreach ($lineas as $linea): ?>
    <tr>
      <td><?= $linea['id_linea'] ?></td><td><?= $linea['nombre_linea'] ?></td>
    </tr>
  </tbody>
  <?php endforeach; ?>
</table>


  </div>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

</body>
</html>