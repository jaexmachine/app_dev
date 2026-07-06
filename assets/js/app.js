(function () {
    var body = document.body;
    var sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    var sidebarClose = document.querySelector('[data-sidebar-close]');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            body.classList.toggle('sidebar-open');
        });
    }

    if (sidebarClose) {
        sidebarClose.addEventListener('click', function () {
            body.classList.remove('sidebar-open');
        });
    }

    document.querySelectorAll('[data-draft-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var message = form.querySelector('.draft-message');
            if (message) {
                message.textContent = 'Preview only: this form will save to MySQL after the database is connected.';
                message.classList.add('show');
            }
        });
    });

    document.querySelectorAll('[data-table-filter]').forEach(function (input) {
        var table = document.querySelector(input.getAttribute('data-table-filter'));
        if (!table) {
            return;
        }

        input.addEventListener('input', function () {
            var query = input.value.toLowerCase();
            table.querySelectorAll('tbody tr').forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().indexOf(query) === -1 ? 'none' : '';
            });
        });
    });

    document.querySelectorAll('[data-fill-login]').forEach(function (button) {
        button.addEventListener('click', function () {
            var email = document.querySelector('#email');
            var password = document.querySelector('#password');

            if (email && password) {
                email.value = button.getAttribute('data-email');
                password.value = button.getAttribute('data-password');
            }
        });
    });
})();

