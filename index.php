<?php include 'koneksi.php';

// Data pribadi
$p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tbl_data_pribadi WHERE id=1"));

// Skills
$skills = mysqli_query($koneksi, "SELECT * FROM tbl_skill ORDER BY tahun_mulai DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portfolio - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --navy-darker: #071233;
      --navy-dark:   #0d1f47;
      --navy-main:   #13295f;
      --sky:         #4d8ef7;
      --sky-soft:    #a9c8f9;
    }
    body { background: #f4f7fc; }

    /* Navbar gelap */
    .nav-biru {
      background: linear-gradient(90deg, var(--navy-darker), var(--navy-dark));
      box-shadow: 0 2px 10px rgba(7, 18, 51, .35);
    }
    .nav-link { color: #cfe0ff !important; transition: color .2s; }
    .nav-link:hover, .nav-link.active { color: #ffffff !important; font-weight: 600; }

    /* Hero: navy gelap dengan gradasi + dekorasi */
    .hero {
      background: radial-gradient(circle at 15% 20%, rgba(77,142,247,.28), transparent 45%),
                  radial-gradient(circle at 85% 80%, rgba(77,142,247,.22), transparent 45%),
                  linear-gradient(160deg, var(--navy-darker) 0%, var(--navy-main) 100%);
      color: #eaf1ff;
      position: relative;
      overflow: hidden;
    }
    .hero::after {
      content: "";
      position: absolute;
      width: 420px; height: 420px;
      border: 2px dashed rgba(169,200,249,.25);
      border-radius: 50%;
      top: -140px; right: -120px;
    }
    .hero .container { position: relative; z-index: 2; }
    .foto-profil {
      width: 210px; height: 210px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid rgba(255,255,255,.9);
      box-shadow: 0 10px 30px rgba(0,0,0,.45), 0 0 0 10px rgba(77,142,247,.25);
    }
    .hero h1 { letter-spacing: .5px; }
    .hero .subtitle { color: var(--sky-soft); }
    .badge-soft {
      background: rgba(77,142,247,.18);
      border: 1px solid rgba(169,200,249,.4);
      color: var(--sky-soft);
      font-weight: 500;
      margin: 0 .25rem .5rem .25rem;
      display: inline-block;
      padding: .45em .8em;
      border-radius: 30px;
      font-size: .85rem;
    }

    /* Kartu konten */
    .card-soft {
      background: #ffffff;
      border: 1px solid #e3eaf6;
      border-radius: 16px;
      box-shadow: 0 6px 18px rgba(13,31,71,.07);
      transition: transform .2s ease, box-shadow .2s ease;
    }
    .card-soft:hover { transform: translateY(-4px); box-shadow: 0 12px 26px rgba(13,31,71,.12); }
    .section-title {
      color: var(--navy-dark);
      font-weight: 700;
      position: relative;
      padding-bottom: .5rem;
      margin-bottom: 1.25rem;
    }
    .section-title::after {
      content: "";
      position: absolute;
      left: 0; bottom: 0;
      width: 56px; height: 4px;
      background: linear-gradient(90deg, var(--navy-main), var(--sky));
      border-radius: 4px;
    }

    /* Footer */
    .footer-biru {
      background: linear-gradient(90deg, var(--navy-darker), var(--navy-dark));
      color: #cfe0ff;
    }
    .footer-biru a { color: var(--sky-soft); text-decoration: none; }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark nav-biru sticky-top">
    <div class="container">
      <a class="navbar-brand fw-semibold" href="index.php"><i class="bi bi-person-circle me-1"></i> My Portfolio</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="proyek.php">Projects</a></li>
          <li class="nav-item"><a class="nav-link" href="pendidikan.php">Education</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero: desain navy gelap + foto profil, data dari database -->
  <section class="hero text-center py-5">
    <div class="container py-4">
      <img src="img/foto.jpg" alt="Foto profil <?= htmlspecialchars($p['nama']) ?>" class="foto-profil mb-4">
      <h1 class="fw-bold"><?= htmlspecialchars($p['nama']) ?></h1>
      <p class="subtitle fs-5 mb-3"><?= htmlspecialchars($p['jurusan']) ?> · <?= htmlspecialchars($p['universitas']) ?></p>
      <div class="mb-4">
        <span class="badge-soft"><i class="bi bi-mortarboard me-1"></i>NIM <?= htmlspecialchars($p['nim']) ?></span>
        <span class="badge-soft"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($p['email']) ?></span>
      </div>
      <a href="proyek.php" class="btn btn-light btn-lg px-4 fw-semibold">View My Projects</a>
    </div>
  </section>

  <main class="py-5">
    <div class="container">

      <div class="card-soft p-4 p-md-5 mb-4">
        <h3 class="section-title">About Me</h3>
        <p class="lead">Halo, saya sedang belajar membangun website — dari latihan HTML sederhana
           hingga portofolio ini yang datanya tersimpan di database MySQL.</p>
        <p class="mb-0 text-muted">
          <i class="bi bi-hash"></i><strong>NIM:</strong> <?= htmlspecialchars($p['nim']) ?> &nbsp;·&nbsp;
          <i class="bi bi-envelope"></i> <strong>Email:</strong> <?= htmlspecialchars($p['email']) ?>
        </p>
      </div>

      <div class="card-soft p-4 p-md-5">
        <h3 class="section-title">Skills</h3>
        <div class="table-responsive mb-3">
          <table class="table table-striped table-bordered align-middle">
            <thead class="table-primary">
              <tr><th>No</th><th>Skill</th><th>Level</th><th>Started</th></tr>
            </thead>
            <tbody>
              <?php $no = 1; while ($s = mysqli_fetch_assoc($skills)) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($s['nama_skill']) ?></td>
                  <td><span class="badge bg-primary-subtle text-primary-emphasis"><?= htmlspecialchars($s['level']) ?></span></td>
                  <td><?= $s['tahun_mulai'] ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
        <div>
          <span class="badge-soft">HTML</span><span class="badge-soft">CSS</span><span class="badge-soft">Bootstrap 5</span>
          <span class="badge-soft">JavaScript</span><span class="badge-soft">PHP</span><span class="badge-soft">MySQL</span>
        </div>
      </div>

    </div>
  </main>

  <footer class="footer-biru py-4 text-center">
    <div class="container">
      <p class="mb-1"><i class="bi bi-code-slash me-1"></i><?= htmlspecialchars($p['nama']) ?></p>
      <small>&copy; <?= date('Y') ?> · Dibangun dengan PHP &amp; MySQL ·
        <a href="https://github.com/hafidziman07" target="_blank" rel="noopener">GitHub</a></small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
