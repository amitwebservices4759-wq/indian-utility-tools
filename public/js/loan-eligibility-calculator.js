
document.addEventListener('DOMContentLoaded', function () {
    const incomeInput = document.getElementById('loan-income');
    const existingEmiInput = document.getElementById('loan-existing-emi');
    const foirInput = document.getElementById('loan-foir');
    const interestInput = document.getElementById('loan-interest');
    const tenureInput = document.getElementById('loan-tenure');
    const requestedInput = document.getElementById('loan-requested');

    const error = document.getElementById('loan-error');
    const resultContent = document.getElementById('loan-result-content');
    const emptyResult = document.querySelector('.loan-empty-result');

    let latestResult = '';

    const formatCurrency = (amount) => {
        return new Intl.NumberFormat('en-IN', {
            style: 'currency',
            currency: 'INR',
            maximumFractionDigits: 0
        }).format(amount);
    };

    function calculateLoanFromEmi(emi, monthlyRate, months) {
        if (emi <= 0 || months <= 0) return 0;

        if (monthlyRate === 0) {
            return emi * months;
        }

        return emi * (
            (1 - Math.pow(1 + monthlyRate, -months)) / monthlyRate
        );
    }

    function calculateEmi(principal, monthlyRate, months) {
        if (principal <= 0 || months <= 0) return 0;

        if (monthlyRate === 0) {
            return principal / months;
        }

        const factor = Math.pow(1 + monthlyRate, months);

        return principal * monthlyRate * factor / (factor - 1);
    }

    function calculateEligibility() {
        error.textContent = '';

        const income = Number(incomeInput.value);
        const existingEmi = Number(existingEmiInput.value);
        const foir = Number(foirInput.value);
        const annualInterest = Number(interestInput.value);
        const tenure = Number(tenureInput.value);
        const requestedLoan = requestedInput.value.trim() === ''
            ? null
            : Number(requestedInput.value);

        if (!Number.isFinite(income) || income <= 0) {
            error.textContent = 'Please enter a valid monthly net income.';
            return;
        }

        if (!Number.isFinite(existingEmi) || existingEmi < 0 || existingEmi > income) {
            error.textContent = 'Please enter valid existing monthly EMIs.';
            return;
        }

        if (!Number.isFinite(annualInterest) || annualInterest < 0 || annualInterest > 100) {
            error.textContent = 'Please enter an interest rate between 0 and 100%.';
            return;
        }

        if (!Number.isFinite(tenure) || tenure < 1 || tenure > 40) {
            error.textContent = 'Please enter a loan tenure between 1 and 40 years.';
            return;
        }

        if (requestedLoan !== null &&
            (!Number.isFinite(requestedLoan) || requestedLoan <= 0)) {
            error.textContent = 'Please enter a valid requested loan amount.';
            return;
        }

        const months = Math.round(tenure * 12);
        const monthlyRate = annualInterest / 1200;

        const maximumTotalEmi = income * (foir / 100);
        const availableEmi = Math.max(0, maximumTotalEmi - existingEmi);

        const maximumLoan = calculateLoanFromEmi(
            availableEmi,
            monthlyRate,
            months
        );

        const requestedEmi = requestedLoan === null
            ? null
            : calculateEmi(requestedLoan, monthlyRate, months);

        const canAffordRequested = requestedEmi !== null &&
            requestedEmi <= availableEmi;

        document.getElementById('loan-max-amount').textContent =
            formatCurrency(maximumLoan);

        document.getElementById('loan-max-emi').textContent =
            formatCurrency(maximumTotalEmi);

        document.getElementById('loan-current-emi').textContent =
            formatCurrency(existingEmi);

        document.getElementById('loan-remaining-emi').textContent =
            formatCurrency(availableEmi);

        document.getElementById('loan-requested-emi').textContent =
            requestedEmi === null ? 'Not entered' : formatCurrency(requestedEmi);

        document.getElementById('loan-summary-income').textContent =
            formatCurrency(income);

        document.getElementById('loan-summary-foir').textContent = foir + '%';

        document.getElementById('loan-summary-interest').textContent =
            annualInterest + '%';

        document.getElementById('loan-summary-tenure').textContent =
            tenure + ' years';

        const status = document.getElementById('loan-status');
        const requestStatus = document.getElementById('loan-request-status');

        status.textContent = availableEmi > 0
            ? 'Estimated eligibility'
            : 'No EMI capacity under these assumptions';

        status.className = 'loan-result-status ' +
            (availableEmi > 0 ? 'loan-status-good' : 'loan-status-warning');

        if (requestedEmi !== null) {
            requestStatus.hidden = false;

            if (canAffordRequested) {
                requestStatus.textContent =
                    'Your requested loan is within the estimated EMI capacity.';
                requestStatus.className = 'loan-request-status loan-request-good';
            } else {
                requestStatus.textContent =
                    'Your requested loan exceeds the estimated EMI capacity.';
                requestStatus.className = 'loan-request-status loan-request-warning';
            }
        } else {
            requestStatus.hidden = true;
        }

        latestResult = [
            'Loan Eligibility Estimate',
            'Estimated maximum loan: ' + formatCurrency(maximumLoan),
            'Monthly income: ' + formatCurrency(income),
            'Existing EMI: ' + formatCurrency(existingEmi),
            'Maximum EMI ratio: ' + foir + '%',
            'Maximum total EMI: ' + formatCurrency(maximumTotalEmi),
            'Remaining EMI capacity: ' + formatCurrency(availableEmi),
            'Interest rate: ' + annualInterest + '%',
            'Tenure: ' + tenure + ' years',
            'Requested loan EMI: ' +
                (requestedEmi === null ? 'Not entered' : formatCurrency(requestedEmi)),
            'This is an estimate, not a loan approval.'
        ].join('\n');

        emptyResult.hidden = true;
        resultContent.hidden = false;
    }

    document.getElementById('loan-calculate').addEventListener(
        'click',
        calculateEligibility
    );

    document.getElementById('loan-reset').addEventListener('click', function () {
        incomeInput.value = '';
        existingEmiInput.value = '0';
        foirInput.value = '50';
        interestInput.value = '9';
        tenureInput.value = '20';
        requestedInput.value = '';

        error.textContent = '';
        resultContent.hidden = true;
        emptyResult.hidden = false;

        document.getElementById('loan-request-status').hidden = true;
        latestResult = '';
    });

    document.getElementById('loan-copy').addEventListener('click', async function () {
        if (!latestResult) return;

        try {
            await navigator.clipboard.writeText(latestResult);
            this.textContent = 'Copied!';
            setTimeout(() => this.textContent = 'Copy Result', 1500);
        } catch (e) {
            error.textContent = 'Unable to copy. Please try again.';
        }
    });

    document.getElementById('loan-print').addEventListener('click', function () {
        window.print();
    });
});
