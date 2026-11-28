<header class="site-header">
    <div class="header-container">

        <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('images/Indian Utility Tools Logo.png') }}"
                    alt="Indian Utility Tools"
                    class="site-logo">
            </a>

        <button class="mobile-menu-toggle"
                id="mobileMenuToggle"
                aria-label="Toggle navigation"
                aria-expanded="false">
            ☰
        </button>

        <nav class="main-nav" id="mainNav">

            <a href="{{ url('/') }}" class="nav-link active">⌂ Home</a>

            <a href="{{ url('/all-tools') }}" class="nav-link">All Tools</a>

            <div class="nav-dropdown">
                <a href="{{ url('/categories') }}" class="nav-link">
                    Categories <span>⌄</span>
                </a>

                <div class="dropdown-menu">
                    <a href="{{ url('/categories/calculators') }}">Calculators</a>
                    <a href="{{ url('/categories/pdf-tools') }}">PDF Tools</a>
                    <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
                    <a href="{{ url('/categories/developer-tools') }}">Developer Tools</a>
                    <a href="{{ url('/categories/text-tools') }}">Text Tools</a>
                    <a href="{{ url('/categories/converters') }}">Conversion Tools</a>
                    <a href="{{ url('/categories/india-utilities') }}">India Utilities</a>
                </div>
            </div>

            <a href="{{ url('/blog') }}" class="nav-link">Blog</a>
            <a href="{{ url('/about') }}" class="nav-link">About</a>
            <a href="{{ url('/contact') }}" class="nav-link">Contact</a>

        </nav>

        <div class="header-actions">
            <button type="button" id="themeToggle" class="header-icon"
                    aria-label="Toggle dark mode">☾</button>

            <button type="button" id="searchToggle" class="header-icon"
                    aria-label="Search tools">⌕</button>
        </div>

    </div>
</header>