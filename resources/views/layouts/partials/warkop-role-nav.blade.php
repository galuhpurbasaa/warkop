@php
    $navBase = 'block px-5 py-3 text-sm font-semibold rounded-xl transition-colors';
    $navActive = 'bg-[#714f36] text-white shadow-sm';
    $navIdle = 'text-gray-700 hover:bg-[#e9e2d9]';
@endphp

@if (auth()->user()->isAdmin())
    <a href="{{ route('dashboard') }}" class="{{ $navBase }} {{ request()->routeIs('dashboard') ? $navActive : $navIdle }}">Dasbor</a>
@endif

<a href="{{ route('pos.index') }}" class="{{ $navBase }} {{ request()->routeIs('pos*') ? $navActive : $navIdle }}">Mesin Kasir</a>
<a href="{{ route('transactions.history') }}" class="{{ $navBase }} {{ request()->routeIs('transactions.*') ? $navActive : $navIdle }}">Riwayat Transaksi</a>

@if (auth()->user()->isAdmin())
    <a href="{{ route('products.index') }}" class="{{ $navBase }} {{ request()->routeIs('products.*') ? $navActive : $navIdle }}">Kelola Menu</a>
    @if (Route::has('reports.index'))
        <a href="{{ route('reports.index') }}" class="{{ $navBase }} {{ request()->routeIs('reports.*') ? $navActive : $navIdle }}">Laporan Penjualan</a>
    @endif
      <a href="{{ route('users.index') }}" class="{{ $navBase }} {{ request()->routeIs('users.*') ? $navActive : $navIdle }}">Pengguna</a>
@endif

<!-- <a href="{{ route('profile.edit') }}" class="{{ $navBase }} {{ request()->routeIs('profile.*') ? $navActive : $navIdle }}">Profil Saya</a>
