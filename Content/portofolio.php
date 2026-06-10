<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
    }

    body{
      font-family:'Poppins', sans-serif;
      background:#f5f7fa;
      color:#333;
    }

    .hero{
      width:100%;
      padding:40px 20px 80px;
      display:flex;
      flex-direction:column;
      align-items:center;
    }

    /* BANNER */
    .banner{
      width:100%;
      max-width:1100px;
      height:350px;
      background:url('https://images.unsplash.com/photo-1516321497487-e288fb19713f?q=80&w=1200&auto=format&fit=crop') center/cover;
      border-radius:30px;
      overflow:hidden;
      box-shadow:0 10px 30px rgba(0,0,0,0.15);
    }

    .overlay{
      width:100%;
      height:100%;
      background:rgba(0,0,0,0.35);
      display:flex;
      flex-direction:column;
      justify-content:center;
      align-items:center;
    }

    .overlay h1{
      font-family:'Fredoka', cursive;
      font-size:80px;
      color:white;
      text-shadow:3px 3px 0 #4d7b8d;
    }

    .overlay p{
      margin-top:10px;
      background:#a7e8f0;
      padding:10px 24px;
      border-radius:30px;
      font-weight:600;
      color:#245066;
    }

    /* ABOUT */
    .about{
      width:100%;
      max-width:1100px;
      margin-top:60px;
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:40px;
      align-items:center;
    }

    .profile{
      display:flex;
      justify-content:center;
    }

    .profile img{
      width:320px;
      border-radius:30px;
      background:#dff9fb;
      padding:20px;
      box-shadow:0 10px 20px rgba(0,0,0,0.1);
    }

    .about-text h2{
      font-family:'Fredoka', cursive;
      font-size:55px;
      color:#7ed6df;
      margin-bottom:20px;
    }

    .about-text p{
      line-height:1.9;
      margin-bottom:20px;
    }

    .social{
      display:flex;
      flex-direction:column;
      gap:15px;
    }

    .social div{
      display:flex;
      align-items:center;
      gap:15px;
      font-size:18px;
      font-weight:500;
    }

    .icon{
      width:45px;
      height:45px;
      border-radius:50%;
      display:flex;
      align-items:center;
      justify-content:center;
      color:white;
      font-size:20px;
    }

    .youtube{ background:#ff3b30; }
    .instagram{ background:#ff5fa2; }
    .email{ background:#6ab7c9; }

    /* BUTTON MENU */
    .menu-buttons{
      width:100%;
      max-width:1100px;
      display:flex;
      justify-content:center;
      gap:20px;
      margin-top:60px;
      flex-wrap:wrap;
    }

    .menu-buttons button{
      padding:14px 28px;
      border:none;
      border-radius:15px;
      background:#7ed6df;
      color:white;
      font-size:17px;
      font-weight:600;
      cursor:pointer;
      transition:0.3s;
      box-shadow:0 5px 15px rgba(0,0,0,0.1);
    }

    .menu-buttons button:hover{
      background:#58bfc9;
      transform:translateY(-3px);
    }

    /* CONTENT BOX */
    .content-section{
      width:100%;
      max-width:1100px;
      margin-top:40px;
    }

    .content-box{
      display:none;
      background:white;
      padding:40px;
      border-radius:25px;
      box-shadow:0 10px 25px rgba(0,0,0,0.08);
      animation:fade 0.4s ease;
    }

    .content-box.active{
      display:block;
    }

    .content-box h3{
      font-family:'Fredoka', cursive;
      color:#58bfc9;
      font-size:40px;
      margin-bottom:20px;
    }

    .content-box p, .content-box li{
      line-height:1.9;
      font-size:17px;
    }

    ul{
      padding-left:20px;
    }

    @keyframes fade{
      from{
        opacity:0;
        transform:translateY(10px);
      }
      to{
        opacity:1;
        transform:translateY(0);
      }
    }

    @media(max-width:768px){

      .overlay h1{
        font-size:55px;
      }

      .about{
        grid-template-columns:1fr;
        text-align:center;
      }

      .social div{
        justify-content:center;
      }

      .content-box{
        padding:25px;
      }
    }

  </style>
</head>
<body>

  <section class="hero">

    <!-- BANNER -->
    <div class="banner">
      <div class="overlay">
        <h1>Portfolio</h1>
        <p>DAVID THIO</p>
      </div>
    </div>

    <!-- ABOUT -->
    <div class="about">

      <div class="profile">
        <img src="https://cdn-icons-png.flaticon.com/512/4140/4140048.png" alt="profile">
      </div>

      <div class="about-text">
        <h2>About</h2>

        <p>
          Hi, my name is David. I'm a children's book illustrator and
          content creator from Indonesia. I love making colorful artwork
          and fun visual storytelling.
        </p>

        <div class="social">
          <div>
            <div class="icon youtube">▶</div>
            dilectum
          </div>

          <div>
            <div class="icon instagram">⌾</div>
            david_thio
          </div>

          <div>
            <div class="icon email">✉</div>
            dilectumilus@gmail.com
          </div>
        </div>
      </div>

    </div>

    <!-- BUTTON -->
    <div class="menu-buttons">
      <button onclick="showContent('tentang')">Tentang Saya</button>
      <button onclick="showContent('skill')">Skill</button>
      <button onclick="showContent('impian')">Impianku</button>
    </div>

    <!-- CONTENT -->
    <div class="content-section">

      <div id="tentang" class="content-box active">
        <h3>Tentang Saya</h3>
        <p>
          Saya adalah seorang ilustrator dan content creator yang suka membuat
          karya visual dengan warna-warna cerah dan desain yang menarik.
          Saya juga suka belajar desain web dan UI/UX.
        </p>
      </div>

      <div id="skill" class="content-box">
        <h3>Skill</h3>

        <ul>
          <li>Digital Illustration</li>
          <li>UI/UX Design</li>
          <li>HTML & CSS</li>
          <li>Content Creator</li>
          <li>Adobe Illustrator</li>
        </ul>
      </div>

      <div id="impian" class="content-box">
        <h3>Impianku</h3>
        <p>
          Saya ingin menjadi ilustrator profesional dan membuat studio kreatif
          sendiri yang dapat menghasilkan karya inspiratif untuk banyak orang.
        </p>
      </div>

    </div>

  </section>

  <script>
    function showContent(id){

      const contents = document.querySelectorAll('.content-box');

      contents.forEach(content => {
        content.classList.remove('active');
      });

      document.getElementById(id).classList.add('active');
    }
  </script>

</body>
</html>
