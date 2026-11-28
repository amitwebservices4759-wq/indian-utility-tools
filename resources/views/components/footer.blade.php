<footer class="site-footer">

    <div class="footer-container">

        <div class="footer-about">
            <a href="{{ url('/') }}" class="footer-brand">
                <img src="{{ asset('images/footer-logo.png') }}"
                    alt="Indian Utility Tools"
                    class="site-logo">
            </a>

            <p>
                A free online tools platform for every Indian.
                Calculate, convert, compress, generate and solve
                daily tasks quickly and easily.
            </p>

            <div class="social-links">
                <a href="#" aria-label="YouTube">▶</a>
                <a href="#" aria-label="Facebook">f</a>
                <a href="#" aria-label="Instagram">◎</a>
                <a href="#" aria-label="X">𝕏</a>
                <a href="#" aria-label="WhatsApp">◉</a>
            </div>
        </div>

        <div class="footer-column">
            <h3>Quick Links</h3>
            <a href="{{ url('/') }}">› Home</a>
            <a href="{{ url('/all-tools') }}">› All Tools</a>
            <a href="{{ url('/popular-tools') }}">› Popular Tools</a>
            <a href="{{ url('/new-tools') }}">› New Tools</a>
            <a href="{{ url('/blog') }}">› Blog</a>
            <a href="{{ url('/contact') }}">› Contact Us</a>
        </div>

        <div class="footer-column">
            <h3>Tool Categories</h3>
            <a href="{{ url('/categories/calculators') }}">› Calculators</a>
            <a href="{{ url('/categories/pdf-tools') }}">› PDF Tools</a>
            <a href="{{ url('/categories/image-tools') }}">› Image Tools</a>
            <a href="{{ url('/categories/developer-tools') }}">› Developer Tools</a>
            <a href="{{ url('/categories/text-tools') }}">› Text Tools</a>
            <a href="{{ url('/categories/india-utilities') }}">› India Utilities</a>
        </div>

        <div class="footer-column">
            <h3>Company</h3>
            <a href="{{ url('/about') }}">› About Us</a>
            <a href="{{ url('/privacy-policy') }}">› Privacy Policy</a>
            <a href="{{ url('/terms') }}">› Terms & Conditions</a>
            <a href="{{ url('/disclaimer') }}">› Disclaimer</a>
            <a href="{{ url('/sitemap') }}">› Sitemap</a>
            <a href="{{ url('/advertise') }}">› Advertise with Us</a>
        </div>

        <div class="footer-newsletter">
            <h3>Stay Connected</h3>
            <p>Get updates about new tools and useful resources.</p>

            <form action="#" method="POST">
                @csrf
                <input type="email" placeholder="Enter your email"
                       aria-label="Email address" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© {{ date('Y') }} Indian Utility Tools. All Rights Reserved.</p>

        <p>🇮🇳 Made in India <span>|</span> Free Online Tools</p>
    </div>

</footer>