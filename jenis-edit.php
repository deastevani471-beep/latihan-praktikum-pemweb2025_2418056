<?php
  include 'koneksi.php';
  $id = $_GET['id'];
  if(!isset($_GET['id'])) {
    echo "
      <script>
        alert('Tidak ada ID yang Terdeteksi');
        window.location = 'jenis.php';
      </script>
    ";
  }

  $sql = "SELECT * FROM tb_stok WHERE id = '$id'";
  $result = mysqli_query($koneksi, $sql);
  $data = mysqli_fetch_assoc($result);

	// session_start();
	// if($_SESSION['username'] == null) {
	// 	header('location:login.php');
	// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <link rel="icon" href="assets/images/logo bibit.png" />
   <link rel="stylesheet" href="assets/css/Admin.css" />
   <!-- Boxicons CDN Link -->
   <link
	href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css"
			rel="stylesheet" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>TokoBibit Admin | jenis Entry</title>
</head>
<body>
   <div class="sidebar">
	<div class="logo-details">
	   <i class="bx bx-category"></i>
	   <span class="logo_name">TokoBibit</span>
	</div>
	<ul class="nav-links">
	   <li>
		<a href="admin.php">
		   <i class="bx bx-grid-alt"></i>
		   <span class="links_name">Dashboard</span>
		</a>
	   </li>
	   <li>
		<a href="jenis.php" class="active">
		   <i class="bx bx-box"></i>
		   <span class="links_name">jenis Bibit</span>
		</a>
	   </li>
	   <li>
		<a href="transaksi.php">
		   <i class="bx bx-list-ul"></i>
		   <span class="links_name">transaksi</span>
		</a>
	   </li>
	   <li>
		<a href="logout.php">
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
		<span class="admin_name">TokoBibit Admin</span>
	   </div>
	</nav>
	<div class="home-content">
	   <h3>Input jenis Bibit</h3>
	   <div class="form-login">
		<form
              action="jenis-proses.php"
              method="post"
              enctype="multipart/form-data"
            >
               <input type="hidden" name="id" value="<?= $data['id'] ?>">
               <label for="bibit">bibit</label>
               <input
                 class="input"
                 type="text"
                 name="bibit"
                 id="bibit"
                 placeholder="bibit"
                 value="<?= $data['bibit'] ?>"
               />
			   <label for="stok_bibit">stok_bibit</label>
               <input
                 class="input"
                 type="text"
                 name="stok_bibit"
                 id="stok_bibit"
                 placeholder="stok_bibit"
                 value="<?= $data['stok_bibit']?>"
               />
               <label for="harga">harga</label>
               <input
                 class="input"
                 type="text"
                 name="harga"
                 id="harga"
                 placeholder="harga"
                 value="<?= $data['harga']?>"
               />
               <button type="submit" class="btn btn-simpan" name="edit">
                 Edit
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
