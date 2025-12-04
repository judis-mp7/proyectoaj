document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const errorMessage = document.getElementById('error-message');

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorMessage.textContent = '';

        const formData = new FormData(loginForm);

        try {
            const response = await fetch('api/auth/login.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                window.location.href = 'home.php';
            } else {
                errorMessage.textContent = data.message || 'Error al iniciar sesión';
            }
        } catch (error) {
            console.error('Error:', error);
            errorMessage.textContent = 'Ocurrió un error inesperado. Inténtalo de nuevo.';
        }
    });
});
