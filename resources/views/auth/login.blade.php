<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sistem Absensi - Login</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    {{-- Tambahin SweetAlert2 biar makin Gen Z --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="login-page">
    <div class="login-container">

        <div class="login-left">
            <div class="login-logo">
                <img src="{{ asset('img/LOGO MI Tengger.jpg') }}" alt="Logo Sekolah" />
                <h2>Absensi MI Roudlotut Tholibin</h2>
            </div>

            <h1 class="login-title">Log in</h1>

            {{-- NOTIFIKASI ERROR (Tampilan Standar tapi Rapi) --}}
            @if($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; border: 1px solid #fca5a5; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif
            @if(session('error'))
                <div style="background-color: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; border: 1px solid #fecaca; text-align: center; font-size: 0.9rem;">
                    <i class="fas fa-exclamation-circle" style="margin-right: 5px;"></i>
                    {{ session('error') }}
                </div>
            @endif
            <form action="{{ url('/login') }}" method="POST">
                @csrf
          
                <div class="login-input-group">
                    <label>Username</label>
                    <div class="login-input-box">
                        <span class="login-icon">
                            <i class="fa-regular fa-user"></i>
                        </span>
                        {{-- Gunakan value="{{ old('email') }}" biar username gak ilang pas salah password --}}
                        <input type="text" name="email" placeholder="Enter your Username" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="login-input-group">
                    <label>Password</label>
                    <div class="login-input-box">
                        <span class="login-icon">
                            <i class="fa-solid fa-lock icon-outline"></i>
                        </span>
                        <input type="password" name="password" placeholder="Enter your Password" required>
                    </div>
                </div>

                <button class="login-btn" type="submit">Login</button>
            </form>
        </div> 

        <div class="login-right">
            <img src="{{ asset('img/system.png') }}" class="login-illustration" />
        </div>

    </div>
    {{-- KODE SWEETALERT (Opsional: Muncul Pop-up keren) --}}
    @if($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal!',
            text: '{{ $errors->first() }}',
            confirmButtonColor: '#d33',
            timer: 3000
        });
    </script>
    @endif

</body>
</html>