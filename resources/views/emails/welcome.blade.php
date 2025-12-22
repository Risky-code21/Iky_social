@component('mail::message')
# Halo {{ $user->name }} 👋

Selamat datang di **IkySocial**! Senang kamu bergabung.

Beberapa hal yang bisa kamu lakukan:
- Lengkapi profil
- Verifikasi email (jika ada)
- Jelajahi fitur

@component('mail::button', ['url' => config('app.url')])
Buka Dashboard
@endcomponent

Salam,<br>
Tim IkySocial
@endcomponent
