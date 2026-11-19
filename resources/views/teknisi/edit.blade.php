<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <title>Edit Kontak - Kontak Internal</title>
</head>

<body>
    <nav class="navbar navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('teknisi.index') }}">Kontak Internal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Menu Navigasi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('teknisi.index') }}">Daftar Kontak</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container main-content mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm border-0 mt-3 mb-5">
                    <div class="card-header bg-dark text-white p-3">
                        <h4 class="m-0 fs-5">Edit Data Kontak</h4>
                    </div>
                    <div class="card-body p-4">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('teknisi.update', $teknisi->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="text-center mb-4">
                                @if ($teknisi->foto)
                                    <img src="{{ asset('storage/' . $teknisi->foto) }}" alt="Foto saat ini"
                                         class="rounded-circle mb-2" style="width: 100px; height: 100px; object-fit: cover; background-color: #e9ecef;">
                                @endif
                                <div>
                                    <label for="inputFoto" class="form-label small text-muted">Ubah Foto (kosongkan jika tidak diganti)</label>
                                    <input type="file" id="inputFoto" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="inputNama" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="inputNama" name="nama" placeholder="Masukkan nama"
                                       value="{{ old('nama', $teknisi->nama) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="inputNik" class="form-label fw-semibold">NIK (16 digit)</label>
                                <input type="text" class="form-control" id="inputNik" name="nik" maxlength="16" pattern="[0-9]{16}"
                                       value="{{ old('nik', $teknisi->nik) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="inputAlamat" class="form-label fw-semibold">Alamat</label>
                                <textarea class="form-control" id="inputAlamat" name="alamat" rows="2" placeholder="Masukkan alamat">{{ old('alamat', $teknisi->alamat) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="inputKeahlian" class="form-label fw-semibold">Keahlian / Kategori</label>
                                <select class="form-select" id="inputKeahlian" name="keahlian">
                                    <option value="Network" {{ old('keahlian', $teknisi->keahlian) == 'Network' ? 'selected' : '' }}>Network</option>
                                    <option value="Database" {{ old('keahlian', $teknisi->keahlian) == 'Database' ? 'selected' : '' }}>Database</option>
                                    <option value="Hardware" {{ old('keahlian', $teknisi->keahlian) == 'Hardware' ? 'selected' : '' }}>Hardware</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="inputEmail" class="form-label fw-semibold">Email (Gmail)</label>
                                <input type="email" class="form-control" id="inputEmail" name="email" placeholder="contoh@gmail.com"
                                       value="{{ old('email', $teknisi->email) }}" required>
                            </div>

                            <div class="mb-4">
                                <label for="inputNoHp" class="form-label fw-semibold">Nomor Kontak / HP</label>
                                <input type="tel" class="form-control" id="inputNoHp" name="noHp" placeholder="08xxxxxxxxxx"
                                       value="{{ old('noHp', $teknisi->no_hp) }}">
                            </div>

                            <div class="d-flex gap-2 justify-content-end pt-2">
                                <a href="{{ route('teknisi.index') }}" class="btn btn-secondary px-4">Batal</a>
                                <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>