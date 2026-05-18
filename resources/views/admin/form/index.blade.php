@extends('layouts.admin')
@section('page-title', 'Kelola Artikel')
@section('content')
<div class="container-fluid">
    <div class="bg-white mb-4">
        <div class="card-body py-3 d-flex justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Data Brosur</h6>
            <div>
                <a href="{{ url('dashboard') }}" class="btn btn-sm btn-danger">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="#tambahTextLink" class="btn btn-sm btn-success"
                    data-bs-toggle="modal">
                    <i class="fas fa-plus"></i> Tambah Brosur Baru</a>
            </div>
        </div>

        <div class="card-body">
            <!-- Pesan Sukses -->
            @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade-show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if (count($errors) > 0)
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Link</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $no = 1;
                    @endphp

                    @foreach ($textLinks as $item)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>
                            {{ $item->judul }}
                        </td>
                        <td>
                            {{ $item->url }}
                        </td>
                        <td>
                            <a href="#" class="btn btn-warning btn-sm" data-bs-target="#editTextLink{{ $item->id }}" data-bs-toggle="modal"><i class="fas fa-edit" data-bs-toggle="tooltop" title="Edit"></i></a>
                            <form action="{{ route('text-link.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Edit Modal -->
        @foreach ($textLinks as $item)
        <!-- Edit Modal -->
        <div class="modal fade" id="editTextLink{{ $item->id }}" tabindex="-1" aria-labelledby="editTextLinkLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editTextLinkLabel">Modal Edit</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('text-link.update', $item->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label for="">Judul</label>
                                <input type="text" name="judul" class="form-control" value="{{ $item->judul }}">
                            </div>

                            <div class="form-group mb-3">
                                <label for="">Link</label>
                                <input type="text" name="url" class="form-control" value="{{ $item->url }}">
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @endforeach

        <!-- Modal -->
        <div class="modal fade" id="tambahTextLink" tabindex="-1" aria-labelledby="tambahTextLinkLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="tambahTextLinkLabel">Modal Text Link</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('text-link.store') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="">Judul</label>
                                <input type="text" name="judul" class="form-control">
                            </div>

                            <div class="form-group mb-3">
                                <label for="">Link</label>
                                <input type="text" name="url" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js'></script>
<script src='https://han109k.github.io/light-switch-bootstrap/switch.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js'></script>
<script id="rendered-js">
    // Main Function
    (function() {
        if (!lightSwitch) {
            return;
        }
    })();
</script>

</html>