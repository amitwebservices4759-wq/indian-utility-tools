document.addEventListener('DOMContentLoaded', () => {
    const $ = id => document.getElementById(id);
    const money = n => new Intl.NumberFormat('en-IN', {
        style: 'currency', currency: 'INR', maximumFractionDigits: 2
    }).format(n);

    function calculate() {
        const price = Number($('discount-price').value);
        const first = Number($('discount-percent').value);
        const second = Number($('discount-extra').value);

        if (![price, first, second].every(Number.isFinite) ||
            price < 0 || first < 0 || first > 100 || second < 0 || second > 100) {
            alert('Enter a valid price and discount between 0 and 100%.');
            return null;
        }

        const afterFirst = price * (1 - first / 100);
        const final = afterFirst * (1 - second / 100);
        const saving = price - final;
        const totalPercent = price === 0 ? 0 : saving / price * 100;

        $('discount-final').textContent = money(final);
        $('discount-original').textContent = money(price);
        $('discount-saving').textContent = money(saving);
        $('discount-total-percent').textContent = totalPercent.toFixed(2) + '%';
        $('discount-pay').textContent = money(final);
        return { price, first, second, final, saving, totalPercent };
    }

    $('calculate-discount').addEventListener('click', calculate);
    ['discount-price', 'discount-percent', 'discount-extra'].forEach(id => {
        $(id).addEventListener('input', calculate);
    });
    $('copy-discount').addEventListener('click', async () => {
        const r = calculate();
        if (!r) return;
        const text = `Original price: ${money(r.price)}\nDiscounts: ${r.first}% then ${r.second}%\nSavings: ${money(r.saving)}\nFinal price: ${money(r.final)}`;
        try { await navigator.clipboard.writeText(text); alert('Result copied.'); }
        catch (_) { alert(text); }
    });
    $('print-discount').addEventListener('click', () => window.print());
    calculate();
});
