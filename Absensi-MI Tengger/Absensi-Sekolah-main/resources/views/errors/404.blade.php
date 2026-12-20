<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Akses Dibatasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .error-card { text-align: center; padding: 40px; background: white; border-radius: 15px; shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="error-card shadow">
        <h1 class="display-1 fw-bold text-danger">403</h1>
        <h2 class="mb-3">Waduh, Akses Ditolak!</h2>
        <p class="text-muted">Maaf ya Bos, kamu cuma punya akses buat kelas kamu sendiri.</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary px-4">Balik ke Dashboard</a>
    </div>
</body>
</html>