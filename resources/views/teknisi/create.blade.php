<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <title>Tambah Teknisi Support</title>
</head>

<body data-bs-theme="dark">
  <nav class="navbar bg-dark border-bottom border-body">
    <div class="container-fluid pb-2 justify-content-center">
      <span class="navbar-brand mb-0 h1">Tambah Data Teknisi Support</span>
    </div>
  </nav>

  <div class="container mt-4 mb-5">
    <form action="{{ route('teknisi.store') }}" method="POST" enctype="multipart/form-data" class="mx-auto" style="max-width: 800px;">
      @csrf
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $pesanError)
              <li>{{ $pesanError }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" id="inputNama" name="nama" placeholder="Nama Lengkap"
                   value="{{ old('nama') }}" required>
            <label for="inputNama">Nama Lengkap</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" id="inputNik" name="nik" placeholder="NIK" maxlength="16"
                   pattern="[0-9]{16}" title="NIK terdiri dari 16 digit angka"
                   value="{{ old('nik') }}" required>
            <label for="inputNik">ID / NIK Teknisi (16 digit)</label>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <div class="form-floating">
            <input type="email" class="form-control" id="inputEmail" name="email" placeholder="name@example.com"
                   value="{{ old('email') }}" required>
            <label for="inputEmail">Email Perusahaan</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="tel" class="form-control" id="inputNoHp" name="noHp" placeholder="08xxxxxxxxxx"
                   value="{{ old('noHp') }}">
            <label for="inputNoHp">Nomor HP (opsional)</label>
          </div>
        </div>
      </div>

      <div class="form-floating mb-3">
        <textarea class="form-control" id="inputAlamat" name="alamat" placeholder="Alamat" style="height: 90px;">{{ old('alamat') }}</textarea>
        <label for="inputAlamat">Alamat (opsional)</label>
      </div>

      <div class="form-floating mb-3">
        <select class="form-select" id="inputKeahlian" name="keahlian" required>
          <option value="">Pilih spesialisasi...</option>
          @foreach (['Network', 'Database', 'Hardware'] as $opsi)
            <option value="{{ $opsi }}" @selected(old('keahlian') === $opsi)>{{ $opsi }}</option>
          @endforeach
        </select>
        <label for="inputKeahlian">Keahlian Khusus</label>
      </div>

      <div class="mb-3">
        <label for="inputFoto" class="form-label">Upload Foto Profil (maks. 2 MB)</label>
        <input class="form-control" type="file" id="inputFoto" name="foto" accept="image/jpeg,image/png,image/webp" required>
      </div>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
        <a href="{{ route('teknisi.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
      </div>

    </form>
  </div>
</body>

</html>