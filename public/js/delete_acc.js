document.addEventListener('DOMContentLoaded', function () {
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const submitBtn = document.querySelector('button[type="submit"]');

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function toggleButton() {
        if (isValidEmail(emailInput.value.trim()) && passwordInput.value.trim() !== '') {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }

    submitBtn.disabled = true;

    emailInput.addEventListener('input', toggleButton);
    passwordInput.addEventListener('input', toggleButton);

    const form = document.getElementById('deleteAccountForm');

    form.addEventListener('submit', function(e) {
        const confirmed = confirm('Tens a certeza que queres eliminar a tua conta? Esta ação não pode ser revertida.');
        if (!confirmed) {
            e.preventDefault();
        }
    });
});
