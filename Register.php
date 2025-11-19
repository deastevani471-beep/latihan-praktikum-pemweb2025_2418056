<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Bibit</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <center>
        <header id="navbar">
            <nav class="navbar-container container">
                <a href="/" class="home-link">
                    <div class="navbar-logo"></div>
                    Bibit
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
                        <li class="navbar-item"><a class="navbar-link" href="login.php">Login</a></li>
                        <li class="navbar-item"><a class="navbar-link" href="Register.php">Daftar</a></li>
                    </ul>
                </div>
            </nav>
        </header>
        <main>
            <div class="form-login">
                <h3>Daftar</h3>
                <label for="">Masukkan Email</label>
                <input class="input" type="text" name="email" placeholder="Masukkan Email" />
                <label for="">Masukkan Username</label>
                <input class="input" type="text" name="username" placeholder="Nama Lengkap" />
                <label for="">Password</label>
                <input class="input" type="password" name="password" placeholder="Password" />
                <button class="button" type="submit" onclick="myFunction()">Daftar</button>
                <p id="info"></p>
                <script>
                    function myFunction() {
                        let text = "";
                        let pil = confirm("Apakah anda sudah melakukan register?");
                        if (pil == true) {
                            text = "Ya, anda sudah register";
                        } else {
                            text = "Tidak, anda belum register";
                        }
                        document.getElementById("info").innerHTML = text;
                    }
                </script>
            </div>
        </main>
    </center>
</body>
</html>
