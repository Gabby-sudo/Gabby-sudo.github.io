// main.js - site-wide JS for login/register pages
document.addEventListener('DOMContentLoaded', function () {
    // Example: small client-side validation hooks
    var loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            var email = document.getElementById('login_email').value.trim();
            var pw = document.getElementById('login_password').value;
            if (!email || !pw) {
                e.preventDefault();
                alert('Please enter your email and password.');
            }
        });
    }

    var registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            var pw = document.getElementById('reg_password').value;
            var cpw = document.getElementById('confirm_password').value;
            if (pw.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long.');
                return;
            }
            if (pw !== cpw) {
                e.preventDefault();
                alert('Passwords do not match.');
            }
        });
    }

    // Landing page navigation buttons
    var btnLogin = document.getElementById('btnLogin');
    if (btnLogin) {
        btnLogin.addEventListener('click', function () {
            window.location.href = 'login.php';
        });
    }

    var btnRegister = document.getElementById('btnRegister');
    if (btnRegister) {
        btnRegister.addEventListener('click', function () {
            window.location.href = 'register.php';
        });
    }
});
