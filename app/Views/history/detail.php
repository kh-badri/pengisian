<?= $this->extend('layout/layout'); ?>

<?= $this->section('content'); ?>
<div class="w-full bg-gradient-to-br from-cyan-50 to-sky-200 min-h-screen p-4 sm:p-6 lg:p-8">
    <div class="max-w-7xl mx-auto">

        <div class="mb-8">
            <a href="<?= base_url('history') ?>" class="text-sky-600 hover:text-sky-800 mb-2 inline-block">&larr; Kembali ke Daftar Riwayat</a>
            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-sky-600 to-cyan-500 bg-clip-text text-transparent pb-2">
                Detail Riwayat #<?= $history_item['id'] ?>
            </h1>
            <p class="text-gray-600">
                Analisis dilakukan pada <?= date('d F Y, H:i', strtotime($history_item['tanggal_analisis'])) ?> dengan K=<?= $history_item['jumlah_cluster'] ?>.
            </p>
        </div>

        <h2 class="text-2xl font-bold text-sky-800 mb-4">Ringkasan Pola Pengisian</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <?php foreach ($summary as $cluster_id => $sum) : ?>
                <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-amber-400">
                    <h3 class="font-bold text-xl text-sky-800 mb-3"><?= $sum['cluster_name'] ?></h3>
                    <div class="space-y-3 text-sm text-gray-700">
                        <p><span class="font-semibold text-gray-800">Anggota:</span> <?= $sum['count'] ?> sesi</p>
                        <p><span class="font-semibold text-gray-800">Rata-rata Durasi:</span> <?= $sum['avg_duration'] ?> menit</p>
                        <p><span class="font-semibold text-gray-800">Rata-rata Pengisian:</span> <?= $sum['avg_level'] ?> kWh</p>
                        <p><span class="font-semibold text-gray-800">Waktu Umum:</span> Jam <?= $sum['common_hour'] ?>:00</p>
                        <hr class="my-3">
                        <p class="text-xs italic">"<?= $sum['interpretation'] ?>"</p>
                        <div class="bg-sky-50 p-3 rounded-lg mt-3">
                            <p class="font-semibold text-sky-700 text-xs">💡 Rekomendasi Efisiensi:</p>
                            <p class="text-sky-900 text-xs"><?= $sum['recommendation'] ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2 class="text-2xl font-bold text-sky-800 mb-4">Detail Data Hasil Clustering</h2>
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-white uppercase bg-sky-500">
                        <tr>
                            <th class="px-6 py-3">Waktu Pengisian</th>
                            <th class="px-6 py-3">Durasi (Menit)</th>
                            <th class="px-6 py-3">Tingkat (kWh)</th>
                            <th class="px-6 py-3">Lokasi</th>
                            <th class="px-6 py-3 text-center bg-amber-500">Cluster</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($details as $data) : ?>
                            <tr class="hover:bg-sky-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap"><?= date('d M Y, H:i', strtotime($data['waktu_pengisian'])); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= number_format($data['durasi_pengisian'], 2, ',', '.') ?></td>
                                <td class="px-6 py-4 whitespace-nowrap"><?= number_format($data['tingkat_pengisian'], 2, ',', '.') ?></td>
                                <td class="px-6 py-4"><?= $data['lokasi_pengisian'] ?></td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 text-xs font-bold text-sky-800 bg-sky-100 rounded-full">
                                        <?= $data['cluster'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection(); ?>