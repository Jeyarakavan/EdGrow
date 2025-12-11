<?php require_once __DIR__.'/includes/header.php'; ?>
<h2>Contact Us</h2>
<div class="row">
  <div class="col-md-6">
    <form method="post" action="<?= BASE_URL ?>/contact_submit.php">
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea name="message" class="form-control" rows="5" required></textarea>
      </div>
      <button class="btn btn-primary">Send Message</button>
    </form>
  </div>
  <div class="col-md-6">
    <h5>Our Office</h5>
    <div class="ratio ratio-16x9">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3163.289..." style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
    <div class="mt-3">
      <p>Follow us:</p>
      <a href="#">Facebook</a> | <a href="#">Instagram</a> | <a href="#">Twitter</a>
    </div>
  </div>
</div>
<?php require_once __DIR__.'/includes/footer.php'; ?>
