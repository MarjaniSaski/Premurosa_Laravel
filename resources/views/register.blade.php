<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Premurosa Registrasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="flex min-h-screen bg-gray-100">
    <div class="flex-1 bg-pink-300 flex items-center justify-center text-center">
        <img src="{{ asset('assets/logoPremurosa.png') }}" alt="Premurosa Logo" class="max-w-xs md:max-w-lg">
    </div>
    <div class="flex-1 flex items-center justify-center bg-white p-6">
        <div class="w-full max-w-md">
            <h3 class="text-center text-2xl font-semibold mb-2">Daftar Akun Baru!</h3><br>
            <form id="registerForm" method="POST">
                @csrf
                <input type="text" name="first_name" class="w-full border px-3 py-2 rounded-lg mb-2" placeholder="Nama Depan" required>
                <input type="text" name="last_name" class="w-full border px-3 py-2 rounded-lg mb-2" placeholder="Nama Belakang" required>
                
                <select name="gender" class="w-full border px-3 py-2 rounded-lg mb-2" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Pria">Pria</option>
                    <option value="Wanita">Wanita</option>
                    <option value="Lainnya">Lainnya</option>
                </select>

                <input type="text" name="username" class="w-full border px-3 py-2 rounded-lg mb-2" placeholder="Username" required>
                <input type="email" name="email" class="w-full border px-3 py-2 rounded-lg mb-2" placeholder="Email" required>
                <input type="tel" name="phone" class="w-full border px-3 py-2 rounded-lg mb-2" placeholder="No Telepon" required>

                <div class="relative mb-2">
                    <input type="password" name="password" id="password" class="w-full border px-3 py-2 rounded-lg" placeholder="Kata Sandi" required>
                    <i id="togglePassword" class="fa-regular fa-eye absolute top-3 right-3 cursor-pointer text-gray-500"></i>
                </div>

                <select name="role" class="w-full border px-3 py-2 rounded-lg mb-4" required>
                    <option value="">-- Pilih Peran --</option>
                    <option value="admin">Admin</option>
                    <option value="buyer">Pembeli</option>
                </select>

                <button type="submit" class="bg-pink-400 hover:bg-pink-500 text-white w-full py-2 rounded-lg font-semibold">Daftar</button>
            </form>
            <div class="text-center mt-4 text-sm">
                Sudah punya akun?
                <a href="{{ url('/login') }}" class="text-pink-500 font-semibold hover:underline">Masuk</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("togglePassword").addEventListener("click", function () {
            const password = document.getElementById("password");
            password.type = password.type === "password" ? "text" : "password";
            this.classList.toggle("fa-eye-slash");
        });

        document.getElementById('registerForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch("{{ url('/register') }}", {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire('Berhasil!', data.message, 'success')
                        .then(() => window.location.href = '/login');
                } else {
                    Swal.fire('Gagal!', data.message, 'error');
                }
            })
            .catch(error => {
                console.error(error);
                Swal.fire('Kesalahan!', 'Terjadi kesalahan server.', 'error');
            });
        });
    </script>
</body>
</html>
