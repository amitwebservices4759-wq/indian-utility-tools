
document.addEventListener('DOMContentLoaded', function () {
    const $ = id => document.getElementById(id);

    const money = value => new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        maximumFractionDigits: 2
    }).format(value);

    function calculateSIP() {
        const monthly = Number($('sip-monthly').value);
        const annualRate = Number($('sip-return').value);
        const years = Number($('sip-years').value);

        if (
            ![monthly, annualRate, years].every(Number.isFinite) ||
            monthly <= 0 ||
            annualRate < 0 ||
            annualRate > 100 ||
            years <= 0 ||
            years > 50
        ) {
            alert('Enter a valid monthly investment, return rate and duration.');
            return null;
        }

        const months = Math.round(years * 12);
        const monthlyRate = annualRate / 100 / 12;

        // End-of-month SIP: each instalment earns returns from the following month.
        const maturity = monthlyRate === 0
            ? monthly * months
            : monthly * (
                (Math.pow(1 + monthlyRate, months) - 1) / monthlyRate
            );

        const invested = monthly * months;
        const returns = maturity - invested;

        $('sip-maturity').textContent = money(maturity);
        $('sip-invested').textContent = money(invested);
        $('sip-returns').textContent = money(returns);
        $('sip-monthly-result').textContent = money(monthly);
        $('sip-duration').textContent = years + ' Years';

        $('sip-summary-invested').textContent = money(invested);
        $('sip-summary-returns').textContent = money(returns);
        $('sip-summary-total').textContent = money(maturity);

        const investedPercent = maturity > 0 ? invested / maturity * 100 : 100;
        const returnsPercent = maturity > 0 ? returns / maturity * 100 : 0;

        $('sip-invested-bar').style.width = investedPercent + '%';
        $('sip-return-bar').style.width = returnsPercent + '%';

        buildSchedule(monthly, monthlyRate, months);

        return {
            monthly,
            annualRate,
            years,
            months,
            invested,
            returns,
            maturity
        };
    }

    function buildSchedule(monthly, monthlyRate, totalMonths) {
        const tbody = $('sip-schedule');
        tbody.innerHTML = '';

        let balance = 0;
        let invested = 0;
        const totalYears = Math.ceil(totalMonths / 12);

        for (let year = 1; year <= totalYears; year++) {
            const monthsThisYear = Math.min(12, totalMonths - (year - 1) * 12);
            const openingBalance = balance;

            for (let month = 0; month < monthsThisYear; month++) {
                balance = balance * (1 + monthlyRate) + monthly;
                invested += monthly;
            }

            const yearReturns = balance - invested;
            const row = document.createElement('tr');

            [
                year,
                money(invested),
                money(yearReturns),
                money(balance)
            ].forEach(value => {
                const cell = document.createElement('td');
                cell.textContent = value;
                row.appendChild(cell);
            });

            tbody.appendChild(row);
        }
    }

    $('calculate-sip').addEventListener('click', calculateSIP);

    ['sip-monthly', 'sip-return', 'sip-years'].forEach(id => {
        $(id).addEventListener('input', calculateSIP);
    });

    $('copy-sip').addEventListener('click', async function () {
        const result = calculateSIP();
        if (!result) return;

        const text = [
            'SIP Calculator Result',
            'Monthly Investment: ' + money(result.monthly),
            'Expected Annual Return: ' + result.annualRate + '%',
            'Investment Duration: ' + result.years + ' years',
            'Total Invested: ' + money(result.invested),
            'Estimated Returns: ' + money(result.returns),
            'Estimated Maturity Value: ' + money(result.maturity),
            '',
            'Illustration only. Mutual fund returns are not guaranteed.'
        ].join('\n');

        try {
            await navigator.clipboard.writeText(text);
            this.textContent = 'Copied!';
            setTimeout(() => this.textContent = 'Copy Result', 1500);
        } catch (error) {
            alert('Unable to copy the result.');
        }
    });

    $('print-sip').addEventListener('click', function () {
        window.print();
    });

    calculateSIP();
});
