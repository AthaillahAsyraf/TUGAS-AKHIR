<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Monitoring KP</title>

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
            background: transparent; /* penting biar ga nyampur warna */
        }

        /* LEFT PANEL FULL SOLID (TIDAK BELANG) */
        .left-panel{
            background: #0f172a; /* abu tua solid */
            color: #fff;
            padding: 44px;
            min-height: 520px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        /* aksen halus biar elegan */
        .left-panel::before{
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left, rgba(37,99,235,0.35), transparent 55%),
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
            letter-spacing: 0.2px;
            margin-bottom: 10px;
        }

        .brand-sub{
            font-size: 14px;
            color: rgba(255,255,255,0.82);
            margin-bottom: 26px;
        }

        .feature-box{
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 14px 16px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-top: 14px;
        }

        .feature-icon{
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(37,99,235,0.20);
            font-size: 20px;
            flex-shrink: 0;
        }

        .feature-title{
            font-weight: 800;
            font-size: 14px;
            margin-bottom: 2px;
        }

        .feature-desc{
            font-size: 13px;
            color: rgba(255,255,255,0.78);
            margin: 0;
        }

        /* RIGHT PANEL */
        .right-panel{
            background: #ffffff;
            padding: 44px;
            min-height: 520px;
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

        /* RESPONSIVE */
        @media (max-width: 768px){
            .left-panel, .right-panel{
                min-height: auto;
                padding: 28px;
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
                        Jurusan Ilmu Komputer<br>
                        Panel Admin (Dosen)
                    </div>

                    <div class="feature-box">
                        <div class="feature-icon">📊</div>
                        <div>
                            <div class="feature-title">Monitoring Progress</div>
                            <p class="feature-desc">Pantau Lokasi, BAB, Seminar, hingga Selesai.</p>
                        </div>
                    </div>

                    <div class="feature-box">
                        <div class="feature-icon">🧾</div>
                        <div>
                            <div class="feature-title">Data Terstruktur</div>
                            <p class="feature-desc">Data mahasiswa tersimpan rapi untuk evaluasi.</p>
                        </div>
                    </div>

                    <div class="feature-box">
                        <div class="feature-icon">🔒</div>
                        <div>
                            <div class="feature-title">Akses Admin</div>
                            <p class="feature-desc">Hanya admin yang dapat mengelola sistem.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT PANEL --}}
            <div class="col-md-7 right-panel">

                <div class="title">Login Admin</div>
                <div class="subtitle">Silakan masuk untuk mengakses dashboard monitoring.</div>

                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        <b>Gagal login:</b>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               placeholder="contoh: admin@kampus.ac.id"
                               required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Masukkan password"
                               required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember" style="font-size:13px;color:#475569;">
                                Remember me
                            </label>
                        </div>

                        <a href="{{ route('register') }}" class="link-soft">
                            Buat Akun Admin
                        </a>
                    </div>

                    <button class="btn btn-main text-white">
                        Login
                    </button>
                </form>

                <div class="footer-note">
                    © {{ date('Y') }} Sistem Monitoring KP - Ilmu Komputer
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
