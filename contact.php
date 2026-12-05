<?php
$pageTitle = 'Contact Us';
$activePage = 'contact';
require __DIR__ . '/includes/header.php';
?>

<section class="inner-hero contact-page-hero">
    <div class="container">
        <h1>Contact Us</h1>
        <p><a href="index.php">Home</a> <span>•</span> Contact</p>
    </div>
</section>

<section class="contact-info-section">
    <span class="contact-deco contact-deco-left" aria-hidden="true">🎈</span>
    <span class="contact-deco contact-deco-right" aria-hidden="true">🧳</span>
    <div class="container">
        <div class="contact-info-grid">
            <article class="contact-info-card contact-card-lime" data-aos="fade-up">
                <span class="contact-info-icon"><i class="fa-solid fa-location-dot"></i></span>
                <h2>Himachal Stay</h2>
                <p><strong>Contact:</strong> <a href="tel:+919816075319">+91 9816075319</a></p>
                <p>Shimla, Himachal Pradesh, India</p>
            </article>
            <article class="contact-info-card contact-card-soft" data-aos="fade-up" data-aos-delay="80">
                <span class="contact-info-icon"><i class="fa-brands fa-whatsapp"></i></span>
                <h2>WhatsApp Support</h2>
                <p><strong>Chat:</strong> <a href="https://wa.me/+919816075319" target="_blank" rel="noopener">+91 9816075319</a></p>
                <p>Plan tours, stays, taxis, and weekend trips with our local team.</p>
            </article>
            <article class="contact-info-card contact-card-mint" data-aos="fade-up" data-aos-delay="160">
                <span class="contact-info-icon"><i class="fa-solid fa-envelope"></i></span>
                <h2>Mail Us</h2>
                <p><strong>Email:</strong> <a href="mailto:info@himachalstay.in">info@himachalstay.in</a></p>
                <p>Send your dates, destination, and group size for a custom Himachal plan.</p>
            </article>
        </div>
    </div>
</section>

<section class="contact-form-section">
    <div class="container">
        <form class="contact-form-card" action="#" method="post" data-aos="fade-up">
            <div class="section-title compact">
                <h2>Get in Touch!</h2>
                <p>I’d love to hear from you! Whether you’re dreaming of snowy peaks in Manali or peaceful mornings in Shimla, just fill out the form below I’ll personally get back to you to help plan your perfect Himachal getaway.</p>
            </div>

            <div class="contact-form-grid">
                <label>
                    <span>Full Name</span>
                    <input type="text" name="name" placeholder="Wasimton Mongla">
                </label>
                <label>
                    <span>Email Address</span>
                    <input type="email" name="email" placeholder="info@example.com">
                </label>
                <label>
                    <span>Phone Number</span>
                    <input type="tel" name="phone" placeholder="+91 98160 75319">
                </label>
                <label>
                    <span>Where are you going?</span>
                    <select name="destination">
                        <option>Shimla</option>
                        <option>Manali</option>
                        <option>Spiti</option>
                        <option>Kinnaur</option>
                        <option>Dharamshala</option>
                    </select>
                </label>
                <label class="contact-form-wide">
                    <span>Brief/Message</span>
                    <textarea name="message" rows="7" placeholder="Write somethings about inquiry"></textarea>
                </label>
            </div>

            <label class="contact-policy">
                <input type="checkbox" name="policy">
                <span>I will agree with yours privacy policy & terms & conditions.</span>
            </label>

            <button class="primary-btn contact-submit" type="submit">Submit Now <i class="fa-solid fa-arrow-up-right-from-square"></i></button>
        </form>
    </div>
</section>

<section class="contact-map-section" aria-label="Himachal Stay map">
    <div id="contactMap" class="contact-map"></div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
