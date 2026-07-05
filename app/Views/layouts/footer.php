<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-mQ93GRZTxmCzUktkLHS8WbJ0fYGy9Gz6pFz0QFp1c9t1hzE6qYU5w8Sn6py7l3N4" crossorigin="anonymous"></script>
    <script>
        const themeKey = 'eltriveTheme';
        const root = document.documentElement;
        const themeToggle = document.getElementById('themeToggle');

        const setThemeIcon = (button, theme) => {
            if (!button) return;
            button.innerHTML = theme === 'dark'
                ? '<i class="bi bi-sun-fill" aria-hidden="true"></i>'
                : '<i class="bi bi-moon-stars-fill" aria-hidden="true"></i>';
            button.setAttribute('aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
        };

        const applyTheme = (theme) => {
            root.dataset.theme = theme;
            localStorage.setItem(themeKey, theme);
            setThemeIcon(themeToggle, theme);
        };

        const savedTheme = localStorage.getItem(themeKey);
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyTheme(savedTheme || (prefersDark ? 'dark' : 'light'));

        if (themeToggle) {
            themeToggle.addEventListener('click', (event) => {
                event.preventDefault();
                applyTheme(root.dataset.theme === 'dark' ? 'light' : 'dark');
            });
        }

        const passwordField = document.getElementById('password');
        const passwordToggle = document.getElementById('passwordToggle');
        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');
        const loginSpinner = document.getElementById('loginSpinner');

        if (passwordToggle && passwordField) {
            passwordToggle.addEventListener('click', (event) => {
                event.preventDefault();
                const isPassword = passwordField.type === 'password';
                passwordField.type = isPassword ? 'text' : 'password';
                passwordToggle.innerHTML = isPassword
                    ? '<i class="bi bi-eye-slash" aria-hidden="true"></i>'
                    : '<i class="bi bi-eye" aria-hidden="true"></i>';
                passwordToggle.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        }

        const loginAlert = document.querySelector('.js-login-alert');

        if (loginAlert) {
            setTimeout(() => {
                loginAlert.classList.add('opacity-0');
                loginAlert.style.transition = 'opacity 0.4s ease';
                setTimeout(() => loginAlert.remove(), 400);
            }, 4000);
        }

        if (loginForm) {

    loginForm.addEventListener("submit", function (e) {

        const email = document.getElementById("email");
        const password = document.getElementById("password");

        const emailError = document.getElementById("emailError");
        const passwordError = document.getElementById("passwordError");

        email.classList.remove("is-invalid");
        password.classList.remove("is-invalid");

        emailError.textContent = "";
        passwordError.textContent = "";

        let valid = true;

        if (email.value.trim() === "") {
            email.classList.add("is-invalid");
            emailError.textContent = "Email address is required.";
            valid = false;
        }
        else if (!email.checkValidity()) {
            email.classList.add("is-invalid");
            emailError.textContent = "Please enter a valid email address.";
            valid = false;
        }

        if (password.value.trim() === "") {
            password.classList.add("is-invalid");
            passwordError.textContent = "Password is required.";
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
            return;
        }

    });

}

    </script>
</body>
</html>