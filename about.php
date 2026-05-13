<?php require_once 'includes/db.php'; ?>
<?php require_once 'includes/header.php'; ?>

<!-- Hero -->
<header class="masthead" style="background-image: url('img/contact-bg.png')">
  <div class="container">
    <div class="masthead-subheading">Conoce nuestra historia</div>
    <div class="masthead-heading text-uppercase">Acerca de Coffee World</div>
  </div>
</header>

<!-- Historia -->
<section class="page-section" id="about">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-heading text-uppercase">Nuestra Historia</h2>
      <h3 class="section-subheading text-muted">Un proyecto nacido del amor por el cafe</h3>
    </div>
    <div class="row align-items-center">
      <div class="col-md-6 mb-4">
        <img src="img/historia.jpg" class="img-fluid rounded shadow" alt="Historia del cafe" />
      </div>
      <div class="col-md-6">
        <p class="text-muted">
          Coffee World nacio como un espacio comunitario donde los amantes del cafe pueden
          descubrir, compartir y valorar cafes de distintas partes del mundo. Creemos que
          cada grano tiene una historia, y queremos que esa historia sea contada.
        </p>
        <p class="text-muted">
          Desde cafes de altura en Etiopia hasta los suaves blend colombianos, nuestro
          catalogo crece gracias a la comunidad. Cualquier persona puede agregar su cafe
          favorito, describirlo y calificarlo para que otros lo descubran.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Valores -->
<section class="page-section bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-heading text-uppercase">Lo que nos define</h2>
    </div>
    <div class="row text-center">
      <div class="col-md-4 mb-4">
        <div class="p-4 rounded shadow-sm bg-white h-100">
          <i class="bi bi-globe" style="font-size: 2.5rem; color: #ffc800;"></i>
          <h4 class="my-3">Diversidad</h4>
          <p class="text-muted">Cafes de todos los origenes y metodos de preparacion tienen lugar en nuestra comunidad.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="p-4 rounded shadow-sm bg-white h-100">
          <i class="bi bi-people" style="font-size: 2.5rem; color: #ffc800;"></i>
          <h4 class="my-3">Comunidad</h4>
          <p class="text-muted">Somos una plataforma hecha por y para personas que comparten la pasion por el buen cafe.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="p-4 rounded shadow-sm bg-white h-100">
          <i class="bi bi-heart" style="font-size: 2.5rem; color: #ffc800;"></i>
          <h4 class="my-3">Pasion</h4>
          <p class="text-muted">Cada entrada en el catalogo refleja el amor y conocimiento de quien la comparte.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Proceso del cafe -->
<section class="page-section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-heading text-uppercase">El Proceso del Cafe</h2>
      <h3 class="section-subheading text-muted">Del grano a la taza</h3>
    </div>
    <div class="row align-items-center">
      <div class="col-md-6 order-md-2 mb-4">
        <img src="img/proceso-cafe.jpg" class="img-fluid rounded shadow" alt="Proceso del cafe" />
      </div>
      <div class="col-md-6 order-md-1">
        <div class="d-flex mb-4">
          <div class="me-3">
            <span class="badge rounded-pill bg-warning text-dark" style="font-size: 1.2rem; padding: 0.6rem 1rem;">1</span>
          </div>
          <div>
            <h5>Cosecha</h5>
            <p class="text-muted mb-0">Los granos de cafe se cosechan a mano para asegurar la mejor calidad.</p>
          </div>
        </div>
        <div class="d-flex mb-4">
          <div class="me-3">
            <span class="badge rounded-pill bg-warning text-dark" style="font-size: 1.2rem; padding: 0.6rem 1rem;">2</span>
          </div>
          <div>
            <h5>Procesado</h5>
            <p class="text-muted mb-0">Se retira la pulpa y el grano se seca hasta alcanzar la humedad ideal.</p>
          </div>
        </div>
        <div class="d-flex mb-4">
          <div class="me-3">
            <span class="badge rounded-pill bg-warning text-dark" style="font-size: 1.2rem; padding: 0.6rem 1rem;">3</span>
          </div>
          <div>
            <h5>Tostado</h5>
            <p class="text-muted mb-0">El tostado define el perfil de sabor: ligero, medio u oscuro.</p>
          </div>
        </div>
        <div class="d-flex">
          <div class="me-3">
            <span class="badge rounded-pill bg-warning text-dark" style="font-size: 1.2rem; padding: 0.6rem 1rem;">4</span>
          </div>
          <div>
            <h5>La taza perfecta</h5>
            <p class="text-muted mb-0">Con los parametros correctos de extraccion, cada sorbo cuenta una historia.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="page-section bg-dark text-white">
  <div class="container text-center">
    <h2 class="mb-4">Forma parte de la comunidad</h2>
    <a class="btn btn-primary btn-xl text-uppercase me-3" href="catalogo.php">Ver Catalogo</a>
    <a class="btn btn-outline-light btn-xl text-uppercase" href="new.php">Compartir Cafe</a>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
