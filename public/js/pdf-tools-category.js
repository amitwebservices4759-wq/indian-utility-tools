
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('pdfToolSearch');
    const cards = document.querySelectorAll('.category-calculator-card');
    const countElement = document.getElementById('pdfToolCount');
    const grid = document.getElementById('pdfToolGrid');
    const noResults = document.getElementById('pdfToolNoResults');

    if (!searchInput || !grid) return;

    function searchPdfTools() {
        const search = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        cards.forEach(function (card) {
            const name = card.dataset.name || '';
            const description = card.dataset.description || '';

            const matches =
                name.includes(search) ||
                description.includes(search);

            card.hidden = !matches;

            if (matches) {
                visibleCount++;
            }
        });

        countElement.textContent = visibleCount;
        grid.hidden = visibleCount === 0;
        noResults.hidden = visibleCount !== 0;
    }

    searchInput.addEventListener('input', searchPdfTools);
});
