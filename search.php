<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search - B1Bit_PTM</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f9f9f9;
    }

    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
      background: rgba(0, 0, 0, 0.8);
    }

    nav .logo {
      font-size: 20px;
      font-weight: bold;
      color: #00a000;
    }

    nav ul {
      list-style: none;
      display: flex;
      margin: 0;
      padding: 0;
    }

    nav ul li {
      margin: 0 15px;
    }

    nav ul li a {
      color: white;
      text-decoration: none;
      font-size: 16px;
      transition: 0.3s;
    }

    nav ul li a:hover {
      color: #00ff00;
    }

    .search-box {
      text-align: center;
      margin-top: 100px;
    }

    .search-box input {
      padding: 10px;
      width: 300px;
      font-size: 16px;
    }

    .search-box button {
      padding: 10px 20px;
      font-size: 16px;
      background: #00a000;
      color: white;
      border: none;
      cursor: pointer;
    }

    .search-box button:hover {
      background: #008000;
    }
  </style>
</head>
<body>

  <nav>
    <div class="logo">B1Bit_PTM</div>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="search.php">Search</a></li>
      <li><a href="about.php">About</a></li>
    </ul>
  </nav>

  <div class="search-box">
    <h2>Cari Informasi</h2>
    <input type="text" placeholder="Masukkan kata kunci...">
    <button>Cari</button>
  </div>

</body>
</html>
