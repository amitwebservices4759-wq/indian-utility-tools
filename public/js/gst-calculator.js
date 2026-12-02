
document.addEventListener('DOMContentLoaded', function () {

    const amountInput = document.getElementById('gstAmount');
    const rateInput = document.getElementById('gstRate');

    const calculateButton = document.getElementById('calculateGST');
    const resetButton = document.getElementById('resetGST');
    const copyButton = document.getElementById('copyGSTResult');
    const printButton = document.getElementById('printGSTResult');

    const currency = new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    let currentResult = null;

    function getSelectedValue(name) {
        const selected = document.querySelector(
            'input[name="' + name + '"]:checked'
        );

        return selected ? selected.value : '';
    }

    function formatMoney(value) {
        return currency.format(value);
    }

    function calculateGST() {

        const amount = Number(amountInput.value);
        const rate = Number(rateInput.value);

        const mode = getSelectedValue('gstMode');
        const transaction = getSelectedValue('gstTransaction');

        if (
            amountInput.value.trim() === '' ||
            !Number.isFinite(amount) ||
            amount < 0 ||
            !Number.isFinite(rate) ||
            rate < 0 ||
            !['5', '12', '18', '28'].includes(rateInput.value) ||
            !['exclusive', 'inclusive'].includes(mode) ||
            !['intrastate', 'interstate'].includes(transaction)
        ) {
            currentResult = null;
            document.getElementById('gstFinalAmount').textContent = 'Invalid amount';
            return;
        }

        const decimalRate = rate / 100;

        let taxableValue;
        let taxAmount;
        let finalAmount;

        if (mode === 'exclusive') {

            taxableValue = amount;
            taxAmount = taxableValue * decimalRate;
            finalAmount = taxableValue + taxAmount;

        } else {

            finalAmount = amount;
            taxableValue = finalAmount / (1 + decimalRate);
            taxAmount = finalAmount - taxableValue;
        }

        let cgst = 0;
        let sgst = 0;
        let igst = 0;

        if (transaction === 'intrastate') {
            cgst = taxAmount / 2;
            sgst = taxAmount / 2;
        } else {
            igst = taxAmount;
        }

        currentResult = {
            enteredAmount: amount,
            taxableValue: taxableValue,
            taxAmount: taxAmount,
            finalAmount: finalAmount,
            rate: rate,
            mode: mode,
            transaction: transaction,
            cgst: cgst,
            sgst: sgst,
            igst: igst
        };

        document.getElementById('gstFinalAmount').textContent =
            formatMoney(finalAmount);

        document.getElementById('gstTaxableValue').textContent =
            formatMoney(taxableValue);

        document.getElementById('gstTotalTax').textContent =
            formatMoney(taxAmount);

        document.getElementById('gstPayable').textContent =
            formatMoney(finalAmount);

        document.getElementById('cgstRow').hidden =
            transaction !== 'intrastate';

        document.getElementById('sgstRow').hidden =
            transaction !== 'intrastate';

        document.getElementById('igstRow').hidden =
            transaction !== 'interstate';

        document.querySelector('#cgstRow span').textContent =
            'CGST (' + (rate / 2) + '%)';

        document.querySelector('#sgstRow span').textContent =
            'SGST (' + (rate / 2) + '%)';

        document.querySelector('#igstRow span').textContent =
            'IGST (' + rate + '%)';

        document.getElementById('gstCGST').textContent =
            formatMoney(cgst);

        document.getElementById('gstSGST').textContent =
            formatMoney(sgst);

        document.getElementById('gstIGST').textContent =
            formatMoney(igst);

        document.getElementById('gstCopyStatus').textContent = '';
    }

    // Calculate button
    calculateButton.addEventListener('click', calculateGST);

    // Live calculation
    amountInput.addEventListener('input', calculateGST);
    rateInput.addEventListener('change', calculateGST);

    document.querySelectorAll(
        'input[name="gstMode"], input[name="gstTransaction"]'
    ).forEach(function (input) {
        input.addEventListener('change', calculateGST);
    });

    // Reset
    resetButton.addEventListener('click', function () {

        amountInput.value = '10000';
        rateInput.value = '18';

        document.querySelector(
            'input[name="gstMode"][value="exclusive"]'
        ).checked = true;

        document.querySelector(
            'input[name="gstTransaction"][value="intrastate"]'
        ).checked = true;

        calculateGST();
    });

    // Copy result
    copyButton.addEventListener('click', async function () {

        if (!currentResult) {
            calculateGST();
            if (!currentResult) return;
        }

        const result = currentResult;

        const lines = [
            'GST CALCULATION',
            '------------------------',
            'Entered Amount: ' + formatMoney(result.enteredAmount),
            'GST Rate: ' + result.rate + '%',
            'Calculation: ' + result.mode,
            'Transaction: ' + result.transaction,
            'Taxable Value: ' + formatMoney(result.taxableValue),
            'GST Amount: ' + formatMoney(result.taxAmount)
        ];

        if (result.transaction === 'intrastate') {
            lines.push('CGST: ' + formatMoney(result.cgst));
            lines.push('SGST: ' + formatMoney(result.sgst));
        } else {
            lines.push('IGST: ' + formatMoney(result.igst));
        }

        lines.push('Final Amount: ' + formatMoney(result.finalAmount));

        try {
            await navigator.clipboard.writeText(lines.join('\n'));
            document.getElementById('gstCopyStatus').textContent =
                'Result copied successfully.';
        } catch (error) {
            document.getElementById('gstCopyStatus').textContent =
                'Unable to copy. Please check browser permissions.';
        }
    });

    // Print result
    printButton.addEventListener('click', function () {
        if (!currentResult) {
            calculateGST();
            if (!currentResult) return;
        }

        window.print();
    });

    // Initial calculation
    calculateGST();

});
