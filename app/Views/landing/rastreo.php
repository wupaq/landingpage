<!doctype html>
<html lang="es-MX">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Rastreo unificado Wupaq - Todos tus envios en tiempo real</title>
    <meta name="description" content="Centraliza el rastreo de tus envios multi-paqueteria con estados, alertas y visibilidad operativa en tiempo real.">
    <?php
      $shareScheme = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ((! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http');
      $shareHost = $_SERVER['HTTP_HOST'] ?? 'wupaq.com';
      $shareBase = $shareScheme . '://' . $shareHost;
      $shareUrl = $shareBase . ($_SERVER['REQUEST_URI'] ?? '/');
      $shareTitle = 'Wupaq - Tu logistica de envios, en un solo lugar';
      $shareDescription = 'Ya no tienes que abrir 5 pestanas para mandar un paquete. Cotiza, genera y rastrea todos tus envios en Wupaq.';
      $shareImage = $shareBase . '/wupaq-banner.png';
    ?>
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Wupaq">
    <meta property="og:title" content="<?= esc($shareTitle) ?>">
    <meta property="og:description" content="<?= esc($shareDescription) ?>">
    <meta property="og:url" content="<?= esc($shareUrl) ?>">
    <meta property="og:image" content="<?= esc($shareImage) ?>">
    <meta property="og:image:secure_url" content="<?= esc($shareImage) ?>">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1480">
    <meta property="og:image:height" content="1154">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($shareTitle) ?>">
    <meta name="twitter:description" content="<?= esc($shareDescription) ?>">
    <meta name="twitter:image" content="<?= esc($shareImage) ?>">
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="shortcut icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <meta name="apple-mobile-web-app-title" content="Wupaq">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="stylesheet" href="./styles.css?v=solid-mobile-header">
  </head>
  <body>
    <header class="site-header" data-header>
      <nav class="nav">
        <a class="brand" href="/#inicio" aria-label="Wupaq inicio">
          <img src="./assets/images/logo-morado.svg" alt="Wupaq">
        </a>
        <div class="nav-links" data-menu>
          <div class="nav-group">
            <button class="nav-trigger" type="button">Envia</button>
            <div class="nav-panel">
              <a href="/#cotiza"><span class="mini-icon">↔</span><strong>Cotizacion instantanea</strong><small>Compara las principales paqueterias</small></a>
              <a href="/#dashboard"><span class="mini-icon">✓</span><strong>Genera guias</strong><small>Listas para imprimir al toque</small></a>
              <a href="/integraciones"><span class="mini-icon">□</span><strong>Multi-paqueteria</strong><small>DHL, FedEx, Estafeta, UPS y mas</small></a>
            </div>
          </div>
          <div class="nav-group">
            <button class="nav-trigger" type="button">Rastrea</button>
            <div class="nav-panel">
              <a href="/rastreo"><span class="mini-icon">⌾</span><strong>Rastreo unificado</strong><small>Todos tus envios en tiempo real</small></a>
              <a href="/rastreo#alertas"><span class="mini-icon">!</span><strong>Alertas proactivas</strong><small>Notificaciones automaticas</small></a>
              <a href="/#dashboard"><span class="mini-icon">▦</span><strong>Dashboard</strong><small>Tu operacion logistica completa</small></a>
            </div>
          </div>
          <a href="/integraciones">Integraciones</a>
        </div>
        <div class="nav-actions">
          <a class="btn ghost" href="https://envios.wupaq.com/login">Iniciar sesion</a>
          <a class="btn primary small" href="https://envios.wupaq.com/register">Crear cuenta</a>
        </div>
        <button class="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false" data-menu-toggle>
          <span></span><span></span>
        </button>
      </nav>
    </header>

    <main>
      <section class="tracking-page">
        <div class="tracking-bg"></div>
        <div class="container tracking-hero">
          <div class="tracking-copy reveal">
            <span class="eyebrow live-dot">Rastreo unificado</span>
            <h1>Todos tus envios, visibles en tiempo real.</h1>
            <p>Centraliza estados, incidencias y entregas de DHL, FedEx, Estafeta, UPS y mas en un solo tablero operativo.</p>
            <div class="hero-actions">
              <a class="btn primary" href="https://envios.wupaq.com/register">Activar rastreo</a>
              <a class="btn secondary" href="/#dashboard">Ver dashboard</a>
            </div>
          </div>

          <div class="tracking-panel reveal" aria-label="Panel de rastreo">
            <div class="tracking-search">
              <span>WP-24156</span>
              <b>En transito</b>
            </div>
            <div class="tracking-route">
              <div>
                <small>Origen</small>
                <strong>CDMX</strong>
              </div>
              <i></i>
              <div>
                <small>Destino</small>
                <strong>Monterrey</strong>
              </div>
            </div>
            <ol class="tracking-timeline">
              <li class="done"><strong>Guia generada</strong><span>CDMX · 08:42</span></li>
              <li class="done"><strong>Recolectado</strong><span>Centro operativo · 09:14</span></li>
              <li class="active"><strong>En transito</strong><span>San Luis Potosi · hace 5 min</span></li>
              <li><strong>En reparto</strong><span>Monterrey</span></li>
              <li><strong>Entregado</strong><span>Confirmacion final</span></li>
            </ol>
          </div>
        </div>
      </section>

      <section class="tracking-ops">
        <div class="container">
          <div class="section-head reveal">
            <span>Visibilidad operativa</span>
            <h2>Rastrea sin cambiar de plataforma</h2>
            <p>Convierte estados dispersos de paqueterias en una vista clara para tu equipo y tus clientes.</p>
          </div>
          <div class="tracking-grid">
            <article class="reveal"><i>⌾</i><h3>Estados normalizados</h3><p>Todos los carriers hablan el mismo idioma operativo dentro de Wupaq.</p></article>
            <article class="reveal" id="alertas"><i>!</i><h3>Alertas proactivas</h3><p>Detecta retrasos, intentos fallidos y excepciones antes de que escalen.</p></article>
            <article class="reveal"><i>↗</i><h3>Links para cliente</h3><p>Comparte seguimiento sin exponer tu operacion interna ni cambiar de sistema.</p></article>
          </div>
        </div>
      </section>

      <section class="tracking-dark">
        <div class="container tracking-dark-inner">
          <div class="section-head light reveal">
            <span>Centro de monitoreo</span>
            <h2>Prioriza lo que necesita atencion.</h2>
            <p>Filtra por carrier, estado, ciudad o incidencia para resolver rapido lo que detiene tus entregas.</p>
          </div>
          <div class="monitor-table reveal">
            <div><b>WP-24158</b><span>CDMX → Merida</span><img src="./assets/logos/carriers/dhl.svg" alt="DHL"><mark>En transito</mark></div>
            <div><b>WP-24157</b><span>Guadalajara → Tijuana</span><img src="./assets/logos/carriers/FedEx.svg" alt="FedEx"><mark class="warning">Demora</mark></div>
            <div><b>WP-24155</b><span>Puebla → CDMX</span><img src="./assets/logos/carriers/estafeta.svg" alt="Estafeta"><mark class="done">Entregado</mark></div>
          </div>
        </div>
      </section>
    </main>

    <footer class="footer">
      <div class="cta">
        <small>Rastrea mejor</small>
        <h2>Centraliza tus envios hoy</h2>
        <p>Un solo panel para monitorear cada guia, incidencia y entrega.</p>
        <a class="btn primary" href="https://envios.wupaq.com/register">Crear cuenta gratis <span>→</span></a>
      </div>
      <div class="footer-links container">
        <img src="./assets/logos/wupaq-logos/wupaq-logo-lilac.png" alt="Wupaq">
        <div><b>Producto</b><a href="/#cotiza">Cotizar</a><a href="/rastreo">Rastrear</a><a href="/integraciones">Integraciones</a><a href="https://envios.wupaq.com/api/docs">API</a></div>
        <div><b>Empresa</b><a href="/empresa">Nosotros</a><a href="/empresa">Blog</a><a href="/empresa">Prensa</a><a href="/empresa">Carreras</a></div>
        <div><b>Legal</b><a href="/terminos">Terminos</a><a href="/privacidad">Privacidad</a><a href="/cookies">Cookies</a></div>
      </div>
      <p class="copyright">© 2025 Wupaq. Todos los derechos reservados.</p>
    </footer>

    <script src="./script.js"></script>
  </body>
</html>
