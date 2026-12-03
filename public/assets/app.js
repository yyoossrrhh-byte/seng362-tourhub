// TourHub client-side validation.
// The server checks the same rules again (Booking::validate).

document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('booking-form');
    if (!form) return;

    // Date picker cannot go into the past.
    var dateInput = document.getElementById('tour_date');
    var today = new Date().toISOString().slice(0, 10);
    dateInput.min = today;

    form.addEventListener('submit', function (event) {
        clearErrors();

        var errors = [];
        var tour = document.getElementById('tour_id').value;
        var date = dateInput.value;
        var people = parseInt(document.getElementById('people').value, 10);

        if (tour === '') errors.push(['tour_id', 'Please choose a tour.']);
        if (date === '' || date < today) errors.push(['tour_date', 'The date cannot be empty or in the past.']);
        if (isNaN(people) || people < 1 || people > 10) errors.push(['people', 'Number of people must be between 1 and 10.']);

        if (errors.length > 0) {
            event.preventDefault();
            errors.forEach(function (pair) {
                showError(pair[0], pair[1]);
            });
        }
    });

    function showError(fieldId, message) {
        var field = document.getElementById(fieldId);
        var p = document.createElement('p');
        p.className = 'field-error';
        p.textContent = message;
        field.parentNode.insertBefore(p, field.nextSibling);
    }

    function clearErrors() {
        document.querySelectorAll('.field-error').forEach(function (el) { el.remove(); });
    }
});
