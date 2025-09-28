<?= $this->extend('layout/layout'); ?>

<?= $this->section('content'); ?>
<div class="w-full bg-gradient-to-br from-cyan-50 to-sky-200 min-h-screen p-4 sm:p-6 lg:p-8">
    <div class="max-w-4xl mx-auto">

        <div class="mb-8 text-center">
            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-sky-600 to-cyan-500 bg-clip-text text-transparent pb-2">
                Analisis Pola Pengisian
            </h1>
            <p class="text-gray-600">
                Gunakan metode K-Means Clustering untuk menemukan pola tersembunyi dari data pengisian.
            </p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="flex items-center bg-red-100 text-red-800 p-4 mb-6 rounded-lg shadow-sm border border-red-200" role="alert">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <span class="font-bold">Gagal!</span> <?= session()->getFlashdata('error'); ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
            <form action="<?= base_url('analisis/proses') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-6">
                    <label for="jumlah_cluster" class="block mb-2 text-lg font-medium text-sky-800">Tentukan Jumlah Cluster (K)</label>
                    <p class="text-sm text-gray-500 mb-3">Jumlah cluster akan menentukan berapa banyak kelompok pola yang ingin Anda temukan. Angka 3 atau 4 biasanya merupakan awal yang baik.</p>
                    <input type="number" id="jumlah_cluster" name="jumlah_cluster" class="bg-sky-50 border border-sky-300 text-gray-900 text-sm rounded-lg focus:ring-amber-500 focus:border-amber-500 block w-full p-3" placeholder="Contoh: 3" required min="2" value="3">
                </div>
                <button type="submit" class="w-full text-center bg-amber-400 text-slate-900 font-bold py-3 px-6 rounded-lg hover:bg-amber-500 transition duration-300 shadow-md transform hover:scale-105">
                    🚀 Lakukan Analisis
                </button>
            </form>
        </div>

    </div>
</div>
<?= $this->endSection(); ?>