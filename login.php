<?php
// Cek jika terdapat parameter 'pesan' di URL, tampilkan alert sesuai isinya
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'register_berhasil') {
        echo "<script>alert('Registrasi berhasil! Silakan login.');</script>";
    } elseif ($_GET['pesan'] == 'logout') {
        echo "<script>alert('Logout berhasil!');</script>";
    } elseif ($_GET['pesan'] == 'gagal') {
        echo "<script>alert('Login gagal! Username atau password salah.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- CSS login terpisah -->
    <link rel="stylesheet" href="login.css">
    <meta charset="UTF-8">
    <title>Login Perpusku</title>
</head>
<body>
    <!-- Overlay blur gelap di seluruh halaman -->
    <div class="overlay"></div>

    <!-- Kontainer form login -->
    <div class="form-container">
        <h2>Login Perpusku</h2>

        <!-- Form login -->
        <form method="POST" action="login_process.php" id="login-form" style="display: flex; flex-direction: column; align-items: center;">
            <!-- Input Username -->
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required
                       oninvalid="this.setCustomValidity('Silakan isi username Anda')"
                       oninput="this.setCustomValidity('')">
                <span class="error-message">Username wajib diisi</span>
            </div>
            
            <!-- Input Password -->
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required
                       oninvalid="this.setCustomValidity('Silakan isi password Anda')"
                       oninput="this.setCustomValidity('')">
                <span class="error-message">Password wajib diisi</span>
            </div>
            
            <!-- Tombol Login -->
            <div class="button-container">
                <button type="submit" class="login-btn">Login</button>
            </div>

            <!-- Link ke halaman pendaftaran -->
            <p>Belum punya akun? <a href="register.php" style="color: #fff; text-decoration: underline;">Daftar di sini</a></p>
        </form>
    </div>

    <!-- Elemen AI Sidebar -->
    <div class="ai-overlay" id="ai-overlay"></div>

    <!-- Tombol kecil di pojok kanan atas untuk membuka sidebar AI -->
    <div class="ai-icon" id="ai-toggle">
        <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/ChatGPT_logo.svg" alt="AI">
    </div>

    <!-- Sidebar obrolan AI -->
    <div class="ai-sidebar" id="ai-sidebar">
        <!-- Logo ChatGPT -->
        <div class="chatgpt-logo">
            <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/ChatGPT_logo.svg" alt="ChatGPT">
        </div>

        <!-- Tempat pesan obrolan akan muncul -->
        <div class="ai-messages" id="chat-box"></div>

        <!-- Form input pertanyaan ke AI -->
        <form class="ai-form" id="ai-form">
            <div class="input-group" style="width: 100%;">
                <input type="text" id="user-input" placeholder="Tanyakan sesuatu..." required
                       oninvalid="this.setCustomValidity('Silakan ketik pertanyaan Anda')"
                       oninput="this.setCustomValidity('')">
                <span class="error-message" style="color: #ff6b6b; margin-left: 10px;">Pertanyaan tidak boleh kosong</span>
            </div>
            <button type="submit">Kirim</button>
        </form>
    </div>

    <script>
        // Jalankan skrip saat DOM sudah siap
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');

            // Validasi untuk semua input yang wajib diisi
            forms.forEach(form => {
                const requiredInputs = form.querySelectorAll('input[required]');

                // Event input untuk validasi real-time
                requiredInputs.forEach(input => {
                    input.addEventListener('input', function() {
                        this.style.borderColor = this.checkValidity() ? '' : '#ff4757';
                        const errorMsg = this.nextElementSibling;
                        if (errorMsg && errorMsg.classList.contains('error-message')) {
                            errorMsg.style.display = this.checkValidity() ? 'none' : 'block';
                        }
                    });
                });

                // Validasi saat form disubmit
                form.addEventListener('submit', function(e) {
                    let isValid = true;

                    requiredInputs.forEach(input => {
                        if (!input.value.trim()) {
                            isValid = false;
                            input.style.borderColor = '#ff4757';
                            const errorMsg = input.nextElementSibling;
                            if (errorMsg && errorMsg.classList.contains('error-message')) {
                                errorMsg.style.display = 'block';
                            }
                            input.setCustomValidity('Harap lengkapi bidang ini');
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();
                        // Efek shake jika ada input kosong
                        requiredInputs.forEach(input => {
                            if (!input.value.trim()) {
                                input.classList.add('shake');
                                setTimeout(() => input.classList.remove('shake'), 300);
                            }
                        });
                    }
                });
            });

            // -------- AI Sidebar Logic --------
            const toggleBtn = document.getElementById('ai-toggle');
            const sidebar = document.getElementById('ai-sidebar');
            const aiForm = document.getElementById('ai-form');
            const chatBox = document.getElementById('chat-box');
            const input = document.getElementById('user-input');
            const overlay = document.getElementById('ai-overlay');

            // Tampilkan sidebar saat tombol AI diklik
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.add('active');
                overlay.style.display = 'block';
                toggleBtn.style.display = 'none';
                input.focus();
            });

            // Tutup sidebar jika klik di luar area sidebar
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                overlay.style.display = 'none';
                toggleBtn.style.display = 'block';
            });

            // Kirim pesan ke AI saat form dikirim
            aiForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const userInput = input.value.trim();

                // Validasi input kosong
                if (!userInput) {
                    input.setCustomValidity('Silakan ketik pertanyaan Anda');
                    input.reportValidity();
                    input.style.borderColor = '#ff4757';
                    input.nextElementSibling.style.display = 'block';
                    return;
                }

                // Tampilkan pesan pengguna di chat
                chatBox.innerHTML += `<div><strong>Kamu:</strong> ${userInput}</div>`;
                input.value = '';
                chatBox.scrollTop = chatBox.scrollHeight;

                // Kirim ke backend dan tampilkan respon AI
                try {
                    const response = await fetch('ai_handler.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ message: userInput })
                    });

                    const data = await response.json();
                    const formattedReply = data.reply.replace(/\n/g, '<br>');
                    chatBox.innerHTML += `<div><strong>AI:</strong> ${formattedReply}</div>`;
                    chatBox.scrollTop = chatBox.scrollHeight;
                } catch (error) {
                    chatBox.innerHTML += `<div><strong>AI:</strong> Terjadi kesalahan saat menghubungi server.</div>`;
                    chatBox.scrollTop = chatBox.scrollHeight;
                }
            });

            // ESC untuk menutup sidebar
            document.addEventListener('keydown', (e) => {
                if (sidebar.classList.contains('active') && e.key === 'Escape') {
                    sidebar.classList.remove('active');
                    overlay.style.display = 'none';
                    toggleBtn.style.display = 'block';
                }
            });
        });
    </script>
</body>
</html>

<!-- Debug/Info lokal -->
<!-- http://localhost/perpusku/login.php -->
<!-- netstat -a -n -o | findstr :3306 -->
