<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WIN-MARKET | Servicios digitales premium</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="loader" id="loader">
    <div class="loader-content">
      <div class="loader-spinner"></div>
      <div class="loader-text">WIN-MARKET</div>
    </div>
  </div>

  <div class="cursor" id="cursor"></div>
  <div class="cursor-follower" id="cursor-follower"></div>

  <canvas id="canvas-3d"></canvas>

  <header>
    <div class="container nav">
      <div class="brand">
        <div class="brand-mark">W</div>
        <div class="brand-name">WIN-MARKET</div>
      </div>

      <nav class="menu" id="menu">
        <a href="#inicio" class="menu-item active">Inicio</a>
        <a href="#catalogo" class="menu-item">Catálogo</a>
        <a href="#ventajas" class="menu-item">Ventajas</a>
        <a href="#resenas" class="menu-item">Reseñas</a>
        <a href="#estadisticas" class="menu-item">Estadísticas</a>
        <a href="#contacto" class="menu-item">Contacto</a>
      </nav>

      <div class="menu-toggle" id="menu-toggle">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </header>

  <main>
    <section id="inicio" class="hero">
      <div class="container hero-grid">
        <div>
          <div class="pill">
            <i class="fas fa-bolt"></i>
            SERVICIOS DIGITALES PREMIUM
          </div>

          <h1>
            <span class="gradient-text">WIN-MARKET</span><br>
            <span>TU</span> <span>ESCAPARATE</span> <span>DIGITAL</span>
          </h1>

          <p>
            Accede a las mejores cuentas de streaming y VPN a precios imbatibles.
            Entrega inmediata, garantía incluida y soporte 24/7.
          </p>

          <div class="hero-actions">
            <a href="#catalogo" class="btn btn-primary">
              <i class="fas fa-store"></i>
              VER CATÁLOGO
            </a>
            <a href="https://discord.gg/KEypENRWsb" target="_blank" class="btn btn-secondary">
              <i class="fab fa-discord"></i>
              DISCORD
            </a>
          </div>

          <div class="hero-stats">
            <div class="stat-item">
              <span class="stat-number" data-target="1500">0</span>
              <span class="stat-label">Clientes</span>
            </div>
            <div class="stat-item">
              <span class="stat-number" data-target="5000">0</span>
              <span class="stat-label">Ventas</span>
            </div>
            <div class="stat-item">
              <span class="stat-number" data-target="99">0</span>
              <span class="stat-label">% Satisfacción</span>
            </div>
          </div>
        </div>

        <div class="showcase" id="precios">
          <div class="showcase-card">
            <span class="mini-label">PRECIOS DESTACADOS</span>
            <div class="price-list">
              <div class="price-row" data-product="Netflix Premium" data-price="2" data-product-id="1">
                <span>
                  <i class="fab fa-netflix"></i>
                  Netflix Premium
                </span>
                <span class="price">2</span>
              </div>

              <div class="price-row" data-product="HBO Max" data-price="2" data-product-id="2">
                <span>
                  <i class="fas fa-tv"></i>
                  HBO Max
                </span>
                <span class="price">2</span>
              </div>

              <div class="price-row" data-product="IP Vanish" data-price="1" data-product-id="4">
                <span>
                  <i class="fas fa-shield-alt"></i>
                  IP Vanish
                </span>
                <span class="price">1</span>
              </div>

              <div class="price-row" data-product="Nord VPN" data-price="2" data-product-id="3">
                <span>
                  <i class="fas fa-lock"></i>
                  Nord VPN
                </span>
                <span class="price">2</span>
              </div>

              <div class="price-row" data-product="Spotify Premium" data-price="3" data-product-id="6">
                <span>
                  <i class="fab fa-spotify"></i>
                  Spotify Premium
                </span>
                <span class="price">3</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="catalogo">
      <div class="container">
        <div class="section-head">
          <h2 data-text="CATÁLOGO">CATÁLOGO DESTACADO</h2>
          <div class="section-subtitle">Los servicios más solicitados por nuestros clientes</div>
        </div>

        <div class="cards">
          <article class="card">
            <div class="card-top">
              <h3>NETFLIX</h3>
            </div>
            <div class="card-body">
              <p>Acceso digital premium a Netflix. Entrega rápida y soporte incluido.</p>
              <div class="card-meta">
                <span class="tag">STREAMING</span>
                <strong class="card-price">2</strong>
              </div>
              <button class="btn btn-primary btn-small" onclick="openModal('Netflix Premium', 2, 1)">
                <i class="fas fa-shopping-cart"></i>
                SOLICITAR
              </button>
            </div>
          </article>

          <article class="card">
            <div class="card-top">
              <h3>HBO MAX</h3>
            </div>
            <div class="card-body">
              <p>Accede a HBO, DC, Studio Ghibli y más. Entrega instantánea y garantía 24h.</p>
              <div class="card-meta">
                <span class="tag">SERIES</span>
                <strong class="card-price">2</strong>
              </div>
              <button class="btn btn-primary btn-small" onclick="openModal('HBO Max', 2, 2)">
                <i class="fas fa-shopping-cart"></i>
                SOLICITAR
              </button>
            </div>
          </article>

          <article class="card">
            <div class="card-top">
              <h3>IP VANISH</h3>
            </div>
            <div class="card-body">
              <p>VPN rápida y segura. Perfecta para navegar de forma anónima y segura.</p>
              <div class="card-meta">
                <span class="tag">PRIVACIDAD</span>
                <strong class="card-price">1</strong>
              </div>
              <button class="btn btn-primary btn-small" onclick="openModal('IP Vanish', 1, 4)">
                <i class="fas fa-shopping-cart"></i>
                SOLICITAR
              </button>
            </div>
          </article>

          <article class="card">
            <div class="card-top">
              <h3>NORD VPN</h3>
            </div>
            <div class="card-body">
              <p>La mejor VPN del mercado. Máxima seguridad, velocidad y protección.</p>
              <div class="card-meta">
                <span class="tag">SEGURIDAD</span>
                <strong class="card-price">2</strong>
              </div>
              <button class="btn btn-primary btn-small" onclick="openModal('Nord VPN', 2, 3)">
                <i class="fas fa-shopping-cart"></i>
                SOLICITAR
              </button>
            </div>
          </article>

          <article class="card">
            <div class="card-top">
              <h3>DISNEY+</h3>
            </div>
            <div class="card-body">
              <p>Todo Disney, Marvel, Star Wars y National Geographic en un solo lugar.</p>
              <div class="card-meta">
                <span class="tag">STREAMING</span>
                <strong class="card-price">2.5</strong>
              </div>
              <button class="btn btn-primary btn-small" onclick="openModal('Disney Plus', 2.5, 5)">
                <i class="fas fa-shopping-cart"></i>
                SOLICITAR
              </button>
            </div>
          </article>

          <article class="card">
            <div class="card-top">
              <h3>SPOTIFY</h3>
            </div>
            <div class="card-body">
              <p>Música sin límites, sin anuncios y con la mejor calidad de audio.</p>
              <div class="card-meta">
                <span class="tag">MÚSICA</span>
                <strong class="card-price">3</strong>
              </div>
              <button class="btn btn-primary btn-small" onclick="openModal('Spotify Premium', 3, 6)">
                <i class="fas fa-shopping-cart"></i>
                SOLICITAR
              </button>
            </div>
          </article>

          <article class="card">
            <div class="card-top">
              <h3>EXPRESS VPN</h3>
            </div>
            <div class="card-body">
              <p>VPN ultrarrápida con servidores en más de 90 países. Ideal para streaming.</p>
              <div class="card-meta">
                <span class="tag">PRIVACIDAD</span>
                <strong class="card-price">3</strong>
              </div>
              <button class="btn btn-primary btn-small" onclick="openModal('Express VPN', 3, 7)">
                <i class="fas fa-shopping-cart"></i>
                SOLICITAR
              </button>
            </div>
          </article>

          <article class="card">
            <div class="card-top">
              <h3>PRIME VIDEO</h3>
            </div>
            <div class="card-body">
              <p>Acceso a películas, series y contenido premium con Prime Video.</p>
              <div class="card-meta">
                <span class="tag">STREAMING</span>
                <strong class="card-price">2</strong>
              </div>
              <button class="btn btn-primary btn-small" onclick="openModal('Prime Video', 2, 8)">
                <i class="fas fa-shopping-cart"></i>
                SOLICITAR
              </button>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section id="ventajas">
      <div class="container">
        <div class="section-head">
          <h2 data-text="VENTAJAS">VENTAJAS COMPETITIVAS</h2>
          <div class="section-subtitle">Por qué elegirnos</div>
        </div>

        <div class="features-grid">
          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-bolt"></i>
            </div>
            <h3>ENTREGA INMEDIATA</h3>
            <p>Recibe tu producto al instante. Sin esperas ni complicaciones. Proceso automatizado 24/7.</p>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3>GARANTÍA TOTAL</h3>
            <p>Si algo falla en las primeras 48h, te ayudamos a resolverlo rápidamente. 100% seguro.</p>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-euro-sign"></i>
            </div>
            <h3>PRECIOS IMBATIBLES</h3>
            <p>La mejor relación calidad-precio del mercado. Ofertas exclusivas y descuentos por volumen.</p>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-headset"></i>
            </div>
            <h3>SOPORTE 24/7</h3>
            <p>Atención personalizada en Discord. Resolvemos tus dudas al instante, cualquier día del año.</p>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-rotate-left"></i>
            </div>
            <h3>REEMPLAZO FÁCIL</h3>
            <p>Si tienes cualquier incidencia, revisamos tu pedido y te damos solución lo antes posible.</p>
          </div>

          <div class="feature-item">
            <div class="feature-icon">
              <i class="fas fa-gem"></i>
            </div>
            <h3>SERVICIOS PREMIUM</h3>
            <p>Trabajamos con productos digitales premium y soporte rápido para darte la mejor experiencia.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="estadisticas">
      <div class="container">
        <div class="stats-grid">
          <div class="stat-box">
            <i class="fas fa-users"></i>
            <div class="stat-number" data-target="1523">0</div>
            <div class="stat-label">Clientes satisfechos</div>
          </div>

          <div class="stat-box">
            <i class="fas fa-cart-shopping"></i>
            <div class="stat-number" data-target="5231">0</div>
            <div class="stat-label">Ventas realizadas</div>
          </div>

          <div class="stat-box">
            <i class="fas fa-clock"></i>
            <div class="stat-number" data-target="2">0</div>
            <div class="stat-label">Minutos de entrega</div>
          </div>

          <div class="stat-box">
            <i class="fas fa-star"></i>
            <div class="stat-number" data-target="4.9">0</div>
            <div class="stat-label">Valoración media</div>
          </div>
        </div>
      </div>
    </section>

    <section id="resenas" class="testimonials">
      <div class="container">
        <div class="section-head">
          <h2 data-text="RESEÑAS">RESEÑAS DE CLIENTES</h2>
          <div class="section-subtitle">Lo que opinan nuestros compradores</div>
        </div>

        <div class="testimonials-slider">
          <div class="testimonials-track" id="testimonials-track">
            <div class="testimonial">
              <div class="testimonial-quote">"</div>
              <div class="testimonial-header">
                <div class="testimonial-avatar">JD</div>
                <div class="testimonial-author">
                  <h4>Juan Díaz</h4>
                  <span>
                    <i class="fas fa-check-circle"></i>
                    Compra verificada
                  </span>
                </div>
              </div>
              <div class="testimonial-text">
                "Llevo ya 3 compras y todo perfecto. La entrega es instantánea y el soporte en Discord de primera. 100% recomendado."
              </div>
              <div class="testimonial-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
            </div>

            <div class="testimonial">
              <div class="testimonial-quote">"</div>
              <div class="testimonial-header">
                <div class="testimonial-avatar">MG</div>
                <div class="testimonial-author">
                  <h4>María García</h4>
                  <span>
                    <i class="fas fa-check-circle"></i>
                    Compra verificada
                  </span>
                </div>
              </div>
              <div class="testimonial-text">
                "Compré Nord VPN por 2€ y funciona perfecto. La mejor relación calidad-precio que he encontrado. Volveré a comprar."
              </div>
              <div class="testimonial-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
            </div>

            <div class="testimonial">
              <div class="testimonial-quote">"</div>
              <div class="testimonial-header">
                <div class="testimonial-avatar">CL</div>
                <div class="testimonial-author">
                  <h4>Carlos López</h4>
                  <span>
                    <i class="fas fa-check-circle"></i>
                    Compra verificada
                  </span>
                </div>
              </div>
              <div class="testimonial-text">
                "Me arriesgué por los precios bajos y todo perfecto. Netflix y HBO funcionando genial. Servicio excelente."
              </div>
              <div class="testimonial-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
            </div>

            <div class="testimonial">
              <div class="testimonial-quote">"</div>
              <div class="testimonial-header">
                <div class="testimonial-avatar">AP</div>
                <div class="testimonial-author">
                  <h4>Ana Pérez</h4>
                  <span>
                    <i class="fas fa-check-circle"></i>
                    Compra verificada
                  </span>
                </div>
              </div>
              <div class="testimonial-text">
                "Increíble la rapidez. En menos de 2 minutos tenía mi producto. Muy recomendable."
              </div>
              <div class="testimonial-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
            </div>

            <div class="testimonial">
              <div class="testimonial-quote">"</div>
              <div class="testimonial-header">
                <div class="testimonial-avatar">MR</div>
                <div class="testimonial-author">
                  <h4>Miguel Ruiz</h4>
                  <span>
                    <i class="fas fa-check-circle"></i>
                    Compra verificada
                  </span>
                </div>
              </div>
              <div class="testimonial-text">
                "Ya he recomendado WIN-MARKET a varios amigos. Todos contentos con el servicio. Sigan así."
              </div>
              <div class="testimonial-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="slider-controls">
          <button class="slider-btn" id="slider-prev">
            <i class="fas fa-arrow-left"></i>
          </button>
          <button class="slider-btn" id="slider-next">
            <i class="fas fa-arrow-right"></i>
          </button>
        </div>
      </div>
    </section>

    <section>
      <div class="container">
        <div class="newsletter">
          <h3>¿No encuentras lo que buscas?</h3>
          <p>Suscríbete y recibe ofertas exclusivas y novedades directamente en tu correo</p>
          <form class="newsletter-form" id="newsletter-form">
            <input type="email" name="email" placeholder="Tu email" required>
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-paper-plane"></i>
              SUSCRIBIRME
            </button>
          </form>
        </div>
      </div>
    </section>

    <section class="cta" id="contacto">
      <div class="container">
        <div class="cta-box">
          <h2>¿TIENES DUDAS? ÚNETE A NUESTRO DISCORD</h2>
          <a href="https://discord.gg/KEypENRWsb" target="_blank" class="btn btn-primary">
            <i class="fab fa-discord"></i>
            ENTRAR A DISCORD
          </a>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-about">
          <div class="brand">
            <div class="brand-mark">W</div>
            <div class="brand-name">WIN-MARKET</div>
          </div>
          <p>Tu mejor opción para servicios digitales premium. Streaming y VPN a precios imbatibles con entrega inmediata.</p>
          <div class="footer-social">
            <a href="https://discord.gg/KEypENRWsb" class="social-icon" target="_blank"><i class="fab fa-discord"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-telegram"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
          </div>
        </div>

        <div class="footer-links">
          <h4>ENLACES RÁPIDOS</h4>
          <ul>
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#catalogo">Catálogo</a></li>
            <li><a href="#ventajas">Ventajas</a></li>
            <li><a href="#resenas">Reseñas</a></li>
            <li><a href="#contacto">Contacto</a></li>
          </ul>
        </div>

        <div class="footer-links">
          <h4>SERVICIOS</h4>
          <ul>
            <li><a href="#">Netflix Premium</a></li>
            <li><a href="#">HBO Max</a></li>
            <li><a href="#">Nord VPN</a></li>
            <li><a href="#">Disney+</a></li>
            <li><a href="#">Spotify</a></li>
          </ul>
        </div>

        <div class="footer-contact">
          <h4>CONTACTO</h4>
          <p><i class="fab fa-discord"></i> Discord: winmarket.xyz</p>
          <p><i class="fab fa-telegram"></i> Telegram: @winmarket</p>
          <p><i class="fas fa-envelope"></i> Email: soporte@winmarket.xyz</p>
          <p><i class="fas fa-clock"></i> 24/7 - Siempre disponibles</p>
        </div>
      </div>

      <div class="footer-bottom">
        <span>© 2026 WIN-MARKET. Todos los derechos reservados.</span>
        <div class="footer-bottom-links">
          <a href="#">Términos</a>
          <a href="#">Privacidad</a>
          <a href="#">Garantías</a>
        </div>
      </div>
    </div>
  </footer>

  <div class="modal" id="purchase-modal">
    <div class="modal-content">
      <button class="modal-close" onclick="closeModal()">
        <i class="fas fa-times"></i>
      </button>

      <h3>SOLICITAR PRODUCTO</h3>

      <div class="modal-product" id="modal-product">
        <span class="modal-product-name" id="modal-product-name">Netflix</span>
        <span class="modal-product-price" id="modal-product-price">2€</span>
      </div>

      <form class="modal-form" id="purchase-form">
        <input type="text" name="nombre" placeholder="Tu nombre" required>
        <input type="email" name="email" placeholder="Tu email" required>
        <input type="text" name="discord" placeholder="Tu Discord (opcional)">
        <textarea name="notas" placeholder="Notas adicionales (opcional)" rows="3"></textarea>
        <input type="hidden" name="producto_id" id="producto_id">

        <button type="submit" class="btn btn-primary" id="create-order-btn">
          <i class="fab fa-paypal"></i>
          CONTINUAR A PAYPAL
        </button>
      </form>
    </div>
  </div>

  <div class="theme-selector">
    <button class="theme-btn" id="theme-toggle">
      <i class="fas fa-palette"></i>
    </button>
  </div>

  <script>
    window.addEventListener('load', function() {
      setTimeout(function() {
        document.getElementById('loader').classList.add('hidden');
      }, 500);
    });

    const cursor = document.getElementById('cursor');
    const cursorFollower = document.getElementById('cursor-follower');

    document.addEventListener('mousemove', function(e) {
      cursor.style.left = e.clientX + 'px';
      cursor.style.top = e.clientY + 'px';

      setTimeout(function() {
        cursorFollower.style.left = e.clientX + 'px';
        cursorFollower.style.top = e.clientY + 'px';
      }, 100);
    });

    document.addEventListener('mouseenter', function() {
      cursor.style.opacity = '1';
      cursorFollower.style.opacity = '1';
    });

    document.addEventListener('mouseleave', function() {
      cursor.style.opacity = '0';
      cursorFollower.style.opacity = '0';
    });

    const menuToggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('menu');

    menuToggle.addEventListener('click', function() {
      menu.classList.toggle('active');
      menuToggle.classList.toggle('active');
    });

    document.querySelectorAll('.menu-item').forEach(item => {
      item.addEventListener('click', function() {
        menu.classList.remove('active');
        menuToggle.classList.remove('active');
      });
    });

    const sections = document.querySelectorAll('section');
    const menuItems = document.querySelectorAll('.menu-item');

    window.addEventListener('scroll', function() {
      let current = '';

      sections.forEach(section => {
        const sectionTop = section.offsetTop;
        if (scrollY >= sectionTop - 200) {
          current = section.getAttribute('id');
        }
      });

      menuItems.forEach(item => {
        item.classList.remove('active');
        if (item.getAttribute('href') === '#' + current) {
          item.classList.add('active');
        }
      });
    });

    const canvas = document.getElementById('canvas-3d');
    const ctx = canvas.getContext('2d');
    let width, height;
    let particles = [];
    let time = 0;

    function resize() {
      width = window.innerWidth;
      height = window.innerHeight;
      canvas.width = width;
      canvas.height = height;

      particles = [];
      const particleCount = Math.floor(width * height / 10000);

      for (let i = 0; i < particleCount; i++) {
        particles.push({
          x: Math.random() * width,
          y: Math.random() * height,
          z: Math.random() * 3,
          speed: Math.random() * 0.5 + 0.1
        });
      }
    }

    function drawParticles() {
      ctx.clearRect(0, 0, width, height);

      ctx.lineWidth = 0.5;

      const gridSize = 40;
      const offsetX = (time * 10) % gridSize;
      const offsetY = (time * 5) % gridSize;

      for (let x = -gridSize; x < width + gridSize; x += gridSize) {
        ctx.beginPath();
        ctx.moveTo(x + offsetX, 0);
        ctx.lineTo(x + offsetX, height);
        ctx.strokeStyle = 'rgba(255, 42, 109, 0.1)';
        ctx.stroke();
      }

      for (let y = -gridSize; y < height + gridSize; y += gridSize) {
        ctx.beginPath();
        ctx.moveTo(0, y + offsetY);
        ctx.lineTo(width, y + offsetY);
        ctx.strokeStyle = 'rgba(181, 55, 255, 0.1)';
        ctx.stroke();
      }

      particles.forEach(p => {
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.z, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(255, 42, 109, ${0.1 + Math.sin(time + p.x) * 0.1})`;
        ctx.fill();

        p.y += p.speed;

        if (p.y > height) {
          p.y = 0;
          p.x = Math.random() * width;
        }
      });

      time += 0.01;
      requestAnimationFrame(drawParticles);
    }

    window.addEventListener('resize', resize);
    resize();
    drawParticles();

    function animateNumbers() {
      const statNumbers = document.querySelectorAll('.stat-number');

      statNumbers.forEach(stat => {
        const target = parseFloat(stat.getAttribute('data-target'));
        let current = 0;
        const increment = target / 50;

        const updateNumber = setInterval(() => {
          current += increment;

          if (current >= target) {
            stat.textContent = Number.isInteger(target) ? target + '+' : target.toFixed(1);
            clearInterval(updateNumber);
          } else {
            stat.textContent = Number.isInteger(target) ? Math.floor(current) + '+' : current.toFixed(1);
          }
        }, 30);
      });
    }

    const statsSection = document.getElementById('estadisticas');
    let animated = false;

    window.addEventListener('scroll', function() {
      if (!animated && statsSection.getBoundingClientRect().top < window.innerHeight) {
        animateNumbers();
        animated = true;
      }
    });

    const track = document.getElementById('testimonials-track');
    const prevBtn = document.getElementById('slider-prev');
    const nextBtn = document.getElementById('slider-next');
    let position = 0;

    function getTestimonialWidth() {
      const first = document.querySelector('.testimonial');
      return first ? first.offsetWidth + 30 : 400;
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function() {
        const testimonialWidth = getTestimonialWidth();
        const visibleItems = window.innerWidth <= 768 ? 1 : (window.innerWidth <= 980 ? 2 : 3);
        const maxPosition = -(track.children.length - visibleItems) * testimonialWidth;

        if (position > maxPosition) {
          position -= testimonialWidth;
          track.style.transform = `translateX(${position}px)`;
        }
      });
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function() {
        const testimonialWidth = getTestimonialWidth();
        if (position < 0) {
          position += testimonialWidth;
          track.style.transform = `translateX(${position}px)`;
        }
      });
    }

    function openModal(product, price, productId) {
      document.getElementById('modal-product-name').textContent = product;
      document.getElementById('modal-product-price').textContent = price + '€';
      document.getElementById('producto_id').value = productId;
      document.getElementById('purchase-modal').classList.add('active');
      document.body.style.overflow = 'hidden';
    }

    function closeModal() {
      document.getElementById('purchase-modal').classList.remove('active');
      document.body.style.overflow = 'auto';
    }

    document.querySelectorAll('.price-row').forEach(row => {
      row.addEventListener('click', function() {
        const product = this.getAttribute('data-product');
        const price = this.getAttribute('data-price');
        const productId = this.getAttribute('data-product-id');
        openModal(product, price, productId);
      });
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeModal();
      }
    });

    document.getElementById('purchase-modal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeModal();
      }
    });

    document.getElementById('purchase-form').addEventListener('submit', async function(e) {
      e.preventDefault();

      const formData = new FormData(this);

      try {
        const response = await fetch('api/create-order.php', {
          method: 'POST',
          body: formData
        });

        const text = await response.text();
        console.log('RESPUESTA CREATE ORDER:', text);

        const data = JSON.parse(text);

        if (!data.success) {
          alert(data.message || 'Error al crear el pedido.');
          console.log(data);
          return;
        }

        const total = document.getElementById('modal-product-price').textContent.replace('€', '').trim();

        const paypalResponse = await fetch('api/paypal-create-order.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            total: total,
            pedido_id: data.pedido.id
          })
        });

        const paypalText = await paypalResponse.text();
        console.log('RESPUESTA PAYPAL:', paypalText);

        const paypalData = JSON.parse(paypalText);

        if (!paypalData.id || !paypalData.links) {
          alert('Error al crear el pago en PayPal.');
          console.log(paypalData);
          return;
        }

        const approveLink = paypalData.links.find(link => link.rel === 'approve');

        if (!approveLink) {
          alert('No se encontró el enlace de aprobación de PayPal.');
          return;
        }

        window.location.href = approveLink.href;

      } catch (error) {
        console.error('ERROR REAL:', error);
        alert('Error de conexión con el servidor.');
      }
    });

    document.getElementById('newsletter-form').addEventListener('submit', async function(e) {
      e.preventDefault();

      const formData = new FormData(this);

      try {
        const response = await fetch('api/newsletter.php', {
          method: 'POST',
          body: formData
        });

        const data = await response.json();
        alert(data.message);

        if (data.success) {
          this.reset();
        }
      } catch (error) {
        alert('No se pudo guardar la suscripción.');
      }
    });

    const themeToggle = document.getElementById('theme-toggle');
    let themeIndex = 0;

    const themes = [
      {
        '--accent-1': '#ff2a6d',
        '--accent-2': '#b537ff',
        '--accent-3': '#00fff0'
      },
      {
        '--accent-1': '#00ff88',
        '--accent-2': '#00ccff',
        '--accent-3': '#ff00aa'
      },
      {
        '--accent-1': '#ffaa00',
        '--accent-2': '#ff5500',
        '--accent-3': '#aa00ff'
      }
    ];

    themeToggle.addEventListener('click', function() {
      themeIndex = (themeIndex + 1) % themes.length;
      const root = document.documentElement;

      Object.entries(themes[themeIndex]).forEach(([key, value]) => {
        root.style.setProperty(key, value);
      });

      root.style.setProperty('--glow-accent', `0 0 30px ${themes[themeIndex]['--accent-1']}33`);
      root.style.setProperty('--glow-purple', `0 0 30px ${themes[themeIndex]['--accent-2']}33`);
      root.style.setProperty('--glow-cyan', `0 0 30px ${themes[themeIndex]['--accent-3']}33`);
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));

        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });

    document.querySelectorAll('.card').forEach(card => {
      card.addEventListener('mousemove', function(e) {
        const rect = this.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        const rotateX = (y - centerY) / 20;
        const rotateY = (centerX - x) / 20;

        this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-10px)`;
      });

      card.addEventListener('mouseleave', function() {
        this.style.transform = '';
      });
    });
  </script>
</body>
</html>