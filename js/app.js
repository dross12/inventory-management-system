document.addEventListener("DOMContentLoaded", function () {

    // Confirm before deleting records
    document.querySelectorAll("[data-confirm]").forEach(form => {

        form.addEventListener("submit", function(event) {

            const message = form.dataset.confirm;

            if (!confirm(message)) {
                event.preventDefault();
            }

        });

    });

});