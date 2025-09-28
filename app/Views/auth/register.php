<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | EV-Cluster Analysis</title>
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
                <h1 class="text-3xl font-bold mb-2">Bergabung dengan Komunitas</h1>
                <p class="text-sky-100 max-w-sm">
                    Daftarkan akun Anda untuk mulai menganalisis, menemukan pola, dan berkontribusi pada efisiensi ekosistem kendaraan listrik.
                </p>
            </div>

            <div class="p-8 md:p-12">
                <div class="w-full max-w-sm mx-auto">
                    <div class="text-center mb-6">
                        <i class="fa-solid fa-user-plus fa-3x text-amber-400 mb-3"></i>
                        <h2 class="text-3xl font-bold text-sky-800">Buat Akun Baru</h2>
                        <p class="text-gray-500 mt-1">Hanya butuh beberapa detik.</p>
                    </div>

                    <?php $validation = \Config\Services::validation(); ?>
                    <?php if ($validation->getErrors()): ?>
                        <div class="flex items-start bg-red-50 text-red-700 p-3 mb-4 rounded-lg text-sm border border-red-200">
                            <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <strong class="font-bold">Oops! Terjadi kesalahan:</strong>
                                <ul class="list-disc list-inside mt-1">
                                    <?php foreach ($validation->getErrors() as $error) : ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('register') ?>" method="post" class="space-y-4">
                        <?= csrf_field(); ?>

                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                    <i class="fa-solid fa-user text-gray-400"></i>
                                </span>
                                <input type="text" id="username" name="username" required value="<?= old('username') ?>"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 transition"
                                    placeholder="Pilih username unik">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                    <i class="fa-solid fa-lock text-gray-400"></i>
                                </span>
                                <input type="password" id="password" name="password" required
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 transition"
                                    placeholder="Minimal 8 karakter">
                            </div>
                        </div>

                        <div>
                            <label for="password_confirm" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                    <i class="fa-solid fa-check-double text-gray-400"></i>
                                </span>
                                <input type="password" id="password_confirm" name="password_confirm" required
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 transition"
                                    placeholder="Ulangi password di atas">
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-amber-400 text-sky-900 py-3 rounded-lg hover:bg-amber-500 transition-colors duration-300 font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            Daftar Akun
                        </button>

                        <div class="text-center pt-3">
                            <p class="text-gray-500 text-sm">
                                Sudah punya akun?
                                <a href="<?= base_url('login') ?>" class="text-sky-600 hover:text-sky-800 font-medium hover:underline">
                                    Login di sini
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</body>

</html>