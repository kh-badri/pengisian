<?= $this->extend('layout/layout'); ?>

<?= $this->section('content'); ?>
<div class="w-full bg-gradient-to-br from-cyan-50 to-sky-200 min-h-screen p-4 sm:p-6 lg:p-8">
    <div class="max-w-7xl mx-auto">

        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-sky-600 to-cyan-500 bg-clip-text text-transparent pb-2">
                Riwayat Analisis
            </h1>
            <p class="text-gray-600">
                Lihat kembali semua hasil analisis clustering yang pernah Anda simpan.
            </p>
        </div>

        <?php if ($session->getFlashdata('success')) : ?>
            <div class="flex items-center bg-green-100 text-green-800 p-4 mb-6 rounded-lg shadow-sm border border-green-200" role="alert">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <div><span class="font-bold">Berhasil!</span> <?= $session->getFlashdata('success'); ?></div>
            </div>
        <?php endif; ?>

        <div class="space-y-6">
            <?php if (empty($history)) : ?>
                <div class="text-center bg-white p-12 rounded-xl shadow-md">
                    <p class="text-gray-500">Belum ada riwayat analisis yang tersimpan.</p>
                </div>
            <?php else : ?>
                <?php foreach ($history as $item) : ?>
                    <div class="bg-white p-5 rounded-xl shadow-lg border border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="flex items-center">
                            <div class="bg-sky-100 text-sky-600 p-4 rounded-lg mr-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Analisis #<?= $item['id'] ?></p>
                                <p class="font-bold text-lg text-gray-800">
                                    <?= date('d F Y, H:i', strtotime($item['tanggal_analisis'])) ?>
                                </p>
                                <p class="text-sm text-gray-600 mt-1">
                                    Cluster: <span class="font-semibold"><?= $item['jumlah_cluster'] ?></span> |
                                    Data: <span class="font-semibold"><?= $item['jumlah_data'] ?> baris</span>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="<?= base_url('history/' . $item['id']) ?>" class="bg-amber-400 text-slate-900 font-bold py-2 px-5 rounded-lg hover:bg-amber-500 transition shadow">
                                Lihat Detail
                            </a>
                            <form action="<?= base_url('history/delete/' . $item['id']) ?>" method="post" onsubmit="return confirm('Anda yakin ingin menghapus riwayat ini?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-200 hover:text-red-800 transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>