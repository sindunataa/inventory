<h1>Hallo, {{ $nama }}</h1>
<p>Aplikasi {{ config('app.name') }} sudah berjalan </p>
<p>Waktu server: {{ now()->format('d-m-Y H:i:s') }} </p>
<p>Tujuan saya belajar laravel adalah {{ $goal }}</p>