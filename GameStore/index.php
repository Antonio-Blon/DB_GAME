<?php
session_start();
if (isset($_SESSION['user_sesion'])) {
  $roles_user = $_SESSION['user_sesion']['roles'];
  $nombre_user = $_SESSION['user_sesion']['nombre'];
  if ($roles_user !== "cliente") {
    header('Location: dashboard.php');
  }
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ValoStore - Inicio</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style/index.css">
  <link rel="shortcut icon" href="assets/images/LOGO.png" type="image/x-icon">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <span class="fw-bold navbar-brand-text">ValoStore</span>
      </a>

      <!-- Botón hamburguesa -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menú colapsable -->
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto">
          <?php
          if (!isset($_SESSION['user_sesion'])) {
          ?>
            <li class="nav-item">
              <a class="nav-link" href="inicarSesion.php">Iniciar sesión</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="registrar.html">Registrarse</a>
            </li>
          <?php
          } else {
          ?>
            <li class="nav-item">
              <a class="nav-link" href="#">
                <?php
                if (isset($nombre_user)) {
                  echo "Hola " . $nombre_user;
                } else {
                  echo "Iniciar Sesión";
                }
                ?>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="php/cerrar.php">Cerrar Sesion</a>
            </li>
          <?php
          }
          ?>
        </ul>
      </div>
    </div>
  </nav>
  <!--Carrusel-->
  <div class="container my-4">
    <div id="carouselExample" class="carousel slide rounded-3 shadow-sm" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img
            src="https://www.weareplaystation.fr/api/upload/media/post/0007/55/thumb_654693_post_big.jpg"
            class="d-block w-100" alt="b1">
        </div>
        <div class="carousel-item">
          <img
            src="https://media.vandal.net/m/10-2023/17/202310171642263_5.jpg"
            class="d-block w-100" alt="b2">
        </div>
        <div class="carousel-item">
          <img
            src="https://attackofthefanboy.com/wp-content/uploads/2023/10/EA-Sports-UFC-5-Review.jpg?w=1200"
            class="d-block w-100" alt="b3">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev"><span
          class="carousel-control-prev-icon"></span></button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next"><span
          class="carousel-control-next-icon"></span></button>
    </div>
    <!--Mas Vendidos-->
    <section id="mas-vendido" class="mt-5">
      <h3 class="section-title">LO MÁS VENDIDO</h3>
      <div class="row g-3">

        <div class="col-6 col-md-4 col-lg-3">
          <div class="card card-hover">
            <img src="assets/images/ea.webp" class="card-img-top" alt="g1">
            <div class="card-body text-center">
              <h6 class="card-title">FC 26</h6>
              <p class="mb-2"><strong>S/ 89</strong></p>
              <a class="btn btn-primary btn-comprar" href="juegos.php">Comprar</a>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-4 col-lg-3">
          <div class="card card-hover">
            <img src="assets/images/god1.webp" class="card-img-top" alt="g2">
            <div class="card-body text-center">
              <h6 class="card-title">GOF OF WAR</h6>
              <p class="mb-2"><strong>S/ 19</strong></p>
              <a class="btn btn-primary btn-comprar" href="juegos.php">Comprar</a>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-4 col-lg-3">
          <div class="card card-hover">
            <img src="assets/images/ufc.webp" class="card-img-top" alt="g3">
            <div class="card-body text-center">
              <h6 class="card-title">UFC 5</h6>
              <p class="mb-2"><strong>S/ 37</strong></p>
              <a class="btn btn-primary btn-comprar" href="juegos.php">Comprar</a>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-4 col-lg-3">
          <div class="card card-hover">
            <img src="assets/images/NBA.webp" class="card-img-top" alt="g4">
            <div class="card-body text-center">
              <h6 class="card-title">NBA 2K26</h6>
              <p class="mb-2"><strong>S/ 92</strong></p>
              <a class="btn btn-primary btn-comprar" href="juegos.php">Comprar</a>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-4 col-lg-3">
          <div class="card card-hover">
            <img src="assets/images/WWE.webp" class="card-img-top" alt="g5">
            <div class="card-body text-center">
              <h6 class="card-title">WWE 2K25</h6>
              <p class="mb-2"><strong>S/ 37</strong></p>
              <a class="btn btn-primary btn-comprar" href="juegos.php">Comprar</a>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-4 col-lg-3">
          <div class="card card-hover">
            <img src="assets/images/Crash.webp" class="card-img-top" alt="g6">
            <div class="card-body text-center">
              <h6 class="card-title">CRASH BANDICOP</h6>
              <p class="mb-2"><strong>S/ 28</strong></p>
              <a class="btn btn-primary btn-comprar" href="juegos.php">Comprar</a>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-4 col-lg-3">
          <div class="card card-hover">
            <img src="assets/images/sret.webp" class="card-img-top" alt="g7">
            <div class="card-body text-center">
              <h6 class="card-title">Street Fighter VI</h6>
              <p class="mb-2"><strong>S/ 39</strong></p>
              <a class="btn btn-primary btn-comprar" href="juegos.php">Comprar</a>
            </div>
          </div>
        </div>

      </div>
    </section>
  </div>

  <footer class="footer">
    <div class="container">
      <small>© 2025 GameStore</small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/java.js"></script>
  <script src="assets/js/login.js"></script>
  <script src="assets/js/malregistro.js"></script>
  <!--CONDICIONAL-->
  <?php
  if (isset($_GET["login"])) {
    if ($_GET['login'] == "ok") {
  ?>
      <script>
        Swal.fire({
          icon: "success",
          title: "Logeado con extio",
          text: "¡Usted esta en el sistema!",
        });
      </script>
    <?php
    }
  }
  if (isset($_GET['msj'])) {
    if ($_GET['msj'] == "ok") {
    ?>
      <script>
        Swal.fire({
          icon: "success",
          title: "Registrado",
          text: "¡Usted esta registrado en el sistema!",
        });
      </script>
    <?php
    } else {
    ?>
      <script>
        Swal.fire({
          icon: "error",
          title: "Oops!",
          text: "¡Usted no esta registrado en el sistema!",
        });
      </script>
    <?php
    }
  }
  if (isset($_GET['error'])) {
    if ($_GET['error'] == "user") {
    ?>
      <script>
        Swal.fire({
          icon: "error",
          title: "No existe",
          text: "Contraseña o Correo Incorrecto!",
        });
      </script>
  <?php
    }
  }

  ?>
</body>

</html>