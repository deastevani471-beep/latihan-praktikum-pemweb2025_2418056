<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibit | Home</title>

    <!-- Fonts dan CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">
        <!-- 🔸 Navbar -->
        <header id="navbar">
            <nav class="navbar-container container">
                <a href="/" class="home-link">
                    <div class="navbar-logo"></div>
                    B1Bit_PTM
                </a>
                <button type="button" id="navbar-toggle" aria-controls="navbar-menu" aria-label="Toggle menu"
                    aria-expanded="false">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <div id="navbar-menu" aria-labelledby="navbar-toggle">
                    <ul class="navbar-links">
                        <li class="navbar-item"><a class="navbar-link" href="Home.php">Home</a></li>
                        <li class="navbar-item"><a class="navbar-link" href="Login.php">Login</a></li>
                        <li class="navbar-item"><a class="navbar-link" href="about.php">about</a></li>
                    </ul>
                </div>
            </nav>
        </header>

        <!-- 🔸 Konten utama -->
        <main>
            <div class="jumbotron">
                <div class="jumbotron-text">
                    <h1>Welcome TO Bibit</h1>
                    <p>BELANJA BIBIT DENGAN MUDAH, HEMAT, DAN BERKUALITAS</p>
                </div>
                <img class="jumbotron-img" src="assets/images/logo bibit.png" alt="">
            </div>

            <!-- 🔸 Slideshow dimulai di sini -->
            <div class="slides">
                <div class="slide">
                    <img src="assets/images/Bibit sayur.jpg" alt="Bibit Sayur Segar">
                    <div class="caption">
                        <h2>Bibit Sayur Segar</h2>
                        <p>Tanam di rumahmu, panen sendiri setiap hari.</p>
                    </div>
                </div>

                <div class="slide">
                    <img src="assets/images/Bibit buah.jpg" alt="Bibit Buah Unggul">
                    <div class="caption">
                        <h2>Bibit Buah Unggul</h2>
                        <p>Pilihan terbaik untuk hasil panen yang manis dan melimpah.</p>
                    </div>
                </div>

                <div class="slide">
                    <img src="assets/images/Bibit padi.jpg" alt="Bibit Padi">
                    <div class="caption">
                        <h2>Bibit Bunga Hias</h2>
                        <p>Percantik tamanmu dengan warna-warna indah.</p>
                    </div>
                </div>

                 <div class="slide">
                    <img src="assets/images/pupuk organik.jpg" alt="pupuk organik">
                    <div class="caption">
                        <h2>Pupuk Organik</h2>
                        <p>Pilihan terbaik untuk menjaga tanaman dari hama.</p>
                    </div>
                </div>

                <div class="navigation">
                    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                    <a class="next" onclick="plusSlides(1)">&#10095;</a>
                </div>
            </div>
            <!-- 🔸 Slideshow berakhir di sini -->
        </main>
    </div>

    <!-- 🔸 Script slideshow -->
    <script>
        var slideIndex = 1;
        showSlides(slideIndex);
        function plusSlides(n) {
            showSlides(slideIndex += n);
        }
        function showSlides(n) {
            var i;
            var slides = document.getElementsByClassName("slide");
            if (n > slides.length) { slideIndex = 1 }
            if (n < 1) { slideIndex = slides.length }
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            slides[slideIndex - 1].style.display = "block";
        }
    </script>
</body>

</html>
