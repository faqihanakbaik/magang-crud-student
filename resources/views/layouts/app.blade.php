<!DOCTYPE html>
<html lang="id">
<head>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #f4f6f9;
        }

        /* NAVBAR */
        nav {
            background: #1a1a2e;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-area img {
            width: 45px;
            height: 45px;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .logo-text .pt {
            color: white;
            font-size: 18px;
            font-weight: 600;
        }

        .logo-text .nama {
            color: #ccc;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        /* MENU */
        .menu a {
            color: #ddd;
            margin-left: 30px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            position: relative;
            transition: 0.3s;
        }

        .menu a:hover {
            color: #fcfcfc;
        }

        .menu a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0%;
            height: 2px;
            background: #e94560;
            transition: 0.4s;
        }

        .menu a:hover::after {
            width: 100%;
        }

        .active {
            color: #ffffff !important;
            font-weight: 600;
        }

        .active::after {
            width: 100%;
        }

        /* CONTENT */
        .content {
            padding: 40px;
            min-height: 70vh; /* biar footer gak naik */
        }

        /* FOOTER */
        footer {
            background: #1a1a2e;
            color: #ccc;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }

        @media (max-width: 768px) {

    .menu {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 10px;
    }

    nav {
        flex-direction: column;
        align-items: flex-start;
    }

    .content {
        padding: 20px;
    }

}
    </style>
</head>
<body>

<nav>
    <div class="logo-area">
        <img src="/images/Logo.png" alt="Logo">
        <div class="logo-text">
            <div class="pt">SMK</div>
            <div class="nama">Data Sekolah</div>
        </div>
    </div>

    <div class="menu">
        <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
        <a href="/tentang" class="{{ request()->is('tentang') ? 'active' : '' }}">Tentang</a>
        <a href="/layanan" class="{{ request()->is('layanan') ? 'active' : '' }}">Layanan</a>
        <a href="/kontak" class="{{ request()->is('kontak') ? 'active' : '' }}">Kontak</a>
    </div>
</nav>

<div class="content">
    @yield('content')
</div>

<footer>
    <p>© 2026 Data Siswa. All rights reserved.</p>
</footer>

</body>
</html>