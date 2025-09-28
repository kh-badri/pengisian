<?= $this->extend('layout/layout'); // Sesuaikan dengan layout utama Anda 
?>

<?= $this->section('content'); ?>

<div class="w-full bg-gradient-to-br from-cyan-50 to-sky-200 min-h-screen p-4 sm:p-6 lg:p-8">
    <div class="max-w-7xl mx-auto">

        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-sky-600 to-cyan-500 bg-clip-text text-transparent pb-2">
                Dataset Pengisian Kendaraan Listrik
            </h1>
            <p class="text-gray-600">
                Impor dan kelola data Anda untuk dianalisis lebih lanjut.
            </p>
        </div>

        <?php if ($session->getFlashdata('success')) : ?>
            <div class="flex items-center bg-green-100 text-green-800 p-4 mb-6 rounded-lg shadow-sm border border-green-200" role="alert">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <span class="font-bold">Berhasil!</span> <?= $session->getFlashdata('success'); ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($session->getFlashdata('error')) : ?>
            <div class="flex items-center bg-red-100 text-red-800 p-4 mb-6 rounded-lg shadow-sm border border-red-200" role="alert">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <span class="font-bold">Gagal!</span> <?= $session->getFlashdata('error'); ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-lg h-full border border-gray-100 flex flex-col">
                    <div class="flex-grow">
                        <h2 class="text-xl font-semibold text-sky-800 mb-2">📥 Import Dataset</h2>
                        <p class="text-gray-500 text-sm mb-4">
                            Pastikan header kolom di file CSV Anda adalah: <br>
                            <code class="text-xs bg-gray-100 p-1 rounded-md">waktu_pengisian, durasi_pengisian, tingkat_pengisian, lokasi_pengisian</code>
                        </p>

                        <form action="<?= base_url('dataset/import') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field(); ?>

                            <div class="mt-4">
                                <label for="csv_file" class="flex flex-col items-center justify-center w-full h-48 border-2 border-sky-300 border-dashed rounded-lg cursor-pointer bg-sky-50 hover:bg-sky-100 transition">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <p class="mb-2 text-sm text-sky-700"><span class="font-semibold">Klik untuk memilih</span> atau seret file</p>
                                        <p class="text-xs text-gray-500">Hanya file .CSV</p>
                                    </div>
                                    <input id="csv_file" name="csv_file" type="file" class="hidden" accept=".csv" required />
                                </label>
                            </div>

                            <button type="submit" class="w-full mt-6 bg-amber-400 text-slate-900 font-bold py-3 px-6 rounded-lg hover:bg-amber-500 transition duration-300 shadow-md transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-opacity-50">
                                Proses & Simpan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-6 flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-sky-800">📄 Data Tersimpan</h2>
                        <?php if (!empty($datasets)) : // Tampilkan tombol hanya jika ada data 
                        ?>
                            <a href="<?= base_url('dataset/hapusSemua') ?>"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus seluruh data? Aksi ini tidak dapat dibatalkan.')"
                                class="flex items-center justify-center text-sm font-bold text-white 
          bg-red-600 hover:bg-red-700 
          py-2 px-4 rounded-lg shadow-md hover:shadow-lg 
          transition-all duration-300 transform hover:scale-105">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Hapus Semua
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-white uppercase bg-sky-500">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Waktu Pengisian</th>
                                    <th scope="col" class="px-6 py-3">Durasi (Jam)</th>
                                    <th scope="col" class="px-6 py-3">Tingkat Pengisian (kWh)</th>
                                    <th scope="col" class="px-6 py-3">Lokasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if (empty($datasets)) : ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-12 text-gray-500">
                                            Data masih kosong. Silakan import dari form di samping.
                                        </td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($datasets as $data) : ?>
                                        <tr class="hover:bg-sky-50 transition">
                                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                                <?= date('d M Y, H:i', strtotime($data['waktu_pengisian'])); ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <?= $data['durasi_pengisian']; ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <?= $data['tingkat_pengisian']; ?>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="px-3 py-1 text-xs font-semibold text-amber-800 bg-amber-100 rounded-full">
                                                    <?= $data['lokasi_pengisian']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection(); ?>