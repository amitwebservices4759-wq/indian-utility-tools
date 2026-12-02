
document.addEventListener('DOMContentLoaded', function () {

    const dobInput = document.getElementById('dateOfBirth');
    const calculateOnInput = document.getElementById('calculateAgeOn');

    const calculateButton = document.getElementById('calculateAge');
    const resetButton = document.getElementById('resetAge');
    const copyButton = document.getElementById('copyAgeResult');

    const errorElement = document.getElementById('ageError');

    let currentResult = null;

    // Parse YYYY-MM-DD as a UTC calendar date.
    function parseDate(value) {

        if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) {
            return null;
        }

        const parts = value.split('-').map(Number);

        const date = new Date(Date.UTC(
            parts[0],
            parts[1] - 1,
            parts[2]
        ));

        if (
            date.getUTCFullYear() !== parts[0] ||
            date.getUTCMonth() !== parts[1] - 1 ||
            date.getUTCDate() !== parts[2]
        ) {
            return null;
        }

        return date;
    }

    function daysInMonth(year, month) {
        return new Date(Date.UTC(year, month + 1, 0))
            .getUTCDate();
    }

    // Add months while keeping the day valid.
    // Example: January 31 + 1 month = February 28/29.
    function addMonthsClamped(date, months) {

        const totalMonths =
            date.getUTCFullYear() * 12 +
            date.getUTCMonth() +
            months;

        const year = Math.floor(totalMonths / 12);
        const month = totalMonths % 12;

        const day = Math.min(
            date.getUTCDate(),
            daysInMonth(year, month)
        );

        return new Date(Date.UTC(year, month, day));
    }

    function daysBetween(start, end) {
        return Math.round(
            (end.getTime() - start.getTime()) /
            (1000 * 60 * 60 * 24)
        );
    }

    function formatDate(date) {
        return new Intl.DateTimeFormat('en-IN', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            timeZone: 'UTC'
        }).format(date);
    }

    function getNextBirthday(birthDate, calculationDate) {

        const month = birthDate.getUTCMonth();
        const day = birthDate.getUTCDate();

        let year = calculationDate.getUTCFullYear();

        function birthdayForYear(targetYear) {

            const validDay = Math.min(
                day,
                daysInMonth(targetYear, month)
            );

            return new Date(Date.UTC(
                targetYear,
                month,
                validDay
            ));
        }

        let nextBirthday = birthdayForYear(year);

        if (nextBirthday <= calculationDate) {
            year++;
            nextBirthday = birthdayForYear(year);
        }

        return nextBirthday;
    }

    function showError(message) {
        errorElement.textContent = message;
        errorElement.hidden = false;
    }

    function calculateAge() {

        errorElement.hidden = true;
        currentResult = null;

        const birthDate = parseDate(dobInput.value);
        const calculationDate = parseDate(calculateOnInput.value);

        if (!birthDate) {
            showError('Please enter a valid date of birth.');
            return;
        }

        if (!calculationDate) {
            showError('Please select a valid calculation date.');
            return;
        }

        if (birthDate > calculationDate) {
            showError('Date of birth cannot be after the calculation date.');
            return;
        }

        // Calculate completed years.
        let years = 0;

        while (
            addMonthsClamped(birthDate, (years + 1) * 12) <= calculationDate
        ) {
            years++;
        }

        const yearAnchor = addMonthsClamped(
            birthDate,
            years * 12
        );

        // Calculate completed months.
        let months = 0;

        while (
            months < 11 &&
            addMonthsClamped(yearAnchor, months + 1) <= calculationDate
        ) {
            months++;
        }

        const monthAnchor = addMonthsClamped(
            yearAnchor,
            months
        );

        // Remaining days.
        const days = daysBetween(monthAnchor, calculationDate);

        const totalDays = daysBetween(birthDate, calculationDate);

        const nextBirthday = getNextBirthday(
            birthDate,
            calculationDate
        );

        const daysUntilBirthday = daysBetween(
            calculationDate,
            nextBirthday
        );

        const weekday = new Intl.DateTimeFormat('en-IN', {
            weekday: 'long',
            timeZone: 'UTC'
        }).format(birthDate);

        document.getElementById('ageYears').textContent = years;
        document.getElementById('ageMonths').textContent = months;
        document.getElementById('ageDays').textContent = days;

        document.getElementById('totalDays').textContent =
            totalDays.toLocaleString('en-IN') + ' days';

        document.getElementById('nextBirthday').textContent =
            formatDate(nextBirthday);

        document.getElementById('birthdayCountdown').textContent =
            daysUntilBirthday + ' days';

        document.getElementById('birthWeekday').textContent =
            weekday;

        currentResult = {
            years,
            months,
            days,
            totalDays,
            nextBirthday: formatDate(nextBirthday),
            daysUntilBirthday,
            weekday
        };
    }

    calculateButton.addEventListener('click', calculateAge);

    dobInput.addEventListener('change', function () {
        if (dobInput.value) {
            calculateAge();
        }
    });

    calculateOnInput.addEventListener('change', function () {
        if (dobInput.value && calculateOnInput.value) {
            calculateAge();
        }
    });

    resetButton.addEventListener('click', function () {

        dobInput.value = '';
        calculateOnInput.value =
            new Date().toLocaleDateString('en-CA');

        errorElement.hidden = true;
        currentResult = null;

        document.getElementById('ageYears').textContent = '--';
        document.getElementById('ageMonths').textContent = '--';
        document.getElementById('ageDays').textContent = '--';
        document.getElementById('totalDays').textContent = '--';
        document.getElementById('nextBirthday').textContent = '--';
        document.getElementById('birthdayCountdown').textContent = '--';
        document.getElementById('birthWeekday').textContent = '--';
        document.getElementById('ageCopyStatus').textContent = '';
    });

    copyButton.addEventListener('click', async function () {

        if (!currentResult) {
            showError('Please calculate your age before copying.');
            return;
        }

        const text = [
            'AGE CALCULATOR RESULT',
            '----------------------',
            'Age: ' + currentResult.years + ' Years, ' +
                currentResult.months + ' Months, ' +
                currentResult.days + ' Days',
            'Total Days: ' + currentResult.totalDays,
            'Next Birthday: ' + currentResult.nextBirthday,
            'Days Until Birthday: ' + currentResult.daysUntilBirthday,
            'Birth Weekday: ' + currentResult.weekday
        ].join('\n');

        try {
            await navigator.clipboard.writeText(text);

            document.getElementById('ageCopyStatus').textContent =
                'Age details copied successfully.';

        } catch (error) {

            document.getElementById('ageCopyStatus').textContent =
                'Copy failed. Please check browser permissions.';
        }
    });

});
