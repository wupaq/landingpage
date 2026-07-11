<!doctype html>
<html lang="es-MX">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Integraciones Wupaq - Conecta tu stack logistico</title>
    <meta name="description" content="Conecta Wupaq con paqueterias, marketplaces y plataformas de ecommerce desde una sola operacion logistica.">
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
      <section class="integrations-section standalone">
        <div class="integration-bg"></div>
        <div class="container">
          <div class="section-head reveal">
            <span>Integraciones</span>
            <h1>Conecta todo tu stack logistico</h1>
            <p>Integra tus paqueterias favoritas y canales de venta en minutos. Sin codigo. Sin fricciones.</p>
          </div>

          <div class="integration-marquees reveal" aria-label="Red de integraciones">
            <div class="pill-marquee">
              <div class="pill-row left">
                <span><img src="./assets/logos/carriers/FedEx.svg" alt="">FedEx</span>
                <span><img src="./assets/logos/carriers/dhl.svg" alt="">DHL</span>
                <span><img src="./assets/logos/carriers/estafeta.svg" alt="">Estafeta</span>
                <span><img src="./assets/logos/carriers/ups.svg" alt="">UPS</span>
                <span><img src="./assets/logos/carriers/99minutos.svg" alt="">99 Minutos</span>
                <span><img src="./assets/logos/carriers/packageexpress.svg" alt="">Paquetexpress</span>
                <span><img src="./assets/logos/carriers/JTExpress.svg" alt="">J&T Express</span>
                <span><img src="./assets/logos/carriers/FedEx.svg" alt="">FedEx</span>
                <span><img src="./assets/logos/carriers/dhl.svg" alt="">DHL</span>
                <span><img src="./assets/logos/carriers/estafeta.svg" alt="">Estafeta</span>
                <span><img src="./assets/logos/carriers/ups.svg" alt="">UPS</span>
                <span><img src="./assets/logos/carriers/99minutos.svg" alt="">99 Minutos</span>
                <span><img src="./assets/logos/carriers/packageexpress.svg" alt="">Paquetexpress</span>
                <span><img src="./assets/logos/carriers/JTExpress.svg" alt="">J&T Express</span>
              </div>
            </div>
            <div class="pill-marquee">
              <div class="pill-row right">
                <span><img src="./assets/logos/marketplaces/shopify-2.svg" alt="">Shopify</span>
                <span><img src="./assets/logos/marketplaces/woocommerce.svg" alt="">WooCommerce</span>
                <span><img src="./assets/logos/tiendanube.svg" alt="">Tiendanube</span>
                <span><img src="./assets/logos/prestashop.svg" alt="">PrestaShop</span>
                <span><img src="./assets/logos/marketplaces/wix-com-website-logo-1.svg" alt="">Wix</span>
                <span><img src="./assets/logos/magento.svg" alt="">Magento</span>
                <span><img src="./assets/logos/marketplaces/mercadolibre.svg" alt="">Mercado Libre</span>
                <span><img src="./assets/logos/marketplaces/liverpool.svg" alt="">Liverpool</span>
                <span><img src="./assets/logos/marketplaces/TikTok Shop.svg" alt="">TikTok Shop</span>
                <span><img src="./assets/logos/marketplaces/shopify-2.svg" alt="">Shopify</span>
                <span><img src="./assets/logos/marketplaces/woocommerce.svg" alt="">WooCommerce</span>
                <span><img src="./assets/logos/tiendanube.svg" alt="">Tiendanube</span>
                <span><img src="./assets/logos/prestashop.svg" alt="">PrestaShop</span>
                <span><img src="./assets/logos/marketplaces/wix-com-website-logo-1.svg" alt="">Wix</span>
                <span><img src="./assets/logos/magento.svg" alt="">Magento</span>
                <span><img src="./assets/logos/marketplaces/mercadolibre.svg" alt="">Mercado Libre</span>
                <span><img src="./assets/logos/marketplaces/liverpool.svg" alt="">Liverpool</span>
                <span><img src="./assets/logos/marketplaces/TikTok Shop.svg" alt="">TikTok Shop</span>
              </div>
            </div>
          </div>

          <div class="integration-tabs reveal" role="tablist" aria-label="Tipos de integraciones">
            <button class="active" type="button" role="tab" aria-selected="true" data-integration-tab="paqueterias">Paqueterias</button>
            <button type="button" role="tab" aria-selected="false" data-integration-tab="marketplaces">Marketplaces</button>
          </div>

          <div class="integration-grid reveal active" data-integration-panel="paqueterias">
            <article><span><img src="./assets/logos/carriers/FedEx.svg" alt="FedEx"></span><h3>FedEx</h3><small>Disponible</small></article>
            <article><span><img src="./assets/logos/carriers/dhl.svg" alt="DHL"></span><h3>DHL</h3><small>Disponible</small></article>
            <article><span><img src="./assets/logos/carriers/estafeta.svg" alt="Estafeta"></span><h3>Estafeta</h3><small>Disponible</small></article>
            <article><span><img src="./assets/logos/carriers/ups.svg" alt="UPS"></span><h3>UPS</h3><small>Disponible</small></article>
            <article><span><img src="./assets/logos/carriers/99minutos.svg" alt="99 Minutos"></span><h3>99 Minutos</h3><small>Disponible</small></article>
            <article><span><img src="./assets/logos/carriers/packageexpress.svg" alt="Paquetexpress"></span><h3>Paquetexpress</h3><small>Disponible</small></article>
          </div>

          <div class="integration-grid reveal" data-integration-panel="marketplaces" hidden>
            <article><span><img src="./assets/logos/marketplaces/shopify-2.svg" alt="Shopify"></span><h3>Shopify</h3><small>Disponible</small></article>
            <article><span><img src="./assets/logos/marketplaces/woocommerce.svg" alt="WooCommerce"></span><h3>WooCommerce</h3><small>Disponible</small></article>
            <article><span><img src="./assets/logos/tiendanube.svg" alt="Tiendanube"></span><h3>Tiendanube</h3><small>Disponible</small></article>
            <article><span><img src="./assets/logos/prestashop.svg" alt="PrestaShop"></span><h3>PrestaShop</h3><small>Disponible</small></article>
            <article><span><img src="./assets/logos/marketplaces/mercadolibre.svg" alt="Mercado Libre"></span><h3>Mercado Libre</h3><small>Disponible</small></article>
            <article><span><img src="./assets/logos/marketplaces/TikTok Shop.svg" alt="TikTok Shop"></span><h3>TikTok Shop</h3><small>Disponible</small></article>
          </div>

          <div class="integration-cta reveal">
            <h2>¿Tienes una integracion personalizada?</h2>
            <p>Habla con nuestro equipo tecnico y construimos el conector que necesitas.</p>
            <a class="btn primary" href="https://envios.wupaq.com/register">Hablar con ventas</a>
          </div>
        </div>
      </section>
    </main>

    <footer class="footer">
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
