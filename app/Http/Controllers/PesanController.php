<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\PesanBaru;

class PesanController extends Controller
{
    public function kirim(Request $request)
    {
        $data = $request->all();

        try {
            Mail::to('vikry344@gmail.com')->send(new PesanBaru($data));

            // Tambahkan ->withFragment('contact') agar browser otomatis scroll ke ID contact
            return redirect()
                ->to(url()->previous() . '#contact')
                ->with('success', 'Pesan berhasil dikirim ke email!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim pesan: ' . $e->getMessage());
        }
    }
}
