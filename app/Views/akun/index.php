<?= $this->extend('layout/layout'); ?>

<?= $this->section('content'); ?>
<div class="w-full bg-gradient-to-br from-cyan-50 to-sky-200 min-h-screen p-4 sm:p-6 lg:p-8">
    <div class="max-w-7xl mx-auto">

        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-sky-600 to-cyan-500 bg-clip-text text-transparent pb-2">
                Pengaturan Akun
            </h1>
            <p class="text-gray-600">
                Kelola informasi profil dan keamanan akun Anda di sini.
            </p>
        </div>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="flex items-center bg-green-100 text-green-800 p-4 mb-6 rounded-lg shadow-sm border border-green-200" role="alert">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <div><span class="font-bold">Berhasil!</span> <?= session()->getFlashdata('success'); ?></div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="flex items-start bg-red-50 text-red-700 p-3 mb-6 rounded-lg text-sm border border-red-200">
                <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <strong class="font-bold">Oops! Terjadi kesalahan:</strong>
                    <ul class="list-disc list-inside mt-1">
                        <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2">
                <div class="bg-white p-6 rounded-xl shadow-lg h-full border border-t-4 border-t-sky-500">
                    <h2 class="text-xl font-semibold mb-6 text-sky-800">Informasi Profil</h2>
                    <form action="<?= base_url('akun/update_profil') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6 mb-6">
                            <img class="h-24 w-24 rounded-full object-cover border-4 border-amber-400" src="<?= base_url('/uploads/foto_profil/' . $user['foto']) ?>" alt="Foto Profil">
                            <div>
                                <label for="foto" class="block text-sm font-medium text-gray-700">Ganti Foto Profil</label>
                                <input type="file" name="foto" id="foto" class="mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 transition">
                                <p class="text-xs text-gray-500 mt-1">PNG, JPG, JPEG (MAX. 1MB)</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                                <input type="text" id="username" value="<?= esc($user['username']) ?>" class="w-full px-4 py-3 mt-1 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" disabled>
                                <p class="text-xs text-gray-500 mt-1">Username tidak dapat diubah.</p>
                            </div>
                            <div>
                                <label for="nama_lengkap" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" value="<?= esc($user['nama_lengkap']) ?>" class="w-full px-4 py-3 mt-1 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 transition">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="email" id="email" value="<?= esc($user['email']) ?>" class="w-full px-4 py-3 mt-1 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 transition">
                            </div>
                        </div>

                        <button type="submit" class="w-full mt-6 py-3 bg-sky-500 text-white font-bold rounded-lg hover:bg-sky-600 transition duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">Simpan Perubahan Profil</button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-lg h-full border border-t-4 border-t-amber-400">
                    <h2 class="text-xl font-semibold mb-6 text-sky-800">Keamanan Akun</h2>
                    <form action="<?= base_url('akun/update_sandi') ?>" method="post" class="space-y-4">
                        <?= csrf_field() ?>
                        <div>
                            <label for="password_lama" class="block text-sm font-medium text-gray-700">Password Lama</label>
                            <input type="password" name="password_lama" id="password_lama" class="w-full px-4 py-3 mt-1 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 transition" required>
                        </div>
                        <div>
                            <label for="password_baru" class="block text-sm font-medium text-gray-700">Password Baru</label>
                            <input type="password" name="password_baru" id="password_baru" class="w-full px-4 py-3 mt-1 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 transition" required>
                        </div>
                        <div>
                            <label for="konfirmasi_password" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                            <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="w-full px-4 py-3 mt-1 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 transition" required>
                        </div>
                        <button type="submit" class="w-full mt-4 py-3 bg-amber-400 text-sky-900 font-bold rounded-lg hover:bg-amber-500 transition duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">Ubah Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if (session()->getFlashdata('success')) : ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= session()->getFlashdata('success') ?>',
                timer: 2500,
                showConfirmButton: false
            });
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')) : ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                html: '<ul class="text-left list-disc list-inside"><?php foreach (session()->getFlashdata('errors') as $error) : ?><li><?= esc($error) ?></li><?php endforeach ?></ul>',
            });
        <?php endif; ?>
    });
</script>
<?= $this->endSection(); ?>