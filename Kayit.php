<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Yeni Üyelik - LCW</title>
    <link rel="stylesheet" href="style.css" />
    <style>
     
        .register-page {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - var(--header-offset)); 
            padding: 40px 20px;
            background: #f4f4f4;
        }

        <!doctype html>
        <html lang="tr">
        <head>
            <meta charset="UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>Üye Ol - LCW</title>
            <link rel="stylesheet" href="style.css" />

            <style>
                body {
                    background: #f4f4f4;
                    font-family: Arial, sans-serif;
                }

                .register-page {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: calc(100vh - var(--header-offset));
                    padding: 40px 20px;
                }

                .register-container {
                    background: #ffffff;
                    padding: 40px;
                    border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                    width: 100%;
                    max-width: 500px;
                    text-align: center;
                }

                .register-container h2 {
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

                .input-group input[type="text"],
                .input-group input[type="email"],
                .input-group input[type="password"] {
                    width: 100%;
                    padding: 10px;
                    border: 1px solid #ddd;
                    border-radius: 4px;
                    font-size: 16px;
                    box-sizing: border-box;
                }

                .register-container .btn {
                    display: block;
                    width: 100%;
                    padding: 12px;
                    margin-top: 20px;
                    background: #007bff;
                    color: white;
                    border: none;
                    border-radius: 4px;
                    cursor: pointer;
                    text-align: center;
                    text-transform: uppercase;
                    font-weight: bold;
                    font-size: 16px;
                    transition: background 0.2s;
                }

                .register-container .btn:hover {
                    background: #0056b3;
                }

                .login-link {
                    display: block;
                    margin-top: 15px;
                    font-size: 14px;
                }

                .login-link a {
                    color: #007bff;
                    text-decoration: none;
                }

                .login-link a:hover {
                    text-decoration: underline;
                }
            </style>
        </head>

        <body>
            <?php include __DIR__ . '/includes/header.php'; ?>

            <section class="register-page">
                <div class="register-container">
                    <h2>HESAP OLUŞTURUN</h2>

                    <form action="#" method="POST">
                        <div class="input-group">
                            <label for="fullname">Adınız Soyadınız</label>
                            <input type="text" id="fullname" name="fullname" required />
                        </div>

                        <div class="input-group">
                            <label for="email">E-posta Adresiniz</label>
                            <input type="email" id="email" name="email" required />
                        </div>

                        <div class="input-group">
                            <label for="password">Şifreniz</label>
                            <input type="password" id="password" name="password" required />
                        </div>

                        <div class="input-group">
                            <label for="confirm_password">Şifrenizi Tekrar Girin</label>
                            <input type="password" id="confirm_password" name="confirm_password" required />
                        </div>

                        <button type="submit" class="btn">ÜYE OL</button>
                    </form>

                    <span class="login-link">Zaten hesabınız var mı? <a href="Giris.php">Giriş Yap</a></span>
                </div>
            </section>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const registerForm = document.querySelector('.register-container form');
                    const fullNameInput = document.getElementById('fullname');
                    const emailInput = document.getElementById('email');
                    const passwordInput = document.getElementById('password');
                    const confirmPasswordInput = document.getElementById('confirm_password');
                    if (!registerForm || !fullNameInput || !emailInput || !passwordInput || !confirmPasswordInput) return;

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

                    fullNameInput.addEventListener('blur', function() {
                        if (String(this.value || '').trim().length < 3) {
                            showError(this, 'Ad soyad en az 3 karakter olmalıdır.');
                        } else {
                            clearError(this);
                        }
                    });

                    emailInput.addEventListener('blur', function() {
                        if (!validateEmail(this.value)) {
                            showError(this, 'Geçerli bir e-posta adresi giriniz.');
                        } else {
                            clearError(this);
                        }
                    });

                    passwordInput.addEventListener('blur', function() {
                        if (String(this.value || '').length < 6) {
                            showError(this, 'Şifre en az 6 karakter olmalıdır.');
                        } else {
                            clearError(this);
                        }
                    });

                    confirmPasswordInput.addEventListener('blur', function() {
                        if (this.value !== passwordInput.value) {
                            showError(this, 'Şifreler eşleşmiyor.');
                        } else {
                            clearError(this);
                        }
                    });

                    registerForm.addEventListener('submit', function(e) {
                        e.preventDefault();

                        let isValid = true;
                        if (String(fullNameInput.value || '').trim().length < 3) {
                            showError(fullNameInput, 'Ad soyad en az 3 karakter olmalıdır.');
                            isValid = false;
                        }
                        if (!validateEmail(emailInput.value)) {
                            showError(emailInput, 'Geçerli bir e-posta adresi giriniz.');
                            isValid = false;
                        }
                        if (String(passwordInput.value || '').length < 6) {
                            showError(passwordInput, 'Şifre en az 6 karakter olmalıdır.');
                            isValid = false;
                        }
                        if (confirmPasswordInput.value !== passwordInput.value) {
                            showError(confirmPasswordInput, 'Şifreler eşleşmiyor.');
                            isValid = false;
                        }
                        if (!isValid) return;

                        const formData = new FormData(registerForm);

                        fetch('register_process.php', {
                            method: 'POST',
                            body: formData,
                            credentials: 'same-origin'
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (!data || !data.success) {
                                alert((data && data.message) ? data.message : 'Kayıt başarısız.');
                                return;
                            }
                            alert('Kayıt başarılı! Şimdi giriş yapabilirsiniz.');
                            window.location.href = 'Giris.php';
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
            // Phone validation helper (TR mobile format)

            function validatePhone(phone) {
