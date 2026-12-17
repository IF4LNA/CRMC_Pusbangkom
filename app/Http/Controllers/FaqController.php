<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Halaman bantuan & FAQ (route "/faq").
 *
 * Isinya panduan singkat penggunaan aplikasi untuk seluruh pengguna yang
 * sudah masuk. Halaman ini sengaja tidak menyimpan data di database:
 * pertanyaan dan jawaban ditulis langsung di view supaya mudah dirawat
 * dan tidak menambah tabel baru.
 */
class FaqController extends Controller
{
    public function index(): View
    {
        return view('faq.index');
    }
}
