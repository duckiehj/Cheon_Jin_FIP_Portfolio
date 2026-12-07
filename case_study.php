<?php

require_once __DIR__ . '/includes/scripts/database.php';

$connection = getConnection();

$id = $_GET['id'] ?? null;

if (!$id) {
    echo '<a href="index.php">Go home</a><br>';
    exit('Project not found.');
}

$projectResult = mysqli_query($connection, 'SELECT * FROM projects WHERE id = ' . (int) $id . ';');
$project = mysqli_fetch_assoc($projectResult);

if (!$project) {
    echo '<a href="index.php">Go home</a><br>';
    exit('Project not found.');
}

$categoriesResult = mysqli_query(
    $connection,
    'SELECT categories.name
     FROM categories
     JOIN project_categories
       ON categories.id = project_categories.category_id
     WHERE project_categories.project_id = ' . (int) $project['id'] . ';'
);

$categoryNames = [];
while ($category = mysqli_fetch_assoc($categoriesResult)) {
    $categoryNames[] = $category['name'];
}

$categoryDisplay = implode(' · ', $categoryNames);

$toolsList = explode(',', $project['tools']);
$processImages = explode(',', $project['process_images']);
$solutionImages = explode(',', $project['solution_images']);
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Quicksand:wght@600;700&display=swap"
      rel="stylesheet"
    />

    <title>Case Study - Squeezit</title>
    <link rel="stylesheet" href="https://cdn.plyr.io/3.8.4/plyr.css" />
    <link href="css/grid.css" rel="stylesheet" />
    <link href="css/main.css" rel="stylesheet" />
  </head>

  <body>
    <h1 class="visually-hidden"><?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?></h1>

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
            <li><a class="nav-link" href="index.php#hero-section">HOME</a></li>
            <li>
              <a class="nav-link" href="index.php#portfolio">PORTFOLIO</a>
            </li>
            <li><a class="nav-link" href="index.php#about">ABOUT ME</a></li>
            <li><a class="nav-link" href="index.php#contact">CONTACT</a></li>

            <li class="nav-icons-mini">
              <a href="#"
                ><img src="images/icon-instagram.svg" alt="Instagram"
              /></a>
              <a href="#"
                ><img src="images/icon-linkedin.svg" alt="LinkedIn"
              /></a>
              <a href="#"><img src="images/icon-github.svg" alt="GitHub" /></a>
            </li>

            <li class="nav-qrcode">
              <img src="images/icon_login.svg" alt="QR code" />
            </li>
          </ul>
        </nav>
      </div>
    </header>

    <main class="case-study">
      <div class="case-banner grid-con">
        <div class="case-hero <?php echo htmlspecialchars($project['theme'] ?? '', ENT_QUOTES, 'UTF-8'); ?> col-span-full">
          <img
            src="images/<?php echo htmlspecialchars($project['hero_image'], ENT_QUOTES, 'UTF-8'); ?>"
            alt="<?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?> banner"
          />
          <?php if (!empty($project['tagline'])): ?>
            <p class="case-tagline"><?php echo htmlspecialchars($project['tagline'], ENT_QUOTES, 'UTF-8'); ?></p>
          <?php endif; ?>
        </div>
      </div>

      <section class="case-intro grid-con">
        <div class="col-span-full">
          <h2 class="case-title"><?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
          <p class="project-category"><?php echo htmlspecialchars($categoryDisplay, ENT_QUOTES, 'UTF-8'); ?></p>

          <div class="project-overview">
            <h3>Overview</h3>
            <p><?php echo htmlspecialchars($project['overview'], ENT_QUOTES, 'UTF-8'); ?></p>
          </div>

          <section class="project-info">
            <h3 class="visually-hidden">Project Information</h3>
            <div>
              <h4>Client:</h4>
              <p><?php echo htmlspecialchars($project['client'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div>
              <h4>Role:</h4>
              <p><?php echo htmlspecialchars($project['role'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div>
              <h4>Date:</h4>
              <p><?php echo htmlspecialchars($project['date'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div>
              <h4>Tools:</h4>
              <ul class="tool-icons">
                <?php foreach ($toolsList as $toolFile): ?>
                  <li>
                    <img
                      src="images/tools/<?php echo htmlspecialchars($toolFile, ENT_QUOTES, 'UTF-8'); ?>"
                      alt="<?php echo htmlspecialchars(pathinfo($toolFile, PATHINFO_FILENAME), ENT_QUOTES, 'UTF-8'); ?>"
                      title="<?php echo htmlspecialchars(pathinfo($toolFile, PATHINFO_FILENAME), ENT_QUOTES, 'UTF-8'); ?>"
                      width="28"
                      height="28"
                    />
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </section>
        </div>
      </section>

      <section class="grid-con">
        <div class="col-span-full">
          <h3>Challenge &amp; Research</h3>
          <p><?php echo htmlspecialchars($project['challenge_research'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
      </section>

      <section class="grid-con">
        <div class="col-span-full">
          <h3>Creative Process</h3>
          <p><?php echo htmlspecialchars($project['creative_process'], ENT_QUOTES, 'UTF-8'); ?></p>

          <?php if (!empty($processImages)): ?>
            <div class="carousel">
              <div class="retro-frame">
                <ol class="carousel-viewport" aria-label="Creative process images">
                  <?php foreach ($processImages as $i => $imgPath): ?>
                    <?php
                    $slideNum = $i + 1;
                    $prevNum = $i === 0 ? count($processImages) : $i;
                    $nextNum = $slideNum === count($processImages) ? 1 : $slideNum + 1;
                    ?>
                    <li class="carousel-slide" id="process-<?php echo $slideNum; ?>">
                      <img
                        src="images/<?php echo htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8'); ?>"
                        alt="<?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?> process image <?php echo $slideNum; ?>"
                      />
                      <a
                        class="carousel-prev"
                        href="#process-<?php echo $prevNum; ?>"
                        aria-label="Previous image"
                        >‹</a
                      >
                      <a
                        class="carousel-next"
                        href="#process-<?php echo $nextNum; ?>"
                        aria-label="Next image"
                        >›</a
                      >
                    </li>
                  <?php endforeach; ?>
                </ol>
              </div>
              <nav
                class="carousel-navigation"
                aria-label="Creative process images navigation"
              >
                <?php foreach ($processImages as $i => $imgPath): ?>
                  <?php $slideNum = $i + 1; ?>
                  <a
                    href="#process-<?php echo $slideNum; ?>"
                    aria-label="Go to image <?php echo $slideNum; ?>"
                    <?php if ($i === 0) echo 'aria-current="true"'; ?>
                  ></a>
                <?php endforeach; ?>
              </nav>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <section class="grid-con">
        <div class="col-span-full">
          <h3>Final Solution</h3>
          <p><?php echo htmlspecialchars($project['final_solution'], ENT_QUOTES, 'UTF-8'); ?></p>

          <?php if (!empty($solutionImages)): ?>
            <div class="carousel">
              <div class="retro-frame">
                <ol class="carousel-viewport" aria-label="Final solution images">
                  <?php foreach ($solutionImages as $i => $imgPath): ?>
                    <?php
                    $slideNum = $i + 1;
                    $prevNum = $i === 0 ? count($solutionImages) : $i;
                    $nextNum = $slideNum === count($solutionImages) ? 1 : $slideNum + 1;
                    ?>
                    <li class="carousel-slide" id="solution-<?php echo $slideNum; ?>">
                      <img
                        src="images/<?php echo htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8'); ?>"
                        alt="<?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?> solution image <?php echo $slideNum; ?>"
                      />
                      <a
                        class="carousel-prev"
                        href="#solution-<?php echo $prevNum; ?>"
                        aria-label="Previous image"
                        >‹</a
                      >
                      <a
                        class="carousel-next"
                        href="#solution-<?php echo $nextNum; ?>"
                        aria-label="Next image"
                        >›</a
                      >
                    </li>
                  <?php endforeach; ?>
                </ol>
              </div>
              <nav
                class="carousel-navigation"
                aria-label="Final solution images navigation"
              >
                <?php foreach ($solutionImages as $i => $imgPath): ?>
                  <?php $slideNum = $i + 1; ?>
                  <a
                    href="#solution-<?php echo $slideNum; ?>"
                    aria-label="Go to image <?php echo $slideNum; ?>"
                    <?php if ($i === 0) echo 'aria-current="true"'; ?>
                  ></a>
                <?php endforeach; ?>
              </nav>
            </div>
          <?php endif; ?>

          <?php if (!empty($project['video_file'])): ?>
            <div class="solution-video">
              <div>
                <h4>Brand Story</h4>
                <p>
                  Watch the brand story and motion piece created for this project.
                </p>
              </div>
              <video
                id="case-player"
                controls
                playsinline
                preload="metadata"
                <?php if (!empty($project['video_poster'])): ?>
                  poster="images/<?php echo htmlspecialchars($project['video_poster'], ENT_QUOTES, 'UTF-8'); ?>"
                <?php endif; ?>
              >
                <source src="video/<?php echo htmlspecialchars($project['video_file'], ENT_QUOTES, 'UTF-8'); ?>" type="video/mp4" />
              </video>
            </div>
          <?php endif; ?>

          <?php if (!empty($project['url'])): ?>
            <div class="solution-link">
              <a href="<?php echo htmlspecialchars($project['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                Visit Live Website &rarr;
              </a>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <section id="reflection" class="scroll-section grid-con">
        <div class="col-span-full">
          <h3>Reflection</h3>
          <p><?php echo htmlspecialchars($project['reflection'], ENT_QUOTES, 'UTF-8'); ?></p>
          <div class="flower-button-wrap back-to-portfolio-wrap">
            <a
              class="career-resume back-to-portfolio"
              href="index.php#portfolio"
            >
              ← Back to Portfolio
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
            </a>
          </div>
        </div>
      </section>
    </main>

    <footer class="site-footer grid-con">
      <a
        class="footer-logo col-span-full m-col-span-3"
        href="index.php#hero-section"
      >
        <img src="images/logo_white.svg" alt="Hee Jin Cheon home" />
      </a>
      <nav class="footer-nav col-span-full m-col-span-9" aria-label="Footer">
        <ul>
          <li><a href="index.php#hero-section">Home</a></li>
          <li><a href="index.php#portfolio">Portfolio</a></li>
          <li><a href="index.php#about">About Me</a></li>
          <li><a href="index.php#contact">Contact</a></li>
        </ul>
      </nav>
      <p class="footer-copyright col-span-full">
        &copy; 2026 - Hee Jin Cheon Portfolio. All Rights Reserved.
      </p>
    </footer>
    <script src="https://cdn.plyr.io/3.8.4/plyr.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>