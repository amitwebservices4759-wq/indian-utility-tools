
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('toolSearch');
    const clearButton = document.getElementById('clearToolSearch');
    const sortSelect = document.getElementById('toolSort');
    const filters = document.querySelectorAll('.category-filter');
    const grid = document.getElementById('directoryToolsGrid');
    const cards = Array.from(
        document.querySelectorAll('.directory-tool-card')
    );

    const countElement = document.getElementById('visibleToolCount');
    const titleElement = document.getElementById('selectedCategoryTitle');
    const emptyElement = document.getElementById('directoryEmpty');
    const resetButton = document.getElementById('resetDirectory');

    let selectedCategory = 'All Tools';

    function filterTools() {

        const search = searchInput.value.trim().toLowerCase();
        const sort = sortSelect.value;

        let visibleCards = cards.filter(function (card) {

            const name = card.dataset.name;
            const category = card.dataset.category;
            const searchableText = card.textContent.toLowerCase();

            const matchesSearch =
                !search || searchableText.includes(search);

            const matchesCategory =
                selectedCategory === 'All Tools' ||
                category === selectedCategory;

            return matchesSearch && matchesCategory;
        });

        // Sorting
        visibleCards.sort(function (a, b) {

            const nameA = a.dataset.name;
            const nameB = b.dataset.name;

            if (sort === 'az') {
                return nameA.localeCompare(nameB);
            }

            if (sort === 'za') {
                return nameB.localeCompare(nameA);
            }

            // Popular first
            const popularA = Number(a.dataset.popular);
            const popularB = Number(b.dataset.popular);

            if (popularA !== popularB) {
                return popularB - popularA;
            }

            return nameA.localeCompare(nameB);
        });

        // Hide all cards, then append matching cards in sorted order
        cards.forEach(function (card) {
            card.hidden = true;
        });

        visibleCards.forEach(function (card) {
            card.hidden = false;
            grid.appendChild(card);
        });

        // Result count
        countElement.textContent = visibleCards.length;

        // Heading
        titleElement.textContent = selectedCategory;

        // Empty message
        emptyElement.hidden = visibleCards.length !== 0;
        grid.hidden = visibleCards.length === 0;
    }

    // Search
    searchInput.addEventListener('input', filterTools);

    // Clear search
    clearButton.addEventListener('click', function () {
        searchInput.value = '';
        filterTools();
        searchInput.focus();
    });

    // Category filters
    filters.forEach(function (button) {

        button.addEventListener('click', function () {

            filters.forEach(function (filter) {
                filter.classList.remove('active');
            });

            this.classList.add('active');

            selectedCategory = this.dataset.category;

            filterTools();
        });

    });

    // Sorting
    sortSelect.addEventListener('change', filterTools);

    // Reset filters
    resetButton.addEventListener('click', function () {

        searchInput.value = '';

        selectedCategory = 'All Tools';

        filters.forEach(function (filter) {
            filter.classList.toggle(
                'active',
                filter.dataset.category === 'All Tools'
            );
        });

        sortSelect.value = 'popular';

        filterTools();
    });

    // Read search parameter from homepage
    const params = new URLSearchParams(window.location.search);
    const initialSearch = params.get('search');

    if (initialSearch) {
        searchInput.value = initialSearch;
    }

    filterTools();

});
