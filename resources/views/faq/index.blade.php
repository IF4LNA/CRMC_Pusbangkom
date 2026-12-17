@extends('layouts.app')

@section('title', 'Bantuan & FAQ - CRMC PUSBANGKOM')

@push('styles')
<style>
    /* Hilangkan penanda bawaan <details> agar tampilan accordion rapi. */
    summary { list-style: none; }
    summary::-webkit-details-marker { display: none; }
</style>
@endpush

@section('content')
<main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-4 space-y-4">

    {{-- ===================== KEPALA HALAMAN ===================== --}}
    <div class="relative overflow-hidden rounded-xl border border-blue-900 min-h-[8rem] p-4 sm:p-5 flex items-center">
        <img src="{{ asset('images/banner_bidang.png') }}" alt="Banner bantuan CRMC" loading="lazy" decoding="async"
             class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="relative max-w-2xl drop-shadow-lg">
            <span class="eyebrow text-blue-200">Pusat Bantuan</span>
            <h1 class="page-title mt-0.5 text-white">Bantuan &amp; FAQ</h1>
            <p class="page-sub mt-1 leading-relaxed text-blue-100">
                Pertanyaan yang sering diajukan seputar penggunaan aplikasi CRMC.
                Pilih topik di bawah, lalu klik pertanyaan untuk melihat jawabannya.
            </p>
        </div>
    </div>

    {{-- ===================== ALUR SINGKAT ===================== --}}
    <section class="card p-4" aria-labelledby="alur-singkat">
        <div class="flex items-center gap-2 mb-3">
            <i data-lucide="list" class="w-4 h-4 text-blue-600"></i>
            <h2 id="alur-singkat" class="card-title">Alur Singkat Penggunaan</h2>
        </div>

        <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-[13px] text-slate-600">
            <li class="flex items-start gap-2">
                <span class="badge badge-accent shrink-0">1</span>
                <span><strong class="text-slate-800">Masuk</strong> dengan email dinas dan kata sandi Anda.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="badge badge-accent shrink-0">2</span>
                <span><strong class="text-slate-800">Buka Dashboard</strong>, lalu pilih bidang dan pengendalian risiko.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="badge badge-accent shrink-0">3</span>
                <span><strong class="text-slate-800">Pilih tahun</strong>, lalu isi atau unggah dokumen pada komponen yang dituju.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="badge badge-accent shrink-0">4</span>
                <span><strong class="text-slate-800">Lihat SOP</strong> dari semua bidang yang boleh Anda akses lewat menu SOP.</span>
            </li>
        </ol>
    </section>

    {{-- ===================== AKUN & AKSES ===================== --}}
    <section class="card" aria-labelledby="faq-akun">
        <div class="card-head flex items-center gap-2">
            <i data-lucide="user-check" class="w-4 h-4 text-blue-600"></i>
            <h2 id="faq-akun" class="card-title">Akun &amp; Akses</h2>
        </div>

        <div class="px-4 divide-y divide-slate-100">
            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Bagaimana cara masuk ke aplikasi?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Klik tombol <strong>Masuk</strong> di kanan atas, lalu isi email dinas dan kata sandi.
                        Setelah berhasil, Anda langsung diarahkan ke Dashboard. Jangan bagikan kata sandi
                        kepada siapa pun.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Saya lupa kata sandi. Apa yang harus dilakukan?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600 space-y-2">
                    <p>
                        Di halaman Masuk, klik <strong>Lupa kata sandi</strong>, lalu isi email dinas Anda.
                        Tautan untuk membuat kata sandi baru akan dikirim ke email tersebut.
                    </p>
                    <p>
                        Jika email tidak masuk (termasuk folder spam) atau email dinas Anda tidak aktif,
                        hubungi Administrator untuk dibuatkan kata sandi baru.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Mengapa saya tidak bisa membuka bidang atau melihat dokumen tertentu?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Hak akses diatur per bidang. Pegawai hanya dapat membuka bidang yang ditugaskan
                        oleh Administrator, sedangkan Admin dapat membuka semua bidang. Jika bidang yang
                        Anda butuhkan belum muncul, minta Administrator menambahkan penugasan bidang
                        untuk akun Anda.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Apa perbedaan Admin dan Pegawai?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600 space-y-2">
                    <p>
                        <strong>Admin</strong> dapat mengelola semua bidang, akun pegawai, daftar tahun,
                        penugasan PIC, status residu risiko, serta menghapus dokumen.
                    </p>
                    <p>
                        <strong>Pegawai</strong> dapat melihat bidang yang ditugaskan dan mengunggah dokumen
                        atau menambahkan tautan Google Drive pada bidang tersebut.
                    </p>
                </div>
            </details>
        </div>
    </section>

    {{-- ===================== DASHBOARD & KOMPONEN ===================== --}}
    <section class="card" aria-labelledby="faq-dashboard">
        <div class="card-head flex items-center gap-2">
            <i data-lucide="layout-dashboard" class="w-4 h-4 text-blue-600"></i>
            <h2 id="faq-dashboard" class="card-title">Dashboard &amp; 8 Komponen</h2>
        </div>

        <div class="px-4 divide-y divide-slate-100">
            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Apa saja 8 Komponen CRMC?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <ol class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1 list-decimal list-inside">
                        <li>Identitas Pegawai</li>
                        <li>Risk Register Spesifik Acuan</li>
                        <li>Standar Operasional Prosedur (SOP)</li>
                        <li>Formulir Pengendalian / Daftar Periksa</li>
                        <li>Jadwal Rencana Pelaksanaan</li>
                        <li>Bukti Pelaksanaan</li>
                        <li>Status Residu Risiko</li>
                        <li>Evaluasi &amp; Rencana Perbaikan</li>
                    </ol>
                    <p class="mt-2">Setiap komponen diisi per tahun anggaran.</p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Bagaimana cara membuka halaman 8 Komponen?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Masuk, buka <strong>Dashboard</strong>, lalu pilih bidang dan pengendalian risiko
                        (sub-bidang). Halaman detail akan menampilkan seluruh komponen untuk tahun
                        yang sedang dipilih.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Tahun yang saya cari tidak ada di daftar. Kenapa?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Daftar tahun otomatis memuat tahun berjalan dan tahun berikutnya. Tahun lain
                        akan muncul jika sudah ada dokumen, penugasan, atau tautan Google Drive pada
                        tahun tersebut, atau setelah Administrator menambahkannya lewat menu
                        <strong>Kelola Dokumen &rarr; Tambah Tahun</strong>.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Siapa yang mengisi Komponen 7 (Status Residu Risiko)?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Status Residu Risiko hanya dapat diubah oleh Administrator. Pegawai tetap dapat
                        melihat status yang sudah ditetapkan pada tiap tahun.
                    </p>
                </div>
            </details>
        </div>
    </section>

    {{-- ===================== DOKUMEN & BERKAS ===================== --}}
    <section class="card" aria-labelledby="faq-dokumen">
        <div class="card-head flex items-center gap-2">
            <i data-lucide="file-stack" class="w-4 h-4 text-blue-600"></i>
            <h2 id="faq-dokumen" class="card-title">Dokumen &amp; Berkas</h2>
        </div>

        <div class="px-4 divide-y divide-slate-100">
            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Format dan ukuran berkas apa yang diperbolehkan?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600 space-y-2">
                    <p>
                        Format yang diperbolehkan: <strong>PDF, DOC/DOCX, XLS/XLSX, JPG/JPEG, PNG,</strong>
                        dan <strong>WEBP</strong>.
                    </p>
                    <p>
                        Ukuran maksimal <strong>50 MB per berkas</strong>. Berkas di atas 20 MB akan
                        dikompres otomatis. Khusus Komponen 6 (Bukti Pelaksanaan), ukuran maksimal
                        <strong>100 MB per berkas</strong>.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Bagaimana cara mengunggah dokumen?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Buka <strong>Dashboard</strong>, pilih bidang dan pengendalian risiko, lalu pilih
                        tahun. Buka komponen yang dituju, klik <strong>Unggah</strong>, pilih satu atau
                        beberapa berkas, isi keterangan bila perlu, lalu simpan. Pastikan akun Anda
                        memiliki akses ke bidang tersebut.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Mengapa dokumen tidak bisa dibuka atau diunduh?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Semua berkas disimpan secara privat dan hanya dapat dibuka oleh pengguna yang
                        berhak atas bidangnya. Pastikan Anda sudah masuk dan memiliki akses ke bidang
                        terkait. Jika masih gagal, hubungi Administrator.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Bisakah saya menghapus dokumen?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Penghapusan dokumen hanya dapat dilakukan Administrator, termasuk untuk
                        mengganti berkas yang salah unggah. Hubungi Administrator dengan menyebutkan
                        nama berkas, komponen, tahun, dan bidangnya.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Bisakah menautkan dokumen dari Google Drive?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Bisa, pada komponen yang menyediakan tombol tautan Google Drive. Tempel tautan
                        berkas, pilih komponen dan tahunnya, lalu simpan. Atur izin berbagi berkas di
                        Google Drive agar dapat dibuka oleh pengguna lain yang berhak.
                    </p>
                </div>
            </details>
        </div>
    </section>

    {{-- ===================== SOP, DASAR HUKUM & BANTUAN ===================== --}}
    <section class="card" aria-labelledby="faq-sop">
        <div class="card-head flex items-center gap-2">
            <i data-lucide="book-open-text" class="w-4 h-4 text-blue-600"></i>
            <h2 id="faq-sop" class="card-title">SOP, Dasar Hukum &amp; Bantuan</h2>
        </div>

        <div class="px-4 divide-y divide-slate-100">
            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Di mana saya bisa melihat semua SOP?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Menu <strong>SOP</strong> di navigasi atas menghimpun seluruh dokumen Komponen 3
                        dari bidang yang boleh Anda akses. Gunakan filter bidang, tahun, atau kata kunci
                        untuk mempersempit daftar.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Di mana dokumen dasar hukum disimpan?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Buka tab <strong>Dasar Hukum</strong> pada navigasi. Daftar regulasinya sudah
                        disediakan oleh sistem, dan berkas scan dapat diunduh jika sudah diunggah
                        Administrator.
                    </p>
                </div>
            </details>

            <details class="group py-3">
                <summary class="flex cursor-pointer items-center justify-between gap-3">
                    <span class="text-[13px] font-semibold text-slate-800 leading-snug">
                        Saya menemukan kendala yang belum dijawab di sini. Ke mana harus bertanya?
                    </span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-2 text-[13px] leading-relaxed text-slate-600">
                    <p>
                        Hubungi Administrator CRMC di unit Anda atau kirim email ke
                        <a href="mailto:pusbangkomsdaptu@gmail.com" class="text-blue-700 hover:underline">pusbangkomsdaptu@gmail.com</a>.
                        Sertakan halaman yang dibuka, tahun, nama bidang/pengendalian risiko, dan
                        tangkapan layar agar kendala lebih cepat ditangani.
                    </p>
                </div>
            </details>
        </div>
    </section>

    {{-- ===================== KONTAK ===================== --}}
    <div class="card p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-md bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="info" class="w-4 h-4"></i>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-slate-800">Masih butuh bantuan?</p>
                <p class="page-sub mt-0.5 leading-relaxed">
                    Hubungi Administrator CRMC atau kirim email ke pusbangkomsdaptu@gmail.com.
                </p>
            </div>
        </div>
        <a href="mailto:pusbangkomsdaptu@gmail.com" class="btn btn-sm btn-primary shrink-0">
            <i data-lucide="mail" class="w-3.5 h-3.5"></i>
            Kirim Email
        </a>
    </div>
</main>
@endsection
