<?= $this->extend('layout/layout'); ?>

<?= $this->section('content'); ?>
<div class="w-full bg-gradient-to-br from-cyan-50 to-sky-200 min-h-screen p-4 sm:p-6 lg:p-8">
    <div class="max-w-7xl mx-auto">

        <div class="mb-8">
            <a href="<?= base_url('analisis') ?>" class="text-sky-600 hover:text-sky-800 mb-2 inline-block">&larr; Kembali ke Form Analisis</a>
            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-sky-600 to-cyan-500 bg-clip-text text-transparent pb-2">
                Hasil Analisis Clustering (K=<?= $k ?>)
            </h1>
            <p class="text-gray-600">
                Berikut adalah pola pengisian yang berhasil ditemukan dari data Anda.
            </p>
        </div>

        <div class="bg-gradient-to-r from-sky-500 to-cyan-500 p-6 rounded-xl shadow-lg mb-10 text-white">
            <form action="<?= base_url('analisis/simpan') ?>" method="post" class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <?= csrf_field() ?>

                <input type="hidden" name="jumlah_cluster" value="<?= esc($k) ?>">
                <input type="hidden" name="jumlah_data" value="<?= count($results['clustered_data']) ?>">
                <input type="hidden" name="hasil_summary" value='<?= esc(json_encode($results['cluster_summary'])) ?>'>
                <input type="hidden" name="detail_data" value='<?= esc(json_encode($results['clustered_data'])) ?>'>

                <div class="flex items-center">
                    <div class="hidden sm:block bg-white/20 p-3 rounded-full mr-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg">Simpan Hasil Analisis Ini</h3>
                        <p class="text-sm opacity-80">Jadikan hasil ini sebagai riwayat untuk perbandingan di masa depan.</p>
                    </div>
                </div>

                <button type="submit"
                    class="w-full sm:w-auto bg-amber-400 text-slate-900 font-bold py-3 px-6 rounded-lg 
                       hover:bg-amber-300 transition duration-300 shadow-md 
                       transform hover:scale-105 focus:outline-none focus:ring-2 
                       focus:ring-amber-300 focus:ring-opacity-75">
                    Arsipkan Hasil
                </button>
            </form>
        </div>

        <h2 class="text-2xl font-bold text-sky-800 mb-4">Persona Pola Pengisian</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <?php foreach ($results['cluster_summary'] as $cluster_id => $summary) : ?>
                <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-amber-400">
                    <h3 class="font-bold text-xl text-sky-800 mb-3"><?= $summary['cluster_name'] ?></h3>
                    <div class="space-y-3 text-sm text-gray-700">
                        <p><span class="font-semibold text-gray-800">Anggota:</span> <?= $summary['count'] ?> sesi</p>
                        <p><span class="font-semibold text-gray-800">Rata-rata Durasi:</span> <?= $summary['avg_duration'] ?> Jam</p>
                        <p><span class="font-semibold text-gray-800">Rata-rata Pengisian:</span> <?= $summary['avg_level'] ?> kWh</p>
                        <p><span class="font-semibold text-gray-800">Waktu Umum:</span> Jam <?= $summary['common_hour'] ?>:00</p>
                        <hr class="my-3">
                        <p class="text-xs italic">"<?= $summary['interpretation'] ?>"</p>
                        <div class="bg-sky-50 p-3 rounded-lg mt-3">
                            <p class="font-semibold text-sky-700 text-xs">💡 Rekomendasi Efisiensi:</p>
                            <p class="text-sky-900 text-xs"><?= $summary['recommendation'] ?></p>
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
                            <th class="px-6 py-3">Durasi (Jam)</th>
                            <th class="px-6 py-3">Tingkat (kWh)</th>
                            <th class="px-6 py-3">Lokasi</th>
                            <th class="px-6 py-3 text-center bg-amber-500">Cluster</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($results['clustered_data'] as $data) : ?>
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