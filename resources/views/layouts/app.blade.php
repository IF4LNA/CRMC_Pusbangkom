<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRMC') | Kementerian Pekerjaan Umum</title>
    {{-- Favicon memakai logo Kementerian Pekerjaan Umum, bukan ikon
         bawaan Laravel. --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/Logo_PU.svg') }}">
    {{-- CSS & JS dibangun lewat Vite (Tailwind + Lucide), bukan CDN,
         supaya tampilan tetap utuh walau jaringan instansi memblokir CDN
         dan versi aset terkunci pada hasil build. --}}
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Komponen kustom dimasukkan ke layer `components` supaya utilitas
           Tailwind (layer `utilities`) tetap bisa menimpanya. Tanpa layer,
           CSS tanpa layer selalu menang atas utilitas, sehingga mis.
           `text-white` pada banner kalah oleh `.page-title { color: ... }`
           dan teks menjadi tidak terbaca. */
        @layer components {
        .bento-card { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
        .bento-card:hover { transform: translateY(-3px); }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        {{-- ======================================================
             SISTEM DESAIN MINIMALIS

             Seluruh token warna, radius, dan komponen dasar (kartu,
             tombol, input, badge, tabel, modal) didefinisikan satu kali
             di sini. Halaman cukup menyebut nama komponennya, bukan
             rangkaian kelas utilitas yang panjang, sehingga tampilan
             antar halaman konsisten dan mudah dirawat.

             Aksen tunggal: biru. Sisanya netral abu-abu (slate).
        ======================================================= --}}
        :root {
            --ac: #2563eb;          /* biru = satu-satunya warna aksen */
            --ac-dark: #1d4ed8;
            --ac-soft: #dbeafe;
            --navy: #172554;        /* biru paling tua untuk header */
            --ink: #0f172a;
            --line: #e2e8f0;
            --mut: #64748b;
        }

        body { font-size: 14px; }

        /* Sembunyikan scrollbar pada navigasi yang bisa digeser */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ---------- Permukaan ---------- */
        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: .75rem;
        }
        .card-head {
            padding: .875rem 1rem;
            border-bottom: 1px solid var(--line);
        }
        .card-title {
            font-size: .875rem;
            font-weight: 600;
            color: var(--ink);
        }

        /* ---------- Tipografi ---------- */
        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -.015em;
            color: var(--ink);
        }
        .page-sub { font-size: .8125rem; color: var(--mut); }
        .eyebrow {
            font-size: .6875rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--mut);
        }
        .section-title {
            font-size: 1.125rem;
            font-weight: 700;
            letter-spacing: -.01em;
            color: var(--ink);
        }

        /* ---------- Tombol ---------- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .375rem;
            padding: .5rem .875rem;
            border: 1px solid transparent;
            border-radius: .5rem;
            font-size: .8125rem;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
            cursor: pointer;
            transition: background .15s, border-color .15s, color .15s;
        }
        .btn-primary { background: var(--ac); color: #fff; }
        .btn-primary:hover { background: var(--ac-dark); }
        .btn-dark { background: var(--ink); color: #fff; }
        .btn-dark:hover { background: #1e293b; }
        .btn-outline { background: #fff; border-color: #cbd5e1; color: #334155; }
        .btn-outline:hover { background: #f8fafc; }
        .btn-quiet { background: #f1f5f9; color: #334155; }
        .btn-quiet:hover { background: #e2e8f0; }
        .btn-danger { background: #fff; border-color: #fecdd3; color: #be123c; }
        .btn-danger:hover { background: #fff1f2; }
        .btn-sm { padding: .3125rem .625rem; font-size: .75rem; }

        /* Tombol kuning untuk aksi utama di atas latar gelap.
           Memakai warna yang sama dengan logo Kementerian Pekerjaan Umum
           dan dengan hover navigasi, supaya tombol utama di hero menonjol
           dari biru gradien di belakangnya. Teksnya navy karena kuning
           terang dengan teks putih akan sulit dibaca. */
        .btn-kuning { background: #fbbf24; border-color: #fbbf24; color: var(--navy); }
        .btn-kuning:hover { background: #f59e0b; border-color: #f59e0b; color: var(--navy); }
        .btn-kuning:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }

        /* Tombol ikon hanya berisi satu ikon */
        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.875rem;
            height: 1.875rem;
            border: 1px solid var(--line);
            border-radius: .375rem;
            background: #fff;
            color: #475569;
            transition: background .15s, color .15s, border-color .15s;
        }
        .icon-btn:hover { background: #f8fafc; color: var(--ink); }
        .icon-btn-danger:hover { background: #fff1f2; border-color: #fecdd3; color: #be123c; }

        /* ---------- Form ---------- */
        .label {
            display: block;
            margin-bottom: .375rem;
            font-size: .6875rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--mut);
        }
        .input {
            width: 100%;
            padding: .5rem .75rem;
            border: 1px solid #cbd5e1;
            border-radius: .5rem;
            background: #fff;
            font-family: inherit;
            font-size: .8125rem;
            color: var(--ink);
        }
        .input:focus {
            outline: 0;
            border-color: var(--ac);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .2);
        }
        select.input { font-weight: 600; }
        .hint { margin-top: .375rem; font-size: .6875rem; color: var(--mut); }

        /* ---------- Badge ---------- */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            padding: .125rem .5rem;
            border-radius: .375rem;
            background: #f1f5f9;
            color: #475569;
            font-size: .6875rem;
            font-weight: 600;
        }
        .badge-accent { background: var(--ac-soft); color: #1e40af; }
        .badge-ok { background: #d1fae5; color: #065f46; }
        .badge-info { background: #e0e7ff; color: #3730a3; }
        .badge-bad { background: #ffe4e6; color: #9f1239; }

        /* ---------- Navigasi ---------- */
        .nav {
            display: flex;
            gap: .25rem;
            overflow-x: auto;
            padding: .375rem 0;
            border-top: 1px solid var(--line);
        }
        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: .375rem;
            padding: .375rem .625rem;
            border-radius: .375rem;
            font-size: .8125rem;
            font-weight: 500;
            color: #475569;
            white-space: nowrap;
            transition: background .15s, color .15s;
        }
        .nav-link:hover { background: #f1f5f9; color: var(--ink); }
        .nav-link .count { font-size: .6875rem; color: #94a3b8; }

        /* Status aktif memakai kuning, warna yang sama dengan logo
           Kementerian Pekerjaan Umum. Sama seperti hover, kuning ditulis
           berpasangan dengan :focus: tombol navigasi berbasis <button>
           menahan status fokus setelah diklik, sehingga tanpa aturan
           :focus yang sama, tombol yang baru diklik akan tetap terlihat
           menyala. */
        .nav-link.is-active { background: #fbbf24; color: var(--navy); }
        .nav-link.is-active .count { color: #78350f; }

        /* Varian navigasi untuk header gelap (navy) */
        .nav-dark { border-top-color: rgba(255, 255, 255, .14); }
        .nav-dark .nav-link { color: #cbd5e1; }
        .nav-dark .nav-link .count { color: #94a3b8; }

        /* Hover memakai kuning, warna yang sama dengan logo Kementerian
           Pekerjaan Umum.

           :focus ditulis berpasangan dengan :hover karena tombol navigasi
           berbasis <button>. Tanpa itu, tombol yang barusan diklik tetap
           menyala setelah kursor berpindah: browser menahan status fokus
           pada elemen yang diklik. CSS tidak bisa membedakan "baru diklik"
           dari "disorot kursor", jadi kedua selector itu dipaksa punya
           aturan sama persis. */
        .nav-dark .nav-link:hover,
        .nav-dark .nav-link:focus {
            background: #fbbf24;
            color: var(--navy);
        }
        .nav-dark .nav-link:hover .count,
        .nav-dark .nav-link:focus .count { color: #78350f; }

        /* Status aktif tetap kuning saat disorot: warna aktif dan warna hover
           sengaja sama, supaya kursor lewat ke tab aktif tidak terlihat
           seperti tab yang berubah status.

           Aturan ini diulang dengan awalan .nav-dark karena
           `.nav-dark .nav-link` di atas menimpa warnanya, dan specificity
           yang sama hanya bisa kalah oleh urutan, bukan oleh blok lain. */
        .nav-dark .nav-link.is-active { background: #fbbf24; color: var(--navy); }
        .nav-dark .nav-link.is-active .count { color: #78350f; }
        .nav-dark .nav-link.is-active:hover,
        .nav-dark .nav-link.is-active:focus {
            background: #fbbf24;
            color: var(--navy);
        }
        .nav-dark .nav-link.is-active:hover .count,
        .nav-dark .nav-link.is-active:focus .count { color: #78350f; }

        /* ---------- Statistik ---------- */
        .stat { padding: 1rem; background: #fff; border: 1px solid var(--line); border-radius: .75rem; }
        .stat-label {
            display: flex;
            align-items: center;
            gap: .375rem;
            font-size: .6875rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--mut);
        }
        .stat-value { margin-top: .25rem; font-size: 1.5rem; font-weight: 700; line-height: 1.1; color: var(--ink); }
        .stat-note { margin-top: .25rem; font-size: .6875rem; color: var(--mut); }
        .card.click-card { cursor: pointer; transition: border-color .15s, box-shadow .15s; }
        .card.click-card:hover { border-color: var(--ac); box-shadow: 0 1px 3px rgba(15, 23, 42, .08); }

        /* ---------- Kartu sub-bidang ----------
           Dasar gelap (navy) dengan teks putih. Foto (bila ada) diletakkan
           di atas dasar ini lewat <img> di dalam kartu, lalu ditutup
           lapisan gelap di view supaya teks tetap kontras.
           Ditulis di sini supaya tiap kartu tidak perlu menyalin rangkaian
           utilitas Tailwind yang sama. */
        .sub-bidang-banner {
            border-color: #1e3a5f;
            background-color: #0f172a;
            background-image: linear-gradient(135deg, #0f172a, #1e293b);
        }
        /* Tanpa foto: gradasi dibuat sedikit lebih terang supaya jelas
           berbeda dari kartu yang memakai fotonya. */
        .sub-bidang-banner--polos {
            background-image: linear-gradient(140deg, #0f172a, #1e3a8a);
        }
        /* Interaksi hover: kartu terangkat sedikit dan bayangannya menguat.
           Selector ditulis dengan awalan .card.click-card supaya menang dari
           aturan umum `.card.click-card { transition }` / `.card.click-card:hover`
           yang spesifikasinya lebih tinggi, sehingga transform-nya ikut
           beranimasi halus, bukan melompat. */
        .card.click-card.sub-bidang-banner {
            transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
        }
        .card.click-card.sub-bidang-banner:hover {
            border-color: #3b82f6;
            box-shadow: 0 12px 24px -12px rgba(15, 23, 42, .55);
            transform: translateY(-3px);
        }
        /* Label "SUB #n" di sudut kartu. */
        .sub-bidang-chip {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            padding: .25rem .625rem;
            border-radius: .375rem;
            border: 1px solid rgba(255, 255, 255, .18);
            background: rgba(255, 255, 255, .1);
            color: #bfdbfe;
            font-size: .625rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .sub-bidang-banner .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        /* Tombol aksi di atas kartu gelap. */
        .icon-btn-gelap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.875rem;
            height: 1.875rem;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: .375rem;
            background: rgba(255, 255, 255, .1);
            color: #e2e8f0;
            transition: background .15s, color .15s, border-color .15s;
        }
        .icon-btn-gelap:hover { background: rgba(255, 255, 255, .22); color: #fff; }
        .icon-btn-gelap-bahaya { border-color: rgba(253, 164, 175, .3); color: #fda4af; }
        .icon-btn-gelap-bahaya:hover { background: rgba(190, 18, 60, .35); border-color: #fb7185; color: #fff; }

        /* ---------- Catatan ---------- */
        .note {
            padding: .75rem 1rem;
            border: 1px solid var(--line);
            border-radius: .5rem;
            background: #f8fafc;
            font-size: .8125rem;
            color: #334155;
        }
        .note-warn { background: #fffbeb; border-color: #fde68a; color: #92400e; }

        /* ---------- Keadaan kosong ---------- */
        .empty {
            padding: 2.25rem 1rem;
            border: 1px dashed #cbd5e1;
            border-radius: .75rem;
            background: #f8fafc;
            text-align: center;
            font-size: .8125rem;
            color: var(--mut);
        }

        /* ---------- Tabel ---------- */
        .tbl { width: 100%; font-size: .8125rem; }
        .tbl th {
            padding: .5rem 1rem;
            background: #f8fafc;
            border-bottom: 1px solid var(--line);
            text-align: left;
            font-size: .6875rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--mut);
        }
        .tbl td { padding: .625rem 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .tbl tbody tr:hover { background: #f8fafc; }

        /* ---------- Modal ---------- */
        .modal {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(15, 23, 42, .6);
        }
        /* .modal memakai display:flex, jadi .hidden dari Tailwind
           harus dikuatkan agar modal tetap bisa disembunyikan. */
        .modal.hidden { display: none; }
        .modal-card {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 40rem;
            max-height: 92vh;
            background: #fff;
            border-radius: .75rem;
            overflow: hidden;
            box-shadow: 0 24px 48px -12px rgba(15, 23, 42, .3);
        }
        .modal-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid var(--line);
        }
        .modal-title { font-size: 1rem; font-weight: 700; color: var(--ink); }
        .modal-body { flex: 1; padding: 1rem; overflow-y: auto; }
        .modal-foot {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: .5rem;
            padding: .75rem 1rem;
            background: #f8fafc;
            border-top: 1px solid var(--line);
        }

        /* ---------- Toast (notifikasi popup) ----------
           Kontainer menumpuk toast di sudut KANAN ATAS layar dengan
           position:fixed, sehingga tidak pernah mengubah layout halaman
           dan tidak mendorong komponen lain.

           pointer-events:none pada kontainer supaya area kosong di
           sekitar toast tetap bisa diklik (mis. tombol di belakangnya);
           hanya kartu toast-nya sendiri yang menangkap klik. */
        #toastWrap {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 60;              /* di atas modal (.modal z-index:50) */
            display: flex;
            flex-direction: column;
            gap: .5rem;
            width: min(21rem, calc(100vw - 2rem));
            pointer-events: none;
        }
        .toast-item {
            position: relative;
            pointer-events: auto;
            display: flex;
            align-items: flex-start;
            gap: .625rem;
            padding: .7rem 2rem .7rem .8rem;
            border: 1px solid var(--line);
            border-radius: .625rem;
            background: #fff;
            box-shadow: 0 12px 24px -12px rgba(15, 23, 42, .3);
            font-size: .8125rem;
            line-height: 1.4;
            transition: transform .25s ease, opacity .25s ease;
        }
        /* Posisi awal (masuk) sekaligus posisi akhir (keluar): bergeser
           sedikit ke kanan lalu memudar. Geserannya sengaja dibuat 16px,
           sama dengan lebar margin kanan kontainer, sehingga tidak pernah
           memicu scrollbar horizontal pada halaman. */
        .toast-item.toast-masuk,
        .toast-item.toast-keluar { transform: translateX(16px); opacity: 0; }

        /* Varian status: hijau = sukses, merah = gagal, biru = informasi. */
        .toast-sukses { border-color: #a7f3d0; background: #ecfdf5; color: #065f46; }
        .toast-gagal  { border-color: #fecdd3; background: #fff1f2; color: #9f1239; }
        .toast-info   { border-color: #bfdbfe; background: #eff6ff; color: #1e40af; }

        .toast-item .toast-ikon {
            width: 1.125rem;
            height: 1.125rem;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .toast-item .toast-teks {
            flex: 1;
            min-width: 0;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        /* Tombol silang di sudut kanan atas tiap toast. */
        .toast-tutup {
            position: absolute;
            top: .3rem;
            right: .3rem;
            width: 1.5rem;
            height: 1.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-radius: .375rem;
            background: transparent;
            color: inherit;
            font-size: 1.05rem;
            line-height: 1;
            cursor: pointer;
            opacity: .7;
            transition: background .15s, opacity .15s;
        }
        .toast-tutup:hover { background: rgba(15, 23, 42, .08); opacity: 1; }
        .toast-tutup:focus-visible { outline: 2px solid currentColor; outline-offset: 1px; }

        /* Layar sempit (mobile): lebar toast melebar mengikuti viewport. */
        @media (max-width: 480px) {
            #toastWrap { top: .5rem; right: .5rem; width: calc(100vw - 1rem); }
        }
        }
    </style>
    @stack('styles')
</head>
<body class="h-full text-slate-800 font-sans flex flex-col antialiased bg-slate-50">

    <!-- TOP HEADER / NAVBAR -->
    <header class="sticky top-0 z-40 bg-blue-950 text-white border-b border-blue-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Baris atas: identitas dan aksi pengguna --}}
            <div class="flex items-center justify-between gap-4 py-2.5 min-h-[3.75rem]">
                <!-- Logo & Brand -->
                {{-- Logo dibuat setinggi tiga baris teks di sebelahnya (sekitar
                     3rem), bukan kotak kecil 40px yang terlihat melayang di
                     tengah. --}}
                <div class="flex items-center gap-3 min-w-0">
                    <a href="{{ route('beranda') }}" class="h-12 w-12 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/Logo_PU.svg') }}" alt="Logo Kementerian Pekerjaan Umum" class="w-full h-full object-contain">
                    </a>
                    {{-- Nama instansi ditumpuk tiga baris, bukan satu baris
                         memanjang, supaya tidak memakan ruang header di
                         layar sempit. Baris pertama memakai kuning warna
                         logo Kementerian Pekerjaan Umum. --}}
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-[18px] font-bold tracking-widest text-yellow-400 uppercase leading-tight">
                                CMRC
                            </span>
                            @auth
                                @if(Auth::user()->isAdmin())
                                    <span class="badge badge-accent">Admin</span>
                                @else
                                    <span class="badge badge-accent">Pegawai</span>
                                @endif
                            @else
                                <span class="badge">Publik</span>
                            @endauth
                        </div>
                        <h1 class="text-sm font-bold tracking-tight text-white leading-tight truncate">
                            Pusat Pengembangan Kompetensi Sumber Daya Air, Cipta Karya dan Prasarana Strategis
                        </h1>
                        <!-- <p class="text-[10px] leading-tight text-blue-200/80 truncate">
                            Pusat Pengembangan Kompetensi Sumber Daya Air, Cipta Karya dan Prasarana Strategis
                        </p> -->
                    </div>
                </div>

                <!-- Global Search & Actions -->
                <div class="flex items-center gap-3">
                    <div class="relative hidden md:block w-56 lg:w-64">
                        <input type="text" id="searchInput" oninput="handleSearch(this.value)" placeholder="Cari bidang, SOP, dokumen..." 
                               class="input pl-8 !bg-blue-900 !border-blue-800 !text-white placeholder-blue-300/70">
                        <i data-lucide="search" class="w-4 h-4 text-blue-300 absolute left-2.5 top-2.5"></i>
                    </div>

                    @auth
                        <!-- Profil + menu dropdown (FAQ & Keluar) -->
                        <div class="relative" id="profilDropdown">
                            <button type="button" id="profilDropdownBtn"
                                    onclick="toggleProfilDropdown(event)"
                                    class="flex items-center gap-2 pl-0.5 pr-2 py-0.5 border border-blue-800 rounded-lg hover:bg-blue-900/60 transition"
                                    aria-haspopup="true" aria-expanded="false" title="Menu profil">
                                <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}" class="w-7 h-7 rounded-md object-cover shrink-0">
                                <div class="text-left hidden sm:block">
                                    <span class="text-xs font-medium text-white block leading-tight truncate max-w-[130px]">{{ Auth::user()->name }}</span>
                                    <span class="text-[10px] text-blue-300/80 block leading-none">{{ Auth::user()->isAdmin() ? 'Super Admin' : 'Pegawai' }}</span>
                                </div>
                                <i data-lucide="chevron-down" id="profilDropdownChevron" class="w-3.5 h-3.5 text-blue-300/80 shrink-0 transition-transform"></i>
                            </button>

                            <div id="profilDropdownMenu"
                                 class="hidden absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-xl shadow-lg overflow-hidden z-50">
                                <div class="px-3 py-2.5 border-b border-slate-100 bg-slate-50/70">
                                    <p class="text-xs font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ Auth::user()->isAdmin() ? 'Super Admin' : 'Pegawai' }}</p>
                                </div>
                                <div class="py-1">
                                    <a href="{{ route('faq.index') }}"
                                       class="flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium transition {{ request()->routeIs('faq.index') ? 'bg-blue-900 text-yellow-400' : 'text-slate-700 hover:bg-blue-900 hover:text-yellow-400' }}">
                                        <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
                                        <span>FAQ</span>
                                    </a>
                                </div>
                                <div class="border-t border-slate-100 py-1">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-slate-700 hover:bg-blue-900 hover:text-yellow-400 text-left transition cursor-pointer">
                                            <i data-lucide="log-out" class="w-4 h-4 shrink-0"></i>
                                            <span>Keluar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Tombol Masuk / Login -->
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i data-lucide="log-in" class="w-4 h-4"></i>
                            <span>Masuk</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- SUB NAVIGATION BAR (sama untuk Beranda & dashboard CRMC) -->
            @include('layouts.partials.nav-utama')
        </div>
    </header>

    <!-- CONTENT YIELD -->
    @yield('content')

    <!-- MODALS YIELD -->
    @yield('modals')

    <!-- TOAST NOTIFICATION -->
    {{-- Wadah kosong: kartu toast dibuat oleh showToast() pada script di
         bawah, baik dari pesan flash Laravel (sukses/gagal/validasi)
         maupun dari pemanggilan langsung di halaman. --}}
    <div id="toastWrap" role="status" aria-live="polite"></div>

    <!-- GLOBAL SCRIPT -->
    <script>
        // Daftar sub-bidang untuk kotak pencarian. Datanya dikirim dari
        // server (view composer `layouts.app`) supaya ikut berubah saat
        // admin menambah sub-bidang baru, tanpa perlu menyunting layout.
        const daftarSubBidang = @json($navSubBidang);

        // Pola URL halaman detail 8 Komponen. "__SLUG__" diganti saat
        // dipakai supaya tidak perlu menyusun ulang base URL tiap kali.
        const URL_CRTC_SHOW = @json(route('crmc.show', ['slug' => '__SLUG__']));

        // Dashboard CRMC tidak lagi berada di "/", tapi di "/dashboard".
        // Dipakai switchTab() di bawah saat tab yang dituju tidak ada di
        // halaman ini dan harus memuat ulang halaman.
        const URL_DASHBOARD = @json(route('crmc.dashboard'));

        let currentRole = 'pegawai';

        function navigateToCRMC(slug) {
            window.location.href = URL_CRTC_SHOW.replace('__SLUG__', encodeURIComponent(slug));
        }

        /**
         * Tampilkan daftar pesan validasi dari server pada blok modal.
         *
         * Dipakai bersama oleh semua panel admin (sub-bidang, struktur
         * organisasi, galeri) supaya tampilannya konsisten.
         */
        function tampilkanError(idBlock, idList, pesan) {
            const block = document.getElementById(idBlock);
            const list = document.getElementById(idList);
            if (!block || !list) return;

            list.innerHTML = '';
            Object.entries(pesan || {}).forEach(function (pair) {
                const li = document.createElement('li');
                li.textContent = pair[1];
                list.appendChild(li);
            });
            block.classList.toggle('hidden', Object.keys(pesan || {}).length === 0);
        }

        /** Gambar ulang ikon lucide setelah DOM berubah. */
        function segarkanIkon() {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        window.onload = function() {
            const tabParam = new URLSearchParams(window.location.search).get('tab');
            if (tabParam) {
                switchTab(tabParam);
            }
            if (typeof lucide !== 'undefined') lucide.createIcons();
        };

        function switchTab(tabId) {
            const target = document.getElementById(`tab-${tabId}`);
            if (target) {
                document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
                target.classList.remove('hidden');

                {{-- Hanya kelas .is-active yang ditukar, bukan seluruh
                     className, supaya gaya tombol tetap utuh.

                     Semua .nav-link di dalam navigasi ikut dilepas, bukan
                     hanya .nav-btn. "Dashboard" dan "Beranda" adalah
                     <a>, bukan tombol, jadi kalau hanya .nav-btn yang
                     dibersihkan, keduanya tetap menyala setelah pindah tab.

                     Tombol yang diklik juga dilepas fokusnya: kalau tidak,
                     tombol itu tetap menyala setelah kursor berpindah karena
                     state :focus bertahan. --}}
                document.querySelectorAll('#navUtama .nav-link').forEach(link => link.classList.remove('is-active'));
                const activeBtn = document.getElementById(`nav-${tabId}`);
                if (activeBtn) {
                    activeBtn.classList.add('is-active');
                    if (activeBtn.blur) activeBtn.blur();
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                // Tab tidak ada di halaman ini, jadi pindahkan ke dashboard
                // yang memuat seluruh tab.
                window.location.href = URL_DASHBOARD + '?tab=' + tabId;
            }
        }

        function toggleRole() {
            const roleBadge = document.getElementById('roleBadge');
            const roleToggleText = document.getElementById('roleToggleText');
            const adminAddBtn = document.getElementById('adminAddBtn');
            const modalAccessStatus = document.getElementById('modalAccessStatus');
            const adminDeleteBtn = document.getElementById('adminDeleteBtn');

            if (currentRole === 'pegawai') {
                currentRole = 'admin';
                roleBadge.textContent = 'Mode Admin (Full Control)';
                roleBadge.className = 'badge badge-accent';
                roleToggleText.textContent = 'Ganti Ke Pegawai';
                if (adminAddBtn) adminAddBtn.classList.remove('hidden');
                if (modalAccessStatus) { modalAccessStatus.textContent = 'Super Admin (Akses Penuh Edit/Hapus)'; modalAccessStatus.className = 'text-blue-700 font-bold'; }
                if (adminDeleteBtn) adminDeleteBtn.classList.remove('hidden');
                showToast('Dialihkan ke Mode Admin.');
            } else {
                currentRole = 'pegawai';
                roleBadge.textContent = 'Mode Pegawai';
                roleBadge.className = 'badge badge-info';
                roleToggleText.textContent = 'Ganti Ke Admin';
                if (adminAddBtn) adminAddBtn.classList.add('hidden');
                if (modalAccessStatus) { modalAccessStatus.textContent = 'Pegawai (Read/Submit)'; modalAccessStatus.className = 'text-slate-800'; }
                if (adminDeleteBtn) adminDeleteBtn.classList.add('hidden');
                showToast('Dialihkan ke Mode Pegawai.');
            }
        }

        function openAdminModal() { document.getElementById('adminSettingsModal').classList.remove('hidden'); }
        function closeAdminModal() { document.getElementById('adminSettingsModal').classList.add('hidden'); }

        function handleSearch(query) {
            const resultsContainer = document.getElementById('searchResultsContainer');
            const resultsGrid = document.getElementById('searchResultsGrid');
            if (!query.trim()) { if (resultsContainer) resultsContainer.classList.add('hidden'); return; }
            const q = query.toLowerCase();
            const filtered = daftarSubBidang.filter(item =>
                item.judul.toLowerCase().includes(q) || item.parent.toLowerCase().includes(q)
            );
            if (filtered.length > 0) {
                resultsGrid.innerHTML = filtered.map(item => `
                    <div onclick="navigateToCRMC('${escapeHtml(item.slug)}')" class="card click-card px-3 py-2.5 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-400">${escapeHtml(item.parent)}</span>
                            <h5 class="text-xs font-semibold text-slate-800 truncate">${escapeHtml(item.judul)}</h5>
                        </div>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400 shrink-0"></i>
                    </div>
                `).join('');
                if (typeof lucide !== 'undefined') lucide.createIcons();
            } else {
                resultsGrid.innerHTML = `<p class="text-xs text-slate-400 col-span-3">Tidak ditemukan pengendalian resiko sesuai kata kunci "${escapeHtml(query)}"</p>`;
            }
            if (resultsContainer) resultsContainer.classList.remove('hidden');
        }

        function clearSearch() {
            const input = document.getElementById('searchInput');
            if (input) input.value = '';
            const resultsContainer = document.getElementById('searchResultsContainer');
            if (resultsContainer) resultsContainer.classList.add('hidden');
        }

        // Dropdown profil (FAQ + Keluar)
        function setProfilDropdown(buka) {
            const menu = document.getElementById('profilDropdownMenu');
            const btn = document.getElementById('profilDropdownBtn');
            const chevron = document.getElementById('profilDropdownChevron');
            if (!menu || !btn) return;
            menu.classList.toggle('hidden', !buka);
            btn.setAttribute('aria-expanded', buka ? 'true' : 'false');
            btn.classList.toggle('bg-blue-900/60', buka);
            if (chevron) chevron.classList.toggle('rotate-180', buka);
        }

        function toggleProfilDropdown(event) {
            event.stopPropagation();
            const menu = document.getElementById('profilDropdownMenu');
            if (!menu) return;
            setProfilDropdown(menu.classList.contains('hidden'));
        }

        document.addEventListener('click', function (e) {
            const wrap = document.getElementById('profilDropdown');
            const menu = document.getElementById('profilDropdownMenu');
            if (!wrap || !menu || menu.classList.contains('hidden')) return;
            if (!wrap.contains(e.target)) setProfilDropdown(false);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;
            const menu = document.getElementById('profilDropdownMenu');
            const btn = document.getElementById('profilDropdownBtn');
            if (!menu || menu.classList.contains('hidden')) return;
            setProfilDropdown(false);
            if (btn) btn.focus();
        });

        // ======================================================
        // TOAST NOTIFICATION (POPUP STATUS)
        // ======================================================
        // Satu wadah (#toastWrap) dipakai semua notifikasi supaya tidak ada
        // komponen notifikasi ganda. Tiap pesan punya indikator visual
        // sesuai statusnya:
        //   - 'success' -> ikon centang, warna hijau
        //   - 'error'   -> ikon peringatan, warna merah
        //   - 'info'    -> ikon informasi, warna biru (default)
        //
        // Toast menghilang sendiri setelah 3 detik dan bisa ditutup lebih
        // awal lewat tombol silang (x) di sudut kanan atas kartunya.
        const LAMA_TOAST_MS = 3000;        // 3 detik, sesuai kebutuhan
        const MAKS_TOAST_TAMPIL = 3;       // batas toast berjajar agar tidak menumpuk
        const GAYA_TOAST = { success: 'toast-sukses', error: 'toast-gagal', info: 'toast-info' };

        // Ikon ditulis sebagai SVG inline (bukan <i data-lucide>) supaya
        // toast tetap tampil utuh walaupun dipanggil sebelum pustaka lucide
        // selesai dimuat. Isinya statis, jadi aman dimasukkan lewat innerHTML.
        const IKON_TOAST = {
            success: '<svg class="toast-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>',
            error: '<svg class="toast-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>',
            info: '<svg class="toast-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>'
        };

        /** Tutup satu toast dengan animasi keluar lalu lepas dari DOM. */
        function tutupToast(kartu) {
            if (!kartu || kartu.dataset.tutup === '1') return;
            kartu.dataset.tutup = '1';
            kartu.classList.add('toast-keluar');
            setTimeout(() => {
                if (kartu.parentNode) kartu.parentNode.removeChild(kartu);
            }, 250);
        }

        /**
         * Tampilkan notifikasi popup.
         *
         * @param {string} pesan  Teks yang ditampilkan (di-escape oleh browser).
         * @param {'success'|'error'|'info'} [tipe] Default 'info'.
         */
        function showToast(pesan, tipe) {
            const wadah = document.getElementById('toastWrap');
            if (!wadah || !pesan) return;

            const jenis = GAYA_TOAST[tipe] ? tipe : 'info';

            const kartu = document.createElement('div');
            kartu.className = 'toast-item ' + GAYA_TOAST[jenis] + ' toast-masuk';
            kartu.setAttribute('role', 'alert');
            kartu.innerHTML = IKON_TOAST[jenis];

            const teks = document.createElement('p');
            teks.className = 'toast-teks';
            teks.textContent = pesan;               // pesan tidak pernah dieksekusi sebagai HTML

            const tutup = document.createElement('button');
            tutup.type = 'button';
            tutup.className = 'toast-tutup';
            tutup.setAttribute('aria-label', 'Tutup notifikasi');
            tutup.innerHTML = '&times;';
            tutup.addEventListener('click', function () { tutupToast(kartu); });

            kartu.appendChild(teks);
            kartu.appendChild(tutup);
            wadah.appendChild(kartu);

            // Kalau ada notifikasi berurutan, yang paling lama ditutup
            // lebih dulu supaya tidak menumpuk berlebihan di layar.
            const masihTampil = Array.from(wadah.children)
                .filter((k) => k.dataset.tutup !== '1');
            while (masihTampil.length > MAKS_TOAST_TAMPIL) {
                tutupToast(masihTampil.shift());
            }

            // Paksa reflow sekali supaya transisi masuk berjalan dari
            // posisi awal (bukan langsung muncul tanpa animasi).
            void kartu.offsetWidth;
            kartu.classList.remove('toast-masuk');

            // Hilang otomatis setelah 3 detik (tombol silang mempercepatnya).
            setTimeout(function () { tutupToast(kartu); }, LAMA_TOAST_MS);
        }

        // ======================================================
        // PERTAHANKAN POSISI SCROLL SETELAH FORM DISUBMIT
        // ======================================================
        // Form upload (dan form lain di halaman CRMC) memakai POST biasa
        // lalu redirect 302 Laravel, sehingga halaman dimuat ulang dari
        // posisi paling atas. Untuk menjaga posisi scroll pengguna:
        //
        //   1. Sebelum submit terkirim, posisi scroll disimpan ke
        //      sessionStorage beserta path halamannya.
        //   2. Setelah halaman tujuan dimuat, posisi itu dipulihkan.
        //
        // Berlaku untuk upload yang berhasil, upload yang gagal, maupun
        // validasi yang membuat Laravel mengembalikan pengguna ke halaman
        // yang sama. Data hanya dipakai bila path halaman tujuan sama
        // dengan halaman saat form disubmit.
        const KUNCI_SCROLL = 'crmc:posisi-scroll';

        function simpanPosisiScroll() {
            try {
                sessionStorage.setItem(KUNCI_SCROLL, JSON.stringify({
                    path: window.location.pathname,
                    y: Math.round(window.scrollY || window.pageYOffset || 0)
                }));
            } catch (e) {
                // sessionStorage bisa tidak tersedia (mode privat penuh,
                // misalnya). Fitur lain tetap berjalan tanpa pemulihan ini.
            }
        }

        function bacaPosisiScroll() {
            try {
                return JSON.parse(sessionStorage.getItem(KUNCI_SCROLL) || 'null');
            } catch (e) {
                return null;
            }
        }

        function bersihkanPosisiScroll() {
            try { sessionStorage.removeItem(KUNCI_SCROLL); } catch (e) { /* abaikan */ }
        }

        document.addEventListener('submit', function (e) {
            if (e.target && String(e.target.tagName).toUpperCase() === 'FORM') {
                simpanPosisiScroll();
            }
        });

        let posisiTerakhirDipulihkan = null;

        function pulihkanPosisiScroll(akhirMuat) {
            const data = bacaPosisiScroll();
            if (!data || typeof data.path !== 'string') return;

            // Halaman tujuan berbeda (mis. setelah logout) -> buang data
            // supaya tidak menyebabkan lompatan aneh di halaman lain.
            if (data.path !== window.location.pathname) {
                bersihkanPosisiScroll();
                return;
            }

            const maksimum = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
            const y = Math.min(Math.max(0, Number(data.y) || 0), maksimum);
            window.scrollTo(0, y);
            posisiTerakhirDipulihkan = window.scrollY;

            // Data baru dilepas setelah pemulihan terakhir (saat seluruh
            // aset selesai dimuat), supaya tinggi halaman yang berubah
            // karena gambar bisa mengoreksi posisi sekali lagi.
            if (akhirMuat) bersihkanPosisiScroll();
        }

        // Pemulihan awal segera setelah HTML siap, dan pemulihan kedua
        // setelah seluruh aset (gambar/ikon) dimuat. Pemulihan kedua hanya
        // dijalankan bila pengguna belum menggulir sendiri di antaranya.
        document.addEventListener('DOMContentLoaded', function () {
            pulihkanPosisiScroll(false);
        });
        window.addEventListener('load', function () {
            const sudahDigulirManual = posisiTerakhirDipulihkan !== null
                && Math.abs(window.scrollY - posisiTerakhirDipulihkan) > 4;

            if (sudahDigulirManual) {
                bersihkanPosisiScroll();
            } else {
                pulihkanPosisiScroll(true);
            }
        });

        // ======================================================
        // PESAN FLASH + VALIDASI -> POPUP
        // ======================================================
        // Hasil upload (sukses/gagal), pesan dari controller lain, dan
        // error validasi Laravel semuanya lewat jalur yang sama sehingga
        // pengguna selalu mendapat notifikasi status, bukan hanya pita
        // pesan di paling atas halaman yang tidak terlihat saat scroll.
        (function tampilkanPesanAwal() {
            [
                ['success', @json(session('success'))],
                ['error', @json(session('error'))],
                ['info', @json(session('info'))]
            ].forEach(function (pasangan) {
                if (pasangan[1]) showToast(pasangan[1], pasangan[0]);
            });

            const kesalahan = @json(isset($errors) ? $errors->all() : []);
            if (Array.isArray(kesalahan) && kesalahan.length > 0) {
                showToast(kesalahan.join(' '), 'error');
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
