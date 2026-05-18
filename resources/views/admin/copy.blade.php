<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">


    <link rel="apple-touch-icon" type="image/png" href="https://cpwebassets.codepen.io/assets/favicon/apple-touch-icon-5ae1a0698dcc2402e9712f7d01ed509a57814f994c660df9f7a952f3060705ee.png" />
    <meta name="apple-mobile-web-app-title" content="CodePen">
    <link rel="shortcut icon" href="{{ asset('assets/icons/logoDA.png') }}">
    <link rel="mask-icon" type="image/x-icon" href="https://cpwebassets.codepen.io/assets/favicon/logo-pin-b4b4269c16397ad2f0f7a01bcdf513a1994f4c94b8af2f191c09eb0d601762b1.svg" color="#111" />

    <script src="https://cpwebassets.codepen.io/assets/common/stopExecutionOnTimeout-2c7831bb44f98c1391d6a4ffda0e1fd302503391ca806e7fcc7b9b87197aec26.js"></script>

    <title>Kelola Slider - Daarul Azmi</title>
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
                            <a href="{{ url('dashboard') }}" class="btn btn-danger btn-sm float-end">Kembali</a>
                            <a href="{{ route('blog.create') }}" class="btn btn-success"><i class="bi bi-plus-circle"></i><span>Buat Artikel</span></a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Pesan Sukses -->
                        @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade-show" role="alert">
                            <strong>Informasi</strong> {{ session('success') }}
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
                                    <th>Image</th>
                                    <th>Judul</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $startNumber = ($artikels->currentPage() - 1) * $artikels->perPage() + 1;
                                @endphp

                                @foreach ($artikels as $artikel)
                                <tr>
                                    <td>{{ $startNumber++ }}</td>
                                    <td>
                                        <img src="{{ asset('storage/artikel/' . $artikel->image) }}" height="100" alt="">
                                    </td>
                                    <td>
                                        {{ $artikel->judul }}
                                    </td>
                                    <td>
                                        <a href="{{ route('blog.edit', $artikel->id) }}" class="btn btn-warning mb-2"><i class="bi bi-pen text-white" data-bs-toggle="tooltop" title="Edit"></i></a>
                                        <form action="{{ route('blog.destroy', $artikel->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="btn btn-danger"><i class="bi bi-trash text-white"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $artikels->links('pagination::bootstrap-4') }}
                </div>
            </div>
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