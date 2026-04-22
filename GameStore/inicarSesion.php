<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Iniciar sesión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style/iniciar.css">
  <link rel="shortcut icon" href="assets/images/LOGO.png" type="image/x-icon">
</head>

<body class="login-bg">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="form-card">
          <h3>Iniciar sesión</h3>
          <form action="php/login.php" method="post">
            <div class="mb-3"><label class="form-label" for="correo">Correo</label><input type="email" name="correo"
                class="form-control" type="email" name="ucorreo" id="correo" required placeholder="Ingresa tu Correo"></div>
            <div class="mb-3"><label class="form-label">Contraseña</label><input name="upass" type="password" name="password"
                class="form-control" required placeholder="Ingresa tu Contraseña"></div>
            <button type="submit" class="btn btn-primary w-100"><span>Entrar</span></button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/login.js"></script>
  <script src="assets/js/malregistro.js"></script>
  <?php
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
      <?php {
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