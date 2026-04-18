<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Monitoring KP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #38b6ff, #0997db);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 22px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        }

        .auth-wrap{
            width: 100%;
            max-width: 980px;
        }

        .auth-card{
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 55px rgba(0,0,0,0.18);
            border: 0;
            background: transparent;
        }

        /* LEFT PANEL */
        .left-panel{
            background: #0f172a;
            color: #fff;
            padding: 44px;
            min-height: 560px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .left-panel::before{
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at top left, rgba(37,99,235,0.35), transparent 55%),
                radial-gradient(circle at bottom right, rgba(56,189,248,0.20), transparent 60%);
            pointer-events: none;
        }

        .left-content{
            position: relative;
            z-index: 2;
        }

        .brand-title{
            font-weight: 900;
            font-size: 28px;
            line-height: 1.25;
            margin-bottom: 10px;
        }

        .brand-sub{
            font-size: 14px;
            color: rgba(255,255,255,0.82);
            margin-bottom: 26px;
        }

        .info-box{
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 14px 16px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-top: 14px;
        }

        .info-icon{
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(37,99,235,0.20);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .info-title{
            font-weight: 800;
            font-size: 14px;
            margin-bottom: 2px;
        }

        .info-desc{
            font-size: 13px;
            color: rgba(255,255,255,0.78);
            margin: 0;
        }

        /* RIGHT PANEL */
        .right-panel{
            background: #ffffff;
            padding: 44px;
            min-height: 560px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .title{
            font-weight: 900;
            font-size: 22px;
            margin-bottom: 4px;
            color: #0f172a;
        }

        .subtitle{
            color: #64748b;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .form-label{
            font-weight: 700;
            font-size: 13px;
            color: #0f172a;
        }

        .form-control{
            border-radius: 12px;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus{
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.15);
        }

        .btn-main{
            background: #2563eb;
            border: none;
            border-radius: 12px;
            padding: 12px 14px;
            font-weight: 800;
            width: 100%;
        }

        .btn-main:hover{
            background: #1d4ed8;
        }

        .link-soft{
            color: #2563eb;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
        }

        .link-soft:hover{
            text-decoration: underline;
        }

        .footer-note{
            margin-top: 18px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 768px){
            .left-panel, .right-panel{
                padding: 28px;
                min-height: auto;
            }
            .brand-title{
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<div class="auth-wrap">
    <div class="card auth-card">
        <div class="row g-0">

            {{-- LEFT PANEL --}}
            <div class="col-md-5 left-panel">
                <div class="left-content">
                    <div class="brand-title">
                        Sistem Monitoring<br>
                        Kuliah Praktik
                    </div>

                    <div class="brand-sub">
                        Registrasi akun admin untuk mengelola<br>
                        progress KP mahasiswa.
                    </div>

                    <div class="info-box">
                        <div class="info-icon">👨‍🏫</div>
                        <div>
                            <div class="info-title">Akun Dosen</div>
                            <p class="info-desc">Hanya dosen yang dapat menjadi admin sistem.</p>
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-icon">📊</div>
                        <div>
                            <div class="info-title">Monitoring Terpusat</div>
                            <p class="info-desc">Pantau lokasi, BAB, seminar, hingga selesai.</p>
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-icon">🔐</div>
                        <div>
                            <div class="info-title">Keamanan Akun</div>
                            <p class="info-desc">Data akun admin terlindungi sistem autentikasi.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT PANEL --}}
            <div class="col-md-7 right-panel">

                <div class="title">Register Admin</div>
                <div class="subtitle">Buat akun admin (dosen) untuk masuk ke sistem.</div>

                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        <b>Gagal register:</b>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Admin</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               placeholder="Nama lengkap dosen"
                               required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="contoh: admin@kampus.ac.id"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Minimal 8 karakter"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password"
                               required>
                    </div>

                    <button class="btn btn-main text-white">
                        Register
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="link-soft">
                        ← Kembali ke Login
                    </a>
                </div>

                <div class="footer-note">
                    © {{ date('Y') }} Sistem Monitoring KP - Ilmu Komputer
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
