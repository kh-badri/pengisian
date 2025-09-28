<div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-20 hidden md:hidden"></div>

<aside id="sidebar"
    class="bg-gradient-to-r from-sky-500 to-cyan-500 text-sky-100 w-64 min-h-screen flex flex-col fixed inset-y-0 left-0 z-30
              transform -translate-x-full md:relative md:translate-x-0
              transition-transform duration-300 ease-in-out shadow-lg">

    <div class="flex items-center justify-center p-6 border-b border-sky-700/50">
        <i class="fa-solid fa-charging-station fa-2x text-amber-400"></i>
        <h1 class="text-2xl font-bold tracking-wider text-white ml-3">EV-Cluster</h1>
    </div>

    <div class="flex-grow p-4">
        <ul class="space-y-2">
            <li>
                <a href="<?= base_url('/') ?>"
                    class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors duration-200
                          <?= ($active_menu ?? '') === 'dashboard' ? 'bg-amber-400 text-sky-900 font-bold shadow-lg' : 'hover:bg-sky-700/50 hover:text-white' ?>">
                    <i class="fa-solid fa-tachometer-alt w-6 text-center text-xl"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('/dataset') ?>"
                    class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors duration-200
                          <?= ($active_menu ?? '') === 'dataset' ? 'bg-amber-400 text-sky-900 font-bold shadow-lg' : 'hover:bg-sky-700/50 hover:text-white' ?>">
                    <i class="fa-solid fa-database w-6 text-center text-xl"></i>
                    <span class="font-medium">Dataset</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('/analisis') ?>"
                    class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors duration-200
                          <?= ($active_menu ?? '') === 'analisis' ? 'bg-amber-400 text-sky-900 font-bold shadow-lg' : 'hover:bg-sky-700/50 hover:text-white' ?>">
                    <i class="fa-solid fa-chart-line w-6 text-center text-xl"></i>
                    <span class="font-medium">Analisis</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('/history') ?>"
                    class="flex items-center gap-4 px-4 py-3 rounded-lg transition-colors duration-200
                          <?= ($active_menu ?? '') === 'history' ? 'bg-amber-400 text-sky-900 font-bold shadow-lg' : 'hover:bg-sky-700/50 hover:text-white' ?>">
                    <i class="fa-solid fa-clock-rotate-left w-6 text-center text-xl"></i>
                    <span class="font-medium">History</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="p-4 border-t border-sky-700/50">
        <div class="flex items-center mb-4">
            <img src="<?= base_url('uploads/foto_profil/' . esc(session()->get('foto'))) ?>"
                alt="Foto Profil" class="w-12 h-12 rounded-full object-cover border-2 border-amber-400">
            <div class="ml-4">
                <p class="font-semibold text-white">
                    <?= esc(session()->get('username')) ?>
                </p>
                <a href="<?= base_url('/akun') ?>" class="text-xs text-sky-300 hover:text-amber-300 hover:underline">
                    Lihat Akun
                </a>
            </div>
        </div>
        <a href="<?= base_url('logout') ?>"
            class="flex items-center justify-center gap-3 w-full px-4 py-2.5 rounded-lg transition-colors duration-200 
                  bg-sky-700/50 text-sky-200 hover:bg-red-600 hover:text-white">
            <i class="fa-solid fa-right-from-bracket w-5 text-center"></i>
            <span class="font-medium text-sm">Logout</span>
        </a>
    </div>
</aside>