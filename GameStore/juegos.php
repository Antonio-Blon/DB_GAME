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
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Juegos</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/style/juegos.css" />
    <link rel="shortcut icon" href="assets/images/LOGO.png" type="image/x-icon">

  </head>

  <body>
    <nav class="navbar navbar-expand-lg">
      <div class="container">
        <a class="navbar-brand ds-flex align-items-center" href="index.php">
          <span class="fw-bold navbar-brand-text">ValoStore</span>
        </a>

        <!-- Botón hamburguesa -->
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navMenu"
        >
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
    <div class="container my-4" id="juegos-section">
      <h3 class="section-title">Juegos</h3>
      <div class="mb-3">
        <div class="btn-group" role="group" aria-label="consolas">
          <button class="btn btn-outline-primary" data-target="ps3">PS3</button>
          <button class="btn btn-outline-primary" data-target="ps4">PS4</button>
          <button class="btn btn-outline-primary" data-target="ps5">PS5</button>
        </div>
      </div>
      <div class="games-grid" id="ps3">
        <h5>PS3</h5>
        <div class="row g-3">
          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1474351766-gta-5-ps3-chile.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">GTA V<var></var></h6>
                <p class="mb-2"><strong>S/ 5</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1436816903-cxgers.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">MINECRAFT<var></var></h6>
                <p class="mb-2"><strong>S/ 5</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1436807904-admin-ajax.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">GOD OF WAR ASCENSION<var></var></h6>
                <p class="mb-2"><strong>S/ 10</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1499731245-street-fighter-x-tekken-ps3.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">
                  STREET FIGHTER X TEKKEN Ps3 <var></var>
                </h6>
                <p class="mb-2"><strong>S/ 15</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://i5.walmartimages.com/seo/Dragon-Ball-Z-Budokai-Tenkaichi-3-Nintendo-Wii_d5dbc7c0-aece-4ede-9d6b-e615150d82c1.03f3011a2eca9f558068d02bc82ee5ca.jpeg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">
                  Dragon ball budokai tenkaichi 3<var></var>
                </h6>
                <p class="mb-2"><strong>S/ 44</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1486577749-wwe_2k17-3434978.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">WWE 2K17 PS3<var></var></h6>
                <p class="mb-2"><strong>S/ 15</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1579046064-the-last-of-us-ps3.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">The Last Of Us PS3 <var></var></h6>
                <p class="mb-2"><strong>S/ 15</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/productos/1460133451-twisted-metal.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">Twisted Metal Ps3 <var></var></h6>
                <p class="mb-2"><strong>S/ 15</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/productos/1576081061-ctr-crash-team-racing-ps3-en-espanol.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">CTR: Crash Team Racing <var></var></h6>
                <p class="mb-2"><strong>S/ 10</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1579046199-dragon-ball-xenoverse-ps3.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">
                  Dragon Ball Xenoverse PS3 <var></var>
                </h6>
                <p class="mb-2"><strong>S/ 44</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="games-grid d-none" id="ps4">
        <h5>PS4</h5>
        <div class="row g-3">
          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://perujuegosdigitales.com/wp-content/uploads/2024/07/FC-25-PS4-2025.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">FC 25</h6>
                <p class="mb-2"><strong>S/ 20</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1687293261-crash-team-rumble-ps4-0.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">Crash Team Rumble</h6>
                <p class="mb-2"><strong>S/ 15</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1654282348-call-of-duty-modern-warfare-2-ps4-pre-orden-0.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">Call of Duty Modern Warfare II</h6>
                <p class="mb-2"><strong>S/ 20</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1718042016-call-of-duty-black-ops-6-ps4-pre-orden-0.webp"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">Call of Duty Black Ops 6</h6>
                <p class="mb-2"><strong>S/ 10</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1751396136-sonic-racing-crossworlds-ps4-pre-orden-0.webp"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">Sonic Racing: CrossWorld</h6>
                <p class="mb-2"><strong>S/ 81</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1706025677-wwe-2k24-ps4-pre-orden-0.png"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">WWE 2K24</h6>
                <p class="mb-2"><strong>S/ 20</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1721500028-minecraft-ps4-0.webp"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">MINECRAFT</h6>
                <p class="mb-2"><strong>S/ 15</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1643412622-god-of-war-ragnarok-ps4-pre-orden.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">GOD OF WAR RAGNAROK</h6>
                <p class="mb-2"><strong>S/ 19</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1570314850-red-dead-redemption-2-ps4.png"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">RED DEAD II</h6>
                <p class="mb-2"><strong>S/ 25</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1632610190-2-juegos-en-1-crash-team-racing-nitro-fueled-mas-grand-theft-auto-5-gta-v-gta-5-ps4.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">
                  2 JUEGOS EN 1 CRASH Y GTA 5 <var></var>
                </h6>
                <p class="mb-2"><strong>S/ 20</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="games-grid d-none" id="ps5">
        <h5>PS5</h5>
        <div class="row g-3">
          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="file:///C:/Users/USER/Videos/tienda_juegos_project/assets/images/ea.webp"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">FC 26</h6>
                <p class="mb-2"><strong>S/ 89</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1746638733-grand-theft-auto-vi-ps5-pre-orden-0.webp"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">GTA VI PRE ORDEN</h6>
                <p class="mb-2"><strong>S/ 180</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://gamescenter.pe/wp-content/uploads/2024/08/UFC-5-PS5.webp"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">UFC 5</h6>
                <p class="mb-2"><strong>S/ 37</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1701964990-the-last-of-us-part-ii-remastered-ps5-pre-orden-0.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">The Last of Us Part II</h6>
                <p class="mb-2"><strong>S/ 37</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/productos/1685745014-street-fighter-vi-ps5-0.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">Street Fighter VI</h6>
                <p class="mb-2"><strong>S/ 39</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1695144162-mortal-kombat-1-ps5-0.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">Mortal Kombat 1</h6>
                <p class="mb-2"><strong>S/ 19</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://image.api.playstation.com/vulcan/ap/rnd/202508/2119/0d573ddff80c5ff89bd63651313b74147e110fb62936e452.png"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">CALL OF DUTY: BLACK OPS 7</h6>
                <p class="mb-2"><strong>S/ 15</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://image.api.playstation.com/vulcan/ap/rnd/202009/3021/BtsjAgHT9pqHRXtN9FCk7xc8.png"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">Marvel's Spider-Man Remastered</h6>
                <p class="mb-2"><strong>S/ 120</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://images.ctfassets.net/wn7ipiv9ue5v/7goZfqHy1IVFo1vzaUOiAO/08f16889a893277f7b900ba7f9ced853/N26-BASE-STANDARD_EDITION_ANNOUNCE-D2C-STATIC-ENUS-ESRB-AGN-600x850.jpg"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">NBA 2K26</h6>
                <p class="mb-2"><strong>S/ 92</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>

          <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-hover">
              <img
                src="https://storegamesperu.com/files/images/thumbs/productos_300x400_1717198093-f1-24-ps5-0.webp"
                class="card-img-top"
                alt="g1"
              />
              <div class="card-body text-center">
                <h6 class="card-title">F1 24</h6>
                <p class="mb-2"><strong>S/ 79</strong></p>
                <a class="btn btn-primary btn-comprar" href="php/juegos.html"
                  >Comprar</a
                >
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <footer class="footer">
      <div class="container"><small>© 2025 GameStore</small></div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/java.js"></script>
    <script>
      document.querySelectorAll("[data-target]").forEach((btn) => {
        btn.addEventListener("click", function () {
          document
            .querySelectorAll(".games-grid")
            .forEach((g) => g.classList.add("d-none"));
          document
            .getElementById(this.getAttribute("data-target"))
            .classList.remove("d-none");
        });
      });
    </script>
  </body>
</html>
