<?php
namespace App\Http\Controllers;
use App\Jobs\KirimEmailSelamatDatang;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
class GoogleController extends Controller
{
// 1) Arahkan user ke halaman login Google
public function redirect()
{
return Socialite::driver('google')->redirect();
}
// 2) Google mengembalikan user ke sini setelah login berhasil
public function callback(Request $request)
{
try {
$googleUser = Socialite::driver('google')->user();
} catch (\Throwable $e) {
return redirect()->route('login')
->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
}
// 3) Cari user berdasarkan google_id, atau email (jika dulu daftar manual)
$googleEmail = $googleUser->getEmail();
$configuredAdminEmail = (string) config('services.google.admin_email', '');
$isConfiguredAdmin = $googleEmail !== null
&& $configuredAdminEmail !== ''
&& strcasecmp(trim($googleEmail), trim($configuredAdminEmail)) === 0;

$user = User::where('google_id', $googleUser->getId())
->orWhere('email', $googleEmail)
->first();
$userBaru = false;
if (! $user) {
// 4a) Belum terdaftar -> buat akun baru
$user = User::create([
'name' => $googleUser->getName(),
'email' => $googleEmail,
'google_id' => $googleUser->getId(),
'avatar' => $googleUser->getAvatar(),
'email_verified_at' => now(),
'role' => $isConfiguredAdmin ? 'admin' : 'user',
]);
$userBaru = true;
} else {
// 4b) Sudah terdaftar -> perbarui data Google-nya
$updates = [
'google_id' => $googleUser->getId(),
'avatar' => $googleUser->getAvatar(),
];

if ($isConfiguredAdmin) {
$updates['role'] = 'admin';
}

$user->update($updates);
}
// 5) Login-kan user ke aplikasi Laravel
Auth::login($user, remember: true);
$request->session()->regenerate();
// 6) Khusus user baru: kirim email & notifikasi lewat queue
if ($userBaru) {
KirimEmailSelamatDatang::dispatch($user);
$admin = User::where('role', 'admin')->first();
$admin?->notify(new UserBaruNotification($user));
}
return redirect()->intended(route('dashboard'))
->with('success', 'Selamat datang, '.$user->name.'!');
}
}