<?php include 'koneksi.php';
$proyek = mysqli_query($koneksi, "SELECT * FROM tbl_portofolio ORDER BY tahun DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portfolio - Projects</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root { --navy-darker:#071233; --navy-dark:#0d1f47; --navy-main:#0d1f47; --sky:#4d8ef7; --sky-soft:#a9c8f9; }
    body { background: #f4f7fc; }
    .nav-biru { background: linear-gradient(90deg, var(--navy-darker), var(--navy-dark)); box-shadow: 0 2px 10px rgba(7,18,51,.35); }
    .nav-link { color: #cfe0ff !important; transition: color .2s; }
    .nav-link:hover, .nav-link.active { color: #fff !important; font-weight: 600; }

    /* Banner hero kecil, palet sama dengan Home */
    .hero {
      background: radial-gradient(circle at 85% 20%, rgba(77,142,247,.28), transparent 45%),
                  linear-gradient(160deg, var(--navy-darker) 0%, var(--navy-main) 100%);
      color: #eaf1ff;
      position: relative; overflow: hidden;
    }
    .hero::after { content:""; position:absolute; width:320px; height:320px; border:2px dashed rgba(169,200,249,.25); border-radius:50%; top:-130px; right:-110px; }
    .hero .container { position: relative; z-index: 2; }
    .hero .subtitle { color: var(--sky-soft); }

    .card-soft {
      background:#fff; border:1px solid #e3eaf6; border-radius:16px;
      box-shadow: 0 6px 18px rgba(13,31,71,.07);
      transition: transform .2s ease, box-shadow .2s ease;
      height: 100%;
    }
    .card-soft:hover { transform: translateY(-4px); box-shadow: 0 12px 26px rgba(13,31,71,.14); }
    .card-soft .proj-icon {
      width:46px; height:46px; border-radius:12px; display:flex; align-items:center; justify-content:center;
      background: linear-gradient(135deg, var(--navy-dark), var(--sky)); color:#fff; font-size:1.2rem; margin-bottom:.9rem;
    }
    .section-title { color: var(--navy-dark); font-weight:700; position:relative; padding-bottom:.5rem; margin-bottom:1.4rem; }
    .section-title::after { content:""; position:absolute; left:0; bottom:0; width:56px; height:4px; background:linear-gradient(90deg,var(--navy-main),var(--sky)); border-radius:4px; }
    .badge-soft { background: rgba(77,142,247,.14); border:1px solid rgba(77,142,247,.4); color: var(--navy-dark); font-weight:500; display:inline-block; padding:.4em .8em; border-radius:30px; font-size:.82rem; margin-right:.4rem; }
    .badge-status { font-size:.78rem; padding:.5em .9em; border-radius:30px; }
    .st-done { background:#e8f7ee; color:#1e7e44; border:1px solid #bfe6cf; }
    .st-progress { background:#eef4ff; color:#1c4fa8; border:1px solid #c9d9f7; }

    .footer-biru { background: linear-gradient(90deg, var(--navy-darker), var(--navy-dark)); color:#cfe0ff; }
    .footer-biru a { color: var(--sky-soft); text-decoration:none; }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark nav-biru sticky-top">
    <div class="container">
      <a class="navbar-brand fw-semibold" href="index.php"><i class="bi bi-person-circle me-1"></i> My Portfolio</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="proyek.php">Projects</a></li>
          <li class="nav-item"><a class="nav-link" href="pendidikan.php">Education</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="hero text-center py-5">
    <div class="container py-3">
      <i class="bi bi-collection display-4 mb-2" style="color:var(--sky-soft)"></i>
      <h1 class="fw-bold mb-1">My Projects</h1>
      <p class="subtitle mb-0">Koleksi proyek yang saya kerjakan selama belajar — data tersimpan di database MySQL</p>
    </div>
  </section>

  <main class="py-5">
    <div class="container">
      <div class="row g-4">
        <?php while ($t = mysqli_fetch_assoc($proyek)) { ?>
          <div class="col-md-6">
            <div class="card-soft p-4">
              <div class="proj-icon"><i class="bi <?= $t['status']=='Completed' ? 'bi-check-circle' : 'bi-code-slash' ?>"></i></div>
              <h5 class="fw-semibold mb-2"><?= htmlspecialchars($t['nama_proyek']) ?></h5>
              <p class="text-muted mb-3"><?= htmlspecialchars($t['deskripsi']) ?></p>
              <span class="badge-status <?= $t['status']=='Completed' ? 'st-done' : 'st-progress' ?>">
                <i class="bi <?= $t['status']=='Completed' ? 'bi-check2' : 'bi-hourglass-split' ?> me-1"></i>
                <?= htmlspecialchars($t['status']) ?>
              </span>
              <div class="mt-3 mb-2">
                <span class="badge-soft">Tahun <?= $t['tahun'] ?></span>
              </div>
              <p class="mb-0 small" style="color:#4a5b7d"><i class="bi bi-tools me-1"></i><?= htmlspecialchars($t['teknologi']) ?></p>
            </div>
          </div>
        <?php } ?>
      </div>

      <div class="text-center mt-5">
        <a href="kontak.php" class="btn fw-semibold text-white px-4" style="background:linear-gradient(90deg,var(--navy-dark),var(--sky));">
          <i class="bi bi-chat-dots me-1"></i> Tertarik kerja sama? Hubungi saya
        </a>
      </div>
    </div>
  </main>

  <footer class="footer-biru py-4 text-center">
    <div class="container">
      <p class="mb-1"><i class="bi bi-code-slash me-1"></i> Hafidz Iman Al-Kaits</p>
      <small>&copy; <?= date('Y') ?> · Dibangun dengan PHP &amp; MySQL ·
        <a href="https://github.com/hafidziman07" target="_blank" rel="noopener">GitHub</a></small>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
