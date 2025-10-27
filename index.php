<?php
// index.php

// Estado de envío (si usas un procesar_solicitud.php)
$ok = isset($_GET['ok']) ? $_GET['ok'] : null;

// Datos del negocio (edita a tu realidad)
$NEGOCIO = [
  'telefono'  => '+51 928 887 229',
  'whatsapp'  => '51928887229',
  'email'     => 'nctech@reparadorelectro.com',
  'direccion' => 'Av. Ramón Castilla N°591, Ayacucho, Perú',
  'maps_url'  => 'https://maps.google.com/?q=Av.+Ramón+Castilla+591,+Ayacucho,+Peru'
];

// Categorías
$CATS = [
  'tv'         => ['label' => 'Televisores', 'icon' => 'fa-tv'],
  'washer'     => ['label' => 'Lavadoras',   'icon' => 'fa-tshirt'],
  'microwave'  => ['label' => 'Microondas',  'icon' => 'fa-microchip']
];

// Categoría activa por defecto (puedes cambiar 'tv' por 'microwave' o 'washer')
$catActiva = $_GET['cat'] ?? 'tv';

// Servicios (ejemplo; si luego conectas BD, puedes reemplazar)
$serviciosPorCat = [
  'tv' => [
    ['icono'=>'fa-tv',    'titulo'=>'Reparación General de TVs', 'descripcion'=>'Diagnóstico y reparación de fallas en LCD, LED, OLED y Plasma.'],
    ['icono'=>'fa-bolt',  'titulo'=>'Fuente de Poder',           'descripcion'=>'Reemplazo y reparación de fuentes de alimentación defectuosas.'],
    ['icono'=>'fa-wifi',  'titulo'=>'Conectividad',              'descripcion'=>'Reparación de puertos HDMI, USB, Wi-Fi y Bluetooth.']
  ],
  'washer' => [
    ['icono'=>'fa-tshirt','titulo'=>'Reparación de Lavadoras',   'descripcion'=>'Automáticas, semiautomáticas y de carga frontal.'],
    ['icono'=>'fa-water', 'titulo'=>'Fugas de Agua',             'descripcion'=>'Cambio de mangueras, bomba de drenaje y válvulas.'],
    ['icono'=>'fa-sync-alt','titulo'=>'No Gira/No Centrifuga',   'descripcion'=>'Motor, correa, poleas, rodamientos y tarjeta.']
  ],
  'microwave' => [
    ['icono'=>'fa-fire',  'titulo'=>'No Calienta',               'descripcion'=>'Revisión de magnetrón, fusibles y alta tensión.'],
    ['icono'=>'fa-bolt',  'titulo'=>'Falla Eléctrica',           'descripcion'=>'Transformador, temporizador y tarjeta principal.'],
    ['icono'=>'fa-fan',   'titulo'=>'Ventilación y Luz',         'descripcion'=>'Limpieza interna, cambio de foco y ventilador.']
  ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Reparador de Electrodomésticos</title>

  <!-- Favicon y logo -->
  <link rel="icon" type="image/png" href="../img/tcdd.png">

  <!-- Iconos -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Fuente -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root{
      --brand:#ff6b35; --accent:#ffd166; --text:#e9edf1; --muted:#b9c2cf;
      --card:rgba(255,255,255,.06); --card-b:#ffffff12;
    }
    *{margin:0;padding:0;box-sizing:border-box}
    body{
      font-family:'Inter',system-ui,Segoe UI,Roboto,Arial;
      color:var(--text);
      background:linear-gradient(135deg,#0f1224 0%,#1a1d37 70%);
    }
    .container{max-width:1200px;margin:0 auto;padding:0 20px}

    header{position:sticky;top:0;z-index:10;background:#0b0c18;border-bottom:1px solid #ffffff14}
    .header-content{display:flex;justify-content:space-between;align-items:center;padding:14px 0}
    .logo{display:flex;align-items:center;gap:12px}
    .logo img{height:52px;width:auto;border-radius:10px}
    .logo h1{
      font-size:1.6rem;font-weight:800;letter-spacing:.2px;
      background:linear-gradient(45deg,var(--accent),var(--brand));
      -webkit-background-clip:text;-webkit-text-fill-color:transparent;
    }
    nav ul{display:flex;list-style:none;gap:26px}
    nav a{color:var(--text);text-decoration:none;font-weight:600;opacity:.9}
    nav a:hover{opacity:1}

    .hero{text-align:center;padding:70px 0 40px}
    .hero h2{
      font-size:2.6rem;margin-bottom:8px;
      background:linear-gradient(45deg,var(--accent),var(--brand));
      -webkit-background-clip:text;-webkit-text-fill-color:transparent;
    }
    .hero p{max-width:760px;margin:0 auto;color:var(--muted)}

    .section-title{text-align:center;color:var(--accent);font-size:2rem;margin:34px 0 18px}
    .services{padding:10px 0 60px}
    .services-tabs{display:flex;justify-content:center;gap:10px;margin-bottom:24px;flex-wrap:wrap}
    .tab-button{
      background:var(--card);border:1px solid var(--card-b);color:var(--text);
      padding:9px 18px;border-radius:999px;font-weight:700;cursor:pointer;display:inline-flex;gap:8px;align-items:center
    }
    .tab-button.active{
      background:linear-gradient(45deg,var(--brand),var(--accent));
      border-color:#ffffff22;
    }
    .services-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px}
    .service-card{
      background:var(--card);border:1px solid var(--card-b);border-radius:16px;
      padding:22px;transition:.25s
    }
    .service-card:hover{transform:translateY(-5px);background:#ffffff12}
    .service-card i{font-size:1.7rem;margin-bottom:10px;color:var(--accent)}
    .service-card h3{color:var(--accent);margin-bottom:6px;font-size:1.15rem}
    .service-card p{color:var(--muted);line-height:1.55}

    footer{text-align:center;padding:28px 0;margin-top:10px;border-top:1px solid #ffffff15;color:#9fb1c9}
  </style>
</head>
<body>

<header id="topbar">
  <div class="container">
    <div class="header-content">
      <div class="logo">
        <img src="../img/tcdd.png" alt="Logo del negocio">
        <h1>Reparador de Electrodomésticos</h1>
      </div>
      <nav>
        <ul>
          <li><a href="#inicio">Inicio</a></li>
          <li><a href="#servicios">Servicios</a></li>
          <li><a href="#contacto">Contacto</a></li>
        </ul>
      </nav>
    </div>
  </div>
</header>

<main class="container">
  <section class="hero" id="inicio">
    <h2>Servicio Técnico en Ayacucho</h2>
    <p>Reparamos televisores, lavadoras y microondas de todas las marcas. Atención rápida, precios justos y garantía profesional.</p>
  </section>

  <!-- ====== SERVICIOS (por categoría, sin "Todos") ====== -->
  <section class="services" id="servicios" aria-labelledby="tit-serv">
    <h2 class="section-title" id="tit-serv">Nuestros Servicios</h2>

    <div class="services-tabs" role="tablist" aria-label="Categorías de servicios">
      <?php foreach ($CATS as $key => $cfg): ?>
        <button
          class="tab-button <?php echo ($catActiva===$key?'active':''); ?>"
          data-cat="<?php echo $key; ?>"
          role="tab"
          aria-selected="<?php echo ($catActiva===$key?'true':'false'); ?>">
          <i class="fas <?php echo $cfg['icon']; ?>"></i> <?php echo $cfg['label']; ?>
        </button>
      <?php endforeach; ?>
    </div>

    <div class="services-grid">
      <?php foreach ($serviciosPorCat as $cat => $items): ?>
        <?php foreach ($items as $srv): ?>
          <div class="service-card"
               data-cat="<?php echo $cat; ?>"
               style="<?php echo ($catActiva!==$cat)?'display:none':''; ?>">
            <i class="fas <?php echo htmlspecialchars($srv['icono']); ?>"></i>
            <h3><?php echo htmlspecialchars($srv['titulo']); ?></h3>
            <p><?php echo htmlspecialchars($srv['descripcion']); ?></p>
          </div>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Sección ancla contacto (contenido mínimo; puedes ampliarlo luego) -->
  <section id="contacto" class="hero" style="padding:40px 0 60px">
    <h2 class="section-title" style="margin-top:0">Contáctanos</h2>
    <p style="margin-bottom:10px;text-align:center">
      <i class="fas fa-phone"></i> <?php echo htmlspecialchars($NEGOCIO['telefono']); ?> &nbsp;|&nbsp;
      <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($NEGOCIO['email']); ?>
    </p>
    <p style="text-align:center">
      <i class="fas fa-map-marker-alt"></i>
      <a href="<?php echo htmlspecialchars($NEGOCIO['maps_url']); ?>" target="_blank" style="color:#ffd166;text-decoration:none">
        <?php echo htmlspecialchars($NEGOCIO['direccion']); ?>
      </a>
    </p>
    <p style="text-align:center;margin-top:12px">
      <a href="https://wa.me/<?php echo $NEGOCIO['whatsapp']; ?>?text=Hola,%20necesito%20una%20reparación."
         target="_blank"
         style="display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:999px;
                background:linear-gradient(45deg,#25d366,#1ebe5d);color:#06210e;font-weight:800;text-decoration:none;">
        <i class="fab fa-whatsapp"></i> WhatsApp
      </a>
    </p>
  </section>
</main>

<footer>
  <div class="container">
    <p>&copy; <?php echo date('Y'); ?> Reparador de Electrodomésticos. Todos los derechos reservados.</p>
  </div>
</footer>

<script>
  // Tabs por categoría + persistencia en la URL
  const tabs  = document.querySelectorAll('.tab-button');
  const cards = document.querySelectorAll('.service-card');

  function setActive(cat){
    tabs.forEach(b=>{
      const active = b.dataset.cat === cat;
      b.classList.toggle('active', active);
      b.setAttribute('aria-selected', active ? 'true':'false');
    });
    cards.forEach(c=>{
      c.style.display = (c.dataset.cat === cat) ? 'block' : 'none';
    });
    const url = new URL(window.location);
    url.searchParams.set('cat', cat);
    window.history.replaceState({}, '', url);
  }

  tabs.forEach(b=> b.addEventListener('click', ()=> setActive(b.dataset.cat)));

  // Inicializa con el parámetro de la URL o con '<?= $catActiva ?>' del servidor
  (function init(){
    const url = new URL(window.location);
    setActive(url.searchParams.get('cat') || '<?= $catActiva ?>');
  })();
</script>
</body>
</html>
