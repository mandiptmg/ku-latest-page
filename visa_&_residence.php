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
    style="background-image: url('./assets/images/visa-banner.png');">
    <div class="ku-hero__overlay"></div>

    <div class="container">
      <div class="ku-hero__content ">

        <h1 class="ku-hero__title">
          Visa and residency
        </h1>

      </div>

    </div>

  </section>




  <!-- visa-page -->
  <section class="visa-page">
    <div class="container">

      <!-- Header Section -->
      <div class="intro-section">

        <p class="description">
          The International Student Services (ISS) Office provides visa, residency, and related support for all eligible students throughout your time at Khalifa University.
        </p>

      </div>



      <!-- Features Grid -->
      <div class="features-grid">
        <div class="feature-card">
          <img class="icon" src="assets/images/visa_residency/visa_id.png" alt="Visa & Emirates ID">
          <span class="feature-label">Visa & Emirates ID</span>
          <p>
            We assist with processing visa and Emirates ID applications for eligible KU students.
          </p>
        </div>
        <div class="feature-card">
          <img class="icon" src="assets/images/visa_residency/health_insurance.png" alt="Health Insurance">
          <span class="feature-label">Health Insurance</span>
          <p>
            We support health insurance requests for eligible KU students, including Golden Visa applicants and GCC nationals.
          </p>
        </div>
        <div class="feature-card">
          <img class="icon" src="assets/images/visa_residency/immigation_compliance.png" alt="Immigration Compliance">
          <span class="feature-label">Immigration Compliance</span>
          <p>
            We provide guidance and support to help international students comply with UAE immigration regulations.
          </p>
        </div>

      </div>


      <div class="contact-section">
        <p>
          Contact ISSO to learn more about eligibility and the support available to you.
        </p>

        <a href="#" class="contact-btn">

          <img src="assets/images/email.png" alt="email" class="email-icon" />
          Contact ISS. Destination
        </a>
      </div>


    </div>
  </section>




  <!-- footer section  -->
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