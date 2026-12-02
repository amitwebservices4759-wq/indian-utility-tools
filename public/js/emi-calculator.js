
document.addEventListener('DOMContentLoaded', function () {

    const amount = document.getElementById('loanAmount');
    const amountRange = document.getElementById('loanAmountRange');

    const rate = document.getElementById('interestRate');
    const rateRange = document.getElementById('interestRateRange');

    const tenure = document.getElementById('loanTenure');
    const tenureRange = document.getElementById('loanTenureRange');

    const tenureButtons = document.querySelectorAll('.emi-tenure-options button');

    let tenureUnit = 'years';

    const currency = new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        maximumFractionDigits: 0
    });

    function calculateEMI() {

        const principal = Number(amount.value);
        const annualRate = Number(rate.value);
        const tenureValue = Number(tenure.value);

        if (
            !Number.isFinite(principal) ||
            !Number.isFinite(annualRate) ||
            !Number.isFinite(tenureValue) ||
            principal <= 0 ||
            annualRate < 0 ||
            tenureValue <= 0
        ) {
            document.getElementById('monthlyEmi').textContent = 'Invalid input';
            return;
        }

        const months = tenureUnit === 'years'
            ? tenureValue * 12
            : tenureValue;

        const monthlyRate = annualRate / 12 / 100;

        let emi;

        if (monthlyRate === 0) {
            emi = principal / months;
        } else {
            const factor = Math.pow(1 + monthlyRate, months);

            emi = principal * monthlyRate * factor / (factor - 1);
        }

        const totalPayment = emi * months;
        const totalInterest = totalPayment - principal;

        document.getElementById('monthlyEmi').textContent =
            currency.format(emi);

        document.getElementById('principalResult').textContent =
            currency.format(principal);

        document.getElementById('interestResult').textContent =
            currency.format(totalInterest);

        document.getElementById('totalPayment').textContent =
            currency.format(totalPayment);

        const principalPercentage =
            principal / totalPayment * 100;

        const interestPercentage =
            totalInterest / totalPayment * 100;

        document.getElementById('principalBar').style.width =
            principalPercentage + '%';

        document.getElementById('interestBar').style.width =
            interestPercentage + '%';
    }

    function syncRange(input, range) {

        const value = Number(input.value);

        if (Number.isFinite(value)) {
            range.value = Math.min(
                Number(range.max),
                Math.max(Number(range.min), value)
            );
        }

        calculateEMI();
    }

    amount.addEventListener('input', function () {
        syncRange(amount, amountRange);
    });

    amountRange.addEventListener('input', function () {
        amount.value = amountRange.value;
        calculateEMI();
    });

    rate.addEventListener('input', function () {
        syncRange(rate, rateRange);
    });

    rateRange.addEventListener('input', function () {
        rate.value = rateRange.value;
        calculateEMI();
    });

    tenure.addEventListener('input', function () {
        syncRange(tenure, tenureRange);
    });

    tenureRange.addEventListener('input', function () {
        tenure.value = tenureRange.value;
        calculateEMI();
    });

    tenureButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            tenureButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            tenureUnit = this.dataset.unit;

            document.getElementById('tenureUnit').textContent =
                tenureUnit === 'years' ? 'Years' : 'Months';

            if (tenureUnit === 'years') {
                tenureRange.min = 1;
                tenureRange.max = 30;
                tenureRange.value = Math.min(30, Math.max(1, Math.round(Number(tenure.value) / 12)));
                tenure.value = tenureRange.value;

                document.getElementById('tenureMin').textContent = '1 Year';
                document.getElementById('tenureMax').textContent = '30 Years';
            } else {
                tenureRange.min = 1;
                tenureRange.max = 360;
                tenureRange.value = Math.min(360, Math.max(1, Number(tenure.value) * 12));
                tenure.value = tenureRange.value;

                document.getElementById('tenureMin').textContent = '1 Month';
                document.getElementById('tenureMax').textContent = '360 Months';
            }

            calculateEMI();
        });

    });

    document.getElementById('resetEmi').addEventListener('click', function () {

        amount.value = 1000000;
        amountRange.value = 1000000;

        rate.value = 8.5;
        rateRange.value = 8.5;

        tenureUnit = 'years';

        tenure.value = 20;
        tenureRange.min = 1;
        tenureRange.max = 30;
        tenureRange.value = 20;

        tenureButtons.forEach(function (button) {
            button.classList.toggle(
                'active',
                button.dataset.unit === 'years'
            );
        });

        document.getElementById('tenureUnit').textContent = 'Years';
        document.getElementById('tenureMin').textContent = '1 Year';
        document.getElementById('tenureMax').textContent = '30 Years';

        calculateEMI();
    });

    calculateEMI();

});
