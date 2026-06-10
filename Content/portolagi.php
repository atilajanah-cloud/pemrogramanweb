<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Aesthetic</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@400;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root 
        { --bg-color: #f4f7fa; --box-bg-color: #6c9bcc; --text-main: #ffffff; --text-sub: #e6f0f5; --accent-white: #ffffff; --shadow: 0 25px 50px -12px rgba(108, 155, 204, 0.4); --icon-bg: rgba(255,255,255,0.2); --icon-hover: rgba(255,255,255,0.35); 
    }
        .dark-mode 
        { --bg-color: #1a1a2e; --box-bg-color: #16213e; --text-main: #f4f7fa; --text-sub: #c4c4c4; --accent-white: #f4f7fa; --shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); --icon-bg: rgba(255,255,255,0.1); --icon-hover: rgba(255,255,255,0.2); }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-color); line-height: 1.6; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; transition: background-color 0.5s ease; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; font-weight: 700; color: var(--text-main); }
        .container { width: 100%; max-width: 700px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 30px; box-shadow: var(--shadow); position: relative; overflow: hidden; transition: all 0.5s ease; }
        .wave-top { position: absolute; top: 0; left: 0; width: 100%; height: 60px; transform: translateY(-50%); z-index: 1; }
        .wave-bottom { position: absolute; bottom: 0; left: 0; width: 100%; height: 60px; transform: translateY(50%) rotate(180deg); z-index: 1; }
        nav { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; margin-top: 50px; position: relative; z-index: 2; padding: 0 50px; }
        .logo { font-size: 1.4rem; font-weight: bold; letter-spacing: 1px; color: var(--text-main); opacity: 0.9; }
        .nav-right { display: flex; align-items: center; gap: 10px; }
        .digital-clock { font-family: 'JetBrains Mono', monospace; font-size: 0.85rem; color: var(--text-main); opacity: 0.8; background: rgba(255,255,255,0.1); padding: 6px 12px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.2); }
        .theme-toggle { width: 38px; height: 38px; border-radius: 50%; border: 2px solid var(--accent-white); background: transparent; color: var(--text-main); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; transition: all 0.3s ease; }
        .theme-toggle:hover { background: var(--accent-white); color: var(--box-bg-color); transform: rotate(180deg); }
        .content-wrapper { padding: 10px 50px 50px 50px; position: relative; z-index: 2; }
        .page-section { display: none; animation: fadeIn 0.6s ease; }
        .page-section.active { display: block; }
        .home-content { text-align: center; }
        .profile-pic { width: 160px; height: 160px; border-radius: 50%; margin: 0 auto 30px auto; border: 5px solid rgba(255,255,255,0.3); background-image: url('foto.jpg'); background-size: cover; background-position: center; box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
        .intro-text h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .intro-text p { font-size: 1.1rem; color: var(--text-sub); margin-bottom: 40px; font-weight: 300; }
        .status-badge { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.15); padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; margin-bottom: 20px; }
        .status-dot { width: 8px; height: 8px; background: #4ade80; border-radius: 50%; animation: blink 1.5s infinite; }
        @keyframes blink { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.4; transform: scale(0.8); } }
        .nav-buttons { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }
        .btn { padding: 12px 30px; border: 2px solid var(--accent-white); background: transparent; color: var(--text-main); font-family: 'Inter', sans-serif; font-size: 0.9rem; font-weight: 500; cursor: pointer; transition: all 0.3s ease; text-decoration: none; display: inline-block; border-radius: 50px; letter-spacing: 0.5px; }
        .btn:hover { background: var(--accent-white); color: var(--box-bg-color); transform: translateY(-3px); }
        .btn:active, .social-icon:active { animation: shake 0.3s ease; }
        @keyframes shake { 0% { transform: translateX(0) rotate(0); } 25% { transform: translateX(-5px) rotate(-5deg); } 50% { transform: translateX(5px) rotate(5deg); } 75% { transform: translateX(-5px) rotate(-5deg); } 100% { transform: translateX(0) rotate(0); } }
        .detail-content h2 { text-align: center; font-size: 2.2rem; margin-bottom: 30px; }
        .text-block { background: rgba(255,255,255,0.1); padding: 30px; border-radius: 20px; backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.15); margin-bottom: 30px; }
        .text-block p { color: var(--text-main); margin-bottom: 15px; font-size: 1rem; font-weight: 300; text-align: justify; }
        .text-block p:last-child { margin-bottom: 0; }
        .back-btn { display: block; width: fit-content; margin: 0 auto; }
        .project-link { display: inline-flex; align-items: center; gap: 10px; margin-top: 15px; background: var(--accent-white); color: var(--box-bg-color); padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; }
        .project-link:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .social-links { display: flex; justify-content: center; gap: 15px; margin-top: 40px; }
        .social-icon { width: 45px; height: 45px; border-radius: 50%; background: var(--icon-bg); color: var(--text-main); display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 1.1rem; transition: all 0.3s ease; }
        .social-icon:hover { background: var(--icon-hover); transform: translateY(-5px); }
        .footer { text-align: center; margin-top: 30px; font-size: 0.8rem; color: var(--text-sub); opacity: 0.6; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 600px) { nav { padding: 0 25px; margin-top: 50px; } .content-wrapper { padding: 10px 25px 50px 25px; } .intro-text h1 { font-size: 2rem; } .nav-buttons { flex-direction: column; } .btn { width: 100%; text-align: center; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="wave-top"><svg viewBox="0 0 1440 320" preserveAspectRatio="none" fill="#6c9bcc"><path fill-opacity="1" d="M0,224L60,213.3C120,203,240,181,360,181.3C480,181,600,203,720,224C840,245,960,267,1080,261.3C1200,256,1320,224,1380,208L1440,192L1440,0L1380,0C1320,0,1200,0,1080,0C960,0,840,0,720,0C600,0,480,0,360,0C240,0,120,0,60,0L0,0Z"></path></svg></div>
        <div class="wave-bottom"><svg viewBox="0 0 1440 320" preserveAspectRatio="none" fill="#6c9bcc"><path fill-opacity="1" d="M0,224L60,213.3C120,203,240,181,360,181.3C480,181,600,203,720,224C840,245,960,267,1080,261.3C1200,256,1320,224,1380,208L1440,192L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path></svg></div>
        <nav>
            <div class="logo">Portofolio.</div>
            <div class="nav-right">
                <div class="digital-clock"><i class="fa-regular fa-clock" style="margin-right: 6px;"></i><span id="clock">00:00</span></div>
                <button class="theme-toggle" onclick="toggleTheme()" title="Ganti Tema"><i class="fa-solid fa-moon" id="theme-icon"></i></button>
            </div>
        </nav>
        <div class="content-wrapper">
            <section id="home" class="page-section active">
                <div class="home-content">
                    <div class="status-badge"><span class="status-dot"></span><span>Available for work</span></div>
                    <div class="profile-pic"></div>
                    <div class="intro-text"><h1>Halo, Saya [Nama]</h1><p>Selamat datang di ruang digital saya.</p></div>
                    <div class="nav-buttons">
                        <button class="btn" onclick="showPage('tentang')">Tentang Aku</button>
                        <button class="btn" onclick="showPage('impian')">Impianku</button>
                        <button class="btn" onclick="showPage('project')">Projectku</button>
                    </div>
                    <div class="social-links">
                        <a href="#" class="social-icon" title="Instagram" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="social-icon" title="LinkedIn" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="social-icon" title="Twitter/X" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" class="social-icon" title="GitHub" target="_blank"><i class="fa-brands fa-github"></i></a>
                        <a href="mailto:emailkamu@gmail.com" class="social-icon" title="Email"><i class="fa-solid fa-envelope"></i></a>
                    </div>
                </div>
            </section>
            <section id="tentang" class="page-section">
                <div class="detail-content"><h2>Tentang Aku</h2>
                    <div class="text-block"><p>Perkenankan saya memperkenalkan diri. Saya adalah seseorang yang memiliki passion di dunia kreatif, terutama desain dan penulisan.</p><p>Saya berasal dari [Nama Kota] dan sangat menyukai keseimbangan antara teknologi dan alam.</p></div>
                    <button class="btn back-btn" onclick="showPage('home')">← Kembali</button>
                </div>
            </section>
            <section id="impian" class="page-section">
                <div class="detail-content"><h2>Impianku</h2>
                    <div class="text-block"><p>Salah satu mimpi terbesar saya adalah bisa bekerja secara remote dan traveling ke berbagai negara.</p><p>Saya juga bermimpi untuk menerbitkan buku kumpulan esai saya sendiri.</p></div>
                    <button class="btn back-btn" onclick="showPage('home')">← Kembali</button>
                </div>
            </section>
            <section id="project" class="page-section">
                <div class="detail-content"><h2>Projectku</h2>
                    <div class="text-block">
                        <h3 style="margin-bottom: 15px;">📍 Place Rating System</h3>
                        <p>Sebuah sistem informasi rating untuk tempat-tempat menarik yang pernah saya datangi. Pengguna bisa melihat penilaian, review, dan rekomendasi tempat berdasarkan pengalaman langsung.</p>
                        <p style="margin-top: 15px;"><strong>Feature:</strong></p>
                        <p>• Rating tempat (1-5 bintang)<br>• Review deskriptif<br>• Kategori tempat<br>• Gallery foto</p>
                    </div>
                    <a href="https://website-rate-place-mu.com" class="btn project-link" target="_blank"><i class="fa-solid fa-external-link-alt"></i> Kunjungi Website</a>
                    <br><br>
                    <button class="btn back-btn" onclick="showPage('home')">← Kembali</button>
                </div>
            </section>
            <div class="footer">© 2024 [Nama Kamu]. All rights reserved.</div>
        </div>
    </div>
    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            document.getElementById('clock').textContent = hours + ':' + minutes;
        }
        setInterval(updateClock, 1000);
        updateClock();

        function showPage(pageId) {
            const sections = document.querySelectorAll('.page-section');
            sections.forEach(section => section.classList.remove('active'));
            document.getElementById(pageId).classList.add('active');
            window.scrollTo(0, 0);
        }

        function toggleTheme() {
            const body = document.body;
            const themeIcon = document.getElementById('theme-icon');
            body.classList.toggle('dark-mode');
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