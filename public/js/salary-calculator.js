
document.addEventListener('DOMContentLoaded', function () {
    const $ = id => document.getElementById(id);

    const fields = [
        'salary-period',
        'gross-salary',
        'basic-percent',
        'hra-percent',
        'pf-percent',
        'professional-tax',
        'other-deductions'
    ];

    const formatCurrency = value =>
        new Intl.NumberFormat('en-IN', {
            style: 'currency',
            currency: 'INR',
            maximumFractionDigits: 2
        }).format(value);

    function calculateSalary() {
        const period = $('salary-period').value;
        const enteredSalary = Number($('gross-salary').value);
        const basicPercent = Number($('basic-percent').value);
        const hraPercent = Number($('hra-percent').value);
        const pfPercent = Number($('pf-percent').value);
        const professionalTax = Number($('professional-tax').value);
        const otherDeductions = Number($('other-deductions').value);

        const numbers = [
            enteredSalary,
            basicPercent,
            hraPercent,
            pfPercent,
            professionalTax,
            otherDeductions
        ];

        if (
            numbers.some(value => !Number.isFinite(value) || value < 0) ||
            basicPercent > 100 ||
            hraPercent > 100 ||
            pfPercent > 100 ||
            enteredSalary <= 0
        ) {
            alert('Please enter valid salary details.');
            return null;
        }

        const gross = period === 'annual'
            ? enteredSalary / 12
            : enteredSalary;

        const basic = gross * basicPercent / 100;
        const hra = basic * hraPercent / 100;
        const allowances = gross - basic - hra;

        const pf = basic * pfPercent / 100;
        const deductions = pf + professionalTax + otherDeductions;
        const takeHome = gross - deductions;

        if (takeHome < 0) {
            alert('Your deductions cannot exceed your gross salary.');
            return null;
        }

        return {
            gross,
            basic,
            hra,
            allowances,
            pf,
            professionalTax,
            otherDeductions,
            deductions,
            takeHome
        };
    }

    function displaySalary() {
        const result = calculateSalary();
        if (!result) return;

        $('take-home').textContent = formatCurrency(result.takeHome);
        $('monthly-gross').textContent = formatCurrency(result.gross);
        $('monthly-deductions').textContent = formatCurrency(result.deductions);
        $('annual-gross').textContent = formatCurrency(result.gross * 12);
        $('annual-take-home').textContent = formatCurrency(result.takeHome * 12);

        $('basic-amount').textContent = formatCurrency(result.basic);
        $('hra-amount').textContent = formatCurrency(result.hra);
        $('allowance-amount').textContent = formatCurrency(result.allowances);
        $('pf-amount').textContent = formatCurrency(result.pf);
        $('pt-amount').textContent = formatCurrency(result.professionalTax);
        $('other-amount').textContent = formatCurrency(result.otherDeductions);

        return result;
    }

    $('calculate-salary').addEventListener('click', displaySalary);

    fields.forEach(id => {
        $(id).addEventListener('input', displaySalary);
        $(id).addEventListener('change', displaySalary);
    });

    $('copy-salary').addEventListener('click', async function () {
        const result = displaySalary();
        if (!result) return;

        const text = [
            'Salary Breakdown',
            'Monthly Gross: ' + formatCurrency(result.gross),
            'Basic Salary: ' + formatCurrency(result.basic),
            'HRA: ' + formatCurrency(result.hra),
            'Other Allowances: ' + formatCurrency(result.allowances),
            'Employee PF: ' + formatCurrency(result.pf),
            'Professional Tax: ' + formatCurrency(result.professionalTax),
            'Other Deductions: ' + formatCurrency(result.otherDeductions),
            'Monthly Take-Home: ' + formatCurrency(result.takeHome),
            'Annual Take-Home: ' + formatCurrency(result.takeHome * 12)
        ].join('\n');

        try {
            await navigator.clipboard.writeText(text);
            this.textContent = 'Copied!';
            setTimeout(() => this.textContent = 'Copy Result', 1500);
        } catch (error) {
            alert('Unable to copy. Please copy the result manually.');
        }
    });

    $('print-salary').addEventListener('click', function () {
        window.print();
    });

    displaySalary();
});
