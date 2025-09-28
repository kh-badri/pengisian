<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | EV-Cluster Analysis</title>
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-cyan-50 to-sky-200">

    <div class="min-h-screen flex items-center justify-center p-4">

        <div class="grid grid-cols-1 lg:grid-cols-2 max-w-4xl w-full bg-white shadow-2xl rounded-2xl overflow-hidden">

            <div class="hidden lg:flex flex-col items-center justify-center p-12 bg-sky-600 text-white text-center">
                <div class="mb-6">

                </div>
                <h1 class="text-3xl font-bold mb-2">Aplikasi Pola Pengisian Kendaraan Listrik </h1>
                <p class="text-sky-100 max-w-sm">
                    Manfaatkan data pengisian kendaraan listrik untuk mendapatkan wawasan dan rekomendasi efisiensi terbaik.
                </p>
            </div>

            <div class="p-8 md:p-12">
                <div class="w-full max-w-sm mx-auto">
                    <div class="text-center mb-8">
                        <i class="fa-solid fa-charging-station fa-3x text-amber-400 mb-3"></i>
                        <h2 class="text-3xl font-bold text-sky-800">Login ke Akun Anda</h2>
                        <p class="text-gray-500 mt-1">Selamat datang kembali!</p>
                    </div>

                    <form action="<?= base_url('login') ?>" method="post" class="space-y-5">
                        <?= csrf_field(); ?>

                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                    <i class="fa-solid fa-user text-gray-400"></i>
                                </span>
                                <input type="text" id="username" name="username" required
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg 
                                              focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                                    placeholder="Masukkan username">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                    <i class="fa-solid fa-lock text-gray-400"></i>
                                </span>
                                <input type="password" id="password" name="password" required
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg 
                                              focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                                    placeholder="Masukkan password">
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-amber-400 text-sky-900 py-3 rounded-lg hover:bg-amber-500 
                                       transition-colors duration-300 font-bold shadow-lg hover:shadow-xl 
                                       transform hover:-translate-y-0.5">
                            Masuk
                        </button>

                        <div class="text-center pt-3">
                            <p class="text-gray-500 text-sm">
                                Belum punya akun?
                                <a href="<?= base_url('register') ?>" class="text-sky-600 hover:text-sky-800 font-medium hover:underline">
                                    Daftar di sini
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <?php if ($successMessage = session()->getFlashdata('success')): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= esc($successMessage, 'js') ?>',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                window.location.href = "<?= base_url('/') ?>";
            });
        </script>
    <?php endif; ?>

    <?php if ($errorMessage = session()->getFlashdata('error')): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '<?= esc($errorMessage, 'js') ?>'
            });
        </script>
    <?php endif; ?>
</body>

</html>