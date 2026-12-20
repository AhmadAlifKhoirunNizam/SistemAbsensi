<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentukan Wali Kelas - {{ $kelas->nama_kelas }}</title>

  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  <style>
    body {
      background: #f8fafc;
    }

    .page-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .wali-card {
      width: 100%;
      max-width: 560px;
      background: #ffffff;
      border-radius: 16px;
      padding: 28px;
      box-shadow: 0 10px 25px rgba(0,0,0,.06);
    }

    .wali-card h4 {
      font-weight: 700;
      margin-bottom: 6px;
    }

    .wali-card p {
      margin-bottom: 24px;
      color: #64748b;
    }

    .form-label {
      font-weight: 600;
      margin-bottom: 8px;
      display: block;
    }

    .form-select {
      padding: 12px 14px;
      border-radius: 12px;
      font-size: 0.95rem;
    }

    .action-buttons {
      display: flex;
      gap: 12px;
      margin-top: 28px;
    }
  </style>
</head>

<body>

<div class="page-wrapper">

  <div class="wali-card">

    <h4>Tentukan Wali Kelas ({{ $kelas->nama_kelas }})</h4>
    <p>Pilih guru yang akan ditugaskan sebagai wali kelas ini.</p>

    <form action="{{ route('guru.update_kelas', $kelas->id_kelas) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-4">
        <label class="form-label">Pilih Wali Kelas</label>
        <select name="id_guru" class="form-select" required>
          <option value="" disabled>-- Pilih Guru --</option>
          @foreach($guruList as $guru)
            <option value="{{ $guru->id_guru }}"
              {{ $kelas->id_guru == $guru->id_guru ? 'selected' : '' }}>
              {{ $guru->nama }} (NIP: {{ $guru->nip ?? '-' }})
            </option>
          @endforeach
        </select>
      </div>

      <div class="action-buttons">
        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
          Update Wali Kelas
        </button>

        <a href="{{ route('absensi.show', $kelas->id_kelas) }}"
           class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
          Batal
        </a>
      </div>

    </form>

  </div>

</div>

</body>
</html>
