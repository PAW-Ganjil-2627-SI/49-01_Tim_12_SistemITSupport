<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <title>Kontak Teknisi</title>
</head>

<body>

    <nav class="navbar navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            {{-- Tombol hamburger di sebelah kiri --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#menuSamping" aria-controls="menuSamping" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand ms-3 me-auto" href="{{ route('teknisi.index') }}">Kontak Teknisi</a>

            {{-- Menu yang muncul dari sisi kiri saat hamburger diklik --}}
            <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="menuSamping"
                aria-labelledby="menuSampingLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="menuSampingLabel">Menu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                        aria-label="Tutup"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav flex-grow-1">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ route('teknisi.index') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('teknisi.create') }}">Tambah Data</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <header class="container" style="margin-top: 100px;">
        <h1 class="mb-3">Kontak Teknisi</h1>

        {{-- Notifikasi (diisi controller lewat session) --}}
        @if (session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif

        {{-- Form cari dan filter (dikirim lewat GET) --}}
        <form method="GET" action="{{ route('teknisi.index') }}" class="row g-2 mb-3">
            <div class="col-12 col-md-6">
                <input type="search" name="q" class="form-control" placeholder="Cari nama teknisi..." value="{{ $cari }}">
            </div>
            <div class="col-6 col-md-3">
                <select name="keahlian" class="form-select">
                    <option value="">Semua</option>
                    @foreach (['Network', 'Database', 'Hardware'] as $opsi)
                        <option value="{{ $opsi }}" @selected($keahlian === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Cari</button>
                <a href="{{ route('teknisi.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
            </div>
        </form>
    </header>

    <div class="container mb-5">
        <div class="Grid">
            @forelse ($daftarTeknisi as $teknisi)
                <div class="item">
                    <div class="profile">
                        <div class="foto" style="background-image: url('{{ asset('storage/' . $teknisi->foto) }}'); background-size: cover; background-position: center;"></div>
                    </div>
                    <div class="info">
                        <p><strong>Nama:</strong> {{ $teknisi->nama }}</p>
                        <p><strong>NIK:</strong> {{ $teknisi->nik }}</p>
                        <p><strong>Keahlian:</strong> {{ $teknisi->keahlian }}</p>
                        <p><strong>Gmail:</strong> {{ $teknisi->email }}</p>

                        <div class="d-flex gap-2 mt-2">
                            <a href="{{ route('teknisi.edit', $teknisi) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                            <button type="button" class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal" data-bs-target="#modalHapus"
                                data-url="{{ route('teknisi.destroy', $teknisi) }}"
                                data-nama="{{ $teknisi->nama }}">Hapus</button>
                        </div>
                    </div>
                </div>
            @empty
                <p>Data teknisi tidak ditemukan.</p>
            @endforelse
        </div>
    </div>

    {{-- Modal konfirmasi hapus (satu modal dipakai untuk semua kartu) --}}
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="formHapus" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Teknisi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Yakin ingin menghapus <strong id="namaHapus"></strong>? Data tidak dapat dikembalikan.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Saat tombol Hapus diklik, isi alamat tujuan dan nama ke dalam modal
        var modalHapus = document.getElementById('modalHapus');
        modalHapus.addEventListener('show.bs.modal', function (event) {
            var tombol = event.relatedTarget;
            document.getElementById('formHapus').setAttribute('action', tombol.getAttribute('data-url'));
            document.getElementById('namaHapus').textContent = tombol.getAttribute('data-nama');
        });
    </script>

</body>

</html>