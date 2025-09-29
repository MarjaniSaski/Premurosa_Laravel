<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Premurosa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="flex min-h-screen bg-gray-100 font-sans">

    <div class="flex-1 bg-pink-300 flex items-center justify-center text-center">
        <img src="{{ asset('assets/logoPremurosa.png') }}" alt="Logo" class="max-w-xs md:max-w-lg">
    </div>

    <div class="flex-1 flex items-center justify-center bg-white p-6">
        <div class="w-full max-w-md">
            <h3 class="text-xl font-semibold mb-1">Selamat Datang di</h3>
            <h3 class="text-2xl font-semibold mb-6">Premurosa Clothes!</h3>

            <form id="loginForm" class="space-y-4">
                <input type="text" name="username" placeholder="Username" required class="w-full border px-3 py-2 rounded-lg">
                
                <div class="relative">
                    <input type="password" name="password" id="password" placeholder="Kata Sandi" required class="w-full border px-3 py-2 rounded-lg">
                    <i id="togglePassword" class="fa-regular fa-eye absolute top-3 right-3 cursor-pointer text-gray-500"></i>
                </div>

                <select name="role" required class="w-full border px-3 py-2 rounded-lg text-gray-500">
                    <option value="" disabled selected>Pilih Peran</option>
                    <option value="admin">Admin</option>
                    <option value="buyer">Pembeli</option>
                </select>

                <button type="submit" class="bg-pink-400 hover:bg-pink-500 text-white w-full py-2 rounded-lg font-semibold">
                    Masuk
                </button>
            </form>

            <div class="text-center mt-4 text-sm">
                Belum punya akun? 
                <!-- Perubahan link ke halaman register -->
                <a href="{{ route('register.form') }}" class="text-pink-500 font-semibold hover:underline">Daftar</a>
            </div>
        </div>
    </div>

    <script>
        // Toggle show password
        document.getElementById("togglePassword").addEventListener("click", function () {
            const password = document.getElementById("password");
            const type = password.type === "password" ? "text" : "password";
            password.type = type;
            this.classList.toggle("fa-eye-slash");
        });

        // Handle form submit
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch("{{ url('/login') }}", {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire('Berhasil!', 'Login sukses.', 'success')
                        .then(() => {
                            if (data.role === 'admin') {
                                window.location.href = '/admin/dashboard';
                            } else {
                                window.location.href = '/user/indexuser';
                            }
                        });
                } else {
                    Swal.fire('Gagal!', data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error!', 'Terjadi kesalahan server.', 'error');
            });
        });
    </script>

</body>
</html>
