// Basic client-side validation
document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const required = form.querySelectorAll('[required]');
            for (let field of required) {
                if (!field.value.trim()) {
                    alert('Please fill in all required fields.');
                    e.preventDefault();
                    return;
                }
            }
        });
    });
});