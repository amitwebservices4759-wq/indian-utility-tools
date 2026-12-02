
document.addEventListener('DOMContentLoaded', function () {
    const unit = document.getElementById('bmi-unit');
    const cmField = document.getElementById('bmi-cm-field');
    const ftFields = document.getElementById('bmi-ft-fields');

    const heightCm = document.getElementById('bmi-height-cm');
    const heightFt = document.getElementById('bmi-height-ft');
    const heightIn = document.getElementById('bmi-height-in');
    const weightInput = document.getElementById('bmi-weight');

    const calculateBtn = document.getElementById('bmi-calculate');
    const resetBtn = document.getElementById('bmi-reset');
    const error = document.getElementById('bmi-error');

    const resultContent = document.getElementById('bmi-result-content');
    const emptyResult = document.querySelector('.bmi-result-empty');

    let latestResult = '';

    unit.addEventListener('change', function () {
        const isCm = unit.value === 'cm';

        cmField.hidden = !isCm;
        ftFields.hidden = isCm;

        error.textContent = '';
        resultContent.hidden = true;
        emptyResult.hidden = false;
    });

    function getHeightInMetres() {
        if (unit.value === 'cm') {
            return Number(heightCm.value) / 100;
        }

        const feet = Number(heightFt.value || 0);
        const inches = Number(heightIn.value || 0);

        return ((feet * 12) + inches) * 0.0254;
    }

    function getCategory(bmi) {
        if (bmi < 18.5) {
            return {
                name: 'Underweight',
                advice: 'Your BMI is below the commonly used adult healthy range. Consider discussing your nutrition and health with a healthcare professional.'
            };
        }

        if (bmi < 25) {
            return {
                name: 'Normal weight',
                advice: 'Your BMI is within the commonly used healthy range for adults. BMI is only one part of assessing health.'
            };
        }

        if (bmi < 30) {
            return {
                name: 'Overweight',
                advice: 'Your BMI is above the commonly used adult healthy range. A healthcare professional can help interpret it alongside other health measures.'
            };
        }

        return {
            name: 'Obesity',
            advice: 'Your BMI is in the obesity range for adults. Consider discussing your overall health and suitable next steps with a healthcare professional.'
        };
    }

    function calculateBMI() {
        error.textContent = '';

        const height = getHeightInMetres();
        const weight = Number(weightInput.value);

        if (!Number.isFinite(height) || height <= 0 || height > 3) {
            error.textContent = 'Please enter a valid height.';
            return;
        }

        if (!Number.isFinite(weight) || weight <= 0 || weight > 500) {
            error.textContent = 'Please enter a valid weight in kg.';
            return;
        }

        const bmi = weight / (height * height);
        const category = getCategory(bmi);

        // Adult BMI reference range: 18.5 to 24.9.
        const healthyMin = 18.5 * height * height;
        const healthyMax = 24.9 * height * height;

        document.getElementById('bmi-score').textContent = bmi.toFixed(1);
        document.getElementById('bmi-category').textContent = category.name;
        document.getElementById('bmi-healthy-range').textContent =
            healthyMin.toFixed(1) + ' – ' + healthyMax.toFixed(1) + ' kg';
        document.getElementById('bmi-current-weight').textContent =
            weight.toFixed(1) + ' kg';
        document.getElementById('bmi-advice').textContent = category.advice;

        const categoryElement = document.getElementById('bmi-category');
        categoryElement.className = 'bmi-category bmi-' +
            category.name.toLowerCase().replaceAll(' ', '-');

        // The scale is visually capped at BMI 40.
        const pointerPosition = Math.min(Math.max((bmi / 40) * 100, 0), 100);
        document.getElementById('bmi-pointer').style.left = pointerPosition + '%';

        latestResult =
            'BMI Calculator Result\n' +
            'BMI: ' + bmi.toFixed(1) + '\n' +
            'Category: ' + category.name + '\n' +
            'Weight: ' + weight.toFixed(1) + ' kg\n' +
            'Healthy adult reference weight range: ' +
            healthyMin.toFixed(1) + ' – ' + healthyMax.toFixed(1) + ' kg';

        emptyResult.hidden = true;
        resultContent.hidden = false;
    }

    calculateBtn.addEventListener('click', calculateBMI);

    resetBtn.addEventListener('click', function () {
        heightCm.value = '';
        heightFt.value = '';
        heightIn.value = '';
        weightInput.value = '';
        error.textContent = '';

        resultContent.hidden = true;
        emptyResult.hidden = false;

        document.getElementById('bmi-pointer').style.left = '0%';
        latestResult = '';
    });

    document.getElementById('bmi-copy').addEventListener('click', async function () {
        if (!latestResult) return;

        try {
            await navigator.clipboard.writeText(latestResult);
            this.textContent = 'Copied!';
            setTimeout(() => this.textContent = 'Copy Result', 1500);
        } catch (e) {
            error.textContent = 'Could not copy. Please copy the result manually.';
        }
    });

    document.getElementById('bmi-print').addEventListener('click', function () {
        window.print();
    });
});
