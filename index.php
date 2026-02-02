
<?php
/* =========================================================
 *  ORZUBEK’S PORTFOLIO  –  Single-file index.php
 *  Replace the variables below and you are ready to go.
 * ========================================================= */
$fullName   = 'Zohidbek';
$location   = 'Xorazm, Xonqa';
$telephone  = '+123456';
$email      = 'zohidbek548@gmail.com';   // visible only to bots that parse HTML
$github     = 'https://github.com/zohidbek12';
$linkedin   = 'Zohidbek';
$instagram  = 'Zohidbek';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $fullName ?> – Portfolio</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    /* ==========  CSS RESET & VARIABLES  ========== */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root{
      --bg: #0f0f0f;
      --bg-light: #1a1a1a;
      --accent: #00f5d4;
      --text: #eaeaea;
      --text-dim: #9f9f9f;
      --radius: 12px;
      --transition: .4s cubic-bezier(.25, .8, .25, 1);
    }
    body{
      font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      background: var(--bg);
      color: var(--text);
      line-height: 1.6;
      overflow-x: hidden;
    }
    img{ max-width: 100%; display: block; }
    a{ text-decoration: none; color: inherit; }

    /* ==========  HEADER  ========== */
    header{
      position: fixed;
      top: 0; left: 0; right: 0;
      background: rgba(15,15,15,.85);
      backdrop-filter: blur(6px);
      z-index: 1000;
      padding: 1rem 2rem;
      display: flex; justify-content: space-between; align-items: center;
    }
    header .logo{ font-size: 1.4rem; font-weight: 700; color: var(--accent); }
    nav ul{ list-style: none; display: flex; gap: 1.5rem; }
    nav a{ position: relative; }
    nav a::after{
      content: '';
      position: absolute; left: 0; bottom: -4px;
      width: 0; height: 2px; background: var(--accent);
      transition: width var(--transition);
    }
    nav a:hover::after{ width: 100%; }

    /* ==========  HERO  ========== */
    .hero{
      min-height: 100vh;
      display: flex; flex-direction: column;
      justify-content: center; align-items: center;
      text-align: center;
      padding: 6rem 2rem 3rem;
      background: radial-gradient(circle at 50% 50%, #1a1a1a 0%, var(--bg) 70%);
    }
    .hero h1{
      font-size: clamp(2.5rem, 6vw, 4.5rem);
      margin-bottom: .5rem;
      background: linear-gradient(90deg, var(--accent) 0%, #fff 100%);
      
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: fadeInUp 1s both;
    }
    .hero p{ font-size: 1.2rem; color: var(--text-dim); animation: fadeInUp 1s .2s both; }
    .hero .btn{
      margin-top: 2rem;
      padding: .8rem 2rem;
      border: 2px solid var(--accent);
      border-radius: var(--radius);
      color: var(--accent);
      transition: var(--transition);
      animation: fadeInUp 1s .4s both;
    }
    .hero .btn:hover{
      background: var(--accent);
      color: var(--bg);
    }

    /* ==========  SECTIONS  ========== */
    section{ padding: 5rem 2rem; max-width: 1100px; margin: auto; }
    h2{ font-size: 2rem; margin-bottom: 2.5rem; text-align: center; }
    .reveal{ opacity: 0; transform: translateY(30px); transition: all .8s; }
    .reveal.visible{ opacity: 1; transform: translateY(0); }

    /* ==========  PROJECTS  ========== */
    .projects-grid{
      display: grid;
      gap: 2rem;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    }
    .card{
      background: var(--bg-light);
      border-radius: var(--radius);
      overflow: hidden;
      transition: transform var(--transition), box-shadow var(--transition);
    }
    .card:hover{ transform: translateY(-8px); box-shadow: 0 12px 24px rgba(0,0,0,.4); }
    .card img{ height: 180px; object-fit: cover; }
    .card-body{ padding: 1.2rem; }
    .card h3{ margin-bottom: .5rem; color: var(--accent); }


/* ==========  CONTACT  ========== */
    .contact-wrapper{
      display: flex; flex-wrap: wrap; gap: 2rem;
      justify-content: space-between;
    }
    .contact-info{ flex: 1 1 280px; }
    .contact-form{ flex: 1 1 320px; display: flex; flex-direction: column; gap: 1rem; }
    input, textarea{
      width: 100%;
      padding: .9rem 1rem;
      border: 1px solid #333;
      background: var(--bg-light);
      color: var(--text);
      border-radius: var(--radius);
      resize: vertical;
    }
    input:focus, textarea:focus{ outline: none; border-color: var(--accent); }
    .contact-form button{
      align-self: flex-start;
      padding: .8rem 2rem;
      border: none;
      border-radius: var(--radius);
      background: var(--accent);
      color: #000;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
    }
    .contact-form button:hover{ opacity: .85; }

    /* ==========  FOOTER  ========== */
    footer{
      text-align: center;
      padding: 3rem 2rem 2rem;
      font-size: .9rem;
      color: var(--text-dim);
    }
    footer .socials{ display: flex; gap: 1.2rem; justify-content: center; margin-bottom: 1rem; }
    footer .socials a{ font-size: 1.3rem; transition: color var(--transition); }
    footer .socials a:hover{ color: var(--accent); }

    /* ==========  ANIMATIONS  ========== */
    @keyframes fadeInUp{
      from{ opacity: 0; transform: translateY(30px); }
      to{ opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<!-- ================= HEADER ================= -->
<header>
  <div class="logo"><?= $fullName ?></div>
  <nav>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#projects">Projects</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>
</header>

<!-- ================= HERO ================= -->
<section id="home" class="hero">
  <h1>Hi, I’m <?= $fullName ?></h1>
  <p>From <?= $location ?> — turning ideas into elegant digital experiences.</p>
  <a href="#projects" class="btn">See my work</a>
</section>

<!-- ================= PROJECTS ================= -->
<section id="projects">
  <h2 class="reveal">Projects</h2>
  <div class="projects-grid">
    <!-- Project 1 -->
    <div class="card reveal">
      <img src="https://source.unsplash.com/random/600x400?tech" alt="Project 1">
      <div class="card-body">
        <h3>Project Alpha</h3>
        <p>Modern landing page built with HTML, CSS & JavaScript.</p>
      </div>
    </div>
    <!-- Project 2 -->
    <div class="card reveal">
      <img src="https://source.unsplash.com/random/600x400?design" alt="Project 2">
      <div class="card-body">
        <h3>Project Beta</h3>
        <p>UI/UX case study for a fintech mobile application.</p>
      </div>
    </div>
    <!-- Project 3 -->
    <div class="card reveal">
      <img src="https://source.unsplash.com/random/600x400?code" alt="Project 3">
      <div class="card-body">
        <h3>Project Gamma</h3>
        <p>Full-stack dashboard using PHP & MySQL.</p>
      </div>
    </div>
  </div>
</section>

<!-- ================= CONTACT ================= -->
<section id="contact">
  <h2 class="reveal">Let’s talk</h2>
  <div class="contact-wrapper">
    <div class="contact-info reveal">
      <p>Phone: <a href="tel:<?= $telephone ?>"><?= $telephone ?></a></p>
      <p>Email: <a href="mailto:<?= $email ?>"><?= $email ?></a></p>
      <p>Location: <?= $location ?></p>
    </div>
    <form class="contact-form reveal" action="mailto:<?= $email ?>"
          method="post" enctype="text/plain">
      <input name="name" type="text" placeholder="Your Name" required>
      <input name="email" type="email" placeholder="Your Email" required>
      <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </div>
</section>


<!-- ================= FOOTER ================= -->
<footer>
  <div class="socials">
    <a href="<?= $github ?>" target="_blank" aria-label="GitHub">📁</a>
    <a href="<?= $linkedin ?>" target="_blank" aria-label="LinkedIn">💼</a>
    <a href="<?= $instagram ?>" target="_blank" aria-label="Instagram">📷</a>
  </div>
  <p>&copy; <?= date('Y') ?> <?= $fullName ?>. All rights reserved.</p>
</footer>

<!-- ================= JS (scroll reveal + smooth scroll) ================= -->
<script>
  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      document.querySelector(this.getAttribute('href')).scrollIntoView({
        behavior: 'smooth'
      });
    });
  });

  // Reveal on scroll
  const revealEls = document.querySelectorAll('.reveal');
  const revealOnScroll = () => {
    revealEls.forEach(el => {
      const rect = el.getBoundingClientRect();
      if (rect.top < window.innerHeight - 80) el.classList.add('visible');
    });
  };
  window.addEventListener('scroll', revealOnScroll);
  revealOnScroll(); // run once on load=
</script>

</body>
</html>