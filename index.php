<?php

require_once __DIR__ . '/includes/scripts/database.php';

$connection = getConnection();
$projectsResult = mysqli_query($connection, 'SELECT * FROM projects ORDER BY id ASC;');
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portfolio Site - Hee Jin Cheon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="https://cdn.plyr.io/3.8.4/plyr.css" />
    <link href="css/grid.css" rel="stylesheet" />
    <link href="css/main.css" rel="stylesheet" />
  </head>

  <body>
    <h1 class="visually-hidden">Hee Jin Cheon Portfolio</h1>

    <header class="site-header">
      <div class="grid-con center-grid-con">
        <div class="col-span-2 m-col-span-3 l-col-span-2" id="logo-con">
          <a href="index.php">
            <img
              src="images/logo_main_coral.svg"
              id="logo"
              alt="Hee Jin Cheon Logo with flower"
            />
          </a>
        </div>

        <nav
          id="main-nav"
          class="col-span-2 m-col-start-4 m-col-end-13 l-col-start-5 l-col-end-13"
        >
          <h2 class="visually-hidden">Main Navigation</h2>
          <input
            type="checkbox"
            id="menu-toggle"
            aria-label="Navigation menu"
          />
          <label for="menu-toggle" class="burger-icon">
            <span class="burger-lines"></span>
          </label>

          <ul id="burger-menu">
            <li><a class="nav-link" href="#hero-section">HOME</a></li>
            <li><a class="nav-link" href="#portfolio">PORTFOLIO</a></li>
            <li><a class="nav-link" href="#about">ABOUT ME</a></li>
            <li><a class="nav-link" href="#contact">CONTACT</a></li>

            <li class="nav-icons-mini">
              <a
                href="https://www.instagram.com/kkotmunilove/"
                target="_blank"
                rel="noopener noreferrer"
              >
                <img src="images/icon-instagram.svg" alt="Instagram" />
              </a>
              <a
                href="https://www.linkedin.com/in/hee-jin-cheon-9217b9346/"
                target="_blank"
                rel="noopener noreferrer"
              >
                <img src="images/icon-linkedin.svg" alt="LinkedIn" />
              </a>
              <a
                href="https://github.com/duckiehj"
                target="_blank"
                rel="noopener noreferrer"
              >
                <img src="images/icon-github.svg" alt="GitHub" />
              </a>
            </li>

            <li class="nav-qrcode">
              <img src="images/icon_login.svg" alt="QR code" />
            </li>
          </ul>
        </nav>
      </div>
    </header>

    <main>
      <section
        class="scroll-section"
        id="hero-section"
        aria-label="Introduction and demo reel"
      >
        <h2 class="visually-hidden">Portfolio Site Hero Section</h2>
        <div id="hero">
          <div class="hero-flowers" aria-hidden="true">
            <img
              class="flower-left-back"
              src="images/logo_flower_o.svg"
              alt=""
            />
            <img
              class="flower-left-sage"
              src="images/logo_flower_g.svg"
              alt=""
            />
            <img
              class="flower-left-yellow"
              src="images/logo_flower_y.svg"
              alt=""
            />
            <img
              class="flower-right-sage"
              src="images/logo_flower_g.svg"
              alt=""
            />
            <img
              class="flower-right-coral"
              src="images/logo_flower_c.svg"
              alt=""
            />
            <img
              class="flower-edge-sage"
              src="images/logo_flower_g.svg"
              alt=""
            />
            <img
              class="flower-edge-coral"
              src="images/logo_flower_c.svg"
              alt=""
            />
            <img
              class="flower-corner-left"
              src="images/logo_flower_c.svg"
              alt=""
            />
            <img
              class="flower-corner-right"
              src="images/logo_flower_o.svg"
              alt=""
            />
          </div>

          <div class="name-stack">
            <div class="card-frame name-card hidden">
              <p>
                <span class="card-greeting">Hello,</span>
                <span>My name is</span>
              </p>
              <div class="card-copy">
                <p class="card-name">Hee Jin Cheon</p>
                <p class="card-role">Interactive Media Designer</p>
              </div>
              <button
                class="card-start"
                type="button"
                aria-label="Play Hee Jin Cheon's introduction"
              ></button>
            </div>
            <div class="card-frame name-card hidden">
              <p>
                <span class="card-greeting">Hello,</span> <span>I am a</span>
              </p>
              <div class="card-copy">
                <p class="card-name">Trend &amp; Content Strategist</p>
              </div>
            </div>
            <div class="card-frame name-card hidden">
              <p>
                <span class="card-greeting">Hello,</span> <span>I am a</span>
              </p>
              <div class="card-copy">
                <p class="card-name">Fashion Designer</p>
              </div>
            </div>

            <div id="player-container" class="card-frame">
              <video
                id="player1"
                controls
                playsinline
                preload="metadata"
                poster="images/placeholder.png"
              >
                <source src="video/Cheon_Jin_FIP_Video.mp4" type="video/mp4" />
                <p>Your browser does not support HTML5 Video.</p>
              </video>
            </div>
          </div>
          <div class="intro-actions hidden">
            <button type="button" id="skip-intro">
              Watch Reel <span aria-hidden="true">&#9654;</span>
            </button>
          </div>
        </div>
      </section>

      <section class="scroll-section" id="portfolio">
        <div class="grid-con center-grid-con">
          <h2 class="portfolio-title col-span-full">
            PORTFOLIO
            <span class="portfolio-flowers" aria-hidden="true">
              <img src="images/logo_flower_g.svg" alt="" />
              <img src="images/logo_flower_o.svg" alt="" />
            </span>
          </h2>

          <?php
          $cardIndex = 0;
          while ($project = mysqli_fetch_assoc($projectsResult)):
              $cardClasses = 'portfolio-card col-span-full m-col-span-6';
              if ($cardIndex % 2 === 1) {
                  $cardClasses .= ' right-column';
              }
              if ($cardIndex >= 2) {
                  $cardClasses .= ' second-row';
              }
              $cardIndex++;

              $catResult = mysqli_query(
                  $connection,
                  'SELECT categories.name
                   FROM categories
                   JOIN project_categories
                     ON categories.id = project_categories.category_id
                   WHERE project_categories.project_id = ' . (int) $project['id'] . ';'
              );

              $catNames = [];
              while ($catRow = mysqli_fetch_assoc($catResult)) {
                  $catNames[] = $catRow['name'];
              }
          ?>
            <a
              class="<?php echo $cardClasses; ?>"
              href="case_study.php?id=<?php echo $project['id']; ?>"
            >
              <div class="portfolio-thumb">
                <img
                  src="images/<?php echo $project['thumbnail']; ?>"
                  alt="<?php echo $project['title']; ?> project thumbnail"
                  width="1280"
                  height="720"
                  loading="lazy"
                />
              </div>
              <h3><?php echo $project['title']; ?></h3>
              <p class="project-category">
                <?php echo implode(' · ', $catNames); ?>
              </p>
              <p>
                <?php echo $project['summary']; ?>
              </p>
            </a>
          <?php endwhile; ?>
        </div>
      </section>

      <section
        class="scroll-section grid-con"
        id="about"
        aria-labelledby="about-heading"
      >
        <div class="about-inner col-span-full">
          <div class="about-heading">
            <p>My Career Journey</p>
            <h2 id="about-heading">ABOUT ME</h2>
          </div>

          <div class="career-journey">
            <svg
              class="career-stem"
              viewBox="0 0 700 1000"
              preserveAspectRatio="none"
              aria-hidden="true"
            >
              <path
                id="career-path"
                d="M 5 8 C 95 42 222 55 285 108 S 293 272 285 358 S 256 531 285 608 S 432 755 568 815 Q 691 873 700 1000"
                fill="none"
                stroke="#91AB8E"
                stroke-width="42"
                stroke-linecap="round"
              />
            </svg>
            <div class="career-mobile-art">
              <svg
                class="career-stem-mobile"
                viewBox="0 9 99 1090"
                fill="none"
                aria-hidden="true"
              >
                <path
                  id="career-path-mobile"
                  d="M9.00098 9.00098C42.4291 58.6547 99.2568 211.06 59.1431 423.454C19.0294 635.847 46.6076 699.939 71.6786 773.595C96.7497 847.251 99.2568 998.301 59.1431 1099"
                  stroke="#91AB8E"
                  stroke-width="18"
                  stroke-linecap="round"
                />
                <g transform="translate(55.4 126.2)">
                  <image
                    class="career-mobile-leaf"
                    href="images/mobile-stem-leaf/m-leaf-1.svg"
                    x="-75"
                    y="-31"
                    width="81"
                    height="66"
                  />
                  <image
                    href="images/stem-leaf/career-flower-orange.svg"
                    x="-25"
                    y="-25"
                    width="50"
                    height="50"
                  />
                </g>
                <g transform="translate(63.4 398.7)">
                  <image
                    class="career-mobile-leaf"
                    href="images/mobile-stem-leaf/m-leaf-2.svg"
                    x="-6"
                    y="-31"
                    width="75"
                    height="58"
                  />
                  <image
                    href="images/stem-leaf/career-flower-coral.svg"
                    x="-25"
                    y="-25"
                    width="50"
                    height="50"
                  />
                </g>
                <g transform="translate(43.5 671.2)">
                  <image
                    class="career-mobile-leaf"
                    href="images/mobile-stem-leaf/m-leaf-3.svg"
                    x="-6"
                    y="-28"
                    width="75"
                    height="56"
                  />
                  <image
                    href="images/stem-leaf/career-flower-yellow.svg"
                    x="-25"
                    y="-25"
                    width="50"
                    height="50"
                  />
                </g>
                <g transform="translate(89.8 897.4)">
                  <image
                    class="career-mobile-leaf"
                    href="images/mobile-stem-leaf/m-leaf-4.svg"
                    x="-75"
                    y="-27"
                    width="81"
                    height="67"
                  />
                  <image
                    href="images/stem-leaf/career-flower-orange.svg"
                    x="-25"
                    y="-25"
                    width="50"
                    height="50"
                  />
                </g>
              </svg>
              <p class="career-start">
                <img src="images/stem-leaf/career-flower-coral.svg" alt="" />
                <span>Majored in Fashion</span>
              </p>
            </div>

            <div class="career-step">
              <div class="career-bloom" aria-hidden="true">
                <img
                  class="career-leaf"
                  src="images/stem-leaf/leaf1.svg"
                  alt=""
                />
                <img
                  class="career-flower"
                  src="images/stem-leaf/career-flower-orange.svg"
                  alt=""
                />
              </div>
              <article class="career-card">
                <h3>firstVIEWkorea</h3>
                <p>Junior Fashion Trend Analyst</p>
                <p class="career-date">2006.01–2006.10 (10months)</p>
                <p>Conducted fashion information and trend analysis, created
                  trendbook, graphics, and fashion trend reports</p>
              </article>
              <p class="career-caption">Gaining Hands-on Ground Experience</p>
            </div>

            <div class="career-step career-hansoll">
              <div class="career-bloom" aria-hidden="true">
                <img
                  class="career-leaf"
                  src="images/stem-leaf/leaf2.svg"
                  alt=""
                />
                <img
                  class="career-flower"
                  src="images/stem-leaf/career-flower-coral.svg"
                  alt=""
                />
              </div>
              <article class="career-card">
                <h3>Hansoll Textile</h3>
                <p>Senior Designer, Design Team</p>
                <p class="career-date">2006.11–2015.05 (8years 6months)</p>
                <p> Handled jersey design, trend analysis, design materials and
                  grphic production for U.S. and Canadian fashion brandsMajor
                  Client : Walmart, UNIQLO, Target,GAP, Old Navy, Under Armour,
                  PINK, Kohl’s, Lane Bryant etc...</p>
              </article>
              <p class="career-caption">From Production Reality to Insight</p>
            </div>

            <div class="career-step">
              <div class="career-bloom" aria-hidden="true">
                <img
                  class="career-leaf"
                  src="images/stem-leaf/leaf3.svg"
                  alt=""
                />
                <img
                  class="career-flower"
                  src="images/stem-leaf/career-flower-yellow.svg"
                  alt=""
                />
              </div>
              <article class="career-card">
                <h3>Samsung C&amp;T Fashion Group</h3>
                <p>Senior Professional, Fashion Trend R&amp;D</p>
                <p class="career-date">2016.05–2024.08 (8years 3months)</p>
                <p class="career-date">2024–Now (Continued Freelances)</p>
                <p>Performed fashion trend analysis and report development,
                  produced and managed Samsung Design Net(Samsung’s in-house
                  trend platform) content, and created monthly content reports</p>
              </article>
            </div>

            <div class="career-step career-fanshawe">
              <div class="career-bloom" aria-hidden="true">
                <img
                  class="career-leaf"
                  src="images/stem-leaf/leaf4.svg"
                  alt=""
                />
                <img
                  class="career-flower"
                  src="images/stem-leaf/career-flower-orange.svg"
                  alt=""
                />
              </div>
              <p class="career-caption">
                Curiosity:<br />Beyond Intuition into Interaction
              </p>
              <article class="career-card">
                <h3>Interactive Media Design at Fanshawe College</h3>
                <p>Expanding Skills for New Synergy</p>
                <p class="career-date">2024.09–2027.04</p>
                <p>Now expanding into web, design & 3D design while exploring
                  sustainable, future-focused approaches</p>
              </article>
            </div>
          </div>

          <div class="career-resume-wrap flower-button-wrap">
            <button
              class="career-resume"
              type="button"
              disabled
              title="Resume PDF coming soon"
            >
              Download My Resume
              <img
                class="resume-flower resume-flower-coral"
                src="images/stem-leaf/career-flower-coral.svg"
                alt=""
              />
              <img
                class="resume-flower resume-flower-yellow"
                src="images/stem-leaf/career-flower-yellow.svg"
                alt=""
              />
              <img
                class="resume-flower resume-flower-orange"
                src="images/stem-leaf/career-flower-orange.svg"
                alt=""
              />
            </button>
          </div>
        </div>
      </section>

      <section class="scroll-section grid-con center-grid-con" id="contact">
        <div
          class="card-frame contact-card col-span-full m-col-start-4 m-col-end-10"
        >
          <h2 id="contact-heading">Nice to Meet You ! Let’s Talk</h2>
          <form
            class="contact-form"
            action="includes/scripts/process_contact.php"
            method="POST"
          >
            <div class="contact-fields">
              <label
                >Last Name
                <input type="text" name="last_name" />
              </label>
              <label
                >First Name (required)
                <input type="text" name="first_name" required />
              </label>
              <label
                >Email (required)
                <input type="email" name="email" required />
              </label>
              <label class="contact-message"
                >Message (required)
                <textarea name="message" required rows="3"></textarea>
              </label>
            </div>
            <button class="contact-send" type="submit">Send</button>
          </form>
        </div>
      </section>
    </main>

    <footer class="grid-con site-footer">
      <a class="footer-logo col-span-full m-col-span-3" href="#hero-section">
        <img src="images/logo_white.svg" alt="Hee Jin Cheon home" />
      </a>
      <nav class="footer-nav col-span-full m-col-span-9" aria-label="Footer">
        <ul>
          <li><a href="#hero-section">Home</a></li>
          <li><a href="#portfolio">Portfolio</a></li>
          <li><a href="#about">About Me</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
      <p class="footer-copyright col-span-full">
        &copy; 2026 - Hee Jin Cheon Portfolio. All Rights Reserved.
      </p>
    </footer>

    <script src="https://cdn.plyr.io/3.8.4/plyr.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/DrawSVGPlugin.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>