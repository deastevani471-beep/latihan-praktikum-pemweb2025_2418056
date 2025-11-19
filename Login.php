<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
        <link rel="stylesheet" href="assets/css/style.css">
  </head>
  <body>
    <center>
      <header id="navbar">
        <nav class="navbar-container container">
          <a href="/" class="home-link">
            <div class="navbar-logo"></div>
            Website BIBIT 
          </a>
          <button type="button" id="navbar-toggle" aria-controls="navbar-menu" aria-label="Toggle menu" aria-expanded="false">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <div id="navbar-menu" aria-labelledby="navbar-toggle">
            <ul class="navbar-links">
                <li class="navbar-item"><a class="navbar-link" href="Home.php">Home</a></li>
                <li class="navbar-item"><a class="navbar-link" href="login.php">Login</a></li>
                <li class="navbar-item"><a class="navbar-link" href="Register.php">daftar</a></li>
                <li class="navbar-item"><a class="navbar-link" href="about.php">about</a></li>
            </ul>
          </div>
        </nav>
      </header>
      <main>
    <form class="form-login" action="Dashboard.php" method="post">
        <h3>Login</h3>
        <p>Login Jika anda Sudah memiliki Akun</p>
        
        <label for="username-input">Username</label>
        <input class="input" type="text" name="username" id="username-input" placeholder="Username" required />
        
        <label for="password-input">Password</label>
        <input class="input" type="password" name="password" id="password-input" placeholder="Password" required />
        
        <button class="button" type="submit" name="tombol">Login</button>
        
        <p id="info"></p>
        
        <a href="Register.php" class="link-signIn">Tidak Punya Akun?</a>
    </form>
</main>
