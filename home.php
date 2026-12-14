<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>International Student Services Office</title>

  <!-- Favicon for standard browsers -->
  <link rel="icon" href="assets/images/favicon.jpg" type="image/x-icon" />

  <!-- Splide CSS -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" />



  <!-- Our custom SCSS (compiled to CSS) -->
  <link rel="stylesheet" href="assets/css/main.css" />
</head>

<body>
  <!--  header SECTION  -->
  <?php include 'includes/header.php'; ?>


  <section class="ku-hero"
    style="background-image: url('./assets/images/isso-banner.png');">
    <div class="ku-hero__overlay"></div>

    <div class="container">
      <div class="ku-hero__content ">

        <h1 class="ku-hero__title">
          INTERNATIONAL STUDENT SERVICES OFFICE
        </h1>

      </div>

    </div>

  </section>

  <nav class="isso-breadcrumb" aria-label="Breadcrumb">
    <div class="container">
      <ol class="isso-breadcrumb__list">
        <li class="isso-breadcrumb__item"><a href="/home.php">Home</a></li>
        <li class="isso-breadcrumb__separator" aria-hidden="true">|</li>
        <li class="isso-breadcrumb__item is-current" aria-current="page">
          International Student Services
        </li>
      </ol>
    </div>
  </nav>


  <main id="top" class="home-page">
    <!-- INTRO SECTION -->
    <section class="isso-intro">
      <div class="container">
        <div class="isso-intro__grid">
          <div class="isso-intro__heading-col">
            <h2 class="section-title isso-intro__heading">
              INTERNATIONAL<br />
              STUDENT SERVICES<br />
              OFFICE
            </h2>
            <span class="isso-intro__accent" aria-hidden="true"></span>
          </div>

          <div class="isso-intro__copy-col">
            <p class="isso-intro__text">
              The International Student Services (ISSO) Office supports international
              students at Khalifa University and connects KU undergraduate students with
              academic opportunities abroad. Our services include study abroad and
              exchange programs, as well as visa and residency services for international
              students.
            </p>
            <p class="isso-intro__text">
              Whether you are joining KU for a degree, participating in an exchange
              program, or preparing to study overseas, our team is here to guide you. We
              help you explore international learning opportunities, navigate the
              requirements for studying abroad, and manage visa and residency matters
              throughout your time at KU.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ACTION BAR & EXPANDABLE CONTACT PANEL -->
    <section class="isso-quick-links" aria-label="Quick Actions and Contact Directory">
      <div class="container">
        <div class="isso-quick-links__inner">


          <div class="isso-action-bar">
            <button
              type="button"
              class="isso-action-tab isso-action-tab--primary"
              id="contactToggleBtn"
              aria-expanded="true"
              aria-controls="contactDirectoryPanel">
              <span class="isso-action-tab__content">
                <strong class="isso-action-tab__title">CONTACT US</strong>
                <span class="isso-action-tab__subtitle">View Contact Details</span>
              </span>
                <img src="assets/images/chevron.png" alt="chevron" class="isso-action-tab__icon__chevron " />

            </button>

            <a href="#student-stories" class="isso-action-tab isso-action-tab--muted">
              <span class="isso-action-tab__content">
                <strong class="isso-action-tab__title">MEET OUR STUDENTS</strong>
                <span class="isso-action-tab__subtitle">Read student stories</span>
              </span>
                <img src="assets/images/arrow.png" alt="arrow" class="isso-action-tab__icon" />

            </a>

            <a href="#khalifa-university" class="isso-action-tab isso-action-tab--muted">
              <span class="isso-action-tab__content">
                <strong class="isso-action-tab__title">KHALIFA UNIVERSITY</strong>
                <span class="isso-action-tab__subtitle">Discover KU</span>
              </span>
                <img src="assets/images/arrow.png" alt="arrow" class="isso-action-tab__icon" />

            </a>
          </div>

          <div class="isso-contact-panel is-open" id="contactDirectoryPanel">
            <div class="isso-contact-grid">
              <article class="isso-contact-card"> 
                <img src="./assets/images/isso/visa.png" alt="Visa and Health Insurance" class="isso-contact-card__icon" />
                <h3 class="isso-contact-card__title">Visa and Health Insurance</h3>
                <a href="mailto:isso@ku.ac.ae" class="isso-contact-card__link">isso@ku.ac.ae</a>
              </article>

              <article class="isso-contact-card">
                <img src="./assets/images/isso/abroad.png" alt="Study Abroad and Exchange" class="isso-contact-card__icon" />
                <h3 class="isso-contact-card__title">Study abroad and exchange</h3>
                <a href="mailto:studyabroad@ku.ac.ae" class="isso-contact-card__link">studyabroad@ku.ac.ae</a>
              </article>

              <article class="isso-contact-card">
                <img src="./assets/images/isso/undergraduate.png" alt="Undergraduate Admissions" class="isso-contact-card__icon" />
                <h3 class="isso-contact-card__title">Undergraduate admissions</h3>
                <a href="mailto:ugadmissions@ku.ac.ae" class="isso-contact-card__link">ugadmissions@ku.ac.ae</a>
              </article>

              <article class="isso-contact-card">
                <img src="./assets/images/isso/postgraduate.png" alt="Postgraduate Admissions" class="isso-contact-card__icon" />
                <h3 class="isso-contact-card__title">Postgraduate admissions</h3>
                <a href="mailto:pgadmissions@ku.ac.ae" class="isso-contact-card__link">pgadmissions@ku.ac.ae</a>
              </article>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- OUR SERVICES SECTION -->
    <section class="isso-services" id="services">
      <div class="container">
        <h2 class="isso-services__heading section-title">OUR SERVICES</h2>

        <div class="isso-services__grid">
          <!-- Card 1 -->
          <article class="isso-service-card">
            <div class="isso-service-card__media">
              <img
                src="./assets/images/study-aborad.png"
                alt="Students collaborating on campus outdoors"
                class="isso-service-card__img" />
            </div>
            <div class="isso-service-card__body isso-service-card__body--light">
              <h3 class="isso-service-card__title">Study Aborad &amp; Student Mobility</h3>
              <p class="isso-service-card__desc">
                Explore exchange and visiting study opportunities at KU, and study
                abroad opportunities for KU undergraduate students.
              </p>
              <a href="#explore-programs" class="isso-btn isso-btn--navy">
                <span>EXPLORE PROGRAMS</span>
                <img src="assets/images/arrow.png" alt="arrow" class="arrow" />
              </a>
            </div>
          </article>

          <!-- Card 2 -->
          <article class="isso-service-card">
            <div class="isso-service-card__media">
              <img
                src="./assets/images/visa-service.png"
                alt="Advisor assisting students with documents at a desk"
                class="isso-service-card__img" />
            </div>
            <div class="isso-service-card__body isso-service-card__body--teal">
              <h3 class="isso-service-card__title">Visa &amp; Residency Services</h3>
              <p class="isso-service-card__desc">
                Support with visa and Emirates ID applications, health insurance
                requests, and immigration compliance.
              </p>
              <a href="#visa-guidance" class="isso-btn isso-btn--outline-white">
                <span>VISA AND RESIDENCY GUIDANCE</span>
                <img src="assets/images/arrow.png" alt="arrow" class="arrow" />
              </a>
            </div>
          </article>
        </div>
      </div>
    </section>

  </main>





  <!-- footer section -->
  <?php include 'includes/footer.php'; ?>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <!-- Splide JS -->
  <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>



  <script src="assets/js/main.js"></script>
  <script type="module" src="assets/js/faq.js"></script>
  <script type="module" src="assets/js/important-policies.js"></script>

  <script type="module" src="assets/js/data&admission.js"></script>

  <script>
    function toggle(btn) {
      btn.classList.toggle('open');
    }
  </script>
</body>

</html>