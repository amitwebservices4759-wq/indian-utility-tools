
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('imageToolSearch');
    const toolGrid = document.getElementById('imageToolGrid');
    const toolCount = document.getElementById('imageToolCount');
    const noResults = document.getElementById('imageToolNoResults');

    if (!searchInput || !toolGrid) {
        return;
    }

    const cards = Array.from(
        toolGrid.querySelectorAll('.category-calculator-card')
    );

    function filterImageTools() {

        const searchTerm = searchInput.value.trim().toLowerCase();

        let visibleCount = 0;

        cards.forEach(function (card) {

            const name = card.dataset.name || '';
            const description = card.dataset.description || '';

            const matches =
                name.includes(searchTerm) ||
                description.includes(searchTerm);

            card.hidden = !matches;

            if (matches) {
                visibleCount++;
            }

        });

        if (toolCount) {
            toolCount.textContent = visibleCount;
        }

        if (noResults) {
            noResults.hidden = visibleCount !== 0;
        }
    }

    searchInput.addEventListener('input', filterImageTools);

});
