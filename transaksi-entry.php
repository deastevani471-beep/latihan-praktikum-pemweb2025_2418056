

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
	<meta charset="UTF-8" />
	<link rel="stylesheet" href="assets/css/Admin.css"/>
	<!-- Boxicons CDN Link -->
	<link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>bibit Admin | transaksi Entry</title>
</head>

<body>
	<div class="sidebar">
		<div class="logo-details">
			<i class="bx bx-category"></i>
			<span class="logo_name">TokoBibit</span>
		</div>
		<ul class="nav-links">
			<li>
				<a href="Dashboard.php" class="active">
					<i class="bx bx-grid-alt"></i>
					<span class="links_name">Dashboard</span>
				</a>
			</li>
			<li>
				<a href="jenis.php">
					<i class="bx bx-box"></i>
					<span class="links_name">jenis</span>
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
				<span class="admin_name">bibit Admin</span>
			</div>
		</nav>
		<div class="home-content">
			<h3>Input transaksi</h3>
			<div class="form-login">
			<form action="transaksi-proses.php" method="post" enctype="multipart/form-data">
				<label for="nama">nama</label>
				<input class="input" type="text" name="nama" id="nama" placeholder="nama" />
                <label for="tanggal"> tanggal </label>
                <input class="input" type="date" name="tanggal" id="tanggal" placeholder="tanggal" />
				<label for="bibit">bibit</label>
                <input class="input" type="text" name="bibit" id="bibit" placeholder="bibit" />
				<label for="jumlah">jumlah</label>
                <input class="input" type="text" name="jumlah" id="jumlah" placeholder="jumlah" />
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
