<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" href="assets/icon.png" />
    <link rel="stylesheet" href="assets/css/Admin.css" />
    <!-- Boxicons CDN Link -->
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>transaksi Entry</title>
</head>

<body>
    <div class="sidebar">
        <div class="logo-details">
            <i class="bx bx-category"></i>
            <span class="logo_name">Bibit</span>
        </div>
        <ul class="nav-links">
            <li>
                <a href="Dashboard.php">
                    <i class="bx bx-grid-alt"></i>
                    <span class="links_name">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="catagories.php">
                    <i class="bx bx-box"></i>
                    <span class="links_name">catagories</span>
                 </a>
         
            </li>
            <li>
                <a href="transection.php">
                    <i class="bx bx-list-ul"></i>
                    <span class="links_name">transaksi</span>
                 </a>
         
            </li>
            <li>
                <a href="#">
                    <i class="bx bx-log-out"></i>
                    <span class="links_name">Log out</span>
                </a>
            </li>
        </ul>
    </div>
    <section class="home-section">
        <nav>
            <div class="sidebar-button">
                <i class="bx bx-menu sidebarBtn"></i>
            </div>
            <div class="profile-details">
                <span class="admin_name">Bibit</span>
            </div>
        </nav>
        <div class="home-content">
            <h3>Input transaksi</h3>
            <div class="form-login">
                <form action="">
                    <label for="tanggal">Tanggal</label>
                    <input class="input" type="date" name="tanggal" id="tanggal" placeholder="tanggal" />
                    <label for="Produk"> </label>
                    <input class="input" type="text" name="Produk" id="Produk" placeholder="Produk" />
                    <label for="Jumlah"> Jumlah</label>
                    <input class="input" type="text" name="Jumlah" id="Jumlah" placeholder="Jumlah" />
                    <label for="Total">Total</label>
                    <input class="input" type="text" name="Total" id="Total" placeholder="Total" />
                    <button type="submit" class="btn btn-simpan" name="simpan">
                        Simpan
                    </button>
                </form>
            </div>
        </div>
    </section>
    <script>
        let sidebar = document.querySelector(".sidebar");
        let sidebarBtn = document.querySelector(".sidebarBtn");
        sidebarBtn.onclick = function () {
            sidebar.classList.toggle("active");
            if (sidebar.classList.contains("active")) {
                sidebarBtn.classList.replace("bx-menu", "bx-menu-alt-right");
            } else sidebarBtn.classList.replace("bx-menu-alt-right", "bx-menu");
        };
    </script>
</body>

</html>
