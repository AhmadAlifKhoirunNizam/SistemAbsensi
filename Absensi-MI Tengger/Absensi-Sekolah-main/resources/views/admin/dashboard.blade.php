<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Admin | MI Roudlotut Thoibin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4f46e5;
            --bg-body: #f8fafc;
            --text-main: #1e293b;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--bg-body); 
            color: var(--text-main);
        }

        /* Header */
        .navbar-custom {
            background: white;
            padding: 1rem 5%;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .logo-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-wrapper img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
        }

        .logo-wrapper span {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-main);
        }

        /* Stats & Menu Cards */
        .action-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
        }

        .action-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.08);
            color: inherit;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        /* Kelas Grid */
        .kelas-card {
            background: white;
            border-radius: 24px;
            padding: 2rem 1rem;
            text-align: center;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: 0.3s;
        }

        .kelas-card:hover {
            background: #eff6ff;
            border-color: var(--primary);
            transform: scale(1.02);
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            background: #eff6ff;
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 15px;
        }

        .btn-logout {
            background: #fee2e2;
            color: #dc2626;
            border: none;
            padding: 8px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <nav class="navbar-custom d-flex justify-content-between align-items-center">
        <a href="#" class="logo-wrapper">
            <img src="{{ asset('img/LOGO MI Tengger.jpg') }}" alt="logo">
            <span>SistemAbsensi</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt me-1"></i> Keluar
            </button>
        </form>
    </nav>

    <div class="container py-5">
        <div class="mb-5">
            <h2 class="fw-bold">Halo, Admin 👋</h2>
            <p class="text-muted">Kelola data guru dan pantau absensi siswa hari ini.</p>
        </div>

        <h5 class="fw-bold mb-3">Manajemen Sekolah</h5>
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <a href="{{ route('admin.guru.index') }}" class="action-card">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-user-tie fa-lg"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Kelola Data Guru</h6>
                    <p class="text-muted small mb-0">Atur profil guru, edit data, dan reset password wali kelas.</p>
                </a>
            </div>
            <div class="col-md-6">
                <a href="{{ route('admin.guru.create', ['from' => 'dashboard']) }}" class="action-card">
                    <div class="icon-box bg-success bg-opacity-10 text-success">
                        <i class="fas fa-plus-circle fa-lg"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Tambah Guru Baru</h6>
                    <p class="text-muted small mb-0">Daftarkan guru baru dan buatkan akun login aplikasi.</p>
                </a>
            </div>
        </div>

        <h5 class="fw-bold mb-3">Pantau Kelas</h5>
        <div class="row g-4">
            @foreach($kelasList as $k)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="kelas-card" onclick="window.location.href='{{ route('absensi.show', $k->id_kelas) }}'">
                    <div class="icon-circle">
                        <i class="fas fa-school"></i>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $k->nama_kelas }}</h5>
                    <small class="text-muted">Klik untuk Masuk</small>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</body>
</html>