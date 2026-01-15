<!doctype html>
<!-- Login page (UI + client-side validation + login request) -->
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Giriş Yap - LCW</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        .login-page {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - var(--header-offset));
            padding: 40px 20px;
            background: #f4f4f4;
        }

        .login-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-container h2 {
            font-size: 24px;
            margin-bottom: 25px;
            color: #333;
            font-weight: bold;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #555;
            font-weight: 500;
        }

        .input-group input[type="email"],
        .input-group input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }

        .login-container .btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            text-align: center;
            text-transform: uppercase;
            font-weight: bold;
            text-shadow: none;
            transition: background 0.2s;
        }

        .login-container .btn:hover {
            background: #0056b3;
        }

        .register-link {
            display: block;
            margin-top: 15px;
            font-size: 14px;
        }

        .register-link a {
            color: #007bff;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <section class="login-page">
        <div class="login-container">
            <h2>HESABINIZA GİRİŞ YAPIN</h2>

            <form action="#" method="POST">
                <div class="input-group">
                    <label for="email">E-posta Adresiniz</label>
                    <input type="email" id="email" name="email" required />
                </div>

                <div class="input-group">
                    <label for="password">Şifreniz</label>
                    <input type="password" id="password" name="password" required />
                </div>

                <button type="submit" class="btn">GİRİŞ YAP</button>
            </form>

            <span class="register-link">Hesabınız yok mu? <a href="Kayit.php">Üye Ol</a></span>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Basic form wiring
            const loginForm = document.querySelector('.login-container form');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            if (!loginForm || !emailInput || !passwordInput) return;

            // Lightweight input validation helpers
            function validateEmail(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(email || '').trim());
            }

            function showError(input, message) {
                const inputGroup = input.parentElement;
                let errorElement = inputGroup.querySelector('.error-message');
                if (!errorElement) {
                    errorElement = document.createElement('span');
                    errorElement.className = 'error-message';
                    errorElement.style.color = 'red';
                    errorElement.style.fontSize = '12px';
                    errorElement.style.marginTop = '5px';
                    errorElement.style.display = 'block';
                    inputGroup.appendChild(errorElement);
                }
                errorElement.textContent = message;
                input.style.borderColor = 'red';
            }

            function clearError(input) {
                const inputGroup = input.parentElement;
                const errorElement = inputGroup.querySelector('.error-message');
                if (errorElement) errorElement.remove();
                input.style.borderColor = '#ddd';
            }

            emailInput.addEventListener('blur', function() {
                // Inline validation feedback
                if (!validateEmail(this.value)) {
                    showError(this, 'Geçerli bir e-posta adresi giriniz.');
                } else {
                    clearError(this);
                }
            });

            passwordInput.addEventListener('blur', function() {
                if (!this.value) {
                    showError(this, 'Şifrenizi giriniz.');
                } else {
                    clearError(this);
                }
            });

            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();

                let isValid = true;
                if (!validateEmail(emailInput.value)) {
                    showError(emailInput, 'Geçerli bir e-posta adresi giriniz.');
                    isValid = false;
                }
                if (!passwordInput.value) {
                    showError(passwordInput, 'Şifrenizi giriniz.');
                    isValid = false;
                }
                if (!isValid) return;

                // Submit credentials and create a session
                const formData = new FormData(loginForm);

                fetch('login_process.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                })
                .then(res => res.json())
                .then(data => {
                    if (!data || !data.success) {
                        alert((data && data.message) ? data.message : 'Giriş başarısız.');
                        return;
                    }

                    if (data.user) {
                        localStorage.setItem('currentUser', JSON.stringify(data.user));
                    }
                    alert('Giriş başarılı!');
                    window.location.href = 'index.php';
                })
                .catch(() => {
                    alert('Sunucuya bağlanılamadı. Lütfen tekrar deneyin.');
                });
            });
        });
    </script>

    <script src="scripts/header-state.js"></script>
    <script src="bebek-mega.js"></script>
</body>
</html>

