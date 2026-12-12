<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\OutletTypes;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'businessTypes' => collect(OutletTypes::active())->map(fn (array $type) => $type['label'])->all(),
            'googleEnabled' => filled(config('services.google.client_id')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'phone' => preg_replace('/[\s\-().]/', '', (string) $request->input('phone')),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'business_name' => ['required', 'string', 'max:100'],
            'business_type' => ['required', Rule::in(array_keys(OutletTypes::active()))],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'terms' => ['accepted'],
        ], [
            'required' => ':Attribute wajib diisi.',
            'max' => ':Attribute maksimal :max karakter.',
            'in' => 'Pilih :attribute yang tersedia.',
            'phone.regex' => 'Masukkan nomor WhatsApp yang valid, contoh 081234567890.',
            'email' => 'Format email tidak valid.',
            'lowercase' => 'Email harus ditulis dengan huruf kecil.',
            'unique' => 'Email ini sudah terdaftar. Silakan masuk.',
            'confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'password.min' => 'Kata sandi minimal :min karakter.',
            'password.letters' => 'Kata sandi harus mengandung huruf.',
            'password.numbers' => 'Kata sandi harus mengandung angka.',
            'terms.accepted' => 'Anda perlu menyetujui syarat & ketentuan.',
        ], [
            'name' => 'nama lengkap',
            'business_name' => 'nama usaha',
            'business_type' => 'jenis usaha',
            'phone' => 'nomor WhatsApp',
            'password' => 'kata sandi',
            'terms' => 'syarat & ketentuan',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'business_name' => $data['business_name'],
            'business_type' => $data['business_type'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        // Mengirim email verifikasi. Akun baru bisa dipakai masuk setelah email diverifikasi.
        event(new Registered($user));

        $request->session()->put(EmailVerificationController::SESSION_EMAIL, $user->email);

        return redirect()->route('verification.notice')
            ->with('status', 'Akun berhasil dibuat, ' . $user->name . '. Kami sudah mengirim link verifikasi ke email Anda.');
    }
}
