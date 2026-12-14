<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>
    Khalifa University – Visa and Residency
  </title>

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
    style="background-image: url('./assets/images/programs-banner.png');">
    <div class="ku-hero__overlay"></div>

    <div class="container">
      <div class="ku-hero__content ">

        <h1 class="ku-hero__title">
          Programs
        </h1>

      </div>

    </div>

  </section>




  <!-- programs-page -->
  <main class="programs-page">

    <div class="container">

      <section class="exchange-tabs" aria-label="Study abroad and exchange information">
        <!-- Main Track Tabs: Study at KU / Go Abroad -->
        <div class="main-tabs" role="tablist" aria-label="Exchange program tracks">
          <button
            type="button"
            class="main-tab is-active"
            role="tab"
            id="main-tab-study-ku"
            aria-selected="true"
            aria-controls="panel-study-ku"
            data-main-tab="study-ku">
            <span class="main-tab__text">
              <strong class="main-tab__title section-title">Study at KU</strong>
              <span class="main-tab__subtitle">Incoming exchange and visiting students</span>
            </span>
            <img src="./assets/images/programs/study_at_ku.png" alt="Study at KU" class="main-tab__icon" aria-hidden="true" />
          </button>

          <button
            type="button"
            class="main-tab"
            role="tab"
            id="main-tab-go-abroad"
            aria-selected="false"
            aria-controls="panel-go-abroad"
            data-main-tab="go-abroad">
            <span class="main-tab__text">
              <strong class="main-tab__title section-title">Go Abroad</strong>
              <span class="main-tab__subtitle">Outgoing KU undergraduate students</span>
            </span>
            <img src="./assets/images/programs/go_abroad.png" alt="Go Abroad" class="main-tab__icon" aria-hidden="true" />
          </button>
        </div>

        <!-- Main Panel 1: Study at KU -->
        <div
          class="main-panel is-active"
          role="tabpanel"
          id="panel-study-ku"
          aria-labelledby="main-tab-study-ku"
          data-main-panel="study-ku">
          <!-- Sub-tabs -->
          <div class="sub-tabs" role="tablist" aria-label="Study at KU sections">
            <button
              type="button"
              class="sub-tab is-active"
              role="tab"
              id="ku-subtab-eligibility"
              aria-selected="true"
              aria-controls="ku-subpanel-eligibility"
              data-sub-tab="eligibility">
              Eligibility
            </button>
            <span class="sub-tabs__divider" aria-hidden="true">|</span>

            <button
              type="button"
              class="sub-tab"
              role="tab"
              id="ku-subtab-apply"
              aria-selected="false"
              aria-controls="ku-subpanel-apply"
              data-sub-tab="apply">
              How to apply
            </button>
            <span class="sub-tabs__divider" aria-hidden="true">|</span>

            <button
              type="button"
              class="sub-tab"
              role="tab"
              id="ku-subtab-pre-arrival"
              aria-selected="false"
              aria-controls="ku-subpanel-pre-arrival"
              data-sub-tab="pre-arrival">
              Pre-arrival
            </button>
            <span class="sub-tabs__divider" aria-hidden="true">|</span>

            <button
              type="button"
              class="sub-tab"
              role="tab"
              id="ku-subtab-catalog"
              aria-selected="false"
              aria-controls="ku-subpanel-catalog"
              data-sub-tab="catalog">
              Course Catalog
            </button>
          </div>

          <!-- Sub-panel: Eligibility -->
          <div
            class="sub-panel is-active"
            role="tabpanel"
            id="ku-subpanel-eligibility"
            aria-labelledby="ku-subtab-eligibility"
            data-sub-panel="eligibility">
            <div class="info-block">
              <h3 class="info-block__title">Course-Only Stream</h3>
              <p class="info-block__desc">For undergraduate and postgraduate students.</p>
              <p class="info-block__meta"><strong>Minimum CGPA of 3.0.</strong></p>
              <p class="info-block__meta">
                English proficiency equivalent to IELTS 6.0, TOEFL iBT 79, DET 105, CET-6 470, or CEFR B2.
              </p>
            </div>

            <div class="info-block">
              <h3 class="info-block__title">Research Stream</h3>
              <p class="info-block__desc">For undergraduate and postgraduate students.</p>
              <p class="info-block__meta"><strong>Minimum CGPA of 3.25.</strong></p>
              <p class="info-block__meta">
                English proficiency equivalent to IELTS 6.5, TOEFL iBT 91, DET 115, CET-6 500, or CEFR B2+C1.
              </p>
            </div>

            <div class="contact-banner">
              For questions about eligibility or equivalent qualifications, contact
              <a href="mailto:studyabroad@ku.ac.ae">studyabroad@ku.ac.ae</a>.
            </div>
          </div>

          <!-- Sub-panel: How to apply -->
          <div
            class="sub-panel"
            role="tabpanel"
            id="ku-subpanel-apply"
            aria-labelledby="ku-subtab-apply"
            data-sub-panel="apply"
            hidden>
            <div class="info-block">
              <h3 class="info-block__title" style="color: #000;">Students from partner universities</h3>
              <p class="info-block__desc">
                Contact the international office/study abroad office at your home university for nomination and application guidance.
              </p>
            </div>

            <div class="info-block">
              <p class="info-block__desc  ">
                Students from non-partner universities should email
                <a href="mailto:studyabroad@ku.ac.ae"><strong>studyabroad@ku.ac.ae</strong></a>
                to express their interest in studying at KU. If your request is approved, the ISSO team will share an application link.
              </p>
            </div>
          </div>

          <!-- Sub-panel: Pre-arrival -->
          <div
            class="sub-panel"
            role="tabpanel"
            id="ku-subpanel-pre-arrival"
            aria-labelledby="ku-subtab-pre-arrival"
            data-sub-panel="pre-arrival"
            hidden>
            <div class="resource-grid">
              <a href="#academic-calendar" class="resource-card">Academic Calendar</a>
              <a href="#accommodation" class="resource-card">Accommodation</a>
              <a href="#visa-residency" class="resource-card">Visa &amp; Residency</a>
              <a href="#exchange-guide" class="resource-card">Exchange Student Guide</a>
            </div>
          </div>

          <!-- Sub-panel: Course Catalog -->
          <div
            class="sub-panel"
            role="tabpanel"
            id="ku-subpanel-catalog"
            aria-labelledby="ku-subtab-catalog"
            data-sub-panel="catalog"
            hidden>
            <div class="catalog-grid">
              <a href="#undergraduate-catalog" class="catalog-card catalog-card--primary">
                <span>Undergraduate Catalog</span>
                <span class="catalog-card__icon" aria-hidden="true">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                </span>
              </a>

              <a href="#graduate-catalog" class="catalog-card catalog-card--dark">
                <span>Graduate Catalog</span>
                <span class="catalog-card__icon" aria-hidden="true">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                </span>
              </a>
            </div>
          </div>
        </div>

        <!-- Main Panel 2: Go Abroad -->
        <div
          class="main-panel"
          role="tabpanel"
          id="panel-go-abroad"
          aria-labelledby="main-tab-go-abroad"
          data-main-panel="go-abroad"
          hidden>

          <div class="sub-tabs" role="tablist" aria-label="Go Abroad sections">
            <button
              type="button"
              class="sub-tab is-active"
              role="tab"
              id="abroad-subtab-why"
              aria-selected="true"
              aria-controls="abroad-subpanel-why"
              data-sub-tab="why">
              Why Study Abroad
            </button>
            <span class="sub-tabs__divider" aria-hidden="true">|</span>

            <button
              type="button"
              class="sub-tab"
              role="tab"
              id="abroad-subtab-partners"
              aria-selected="false"
              aria-controls="abroad-subpanel-partners"
              data-sub-tab="partners">
              Explore Partners
            </button>
            <span class="sub-tabs__divider" aria-hidden="true">|</span>

            <button
              type="button"
              class="sub-tab"
              role="tab"
              id="abroad-subtab-eligibility"
              aria-selected="false"
              aria-controls="abroad-subpanel-eligibility"
              data-sub-tab="eligibility">
              Eligibility
            </button>
            <span class="sub-tabs__divider" aria-hidden="true">|</span>

            <button
              type="button"
              class="sub-tab"
              role="tab"
              id="abroad-subtab-apply"
              aria-selected="false"
              aria-controls="abroad-subpanel-apply"
              data-sub-tab="apply">
              How to Apply
            </button>
            <span class="sub-tabs__divider" aria-hidden="true">|</span>

            <button
              type="button"
              class="sub-tab"
              role="tab"
              id="abroad-subtab-funding"
              aria-selected="false"
              aria-controls="abroad-subpanel-funding"
              data-sub-tab="funding">
              Scholarship &amp; Funding
            </button>
          </div>

          <!-- Sub-panel: Why Study Abroad -->
          <div
            class="sub-panel is-active"
            role="tabpanel"
            id="abroad-subpanel-why"
            aria-labelledby="abroad-subtab-why"
            data-sub-panel="why">
            <p class="abroad-lead">
              Discover new ways of learning, experience another culture and build connections beyond KU.
            </p>

            <div class="abroad-benefits">
              <article class="benefit-card">
                <h3 class="benefit-card__title">Academic Experience</h3>
                <p class="benefit-card__desc">
                  Explore your subject through different courses and teaching approaches.
                </p>
              </article>

              <article class="benefit-card">
                <h3 class="benefit-card__title">Personal Growth</h3>
                <p class="benefit-card__desc">
                  Build confidence and independence while living and studying in another country.
                </p>
              </article>

              <article class="benefit-card benefit-card--has-link">
                <div>
                  <h3 class="benefit-card__title">Student Reflection</h3>
                  <p class="benefit-card__desc">
                    Read about KU students’ experiences at their host universities.
                  </p>
                </div>
                <a href="#student-stories" class="benefit-card__link">
                  Read student stories <img src="./assets/images/arrow.png" alt="Arrow icon" class="benefit-card__link-icon" aria-hidden="true" />
                </a>
              </article>
            </div>
          </div>

          <!-- Sub-panel: Eligibility -->
          <div
            class="sub-panel"
            role="tabpanel"
            id="abroad-subpanel-eligibility"
            aria-labelledby="abroad-subtab-eligibility"
            data-sub-panel="eligibility"
            hidden>
            <p class="eligibility-lead">
              To apply for Study abroad, you must meet the criteria below:
            </p>

            <ul class="eligibility-list">
              <li class="eligibility-list__item">
                <span class="eligibility-list__icon" aria-hidden="true">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8l4 4-4 4M8 12h8" />
                  </svg>
                </span>
                <span>Full-time sophomore or junior at the time of application</span>
              </li>

              <li class="eligibility-list__item">
                <span class="eligibility-list__icon" aria-hidden="true">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8l4 4-4 4M8 12h8" />
                  </svg>
                </span>
                <span>Must not have any academic or non-academic violations/infractions</span>
              </li>

              <li class="eligibility-list__item">
                <span class="eligibility-list__icon" aria-hidden="true">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8l4 4-4 4M8 12h8" />
                  </svg>
                </span>
                <span>Minimum CGPA of 3.0 or above</span>
              </li>

              <li class="eligibility-list__item">
                <span class="eligibility-list__icon" aria-hidden="true">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8l4 4-4 4M8 12h8" />
                  </svg>
                </span>
                <span>Minimum IELTS 6.0 or equivalent</span>
              </li>
            </ul>
          </div>




        </div>
      </section>
    </div>

  </main>




  <!-- footer section  -->
  <?php include 'includes/footer.php'; ?>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <!-- Splide JS -->
  <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>



  <script src="assets/js/main.js"></script>

  <script>
    function toggle(btn) {
      btn.classList.toggle('open');
    }
  </script>
</body>

</html>