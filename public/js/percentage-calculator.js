
document.addEventListener('DOMContentLoaded', function () {

    const tabs = document.querySelectorAll('.percentage-tabs button');
    const fields = document.querySelectorAll('.percentage-field');

    const error = document.getElementById('percentageError');

    let currentMode = 'of';
    let currentResult = null;

    const percentInput = document.getElementById('percentValue');
    const numberInput = document.getElementById('numberValue');
    const value1Input = document.getElementById('value1');
    const value2Input = document.getElementById('value2');

    function showFields(mode) {

        currentMode = mode;
        currentResult = null;
        error.hidden = true;

        tabs.forEach(function (tab) {
            tab.classList.toggle('active', tab.dataset.mode === mode);
        });

        fields.forEach(function (field) {
            const name = field.dataset.field;

            const visible =
                (mode === 'of' && ['percent', 'number'].includes(name)) ||
                (mode === 'what' && ['value1', 'value2'].includes(name)) ||
                (['increase', 'decrease'].includes(mode) && ['value1', 'value2'].includes(name)) ||
                (mode === 'original' && ['percent', 'number'].includes(name));

            field.hidden = !visible;
        });

        const labels = {
            of: ['Percentage (%)', 'Number'],
            what: ['Value', 'Total Value'],
            increase: ['Original Value', 'New Value'],
            decrease: ['Original Value', 'New Value'],
            original: ['Percentage Change (%)', 'Final Value']
        };

        if (mode === 'of' || mode === 'original') {
            document.getElementById('percentLabel').textContent = labels[mode][0];
            document.getElementById('numberLabel').textContent = labels[mode][1];
        } else {
            document.getElementById('value1Label').textContent = labels[mode][0];
            document.getElementById('value2Label').textContent = labels[mode][1];
        }

        const placeholders = {
            of: ['20', '1000'],
            what: ['25', '100'],
            increase: ['100', '120'],
            decrease: ['100', '80'],
            original: ['20', '120']
        };

        if (mode === 'of' || mode === 'original') {
            percentInput.value = placeholders[mode][0];
            numberInput.value = placeholders[mode][1];
        } else {
            value1Input.value = placeholders[mode][0];
            value2Input.value = placeholders[mode][1];
        }

        document.getElementById('percentageResult').textContent = '--';
        document.getElementById('percentageResultDescription').textContent =
            'Enter values and calculate to see your result.';
        document.getElementById('percentageFormula').textContent = '--';
        document.getElementById('percentageType').textContent = '--';
        document.getElementById('percentageCopyStatus').textContent = '';
    }

    function getNumber(input) {
        const value = input.value.trim();

        if (value === '') return null;

        const number = Number(value);

        return Number.isFinite(number) ? number : null;
    }

    function formatNumber(value) {
        return new Intl.NumberFormat('en-IN', {
            maximumFractionDigits: 6
        }).format(value);
    }

    function displayResult(result, description, formula, type) {

        currentResult = {
            result: result,
            description: description,
            formula: formula,
            type: type
        };

        document.getElementById('percentageResult').textContent =
            formatNumber(result);

        document.getElementById('percentageResultDescription').textContent =
            description;

        document.getElementById('percentageFormula').textContent = formula;
        document.getElementById('percentageType').textContent = type;

        error.hidden = true;
    }

    function calculate() {

        let a, b, result, description, formula, type;

        if (currentMode === 'of' || currentMode === 'original') {

            a = getNumber(percentInput);
            b = getNumber(numberInput);

        } else {

            a = getNumber(value1Input);
            b = getNumber(value2Input);
        }

        if (a === null || b === null) {
            error.textContent = 'Please enter valid numbers in all fields.';
            error.hidden = false;
            return;
        }

        if (currentMode === 'of') {

            result = (a / 100) * b;
            description = a + '% of ' + formatNumber(b) +
                ' is ' + formatNumber(result) + '.';

            formula = a + ' × ' + formatNumber(b) + ' ÷ 100';
            type = 'Percentage value';

        } else if (currentMode === 'what') {

            if (b === 0) {
                error.textContent = 'Total value cannot be zero.';
                error.hidden = false;
                return;
            }

            result = (a / b) * 100;

            description = formatNumber(a) + ' is ' +
                formatNumber(result) + '% of ' + formatNumber(b) + '.';

            formula = a + ' ÷ ' + b + ' × 100';
            type = 'Percentage';

        } else if (currentMode === 'increase') {

            if (a === 0) {
                error.textContent = 'Original value cannot be zero.';
                error.hidden = false;
                return;
            }

            result = ((b - a) / Math.abs(a)) * 100;

            description = 'The value changed by ' +
                formatNumber(result) + '% from ' +
                formatNumber(a) + ' to ' + formatNumber(b) + '.';

            formula = '(' + b + ' − ' + a + ') ÷ ' + a + ' × 100';
            type = result >= 0 ? 'Percentage increase' : 'Percentage decrease';

        } else if (currentMode === 'decrease') {

            if (a === 0) {
                error.textContent = 'Original value cannot be zero.';
                error.hidden = false;
                return;
            }

            result = ((a - b) / Math.abs(a)) * 100;

            description = 'The value changed by ' +
                formatNumber(result) + '% from ' +
                formatNumber(a) + ' to ' + formatNumber(b) + '.';

            formula = '(' + a + ' − ' + b + ') ÷ ' + a + ' × 100';
            type = result >= 0 ? 'Percentage decrease' : 'Percentage increase';

        } else if (currentMode === 'original') {

            if (1 + a / 100 === 0) {
                error.textContent = 'This percentage cannot be used to calculate an original value.';
                error.hidden = false;
                return;
            }

            result = b / (1 + a / 100);

            description = 'The original value before a ' +
                formatNumber(a) + '% increase was ' +
                formatNumber(result) + '.';

            formula = b + ' ÷ (1 + ' + a + ' ÷ 100)';
            type = 'Original value before increase';
        }

        if (!Number.isFinite(result)) {
            error.textContent = 'Unable to calculate this result. Check your inputs.';
            error.hidden = false;
            return;
        }

        displayResult(result, description, formula, type);
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            showFields(this.dataset.mode);
        });
    });

    document.getElementById('calculatePercentage')
        .addEventListener('click', calculate);

    document.querySelectorAll('.percentage-field input')
        .forEach(function (input) {
            input.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') calculate();
            });
        });

    document.getElementById('resetPercentage')
        .addEventListener('click', function () {
            showFields(currentMode);
            calculate();
        });

    document.getElementById('copyPercentageResult')
        .addEventListener('click', async function () {

            if (!currentResult) {
                calculate();
                if (!currentResult) return;
            }

            const text = [
                'PERCENTAGE CALCULATOR',
                'Result: ' + formatNumber(currentResult.result),
                'Description: ' + currentResult.description,
                'Formula: ' + currentResult.formula,
                'Type: ' + currentResult.type
            ].join('\n');

            try {
                await navigator.clipboard.writeText(text);

                document.getElementById('percentageCopyStatus').textContent =
                    'Result copied successfully.';

            } catch (err) {
                document.getElementById('percentageCopyStatus').textContent =
                    'Unable to copy. Check browser permissions.';
            }
        });

    showFields('of');
    calculate();

});
