<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Monitoring KP')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root{
            --primary:#2563eb;
            --primary-dark:#1d4ed8;
            --bg:#f1f5f9;
            --card:#ffffff;
            --text:#0f172a;
            --muted:#64748b;
            --sidebar:#0f172a;
            --sidebar-soft:#111827;
        }

        *{
            box-sizing: border-box;
        }

        body{
            margin:0;
            background: var(--bg);
            color: var(--text);
            font-family: system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;
        }

        /* APP WRAPPER */
        .app-wrap{
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }

        /* TOPBAR */
        .topbar{
            height:64px;
            background:#ffffff;
            border-bottom:1px solid #e5e7eb;
            display:flex;
            align-items:center;
            padding:0 20px;
            position:sticky;
            top:0;
            z-index:100;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:12px;
            font-weight:900;
            font-size:15px;
        }

        .brand .logo{
            width:40px;
            height:40px;
            border-radius:12px;
            background:linear-gradient(135deg,var(--primary),#38bdf8);
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:20px;
        }

        .brand span{
            font-size:12px;
            color:var(--muted);
            font-weight:600;
        }

        .topbar .right{
            margin-left:auto;
            display:flex;
            align-items:center;
            gap:14px;
        }

        .badge-role{
            background:#e0e7ff;
            color:#1e3a8a;
            padding:6px 12px;
            border-radius:999px;
            font-size:12px;
            font-weight:800;
        }

        /* MAIN */
        .main{
            flex:1;
            display:flex;
            min-height:calc(100vh - 64px);
        }

        /* SIDEBAR */
        .sidebar{
            width:250px;
            background:linear-gradient(180deg,var(--sidebar),var(--sidebar-soft));
            color:#fff;
            padding:18px 12px;
        }

        .menu-title{
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:1px;
            color:rgba(255,255,255,.45);
            margin:16px 12px 8px;
        }

        .sidebar a{
            display:flex;
            align-items:center;
            gap:12px;
            padding:11px 14px;
            margin:6px 8px;
            border-radius:14px;
            color:rgba(255,255,255,.85);
            text-decoration:none;
            font-weight:600;
            transition:all .15s ease;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,.08);
            color:#fff;
        }

        .sidebar a.active{
            background:linear-gradient(135deg,rgba(37,99,235,.35),rgba(56,189,248,.25));
            border:1px solid rgba(255,255,255,.18);
            color:#fff;
        }

        /* CONTENT */
        .content{
            flex:1;
            padding:20px;
            overflow-x:hidden;
        }

        .page-card{
            background:var(--card);
            border-radius:18px;
            border:1px solid #e5e7eb;
            box-shadow:0 10px 28px rgba(15,23,42,.05);
            padding:20px;
        }

        .page-header{
            display:flex;
            align-items:flex-start;
            justify-content:space-between;
            gap:14px;
            margin-bottom:18px;
        }

        .page-header h4{
            margin:0;
            font-weight:900;
        }

        .page-header .sub{
            font-size:13px;
            color:var(--muted);
            margin-top:4px;
        }

        .btn-main{
            background:var(--primary);
            border:none;
            border-radius:14px;
            padding:10px 16px;
            font-weight:800;
            color:#fff;
        }

        .btn-main:hover{
            background:var(--primary-dark);
            color:#fff;
        }

        /* RESPONSIVE */
        @media (max-width: 992px){
            .sidebar{
                width:210px;
            }
        }

        @media (max-width: 768px){
            .main{
                flex-direction:column;
            }
            .sidebar{
                width:100%;
            }
        }
    </style>
</head>
<body>

<div class="app-wrap">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="brand">
            <div class="logo">🏢</div>
            <div>
                Sistem Monitoring KP<br>
                <span>Jurusan Ilmu Komputer</span>
            </div>
        </div>

        <div class="right">
            <span class="badge-role">Admin</span>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm fw-bold rounded-pill px-3">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="menu-title">Menu</div>

            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                🏠 Dashboard
            </a>

            <a href="{{ route('lokasi.index') }}" class="{{ request()->routeIs('lokasi.*') ? 'active' : '' }}">
                📍 Lokasi
            </a>

            <a href="{{ route('bab.index') }}" class="{{ request()->routeIs('bab.*') ? 'active' : '' }}">
                📄 BAB
            </a>

            <a href="{{ route('seminar.index') }}" class="{{ request()->routeIs('seminar.*') ? 'active' : '' }}">
                🎤 Seminar
            </a>

            <a href="{{ route('selesai.index') }}" class="{{ request()->routeIs('selesai.*') ? 'active' : '' }}">
                ✅ Selesai
            </a>

            <a href="{{ route('input.index') }}" class="{{ request()->routeIs('input.*') ? 'active' : '' }}">
                ➕ Input Data
            </a>

            <div class="menu-title mt-4">Info</div>
            <div class="px-3 small" style="color:rgba(255,255,255,.65); line-height:1.5;">
                Sistem monitoring progress Kuliah Praktik mahasiswa berdasarkan lokasi, BAB, seminar, dan status akhir.
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <div class="page-card">
                <div class="page-header">
                    <div>
                        <h4>@yield('page-title','Dashboard')</h4>
                        <div class="sub">
                            @yield('page-subtitle','Pantau progress KP mahasiswa secara realtime.')
                        </div>
                    </div>
                    <div>
                        @yield('page-action')
                    </div>
                </div>

                @yield('content')
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
