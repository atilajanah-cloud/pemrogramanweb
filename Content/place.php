<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Rating | Tempat yang pernah saya datangi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #6c9bcc; min-height: 100vh; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        header { text-align: center; padding: 40px 0; color: white; }
        header h1 { font-family: 'Playfair Display', serif; font-size: 2.5rem; margin-bottom: 10px; }
        header p { opacity: 0.9; font-size: 1.1rem; }
        .places-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; padding-bottom: 40px; }
        .place-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.3s ease; }
        .place-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
        .place-img { width: 100%; height: 150px; object-fit: cover; background: #eee; }
        .place-content { padding: 20px; }
        .place-name { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: #333; margin-bottom: 5px; }
        .place-category { font-size: 0.8rem; color: #6c9bcc; background: rgba(108, 155, 204, 0.1); padding: 4px 10px; border-radius: 20px; display: inline-block; margin-bottom: 10px; }
        .place-rating { color: #f59e0b; font-size: 1.1rem; margin-bottom: 10px; }
        .place-review { color: #666; font-size: 0.9rem; line-height: 1.5; }
        .footer { text-align: center; padding: 20px; color: white; opacity: 0.7; font-size: 0.8rem; }
        @media (max-width: 600px) { header h1 { font-size: 2rem; } .places-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>📍 Place Rating</h1>
            <p>Tempat-tempat menarik yang pernah saya datangi</p>
        </header>

        <div class="places-grid">
            <!-- ===== TEMPAT 1 ===== -->
            <div class="place-card">
                <img src="curug.jpeg" class="place-img" alt="Curug">
                <div class="place-content">
                    <div class="place-name">Curug Pletuk</div>
                    <div class="place-category">Alam</div>
                    <div class="place-rating">★★★★☆</div>
                    <div class="place-review">Bagus! Tapi jalannya agak curam.</div>
                </div>
            </div>

            <!-- ===== TEMPAT 2 ===== -->
            <div class="place-card">
                <img src="bismo.jpeg" class="place-img" alt="Gunung">
                <div class="place-content">
                    <div class="place-name">Gunung Bismo</div>
                    <div class="place-category">Gunung</div>
                    <div class="place-rating">★★★☆☆</div>
                    <div class="place-review">Aku kasih 3 karena aku dapet kabut hehe.</div>
                </div>
            </div>

            <!-- ===== TEMPAT 3 ===== -->
            <div class="place-card">
                <img src="pantai.jpeg" class="place-img" alt="Pantai">
                <div class="place-content">
                    <div class="place-name">Pantai Kartini</div>
                    <div class="place-category">Pantai</div>
                    <div class="place-rating">★★★★★</div>
                    <div class="place-review">Sunset nya bikin amazed! Worth it.</div>
                </div>
            </div>

            <!-- ===== TEMPAT 4 ===== -->
            <div class="place-card">
                <img src="kuta.jpeg" class="place-img" alt="Pantai">
                <div class="place-content">
                    <div class="place-name">Pantai Kuta</div>
                    <div class="place-category">Pantai</div>
                    <div class="place-rating">★★★★★</div>
                    <div class="place-review">Langit yang cantik di Pantai Kuta.</div>
                </div>
            </div>

    </div>
</body>
</html>