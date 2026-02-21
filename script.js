// Ejemplo de validación del lado del cliente antes de enviar
document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    const inputs = this.querySelectorAll('input');
    inputs.forEach(input => {
        if (input.value.trim() === "") {
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
        }
    });
});