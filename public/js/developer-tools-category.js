
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('developerToolSearch');
    const toolGrid = document.getElementById('developerToolGrid');
    const toolCount = document.getElementById('developerToolCount');
    const noResults = document.getElementById('developerToolNoResults');

    if (!searchInput || !toolGrid) return;

    const cards = Array.from(
        toolGrid.querySelectorAll('.developer-category-card')
    );

    function filterTools() {
        const search = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        cards.forEach(function (card) {
            const name = card.dataset.name || '';
            const description = card.dataset.description || '';

            const matches =
                name.includes(search) ||
                description.includes(search);

            card.hidden = !matches;

            if (matches) visibleCount++;
        });

        if (toolCount) {
            toolCount.textContent = visibleCount;
        }

        if (noResults) {
            noResults.hidden = visibleCount !== 0;
        }
    }

    searchInput.addEventListener('input', filterTools);
});
