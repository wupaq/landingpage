<!doctype html>
<html lang="es-MX">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Wupaq - Tu logistica de envios, en un solo lugar</title>
    <meta name="description" content="Cotiza, genera y rastrea todos tus envios en una sola plataforma logistica para empresas mexicanas.">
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
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="./styles.css?v=solid-mobile-header">
  </head>
  <body>
    <header class="site-header" data-header>
      <nav class="nav">
        <a class="brand" href="#inicio" aria-label="Wupaq inicio">
          <img src="./assets/images/logo-morado.svg" alt="Wupaq">
        </a>
        <div class="nav-links" data-menu>
          <div class="nav-group">
            <button class="nav-trigger" type="button">Envia</button>
            <div class="nav-panel">
              <a href="#cotiza"><span class="mini-icon">↔</span><strong>Cotizacion instantanea</strong><small>Compara las principales paqueterias</small></a>
              <a href="#dashboard"><span class="mini-icon">✓</span><strong>Genera guias</strong><small>Listas para imprimir al toque</small></a>
              <a href="/integraciones"><span class="mini-icon">□</span><strong>Multi-paqueteria</strong><small>DHL, FedEx, Estafeta, UPS y mas</small></a>
            </div>
          </div>
          <div class="nav-group">
            <button class="nav-trigger" type="button">Rastrea</button>
            <div class="nav-panel">
              <a href="/rastreo"><span class="mini-icon">⌾</span><strong>Rastreo unificado</strong><small>Todos tus envios en tiempo real</small></a>
              <a href="/rastreo#alertas"><span class="mini-icon">!</span><strong>Alertas proactivas</strong><small>Notificaciones automaticas</small></a>
              <a href="#dashboard"><span class="mini-icon">▦</span><strong>Dashboard</strong><small>Tu operacion logistica completa</small></a>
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

    <main id="inicio">
      <section class="hero section-grid">
        <div class="soft-grid"></div>
        <div class="container hero-inner">
          <div class="hero-copy reveal">
            <div class="eyebrow live-dot">Logistica inteligente para empresas mexicanas</div>
            <h1>Cotiza, genera y rastrea <span>todos tus envios</span> en una sola plataforma.</h1>
            <p>Compara precios de +9 paqueterias, ahorra hasta 35% por guia y opera todo desde un solo dashboard. Sin contratos, sin volumenes minimos, sin sorpresas.</p>
            <div class="hero-actions">
              <a class="btn primary" href="https://envios.wupaq.com/register">Empezar gratis <span>→</span></a>
              <a class="btn secondary" href="https://wa.me/525512345678">Escribenos por WhatsApp</a>
            </div>
            <div class="trust-bar">
              <span>✓ Sin contratos</span>
              <span>✓ Sin volumenes minimos</span>
              <span>✓ Soporte humano</span>
            </div>
          </div>
          <div class="hero-visual reveal">
            <div class="hero-visual-3d" data-hero-visual-3d>
              <div class="hero-visual-scene" aria-label="Mockup 3D interactivo del dashboard Wupaq">
                <div class="hero-visual-shadow" aria-hidden="true"></div>
                <div class="hero-visual-screen">
                  <span class="hero-visual-camera" aria-hidden="true"></span>
                  <img src="./assets/images/pantalla-wupaq.jpg" alt="Dashboard Wupaq con metricas de envios y volumen por carrier">
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="carrier-strip" aria-label="Paqueterias integradas">
        <p>Conectado con las principales paqueterias del pais</p>
        <div class="logo-marquee">
          <div class="logo-row">
            <img src="./assets/logos/dhl.svg" alt="DHL">
            <img src="./assets/logos/FedEx.svg" alt="FedEx">
            <img src="./assets/logos/estafeta.svg" alt="Estafeta">
            <img src="./assets/logos/ups.svg" alt="UPS">
            <img src="./assets/logos/JTExpress.svg" alt="J&T Express">
            <img src="./assets/logos/packageexpress.svg" alt="Paquetexpress">
            <img src="./assets/logos/99minutos.svg" alt="99 Minutos">
            <img src="./assets/logos/tiendanube.svg" alt="Tiendanube">
            <img src="./assets/logos/dhl.svg" alt="DHL">
            <img src="./assets/logos/FedEx.svg" alt="FedEx">
            <img src="./assets/logos/estafeta.svg" alt="Estafeta">
            <img src="./assets/logos/ups.svg" alt="UPS">
            <img src="./assets/logos/JTExpress.svg" alt="J&T Express">
            <img src="./assets/logos/packageexpress.svg" alt="Paquetexpress">
            <img src="./assets/logos/99minutos.svg" alt="99 Minutos">
            <img src="./assets/logos/tiendanube.svg" alt="Tiendanube">
          </div>
        </div>
      </section>

      <section class="coverage" id="cotiza">
        <div class="container">
          <div class="section-head reveal">
            <span>Cobertura nacional</span>
            <h2>Tu red logistica, en todo Mexico</h2>
            <p>Conecta tus envios con las principales ciudades del pais a traves de las mejores paqueterias.</p>
          </div>
          <div class="coverage-grid">
            <form class="quote-card reveal" data-quote-form>
              <small>Cotizacion rapida</small>
              <h3>¿Cuanto cuesta tu envio?</h3>
              <label>CP Origen<input name="origin" inputmode="numeric" maxlength="5" placeholder="06600"></label>
              <label>CP Destino<input name="dest" inputmode="numeric" maxlength="5" placeholder="64000"></label>
              <div class="quote-dim-grid">
                <label>Largo<input name="length" type="number" min="1" step="1" placeholder="20"></label>
                <label>Ancho<input name="width" type="number" min="1" step="1" placeholder="15"></label>
                <label>Alto<input name="height" type="number" min="1" step="1" placeholder="10"></label>
              </div>
              <label>Peso (kg)<span class="input-unit"><input name="weight" type="number" min="0.1" step="0.1" placeholder="1.5"><em>kg</em></span></label>
              <button class="btn primary full" type="submit">Ver tarifas</button>
              <div class="quote-results" data-results></div>
            </form>
            <div class="mexico-map reveal">
              <div id="wupaq-map" class="map-canvas" role="img" aria-label="Mapa de cobertura nacional en Mexico"></div>
            </div>
          </div>
          <div class="kpi-grid reveal">
            <div><strong>Mexico</strong><span>Cobertura nacional</span></div>
            <div><strong>32</strong><span>Estados</span></div>
            <div><strong>9+</strong><span>Paqueterias</span></div>
            <div><strong>24/7</strong><span>Rastreo</span></div>
          </div>
        </div>
      </section>

      <section class="features" id="features">
        <div class="container">
          <div class="section-head reveal">
            <span>Funcionalidades</span>
            <h2>Todo lo que necesitas para enviar mejor</h2>
            <p>Herramientas disenadas para operar tu logistica de principio a fin, sin cambiar de plataforma.</p>
          </div>
          <div class="feature-grid">
            <article class="feature-card reveal"><i>↔</i><b>01</b><h3>Cotizacion instantanea</h3><p>Compara precios de todas las paqueterias en segundos.</p><small>Tarifas en vivo</small></article>
            <article class="feature-card reveal"><i>✓</i><b>02</b><h3>Genera guias en segundos</h3><p>Crea y descarga guias de envio sin fricciones.</p><small>PDF al instante</small></article>
            <article class="feature-card reveal"><i>⌾</i><b>03</b><h3>Rastreo unificado</h3><p>Todos tus envios en un solo dashboard en tiempo real.</p><small>Tiempo real</small></article>
            <article class="feature-card reveal"><i>!</i><b>04</b><h3>Alertas proactivas</h3><p>Notificaciones automaticas para ti y tu cliente.</p><small>Automatico</small></article>
            <article class="feature-card reveal"><i>□</i><b>05</b><h3>Multi-paqueteria</h3><p>DHL, FedEx, Estafeta, UPS y mas desde un solo lugar.</p><small>Red multi-carrier</small></article>
            <article class="feature-card reveal"><i>☎</i><b>06</b><h3>Soporte humano</h3><p>Equipo real disponible cuando mas lo necesitas.</p><small>Respuesta humana</small></article>
          </div>
        </div>
      </section>

      <section class="control-center">
        <div class="container">
          <div class="section-head light reveal">
            <span>Centro de control</span>
            <h2>Tu operacion logistica, bajo control.</h2>
            <p>Mas que un cotizador: Wupaq centraliza el flujo operativo completo en un solo panel.</p>
          </div>
          <div class="bento">
            <article class="ops-card reveal">
              <h3>Visibilidad operativa</h3>
              <p>Todos los envios de tu equipo en un solo panel: estado, carrier y ruta.</p>
              <div class="ops-table">
                <span>Guia</span><span>Ruta</span><span>Carrier</span><span>Estado</span>
                <b>WP-24158</b><em>CDMX → Monterrey</em><img src="./assets/logos/carriers/dhl.svg" alt="DHL"><mark>En transito</mark>
                <b>WP-24157</b><em>Guadalajara → Merida</em><img src="./assets/logos/carriers/estafeta.svg" alt="Estafeta"><mark>En reparto</mark>
                <b>WP-24155</b><em>Queretaro → Tijuana</em><img src="./assets/logos/carriers/FedEx.svg" alt="FedEx"><mark class="done">Entregado</mark>
              </div>
            </article>
            <article class="mini-dark reveal"><h3>Cotizacion multi-carrier</h3><div class="rate-line"><img src="./assets/logos/carriers/estafeta.svg" alt=""><span>$72</span></div><div class="rate-line"><img src="./assets/logos/carriers/FedEx.svg" alt=""><span>$89</span></div></article>
            <article class="mini-dark reveal"><h3>Rastreo activo</h3><ol><li>Recolectado</li><li>En transito</li><li>Entregado</li></ol></article>
          </div>
        </div>
      </section>

      <section class="dashboard" id="dashboard">
        <div class="container">
          <div class="section-head reveal">
            <span>Wupaq · Dashboard</span>
            <h2>Todo tu stack logistico <em>en un solo lugar.</em></h2>
            <p>Cotiza, genera y rastrea todos tus envios desde un dashboard disenado para escalar.</p>
          </div>
          <div class="dashboard-shell reveal">
            <aside>
              <img src="./assets/logos/wupaq-logos/wupaq-logo-mixed.png" alt="Wupaq">
              <span class="active">Inicio</span><span>Mis envios</span><span>Cotizar</span><span>Rastreo</span><span>Facturacion</span><span>Configuracion</span>
            </aside>
            <div class="dash-main">
              <header><strong>Buenos dias, Abraham</strong><small>Martes, 30 Jun 2026</small><i>A</i></header>
              <div class="dash-kpis"><div><small>GUIAS ESTE MES</small><b>247</b><em>▲ 11.8%</em></div><div><small>AHORRO ACUMULADO</small><b>MXN $2,847</b><em>▲ 18%</em></div><div><small>ENTREGA A TIEMPO</small><b>98.7%</b><em>▲ 0.3%</em></div><div><small>EN TRANSITO</small><b>18</b><em>activos</em></div></div>
              <div class="dash-content">
                <div class="chart-card"><h3>Guias generadas</h3><div class="chart-bars"><i style="height:48%"></i><i style="height:58%"></i><i style="height:68%"></i><i style="height:82%"></i><i style="height:74%"></i><i style="height:90%"></i></div></div>
                <div class="carrier-volume"><h3>Volumen por carrier</h3><p><img src="./assets/logos/carriers/dhl.svg" alt="">82</p><p><img src="./assets/logos/carriers/FedEx.svg" alt="">67</p><p><img src="./assets/logos/carriers/estafeta.svg" alt="">53</p></div>
              </div>
              <div class="recent-table"><strong>Envios recientes</strong><span>#WP-24156 CDMX → Monterrey · En transito</span><span>#WP-24155 Guadalajara → Tijuana · Entregado</span></div>
            </div>
          </div>
        </div>
      </section>

      <section class="steps">
        <div class="container">
          <div class="section-head reveal">
            <span>Como funciona</span>
            <h2>Tu envio, paso a paso.</h2>
            <p>Cotiza, compara, genera tu guia y da seguimiento, todo desde un mismo flujo.</p>
          </div>
          <div class="step-grid">
            <article class="reveal"><i>01</i><h3>Cotiza</h3><p>Ingresa origen, destino y dimensiones para obtener opciones de envio.</p></article>
            <article class="reveal"><i>02</i><h3>Compara</h3><p>Elige la mejor opcion segun precio, cobertura y tiempo estimado.</p></article>
            <article class="reveal"><i>03</i><h3>Genera guia</h3><p>Crea tu guia en segundos y compartela con tu equipo o cliente.</p></article>
            <article class="reveal"><i>04</i><h3>Rastrea</h3><p>Da seguimiento a tus envios desde una sola plataforma.</p></article>
          </div>
        </div>
      </section>
    </main>

    <footer class="footer">
      <div class="cta">
        <small>Empieza hoy</small>
        <h2>¿Listo para enviar mejor?</h2>
        <p>La plataforma logistica que centraliza tus envios en Mexico.</p>
        <a class="btn primary" href="https://envios.wupaq.com/register">Crear cuenta gratis <span>→</span></a>
        <em>Sin tarjeta de credito · Gratis para siempre en el plan basico</em>
      </div>
      <div class="footer-links container">
        <img src="./assets/logos/wupaq-logos/wupaq-logo-lilac.png" alt="Wupaq">
        <div><b>Producto</b><a href="/#cotiza">Cotizar</a><a href="/rastreo">Rastrear</a><a href="/integraciones">Integraciones</a><a href="https://envios.wupaq.com/api/docs">API</a></div>
        <div><b>Empresa</b><a href="/empresa">Nosotros</a><a href="/empresa">Blog</a><a href="/empresa">Prensa</a><a href="/empresa">Carreras</a></div>
        <div><b>Legal</b><a href="/terminos">Terminos</a><a href="/privacidad">Privacidad</a><a href="/cookies">Cookies</a></div>
      </div>
      <p class="copyright">© 2025 Wupaq. Todos los derechos reservados.</p>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="./script.js?v=mobile-menu-fix"></script>
  </body>
</html>
