
document.addEventListener('DOMContentLoaded', function () {
    const $ = id => document.getElementById(id);

    const money = value => new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        maximumFractionDigits: 0
    }).format(Math.round(value));

    // Progressive slab calculation.
    function slabTax(income, slabs) {
        let tax = 0;
        let previousLimit = 0;

        for (const slab of slabs) {
            const taxableInSlab = Math.max(
                0,
                Math.min(income, slab.limit) - previousLimit
            );

            tax += taxableInSlab * slab.rate;
            previousLimit = slab.limit;

            if (income <= slab.limit) break;
        }

        return tax;
    }

    const newSlabs = [
        { limit: 400000, rate: 0 },
        { limit: 800000, rate: 0.05 },
        { limit: 1200000, rate: 0.10 },
        { limit: 1600000, rate: 0.15 },
        { limit: 2000000, rate: 0.20 },
        { limit: 2400000, rate: 0.25 },
        { limit: Infinity, rate: 0.30 }
    ];

    function oldSlabs(age) {
        if (age === 'superSenior') {
            return [
                { limit: 500000, rate: 0 },
                { limit: 1000000, rate: 0.20 },
                { limit: Infinity, rate: 0.30 }
            ];
        }

        if (age === 'senior') {
            return [
                { limit: 300000, rate: 0 },
                { limit: 500000, rate: 0.05 },
                { limit: 1000000, rate: 0.20 },
                { limit: Infinity, rate: 0.30 }
            ];
        }

        return [
            { limit: 250000, rate: 0 },
            { limit: 500000, rate: 0.05 },
            { limit: 1000000, rate: 0.20 },
            { limit: Infinity, rate: 0.30 }
        ];
    }

    function calculateRegime(taxableIncome, regime, resident, age) {
        let baseTax;
        let rebate = 0;
        let taxAfterRebate;

        if (regime === 'new') {
            baseTax = slabTax(taxableIncome, newSlabs);

            if (resident && taxableIncome <= 1200000) {
                rebate = Math.min(baseTax, 60000);
            } else if (resident && taxableIncome > 1200000) {
                // Marginal relief: tax cannot exceed income above ₹12 lakh
                const excessIncome = taxableIncome - 1200000;
                rebate = Math.max(0, baseTax - excessIncome);
            }

            taxAfterRebate = Math.max(0, baseTax - rebate);
        } else {
            baseTax = slabTax(taxableIncome, oldSlabs(age));

            if (resident && taxableIncome <= 500000) {
                rebate = Math.min(baseTax, 12500);
            }

            taxAfterRebate = Math.max(0, baseTax - rebate);
        }

        const cess = taxAfterRebate * 0.04;
        const total = taxAfterRebate + cess;

        return {
            taxableIncome,
            baseTax,
            rebate,
            taxAfterRebate,
            cess,
            total,
            monthly: total / 12
        };
    }

    function calculate() {
        const salary = Number($('tax-income').value);
        const otherIncome = Number($('other-income').value);
        const oldDeductions = Number($('old-deductions').value);
        const age = $('tax-age').value;
        const resident = $('tax-resident').value === 'resident';

        if (
            ![salary, otherIncome, oldDeductions].every(Number.isFinite) ||
            salary < 0 ||
            otherIncome < 0 ||
            oldDeductions < 0 ||
            salary + otherIncome <= 0
        ) {
            alert('Please enter valid income and deduction amounts.');
            return null;
        }

        const grossIncome = salary + otherIncome;

        const newTaxable = Math.max(0, grossIncome - 75000);
        const oldTaxable = Math.max(0, grossIncome - 50000 - oldDeductions);

        const newResult = calculateRegime(newTaxable, 'new', resident, age);
        const oldResult = calculateRegime(oldTaxable, 'old', resident, age);

        displayRegime('new', newResult);
        displayRegime('old', oldResult);

        const difference = Math.abs(newResult.total - oldResult.total);

        if (Math.abs(newResult.total - oldResult.total) < 1) {
            $('tax-better-regime').textContent = 'Both regimes are nearly equal';
            $('tax-savings').textContent = 'There is no meaningful difference in estimated tax.';
        } else if (newResult.total < oldResult.total) {
            $('tax-better-regime').textContent = 'New Tax Regime';
            $('tax-savings').textContent =
                'Estimated annual tax saving: ' + money(difference);
        } else {
            $('tax-better-regime').textContent = 'Old Tax Regime';
            $('tax-savings').textContent =
                'Estimated annual tax saving: ' + money(difference);
        }

        return { grossIncome, newResult, oldResult };
    }

    function displayRegime(prefix, result) {
        $(prefix + '-tax-total').textContent = money(result.total);
        $(prefix + '-taxable').textContent = money(result.taxableIncome);
        $(prefix + '-base-tax').textContent = money(result.baseTax);
        $(prefix + '-rebate').textContent = money(result.rebate);
        $(prefix + '-cess').textContent = money(result.cess);
        $(prefix + '-monthly').textContent = money(result.monthly);
    }

    function toggleOldDeductions() {
        $('old-deductions').disabled = false;
        $('old-deductions').closest('.form-group').style.opacity = '1';
    }

    $('calculate-tax').addEventListener('click', calculate);

    [
        'tax-income',
        'other-income',
        'old-deductions',
        'tax-age',
        'tax-resident'
    ].forEach(id => {
        $(id).addEventListener('input', calculate);
        $(id).addEventListener('change', calculate);
    });

    $('copy-tax').addEventListener('click', async function () {
        const result = calculate();
        if (!result) return;

        const text = [
            'Income Tax Estimate – Tax Year 2026-27',
            'Annual Income: ' + money(result.grossIncome),
            '',
            'New Regime Tax: ' + money(result.newResult.total),
            'New Regime Taxable Income: ' + money(result.newResult.taxableIncome),
            '',
            'Old Regime Tax: ' + money(result.oldResult.total),
            'Old Regime Taxable Income: ' + money(result.oldResult.taxableIncome),
            '',
            $('tax-better-regime').textContent,
            $('tax-savings').textContent,
            '',
            'Estimate only. Verify eligibility and applicable tax rules.'
        ].join('\n');

        try {
            await navigator.clipboard.writeText(text);
            this.textContent = 'Copied!';
            setTimeout(() => this.textContent = 'Copy Result', 1500);
        } catch (error) {
            alert('Unable to copy the result.');
        }
    });

    $('print-tax').addEventListener('click', () => window.print());

    toggleOldDeductions();
    calculate();
});
