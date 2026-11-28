
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('calculatorSearch');
    const cards = document.querySelectorAll('.category-calculator-card');
    const countElement = document.getElementById('calculatorCount');
    const grid = document.getElementById('calculatorGrid');
    const noResults = document.getElementById('calculatorNoResults');

    if (!searchInput || !grid) return;

    function searchCalculators() {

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

    searchInput.addEventListener('input', searchCalculators);

});
