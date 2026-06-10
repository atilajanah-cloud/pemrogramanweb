<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TravelRate</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body{
            background: #0f172a;
            color: white;
        }

        /* Navbar */

        nav{
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 10%;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
        }

        nav h1{
            color: #60a5fa;
        }

        nav ul{
            display: flex;
            gap: 20px;
            list-style: none;
        }

        nav a{
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        nav a:hover{
            color: #60a5fa;
        }

        /* Hero */

        .hero{
            min-height: 90vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        .hero-text h2{
            font-size: 55px;
            margin-bottom: 20px;
        }

        .hero-text p{
            max-width: 700px;
            margin: auto;
            line-height: 1.8;
            color: #cbd5e1;
        }

        .hero button{
            margin-top: 25px;
            padding: 12px 25px;
            border: none;
            border-radius: 30px;
            background: #60a5fa;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .hero button:hover{
            transform: scale(1.05);
        }

        /* Places */

        .places{
            padding: 80px 10%;
        }

        .places h2{
            text-align: center;
            margin-bottom: 50px;
            font-size: 40px;
        }

        .card-container{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card{
            background: #1e293b;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
        }

        .card:hover{
            transform: translateY(-10px);
        }

        .card img{
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .card-content{
            padding: 20px;
        }

        .card-content h3{
            margin-bottom: 10px;
        }

        .card-content p{
            color: #cbd5e1;
            line-height: 1.6;
        }

        .rating{
            margin-top: 15px;
            color: gold;
        }

        /* About */

        .about{
            padding: 80px 10%;
            text-align: center;
        }

        .about h2{
            font-size: 40px;
            margin-bottom: 20px;
        }

        .about p{
            max-width: 800px;
            margin: auto;
            line-height: 1.8;
            color: #cbd5e1;
        }

        /* Responsive */

        @media(max-width:768px){

            .hero-text h2{
                font-size: 38px;
            }

            nav{
                flex-direction: column;
                gap: 15px;
            }
        }

    </style>
</head>

<body>

    <!-- Navbar -->

    <nav>
        <h1>TravelRate</h1>

        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#places">Places</a></li>
            <li><a href="#about">About</a></li>
        </ul>
    </nav>

    <!-- Hero -->

    <section class="hero" id="home">

        <div class="hero-text">

            <h2>Explore & Rate Beautiful Places</h2>

            <p>
                Website sederhana untuk membagikan pengalaman travelling,
                memberikan rating tempat, dan menyimpan kenangan perjalanan.
            </p>

            <button>Explore Now</button>

        </div>

    </section>

    <!-- Places -->

    <section class="places" id="places">

        <h2>Favorite Places</h2>

        <div class="card-container">

            <!-- Card 1 -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=1200&auto=format&fit=crop" alt="Dieng">

                <div class="card-content">

                    <h3>Dieng</h3>

                    <p>
                        Tempat dengan udara dingin dan pemandangan alam yang indah.
                    </p>

                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>

                </div>

            </div>

            <!-- Card 2 -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=1200&auto=format&fit=crop" alt="Yogyakarta">

                <div class="card-content">

                    <h3>Yogyakarta</h3>

                    <p>
                        Kota penuh budaya, makanan enak, dan suasana hangat.
                    </p>

                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-regular fa-star"></i>
                    </div>

                </div>

            </div>

            <!-- Card 3 -->

            <div class="card">

                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1200&auto=format&fit=crop" alt="Pantai">

                <div class="card-content">

                    <h3>Pantai</h3>

                    <p>
                        Tempat terbaik untuk healing sambil menikmati sunset.
                    </p>

                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- About -->

    <section class="about" id="about">

        <h2>About This Project</h2>

        <p>
            Project ini dibuat untuk menampilkan tempat-tempat favorit,
            memberikan rating, dan membagikan pengalaman travelling.
            Selain menjadi portfolio website, project ini juga menggambarkan
            hobiku dalam menjelajahi tempat baru.
        </p>

    </section>

</body>
</html>