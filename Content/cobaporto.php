<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@400;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {     /*variabel warna utama */
            --bg-color: #f4f7fa;
            --box-bg-color: #6c9bcc;
            --text-main: #ffffff;
            --text-sub: #e6f0f5;
            --accent-white: #ffffff;
            --shadow: 0 25px 50px -12px rgba(108, 155, 204, 0.4);
            --icon-bg: rgba(255,255,255,0.2);
            --icon-hover: rgba(255,255,255,0.35);
        }

        .dark-mode {     /*variabel mode gelap*/  
            --bg-color: #1a1a2e;
            --box-bg-color: #16213e;
            --text-main: #f4f7fa;
            --text-sub: #c4c4c4;
            --accent-white: #f4f7fa;
            --shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            --icon-bg: rgba(255,255,255,0.1);
            --icon-hover: rgba(255,255,255,0.2);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {      /*styling body/halaman luar */
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            transition: background-color 0.5s ease;
        }

        h1, h2, h3 {       /*judul*/
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--text-main);
        }

        .container {        /*kotak utama*/
            width: 100%;
            max-width: 700px;
            background: var(--box-bg-color);
            border-radius: 30px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            transition: all 0.5s ease;
        }

        .wave-top {     /*garis gelombang*/
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            transform: translateY(-50%);
            z-index: 0;
        }

        .wave-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 60px;
            transform: translateY(50%) rotate(180deg);
            z-index: 0;
        }

        nav {       /*navigasi baris atas*/
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            margin-top: 50px;
            position: relative;
            z-index: 2;
            padding: 0 50px;
        }

        .logo {     /*tulisan portofolio*/
            font-size: 1.4rem;
            font-weight: bold;
            letter-spacing: 1px;
            color: var(--text-main);
            opacity: 0.9;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .digital-clock {        /*jam digital*/
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.85rem;
            color: var(--text-main);
            opacity: 0.8;
            background: rgba(255,255,255,0.1);
            padding: 6px 12px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .theme-toggle {     /*dark mode*/
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid var(--accent-white);
            background: transparent;
            color: var(--text-main);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            background: var(--accent-white);
            color: var(--box-bg-color);
            transform: rotate(180deg);
        }

        .content-wrapper {
            padding: 10px 50px 50px 50px;
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .page-section {
            display: none;
            animation: fadeIn 0.6s ease;
        }

        .page-section.active {
            display: block;
        }

        .home-content {
            text-align: center;
        }

        .profile-pic {      /*foto profil*/
            width: 160px;
            height: 160px;
            border-radius: 50%;
            margin: 0 auto 30px auto;
            border: 5px solid rgba(255,255,255,0.3);
            background-image: url('fotoku.jpeg');
            background-size: cover;
            background-position: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        .intro-text h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .intro-text p {     /*deskripsi */
            font-size: 1.1rem;
            color: var(--text-sub);
            margin-bottom: 40px;
            font-weight: 300;
        }

        .nav-buttons {      /*button*/
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {      /*styling tombol*/
            padding: 12px 30px;
            border: 2px solid var(--accent-white);
            background: transparent;
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            border-radius: 50px;
            letter-spacing: 0.5px;
            width: fit-content;
        }

        .btn:hover {        /*efek saat kursor di atas tombol*/
            background: var(--accent-white);
            color: var(--box-bg-color);
            transform: translateY(-3px);
        }

        .btn:active, .social-icon:active {
            animation: shake 0.3s ease;
        }

        @keyframes shake {
            0% { transform: translateX(0) rotate(0); }
            25% { transform: translateX(-5px) rotate(-5deg); }
            50% { transform: translateX(5px) rotate(5deg); }
            75% { transform: translateX(-5px) rotate(-5deg); }
            100% { transform: translateX(0) rotate(0); }
        }

        .detail-content h2 {    /*judul halaman dalam*/
            display: flex;
            flex-direction: column;
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 30px;
            gap: 15px;
        }

        .text-block {
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.15);
            margin-bottom: 30px;
        }

        .text-block p {
            color: var(--text-main);
            margin-bottom: 15px;
            font-size: 1rem;
            font-weight: 300;
            text-align: justify;
        }

        .text-block p:last-child { margin-bottom: 0; }

        .back-btn {     /*tombol kembali*/
            display: block;
            width: fit-content;
            margin: 0 auto;
        }

        .social-icons{      /*ikon sosmed*/
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .social-icons a{    /*link ikon*/
            text-decoration: none;
            color: white;
            font-size: 20px;

            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--icon-bg);

            display: flex;
            align-items: center;
            justify-content: center;

            transition: all 0.3s ease;
        }

        .social-icons a:hover{
            background: var(--icon-hover);
            transform: translateY(-5px);
        }

        .skill-item { margin-bottom: 20px; }
        .skill-name { color: var(--text-main); margin-bottom: 8px; font-weight: 500; display: flex; justify-content: space-between; }
        .skill-percent { font-weight: bold; }
        .skill-bar { width: 100%; height: 12px; background: rgba(255,255,255,0.2); border-radius: 10px; }
        .skill-progress { height: 100%; background: var(--accent-white); border-radius: 10px; }     /*bar luar*/

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 0.8rem;
            color: var(--text-sub);
            opacity: 0.6;
        }

        @keyframes fadeIn {     /*Animasi muncul*/
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 600px) {     /*responsif hp*/
            nav { padding: 0 25px; margin-top: 50px; }
            .content-wrapper { padding: 10px 25px 50px 25px; }
            .intro-text h1 { font-size: 2rem; }
            .nav-buttons { flex-direction: column; }
            .btn { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
            <!--kotak utama-->
    <div class="container">     
        <div class="wave-top">
            <svg viewBox="0 0 1440 320" preserveAspectRatio="none" fill="#6c9bcc">
                <path fill-opacity="1" d="M0,224L60,213.3C120,203,240,181,360,181.3C480,181,600,203,720,224C840,245,960,267,1080,261.3C1200,256,1320,224,1380,208L1440,192L1440,0L1380,0C1320,0,1200,0,1080,0C960,0,840,0,720,0C600,0,480,0,360,0C240,0,120,0,60,0L0,0Z"></path>
            </svg>
        </div>
        <div class="wave-bottom">
            <svg viewBox="0 0 1440 320" preserveAspectRatio="none" fill="#6c9bcc">
                <path fill-opacity="1" d="M0,224L60,213.3C120,203,240,181,360,181.3C480,181,600,203,720,224C840,245,960,267,1080,261.3C1200,256,1320,224,1380,208L1440,192L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
            </svg>
        </div>

        <nav>    <!--navigasi-->
            <div class="logo">Portofolio.</div>
            <div class="nav-right">
                <div class="digital-clock">
                    <i class="fa-regular fa-clock" style="margin-right: 6px;"></i>
                    <span id="clock">00:00</span>
                </div>
                <button class="theme-toggle" onclick="toggleTheme()" title="Ganti Tema">
                    <i class="fa-solid fa-moon" id="theme-icon"></i>
                </button>
            </div>
        </nav>


            <!--wrapper konten /home-->
        <div class="content-wrapper"> 
            <section id="home" class="page-section active">
                <div class="home-content">
                    
                    <div class="profile-pic"></div> <!--foto-->
                    <div class="intro-text">
                        <h2>Hello! I am</h2>
                        <h1>Jannah Atila Saraswati</h1>
                        <p>Selamat datang di web portofolio saya.</p>
                    </div>

                    <!--button-->
                    <div class="nav-buttons">
                        <button class="btn" onclick="showPage('tentang')">Tentang Aku</button>
                        <button class="btn" onclick="showPage('skill')">Skill</button>
                        <button class="btn" onclick="showPage('project')">Project</button>
                    </div>
                    <div class="social-icons"><a href="https://www.instagram.com/jnnhatila_?igsh=MW02aGZ1dGM3aTF0Zw=="><i class="fa-brands fa-instagram"></i> instagramku</a>
                    
                    </div>
            </section>

            <section id="tentang" class="page-section">
                <div class="detail-content">
                    <h2>Tentang Aku</h2>
                    <div class="text-block">
                        <p>Namaku Jannah Atila Saraswati.</p>
                        <p>Aku seorang mahasiswi Teknik Informatika di Universitas Sains Al-Qur'an.</p>
                        <p>Aku memiliki minat di bidang Pemrograman Web, dan sedang berusaha untuk mengembangkan skillku di bidang ini.</p>
                    </div>
                    <button class="btn back-btn" onclick="showPage('home')">← Kembali</button>
                </div>
            </section>

            <!-- SKILL -->
            <section id="skill" class="page-section">
                <div class="skill-item">
                    <div class="skill-name">HTML <span class="skill-percent">80%</span></div>
                    <div class="skill-bar"><div class="skill-progress" style="width: 80%"></div></div>
                </div>

                <div class="skill-item">
                    <div class="skill-name">CSS <span class="skill-percent">65%</span></div>
                    <div class="skill-bar"><div class="skill-progress" style="width: 65%"></div></div>
                </div>

                <div class="skill-item">
                    <div class="skill-name">Python <span class="skill-percent">70%</span></div>
                    <div class="skill-bar"><div class="skill-progress" style="width: 70%"></div></div>
                </div>
                
                <div>
                    <div class="skill-item">
                    <div class="skill-name">JavaScript <span class="skill-percent">50%</span></div>
                    <div class="skill-bar"><div class="skill-progress" style="width: 50%"></div></div>
                </div>


            <button class="btn back-btn" onclick="showPage('home')">← Kembali</button>
            </div>
            </section>

            <section id="project" class="page-section">
                <div class="detail-content" style ="display: flex; flex-direction: column; align-items: center; gap: 20px"> 
                    <h2>Project</h2>
                    <div class="text-block" style="width: 100%;">
                        <h3 style="color: white; margin-bottom: 15px;">📍 Place Rating System</h3>
                        <p>Aku membuat website tentang tempat yang pernah aku kunjungi.</p>
                        <p>Dengan memberi rating berdasarkan pendapatku.</p>
                    </div>
        
                        <!-- Button buka website -->
                        <a href="place.php" class="btn" target="_blank" style="display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-external-link-alt"></i> Buka Website
                        </a>
                    
                        <button class="btn back-btn" onclick="showPage('home')" style="width: fit-content;">← Kembali</button>
                </div>
            </section>

            <div class="footer">© 2024 jhatila. All rights reserved.</div>
        </div>
    </div>

    <script>
        function updateClock() {        /*update jam*/
            const now = new Date();     /*ambil awaktu sekarang*/
            const hours = String(now.getHours()).padStart(2, '0');  /*ambil jam*/
            const minutes = String(now.getMinutes()).padStart(2, '0');
            document.getElementById('clock').textContent = hours + ':' + minutes;
        }
        setInterval(updateClock, 1000);     /*jalankan setiap 1 detik*/
        updateClock();

        function showPage(pageId) {     /*fungsi pindah halaman, menampilkan halaman yang dipilih*/
            const sections = document.querySelectorAll('.page-section');
            sections.forEach(section => section.classList.remove('active')); /*menyembunyikan halaman*/
            document.getElementById(pageId).classList.add('active'); /*menampilkan halaman*/
            window.scrollTo(0, 0);
        }

        function toggleTheme() {    /*fungsi dark mode*/
            const body = document.body;
            const themeIcon = document.getElementById('theme-icon');
            body.classList.toggle('dark-mode');     /*otomatis berubah jika ditekan*/
            if (body.classList.contains('dark-mode')) {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
            } else {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
            }
        }
    </script>
</body>
</html>