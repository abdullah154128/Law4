<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="signup.css">
    <link rel="stylesheet" href="lawyer.css">
</head>
<style>
    body {
  padding-top: 60px; /* or whatever your navbar height is */
}
</style>
<body>

<?php include 'navbar.php'; ?>

<div class="heading-divider page-content">
    <h2>Contact Us</h2>
</div>

<section class="contact-section">
    <h2 class="section-heading">Get in Touch</h2>
    <p class="section-subtext">Fill out the form below and our team will get back to you shortly.</p>

    <form class="contact-form" method="POST" action="contact-handler.php">
        <input type="text" name="name" required placeholder="Your Name">
        <input type="email" name="email" required placeholder="Your Email">
        <input type="text" name="subject" placeholder="Subject">
        <textarea name="message" rows="6" required placeholder="Your Message"></textarea>
        <button type="submit">Send Message</button>
    </form>
</section>

<section class="why-choose-section">
    <h2 class="section-heading">Why Contact Us?</h2>
    <div class="why-choose-grid">
        <div class="why-card">
            <h3>Support</h3>
            <p>We’re here to assist you with any issue or query regarding our platform.</p>
        </div>
        <div class="why-card">
            <h3>Partnerships</h3>
            <p>Interested in working with us? Let’s talk.</p>
        </div>
        <div class="why-card">
            <h3>Feedback</h3>
            <p>We’d love to hear your suggestions and ideas.</p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>
