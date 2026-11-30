<x-mail::message>
# Halo, {{ $user->name }}!

Terima kasih telah mendaftar di **Sistem Peminjaman Laboratorium**.

Sesuai ketentuan keamanan akun, berikut adalah tautan apabila Anda ingin melakukan pengaturan ulang (reset) password akun Anda:

<x-mail::button :url="route('password.request')">
Reset Password Sekarang
</x-mail::button>

Jika Anda tidak merasa melakukan registrasi ini, silakan abaikan email ini.

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
