<?php include 'koneksi.php';
$pend = mysqli_query($koneksi, "SELECT * FROM tbl_pendidikan");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portfolio - Education</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root { --navy-darker:#071233; --navy-main:#13295f; --navy-dark:#0d1f47; --sky:#4d8ef7; --sky-soft:#a9c8f9; }
    body { background:#f4f7fc; }
    .nav-biru { background:linear-gradient(90deg,var(--navy-darker),var(--navy-dark)); box-shadow:0 2px 10px rgba(7,18,51,.35); }
    .nav-link { color:#cfe0ff !important; transition:color .2s; }
    .nav-link:hover, .nav-link.active { color:#fff !important; font-weight:600; }

    .hero {
      background: radial-gradient(circle at 85% 20%, rgba(77,142,247,.28), transparent 45%),
                  linear-gradient(160deg, var(--navy-darker) 0%, var(--navy-main) 100%);
      color:#eaf1ff; position:relative; overflow:hidden;
    }
    .hero::after { content:""; position:absolute; width:320px; height:320px; border:2px dashed rgba(169,200,249,.25); border-radius:50%; top:-130px; right:-110px; }
    .hero .container { position:relative; z-index:2; }
    .hero .subtitle { color:var(--sky-soft); }

    .card-soft {
      background:#fff; border:1px solid #e3eaf6; border-radius:16px;
      box-shadow:0 6px 18px rgba(13,31,71,.07);
      transition:transform .2s ease, box-shadow .2s ease;
      height:100%;
    }
    .card-soft:hover { transform:translateY(-4px); box-shadow:0 12px 26px rgba(13,31,71,.14); }
    .edu-icon {
      width:48px; height:48px; border-radius:14px; display:flex; align-items:center; justify-content:center;
      background:linear-gradient(135deg,var(--navy-dark),var(--sky)); color:#fff; font-size:1.25rem; flex-shrink:0;
    }
    .section-title { color:var(--navy-dark); font-weight:700; position:relative; padding-bottom:.5rem; margin-bottom:1.4rem; }
    .section-title::after { content:""; position:absolute; left:0; bottom:0; width:56px; height:4px; background:linear-gradient(90deg,var(--navy-main),var(--sky)); border-radius:4px; }
    .badge-soft { background:rgba(77,142,247,.14); border:1px solid rgba(77,142,247,.4); color:var(--navy-dark); font-weight:500; display:inline-block; padding:.4em .9em; border-radius:30px; font-size:.83rem; }

    .footer-biru { background:linear-gradient(90deg,var(--navy-darker),var(--navy-dark)); color:#cfe0ff; }
    .footer-biru a { color:var(--sky-soft); text-decoration:none; }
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
          <li class="nav-item"><a class="nav-link" href="proyek.php">Projects</a></li>
          <li class="nav-item"><a class="nav-link active" href="pendidikan.php">Education</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="hero text-center py-5">
    <div class="container py-3">
      <i class="bi bi-mortarboard-fill display-4 mb-2" style="color:var(--sky-soft)"></i>
      <h1 class="fw-bold mb-1">Education</h1>
      <p class="subtitle mb-0">Riwayat pendidikan saya — data tersimpan di database MySQL</p>
    </div>
  </section>

  <main class="py-5">
    <div class="container" style="max-width:860px;">
      <h3 class="section-title">Riwayat Pendidikan</h3>
      <div class="row g-4">
        <?php while ($d = mysqli_fetch_assoc($pend)) { ?>
          <div class="col-12">
            <div class="card-soft p-4 d-flex align-items-start gap-3">
              <div class="edu-icon"><i class="bi bi-building"></i></div>
              <div class="flex-grow-1">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
                  <h5 class="fw-semibold mb-0 me-2"><?= htmlspecialchars($d['jenjang']) ?></h5>
                  <span class="badge-soft"><i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars($d['tahun']) ?></span>
                </div>
                <p class="mb-0 text-muted"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($d['nama_sekolah']) ?></p>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>

      <div class="text-center mt-5">
        <a href="proyek.php" class="btn fw-semibold text-white px-4" style="background:linear-gradient(90deg,var(--navy-dark),var(--sky));">
          <i class="bi bi-collection me-1"></i> Lihat Projects saya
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
