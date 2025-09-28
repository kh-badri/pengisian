<?= $this->extend('layout/layout'); ?>

<?= $this->section('content'); ?>

<style>
    /* Keyframes untuk animasi naik-turun (float) */
    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-12px);
        }
    }

    /* Keyframes untuk animasi mengetik & menghapus */
    @keyframes typing-erase {
        0% {
            width: 0;
        }

        40% {
            width: 100%;
        }

        /* Durasi mengetik */
        60% {
            width: 100%;
        }

        /* Jeda sebelum menghapus */
        90% {
            width: 0;
        }

        /* Durasi menghapus */
        100% {
            width: 0;
        }
    }

    /* Keyframes untuk kursor berkedip */
    @keyframes blink-caret {

        from,
        to {
            border-color: transparent;
        }

        50% {
            border-color: white;
        }
    }

    /* Keyframes untuk kartu statistik yang muncul */
    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Menerapkan animasi ke class */
    .animate-float {
        animation: float 4s ease-in-out infinite;
    }

    .animate-typing-erase {
        animation: typing-erase 5s steps(30, end) infinite, blink-caret .75s step-end infinite;
    }

    .animate-fade-in-up {
        animation: fade-in-up 0.8s ease-out forwards;
        opacity: 0;
        /* Mulai dari transparan */
    }
</style>

<div class="w-full bg-gradient-to-br from-cyan-50 to-sky-200 min-h-screen p-4 sm:p-6 lg:p-8">
    <div class="max-w-7xl mx-auto">

        <div class="relative bg-gradient-to-r from-sky-500 to-cyan-500 rounded-2xl shadow-2xl p-8 md:p-12 overflow-hidden mb-10 text-center sm:text-left">
            <div class="relative z-20">
                <div class="flex flex-col items-center sm:items-start">
                    <div class="inline-block">
                        <h1 class="text-3xl md:text-5xl font-bold text-white mb-3">
                            Selamat Datang!
                        </h1>
                    </div>
                    <div class="h-8 mt-2">
                        <p id="dynamic-text" class="text-white/80 text-lg overflow-hidden whitespace-nowrap border-r-4 border-r-white"></p>
                    </div>
                </div>
            </div>
            <div class="absolute top-0 left-0 w-full h-full opacity-20">
                <div class="absolute top-1/4 left-1/4 w-3/4 h-3/4 bg-gradient-to-tr from-white to-transparent rounded-full -translate-x-1/2 -translate-y-1/2"></div>
            </div>
        </div>

        <div class="hidden lg:grid grid-cols-3 gap-8 items-center mb-10">
            <div class="animate-float">
                <img src="<?= base_url('public/gambar1.png') ?>" alt="Mobil Listrik" class="w-[250px] h-auto mx-auto">
            </div>
            <div class="animate-float" style="animation-delay: 1.5s;">
                <img src="<?= base_url('/public/gambar3.png') ?>" alt="Pengisian Energi" class="w-[250px] h-auto mx-auto">
            </div>
            <div class="animate-float" style="animation-delay: 1.5s;">
                <img src="<?= base_url('/public/gambar2.png') ?>" alt="Pengisian Energi" class="w-[250px] h-auto mx-auto">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 animate-fade-in-up" style="animation-delay: 0.1s;">
                <div class="flex items-center">
                    <div class="bg-sky-100 text-sky-600 p-3 rounded-full mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Total Sesi Pengisian</p>
                        <p class="text-2xl font-bold text-gray-800"><?= number_format($total_sesi) ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 animate-fade-in-up" style="animation-delay: 0.2s;">
                <div class="flex items-center">
                    <div class="bg-sky-100 text-sky-600 p-3 rounded-full mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Analisis Tersimpan</p>
                        <p class="text-2xl font-bold text-gray-800"><?= number_format($total_analisis) ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 animate-fade-in-up" style="animation-delay: 0.3s;">
                <div class="flex items-center">
                    <div class="bg-sky-100 text-sky-600 p-3 rounded-full mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Durasi Rata-rata</p>
                        <p class="text-2xl font-bold text-gray-800"><?= $avg_duration ?> <span class="text-lg font-medium">menit</span></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 animate-fade-in-up" style="animation-delay: 0.4s;">
                <div class="flex items-center">
                    <div class="bg-amber-100 text-amber-600 p-3 rounded-full mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Lokasi Terpopuler</p>
                        <p class="text-2xl font-bold text-gray-800"><?= esc($popular_location) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const dynamicText = document.getElementById('dynamic-text');
    const phrases = [
        "Analisis pola pengisian.",
        "Temukan efisiensi terbaik.",
        "Lihat tren penggunaan.",
        "Optimalkan masa depan EV."
    ];
    let phraseIndex = 0;

    function updateText() {
        dynamicText.textContent = phrases[phraseIndex];
        // Tambahkan class animasi
        dynamicText.classList.add('animate-typing-erase');

        // Pindah ke frasa berikutnya
        phraseIndex = (phraseIndex + 1) % phrases.length;
    }

    // Fungsi untuk me-reset animasi saat selesai
    dynamicText.addEventListener('animationend', () => {
        dynamicText.classList.remove('animate-typing-erase');
    });

    // Panggil updateText() setiap 5.2 detik (durasi animasi + sedikit jeda)
    setInterval(updateText, 5200);

    // Panggil sekali di awal setelah halaman dimuat
    document.addEventListener('DOMContentLoaded', updateText);
</script>

<?= $this->endSection(); ?>