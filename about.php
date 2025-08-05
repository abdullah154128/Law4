<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us</title>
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
    <h2>About Our Platform</h2>
</div>

<section class="how-it-works-section">
    <h2 class="section-heading">Who We Are</h2>
    <p style="max-width: 700px; margin: auto; font-size: 1.1rem;">We connect users with verified legal professionals across different specialties. Our platform ensures transparency, trust, and convenience by showcasing only those lawyers who register and verify their credentials.</p>

    <div class="why-choose-grid" style="margin-top: 60px;">
        <div class="why-card">
            <h3>Verified Lawyers</h3>
            <p>Only signed-up and approved lawyers appear on our platform.</p>
        </div>
        <div class="why-card">
            <h3>Easy Booking</h3>
            <p>Users can easily contact or request appointments with available lawyers.</p>
        </div>
        <div class="why-card">
            <h3>Wide Range</h3>
            <p>Covering criminal, civil, corporate, family, and constitutional law experts.</p>
        </div>
    </div>
</section>

<section class="faq-section">
    <h2 class="section-heading">FAQs</h2>
    <div class="faq-container">
        <div class="faq-item">
            <button class="faq-question">Who can join as a lawyer?<span class="arrow">▼</span></button>
            <div class="faq-answer">
                <p>Only licensed legal professionals can register on our platform.</p>
            </div>
        </div>
        <div class="faq-item">
            <button class="faq-question">How do I contact a lawyer?<span class="arrow">▼</span></button>
            <div class="faq-answer">
                <p>Each lawyer's profile contains contact info and sometimes direct messaging options.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
document.querySelectorAll('.faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
        btn.classList.toggle('active');
        const answer = btn.nextElementSibling;
        answer.classList.toggle('open');
        answer.style.maxHeight = answer.classList.contains('open') ? '150px' : null;
    });
});
</script>

</body>
</html>
