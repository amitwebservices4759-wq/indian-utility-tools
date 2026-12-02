
document.addEventListener('DOMContentLoaded', function () {
    const $ = id => document.getElementById(id);

    const money = value => new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        maximumFractionDigits: 2
    }).format(value);

    function calculate() {
        const type = $('interest-type').value;
        const principal = Number($('principal').value);
        const rate = Number($('interest-rate').value);
        const years = Number($('interest-time').value);
        const frequency = Number($('compound-frequency').value);

        if (
            ![principal, rate, years, frequency].every(Number.isFinite) ||
            principal <= 0 ||
            rate < 0 ||
            years <= 0 ||
            frequency <= 0
        ) {
            alert('Please enter valid investment details.');
            return null;
        }

        let amount;

        if (type === 'simple') {
            amount = principal * (1 + (rate * years / 100));
        } else {
            amount = principal * Math.pow(
                1 + rate / (100 * frequency),
                frequency * years
            );
        }

        const interest = amount - principal;

        $('maturity-amount').textContent = money(amount);
        $('result-principal').textContent = money(principal);
        $('result-interest').textContent = money(interest);
        $('result-rate').textContent = rate + '%';
        $('result-time').textContent = years + ' Years';

        $('summary-invested').textContent = money(principal);
        $('summary-earned').textContent = money(interest);
        $('summary-total').textContent = money(amount);

        buildSchedule(principal, rate, years, type, frequency);

        return { principal, rate, years, amount, interest, type };
    }

    function buildSchedule(principal, rate, years, type, frequency) {
        const tbody = $('interest-schedule');
        tbody.innerHTML = '';

        let opening = principal;
        const fullYears = Math.floor(years);
        const hasPartialYear = years % 1 > 0;

        for (let year = 1; year <= fullYears + (hasPartialYear ? 1 : 0); year++) {
            const duration = year <= fullYears ? 1 : years - fullYears;
            const periods = frequency * duration;

            let closing;

            if (type === 'simple') {
                closing = principal * (1 + rate * (year <= fullYears ? year : years) / 100);
            } else {
                closing = opening * Math.pow(
                    1 + rate / (100 * frequency),
                    periods
                );
            }

            const earned = closing - opening;

            const row = document.createElement('tr');

            [
                year,
                money(opening),
                money(earned),
                money(closing)
            ].forEach(value => {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
            });

            tbody.appendChild(row);
            opening = closing;
        }
    }

    function toggleFrequency() {
        $('frequency-group').style.display =
            $('interest-type').value === 'compound' ? 'block' : 'none';
    }

    $('interest-type').addEventListener('change', function () {
        toggleFrequency();
        calculate();
    });

    ['principal', 'interest-rate', 'interest-time', 'compound-frequency']
        .forEach(id => $(id).addEventListener('input', calculate));

    $('calculate-interest').addEventListener('click', calculate);

    $('copy-interest').addEventListener('click', async function () {
        const result = calculate();
        if (!result) return;

        const text = [
            'Interest Calculator Result',
            'Type: ' + result.type,
            'Principal: ' + money(result.principal),
            'Rate: ' + result.rate + '%',
            'Time: ' + result.years + ' years',
            'Interest: ' + money(result.interest),
            'Maturity Amount: ' + money(result.amount)
        ].join('\n');

        try {
            await navigator.clipboard.writeText(text);
            this.textContent = 'Copied!';
            setTimeout(() => this.textContent = 'Copy Result', 1500);
        } catch (error) {
            alert('Unable to copy result.');
        }
    });

    $('print-interest').addEventListener('click', () => window.print());

    toggleFrequency();
    calculate();
});
