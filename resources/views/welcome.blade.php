@extends('layouts.app')

@section('content')
<div class="container mt-5 text-center">
    <h1>Sistem Informasi Apotek</h1>
    <p class="text-muted">Kelola data kategori obat dan daftar obat.</p>
    <div class="d-flex justify-content-center gap-2 mt-4">
        <a href="{{ route('kategori.index') }}" class="btn-solid theme-primary">Data Kategori</a>
        <a href="{{ route('obat.index') }}" class="btn-solid theme-success">Data Obat</a>
    </div>
</div>
@endsection