<!doctype html>
<html lang="es-MX">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Terminos de uso - Wupaq</title>
    <meta name="description" content="Terminos y condiciones de uso de Wupaq.">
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
        <a class="brand" href="/#inicio" aria-label="Wupaq inicio"><img src="./assets/images/logo-morado.svg" alt="Wupaq"></a>
        <div class="nav-links" data-menu>
          <div class="nav-group"><button class="nav-trigger" type="button">Envia</button><div class="nav-panel"><a href="/#cotiza"><span class="mini-icon">↔</span><strong>Cotizacion instantanea</strong><small>Compara las principales paqueterias</small></a><a href="/#dashboard"><span class="mini-icon">✓</span><strong>Genera guias</strong><small>Listas para imprimir al toque</small></a><a href="/integraciones"><span class="mini-icon">□</span><strong>Multi-paqueteria</strong><small>DHL, FedEx, Estafeta, UPS y mas</small></a></div></div>
          <div class="nav-group"><button class="nav-trigger" type="button">Rastrea</button><div class="nav-panel"><a href="/rastreo"><span class="mini-icon">⌾</span><strong>Rastreo unificado</strong><small>Todos tus envios en tiempo real</small></a><a href="/rastreo#alertas"><span class="mini-icon">!</span><strong>Alertas proactivas</strong><small>Notificaciones automaticas</small></a><a href="/#dashboard"><span class="mini-icon">▦</span><strong>Dashboard</strong><small>Tu operacion logistica completa</small></a></div></div>
          <a href="/integraciones">Integraciones</a>
        </div>
        <div class="nav-actions"><a class="btn ghost" href="https://envios.wupaq.com/login">Iniciar sesion</a><a class="btn primary small" href="https://envios.wupaq.com/register">Crear cuenta</a></div>
        <button class="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false" data-menu-toggle><span></span><span></span></button>
      </nav>
    </header>
    <main class="legal-page">
      <div class="container legal-shell">
        <div class="legal-hero reveal"><span>Legal</span><h1>Terminos de uso</h1><p>Estos terminos regulan el acceso y uso de la plataforma Wupaq y sus servicios relacionados.</p><p class="legal-note">Ultima actualizacion: 9 de julio de 2026</p></div>
        <article class="legal-card reveal">
          <section><h2>1. Aceptacion</h2><p>Al acceder, registrarte o usar Wupaq, aceptas estos terminos. Si usas la plataforma en nombre de una empresa, declaras que cuentas con autorizacion para obligarla a estos terminos.</p></section>
          <section><h2>2. Servicio</h2><p>Wupaq permite cotizar, generar, administrar y rastrear envios con paqueterias y proveedores logisticos. Algunas funciones dependen de terceros, por lo que tiempos, tarifas, cobertura y disponibilidad pueden variar.</p></section>
          <section><h2>3. Cuenta y seguridad</h2><p>Eres responsable de mantener la confidencialidad de tus credenciales y de la informacion cargada en tu cuenta. Debes notificarnos cualquier uso no autorizado o incidente de seguridad.</p></section>
          <section><h2>4. Uso permitido</h2><ul><li>No debes usar la plataforma para actividades ilegales, fraudulentas o que violen politicas de paqueterias.</li><li>No debes interferir con la seguridad, disponibilidad o integridad del servicio.</li><li>Debes proporcionar informacion veraz para cotizaciones, guias, direcciones y paquetes.</li></ul></section>
          <section><h2>5. Pagos, tarifas y cancelaciones</h2><p>Las tarifas pueden incluir cargos de paqueteria, servicios, impuestos y ajustes aplicables. Cualquier cancelacion, reembolso o ajuste dependera del estado del envio y de las politicas vigentes.</p></section>
          <section><h2>6. Limitacion de responsabilidad</h2><p>Wupaq no controla directamente la operacion fisica de las paqueterias. En la medida permitida por la ley, no somos responsables por demoras, perdidas, danos o rechazos atribuibles a terceros, informacion incorrecta o eventos fuera de nuestro control.</p></section>
          <section><h2>7. Contacto</h2><p>Para dudas sobre estos terminos, contactanos desde la plataforma o escribe a <a href="mailto:hola@wupaq.com">hola@wupaq.com</a>.</p></section>
        </article>
      </div>
    </main>
    <footer class="footer"><div class="footer-links container"><img src="./assets/logos/wupaq-logos/wupaq-logo-lilac.png" alt="Wupaq"><div><b>Producto</b><a href="/#cotiza">Cotizar</a><a href="/rastreo">Rastrear</a><a href="/integraciones">Integraciones</a><a href="https://envios.wupaq.com/api/docs">API</a></div><div><b>Empresa</b><a href="/empresa">Nosotros</a><a href="/empresa">Blog</a><a href="/empresa">Prensa</a><a href="/empresa">Carreras</a></div><div><b>Legal</b><a href="/terminos">Terminos</a><a href="/privacidad">Privacidad</a><a href="/cookies">Cookies</a></div></div><p class="copyright">© 2025 Wupaq. Todos los derechos reservados.</p></footer>
    <script src="./script.js"></script>
  </body>
</html>
