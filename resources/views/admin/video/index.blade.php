<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">


    <link rel="apple-touch-icon" type="image/png" href="https://cpwebassets.codepen.io/assets/favicon/apple-touch-icon-5ae1a0698dcc2402e9712f7d01ed509a57814f994c660df9f7a952f3060705ee.png" />
    <meta name="apple-mobile-web-app-title" content="CodePen">
    <link rel="shortcut icon" href="{{ asset('assets/icons/logoDA.png') }}">
    <link rel="mask-icon" type="image/x-icon" href="https://cpwebassets.codepen.io/assets/favicon/logo-pin-b4b4269c16397ad2f0f7a01bcdf513a1994f4c94b8af2f191c09eb0d601762b1.svg" color="#111" />

    <script src="https://cpwebassets.codepen.io/assets/common/stopExecutionOnTimeout-2c7831bb44f98c1391d6a4ffda0e1fd302503391ca806e7fcc7b9b87197aec26.js"></script>

    <title>Kelola Youtube - Daarul Azmi</title>
    <link rel="stylesheet" href="{{ asset('assets/css/detail.style.css') }}">
    <link rel="canonical" href="https://codepen.io/reezhdesign/pen/PoQgBjd">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css'>

    <script>
        window.console = window.console || function(t) {};
    </script>
</head>

<body translate="no">
    <div class="container py-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>
                            <a href="{{ url('dashboard') }}" class="btn btn-danger float-end"><i class="bi bi-arrow-left-circle"></i><span> Kembali</span></a>
                            <a href="#addMemberModal" class="btn btn-success" data-bs-toggle="modal"><i class="bi bi-plus-circle"></i><span> Tambah Video Baru</span></a>
                        </h4>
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
                                <li>{{ $error  }}</li>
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
                                    <th>Video</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $startNumber = ($videos->currentPage() - 1) * $videos->perPage() + 1;
                                @endphp

                                @foreach ($videos as $item)
                                <tr>
                                    <td>{{ $startNumber++ }}</td>
                                    <td>
                                        {{ $item->judul }}
                                    </td>
                                    <td>
                                        <iframe height="150" src="https://www.youtube.com/embed/{{ $item->youtube_code }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay;
                                clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-warning btn-sm mb-2" data-bs-target="#editVideo{{ $item->id }}" data-bs-toggle="modal"><i class="bi bi-pen text-white" data-bs-toggle="tooltop" title="Edit"></i></a>
                                        <form action="{{ route('video.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="btn btn-danger btn-sm"><i class="bi bi-trash text-white"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $videos->links('pagination::bootstrap-4') }}
                </div>
            </div>
            <div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="tambahVideoLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="tambahVideoLabel">Modal Video</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('video.store') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="">Judul</label>
                                    <input type="text" name="judul" class="form-control">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="">Youtube Code</label>
                                    <input type="text" name="youtube_code" class="form-control">
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Edit Modal HTML -->
            @foreach ($videos as $item)
            <div class="modal fade" id="editVideo{{ $item->id }}" tabindex="-1" aria-labelledby="editVideoLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="editVideoLabel">Modal Edit</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('video.update', $item->id) }}" method="POST">
                                @csrf

                                <input type="hidden" name="id_video" value="{{ $item->id }}">

                                <div class="form-group mb-3">
                                    <label for="">Judul</label>
                                    <input type="text" name="judul" class="form-control" value="{{ $item->judul }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="">Youtube Code</label>
                                    <input type="text" name="youtube_code" class="form-control" value="{{ $item->youtube_code }}">
                                </div>

                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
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
</body>

</html>