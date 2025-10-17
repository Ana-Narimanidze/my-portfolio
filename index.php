<?php
//  content და helpers
include_once 'data/content.php';
include_once 'includes/helpers.php';

// head.php
include_once 'includes/head.php';
?>

<body>

<?php include_once 'includes/header.php'; ?>
<?php include_once 'includes/sidebar.php'; ?>

<main>

  <?php include_once 'components/hero.php'; ?>
  <?php include_once 'components/services.php'; ?>
  <?php include_once 'components/price-plans.php'; ?>
  <?php include_once 'components/testimonials.php'; ?>
  <?php include_once 'components/education.php'; ?>
  <?php include_once 'components/work-history.php'; ?>
  <?php include_once 'components/portfolio-grid.php'; ?>
  <?php include_once 'components/blog-section.php'; ?>
  <?php include_once 'components/contact-form.php'; ?>
  <?php include_once 'components/map-section.php'; ?>

</main>

<?php include_once 'includes/footer.php'; ?>

<!-- Sidebar Toggle -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
      const toggleBtn = document.querySelector(".sidebar-toggle");
      const sidebar = document.querySelector(".sidebar");

      if (toggleBtn && sidebar) {
          toggleBtn.addEventListener("click", function () {
              sidebar.classList.toggle("active");
          });
      }
  });
</script>



<script>
document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll(".read-more");

    buttons.forEach(button => {
        button.addEventListener("click", function () {
            const card = this.closest(".blog-card");
            const fullText = card.querySelector(".full-text");
            const excerpt = card.querySelector(".excerpt");

            if (fullText.style.display === "block") {
                fullText.style.display = "none";
                excerpt.style.display = "block";
                this.textContent = "Read More";
            } else {
                fullText.style.display = "block";
                excerpt.style.display = "none";
                this.textContent = "Read Less";
            }
        });
    });
});
</script>

</body>
</html>