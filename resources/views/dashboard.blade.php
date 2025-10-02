<h1>Halo, {{ auth()->user()->nama_lengkap }}</h1>
<p>Role: {{ $role }}</p>

@if($role == 'Admin')
    <p>Menu: Kelola User, Kelola Buku</p>
@elseif($role == 'Petugas')
    <p>Menu: Peminjaman, Pengembalian</p>
@elseif($role == 'Anggota')
    <p>Menu: Lihat Katalog, Pinjam Buku</p>
@endif

<a href="{{ route('logout') }}">Logout</a>
