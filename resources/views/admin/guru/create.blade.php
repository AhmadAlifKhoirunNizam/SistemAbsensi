<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Guru & Akun | Modern Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* Navbar Clean */
        .navbar-custom {
            background: white;
            padding: 1rem 5%;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }

        .logo-wrapper {
            display: flex; align-items: center; gap: 12px; text-decoration: none;
        }

        .logo-wrapper img { width: 40px; height: 40px; border-radius: 8px; }
        .logo-wrapper span { font-weight: 700; font-size: 1.1rem; color: #1e293b; }

        /* Full Width Container */
        .container-fluid {
            max-width: 100%;
            padding: 0 40px;
        }

        /* Title di Luar Card (Senada Manajemen Guru) */
        .page-header {
            margin-bottom: 30px;
        }

        .main-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            background: #ffffff;
            padding: 40px;
        }

        .section-title {
            font-size: 0.85rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #3b82f6;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }
        .section-title i { margin-right: 12px; font-size: 1.1rem; }

        /* Form Styling */
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            border-color: #3b82f6;
        }

        .input-group-text {
            border-radius: 12px 0 0 12px;
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #94a3b8;
        }

        /* Button Styling */
        .btn-save {
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px 40px;
            font-weight: 700;
            transition: all 0.3s;
        }

        .btn-save:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.2);
        }

        .btn-back {
            background: transparent;
            color: #64748b;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-back:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .divider {
            width: 1px;
            background: #f1f5f9;
            height: 100%;
        }
    </style>
</head>
<body>

<nav class="navbar-custom d-flex justify-content-between align-items-center">
    <a href="{{ route('dashboard') }}" class="logo-wrapper">
        <img src="{{ asset('img/LOGO MI Tengger.jpg') }}" alt="logo">
        <span>SistemAbsensi</span>
    </a>
</nav>

<div class="container-fluid">
    <div class="page-header">
        <h3 class="fw-bold mb-1">Registrasi Guru Baru</h3>
        <p class="text-muted small mb-0">Lengkapi kredensial akun dan informasi personal guru.</p>
    </div>

    <div class="main-card">
        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-4 mb-4 shadow-sm">
                <ul class="mb-0 small fw-medium">
                    @foreach($errors->all() as $error)
                        <li><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.guru.store') }}" method="POST">
            @csrf
            <div class="row g-5">
                <div class="col-lg-4">
                    <h6 class="section-title"><i class="fas fa-shield-alt"></i> Kredensial Login</h6>
                    
                    <div class="mb-4">
                        <label class="form-label">Username / Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-at"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="Contoh: guru_selvi" value="{{ old('username') }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password Akun</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                        </div>
                        <small class="text-muted mt-2 d-block small">Gunakan kombinasi huruf dan angka.</small>
                    </div>
                </div>

                <div class="col-lg-1 d-none d-lg-flex justify-content-center">
                    <div class="divider"></div>
                </div>

                <div class="col-lg-7">
                    <h6 class="section-title"><i class="fas fa-id-card"></i> Informasi Personal</h6>
                    
                    <div class="mb-4">
                        <label class="form-label">Gunakan Data Guru Existing? (Opsional)</label>
                        <select name="id_guru" id="select_guru_existing" class="form-select">
                            <option value="">-- Guru Baru (Input Manual) --</option>
                            @foreach($guruList as $guru)
                                <option value="{{ $guru->id_guru }}" data-nama="{{ $guru->nama }}" data-nip="{{ $guru->nip }}">
                                    {{ $guru->nama }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-info mt-2 d-block small">Pilih jika guru sudah terdaftar namun belum punya akun.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Nama Lengkap & Gelar</label>
                        <input type="text" name="name" id="input_nama" class="form-control" placeholder="Nama Beserta Gelar" value="{{ old('name') }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">NIP (Opsional)</label>
                            <input type="text" name="nip" id="input_nip" class="form-control" placeholder="Isi NIP jika ada">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Tugaskan ke Kelas</label>
                            <select name="id_kelas" class="form-select">
                                <option value="">-- Tanpa Kelas --</option>
                                @foreach($kelasList as $kelas)
                                    <option value="{{ $kelas->id_kelas }}">{{ $kelas->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center">
                @if($from == 'index')
                    <a href="{{ route('admin.guru.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Guru
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn-back">
                        <i class="fas fa-home me-2"></i> Kembali ke Dashboard
                    </a>
                @endif

                <button type="submit" class="btn-save shadow-sm">
                    <i class="fas fa-check-circle me-2"></i> Simpan Data & Buat Akun
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Logic Smart Input
    const selectGuru = document.getElementById('select_guru_existing');
    const inputNama = document.getElementById('input_nama');
    const inputNip = document.getElementById('input_nip');

    selectGuru.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (this.value !== "") {
            inputNama.value = selectedOption.getAttribute('data-nama');
            inputNip.value = selectedOption.getAttribute('data-nip');
            inputNama.readOnly = true;
            inputNip.readOnly = true;
            inputNama.style.backgroundColor = "#f8fafc";
            inputNip.style.backgroundColor = "#f8fafc";
        } else {
            inputNama.value = "";
            inputNip.value = "";
            inputNama.readOnly = false;
            inputNip.readOnly = false;
            inputNama.style.backgroundColor = "#ffffff";
            inputNip.style.backgroundColor = "#ffffff";
        }
    });
</script>

</body>
</html>