<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>


<div class="container py-5">
    <div class="card">
        <div class="card-header">
            <h4>Buat Halaman Baru
                <a href="{{ route('admin.menus.index') }}" class="btn btn-danger float-right"><i class="bi bi-arrow-left-circle"></i><span> Kembali</span></a>
            </h4>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.menus.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Judul Menu</label>
                    <input type="text" name="title" class="form-control" placeholder="kontak">
                </div>

                <div class="mb-3">
                    <label>Atau Pilih Page</label>
                    <select name="page_id" class="form-control">
                        <option value="">-- Pilih Page --</option>
                        @foreach ($pages as $page)
                        <option value="{{ $page->id }}">
                            {{ $page->title }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Urutan</label>
                    <input type="number" name="order" class="form-control" value="0">
                </div>
                <div class="form-group">
                    <label>Parent Menu</label>
                    <select name="parent_id" class="form-control">
                        <option value="">Menu Utama</option>

                        @foreach($menus as $menu)
                        <option value="{{ $menu->id }}">
                            {{ $menu->title }}
                        </option>
                        @endforeach

                    </select>
                </div>
                <button class="btn btn-success">Simpan Menu</button>
            </form>
        </div>
    </div>
</div>


<style>
    .card-header h3 {
        margin: 0;
    }

    .img-fluid {
        border: 1px solid #ddd;
        padding: 5px;
        background: #f8f9fa;
    }
</style>