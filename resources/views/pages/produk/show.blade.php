@extends('layouts.master')

@section('konten')
    <h1>Daftar Produk Kami</h1>
    <hr>

    <!-- Tombol Tambah Data -->
    <a href="/product/create" class="btn btn-dark mb-3">Tambah Data</a>

    <!-- Info Toko -->
    <div class="alert alert-secondary">
        <b>Nama Toko :</b> {{ $data_toko['nama_toko'] }} <br>
        <b>Alamat :</b> {{ $data_toko['alamat'] }} <br>
        <b>Tipe Toko :</b> {{ $data_toko['type'] }}
    </div>

    <!-- Pesan Sukses -->
    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <!-- Daftar Produk -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            Daftar Produk
            <form class="input-group" style="width: 350px">
                <input 
                        type="text" 
                        name="keyword" 
                        class="form-control" 
                        placeholder="Cari data produk" 
                        value="{{ request('keyword') }}"
                    >
                    <button class="btn btn-warning" type="submit">Cari Data</button>
                    @if (Request()->keyword != '')
                        <a href="/product" class="btn btn-outline-info">Reset</a>
                    @endif
            </form>  
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_produk as $item)
                    <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->harga }}</td>
                            <td>{{ $item->deskripsi_produk }}</td>
                            <td>
                                <!-- Tombol Hapus -->
                                <button type="button" 
                                        class="btn btn-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#hapus{{ $item->id_produk }}">
                                    Hapus
                                </button>

                                <!-- Tombol Edit -->
                                <a href="/product/{{ $item->id_produk }}/edit" class="btn btn-dark">Edit</a>

                                <!-- Tombol Detail -->
                                <a href="/product/{{ $item->id_produk }}" class="btn btn-warning">Detail</a>
                            </td>
                        </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Data yang anda cari tidak ditemukan !!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus (HARUS DI LUAR TABLE) -->
    @foreach ($data_produk as $item)
        <div class="modal fade" id="hapus{{ $item->id_produk }}" tabindex="-1" 
             aria-labelledby="modalLabel{{ $item->id_produk }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel{{ $item->id_produk }}">
                            Konfirmasi Hapus
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus 
                        <b>{{ $item->nama_produk }}</b>?
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form action="/product/{{ $item->id_produk }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    @endforeach
@endsection