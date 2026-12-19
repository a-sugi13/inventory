<h1>Halo, {{ $nama }}!</h1>
<p>Aplikasi {{ config('app.name') }} sudah berjalan.</p>
<p>Waktu server: {{ now()->format('d-m-Y H:i') }}</p>

<p>Tujuan saya belajar Laravel adalah {{ $goal }}</p>