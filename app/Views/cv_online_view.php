<?php 
// app/Views/cv_online_view.php - DESIGN FIXED + PENDIDIKAN MUNCUL

// PASTIKAN SEMUA VARIABEL DIINISIALISASI UNTUK MENCEGAH ERROR
if (!isset($pribadi)) { $pribadi = []; }
if (!isset($proyek)) { $proyek = []; }
if (!isset($pengalaman)) { $pengalaman = []; }
if (!isset($pendidikan)) { $pendidikan = []; }
if (!isset($keahlian)) { $keahlian = []; }

// Data pribadi dengan fallback default
$nama = $pribadi['nama'] ?? 'Nama Anda'; 
$profesi = $pribadi['profesi'] ?? 'Profesi Anda'; 
$spesialisasi = $pribadi['spesialisasi'] ?? 'Spesialisasi';
$tagline = $pribadi['tagline'] ?? 'Tambahkan tagline yang menarik di sini.';
$email = $pribadi['email'] ?? 'email@contoh.com';
$no_hp = $pribadi['no_hp'] ?? '08xxxxxxxxxx';
$alamat = $pribadi['alamat'] ?? 'Kota Anda';
$foto_url = $pribadi['foto_url'] ?? base_url('images/placeholder.jpg'); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio & Resume | <?= $nama ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
      crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&family=Chewy&display=swap" rel="stylesheet">

<style>
    /* Definisi Warna */
    :root {
        --main-purple: #6c5ce7;      
        --light-purple-bg: #e0d9f4;  
        --pink-accent: #fd79a8;      
        --text-dark: #333333;
        --text-light: #ffffff;
        --card-bg: #ffffff;
        --darker-purple: #4c42ad; 
    }
    
    body {
        background-color: var(--light-purple-bg);
        font-family: 'Poppins', sans-serif; 
        color: var(--text-dark);
        padding: 0; 
        transition: background-color 0.5s;
    }

    .cv-container {
        max-width: 1200px;
        margin: 0 auto; 
        overflow: hidden; 
        background-color: var(--card-bg);
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.15); 
    }
    
    /* ------------------- HEADER (Landing Page) ------------------- */
    .full-header {
        background: linear-gradient(180deg, var(--main-purple) 0%, var(--darker-purple) 100%); 
        padding: 60px 5%;
        color: var(--text-light);
        text-align: center;
        position: relative;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }
    .main-title {
        font-size: 4rem; font-weight: 900; color: var(--pink-accent); 
        margin-bottom: 5px; letter-spacing: 5px; 
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        font-family: 'Chewy', cursive; 
    }
    .main-subtitle {
        font-size: 1.6rem; font-weight: 400;
        color: var(--light-purple-bg); margin-bottom: 40px;
    }
    
    .summary-box {
        background-color: var(--card-bg);
        color: var(--text-dark);
        padding: 30px;
        border-radius: 20px; 
        margin-top: 40px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3); 
        display: flex;
        align-items: center;
        text-align: left;
        position: relative;
    }
    .profile-img-header-container {
        position: relative;
        width: 120px;
        height: 120px;
        flex-shrink: 0;
        margin-right: 30px;
    }
    .profile-img-header-container::before {
        content: '';
        position: absolute;
        top: -5px; left: -5px;
        width: 130px; height: 130px;
        border-radius: 50%;
        background-color: var(--pink-accent); 
        z-index: 1; opacity: 0.8;
        transform: rotate(10deg); 
    }

    .profile-img-header {
        position: relative;
        width: 120px; height: 120px;
        border-radius: 50%; overflow: hidden;
        z-index: 2; 
        border: 4px solid var(--card-bg); 
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .profile-img-header img {
        width: 100%; height: 100%; object-fit: cover;
    }
    
    .summary-text-info h2 {
        font-weight: 800; 
        color: var(--main-purple);
        margin-top: 0;
    }
    .summary-tag {
        background-color: var(--pink-accent); 
        color: var(--text-light);
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 10px;
    }
    
    .btn-about-me {
        background-color: var(--pink-accent); 
        color: var(--text-light);
        border-radius: 10px; 
        padding: 10px 30px; 
        transition: background-color 0.3s, transform 0.2s; 
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .btn-about-me:hover {
        background-color: #ff578a; 
        transform: translateY(-2px);
        color: var(--text-light);
    }

    /* ------------------- MAIN CONTENT (About Me Section) ------------------- */
    .main-content {
        padding: 40px 5%; 
        background-color: var(--card-bg); /* Latar belakang putih penuh */
        display: none; /* ✅ KEMBALI KE SEMULA - DISEMBUNYIKAN */
    }
    
    .info-card {
        background-color: var(--light-purple-bg); /* Mengubah card background menjadi ungu muda */
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 20px; 
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05); /* Bayangan lebih tipis */
        height: 100%; 
    }
    
    /* Judul Section (Angka 01, 02...) */
    .section-title-numbered {
        font-size: 1.8rem; /* Lebih besar */
        font-weight: 900;
        color: var(--main-purple);
        margin-top: 40px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        /* Hapus border bawah */
    }
    .section-title-numbered span {
        font-size: 3rem;
        color: var(--pink-accent); 
        font-weight: 900;
        line-height: 1;
    }
    
    /* Item List (Experience & Education) */
    .list-item {
        border-left: 3px solid var(--light-purple-bg);
        padding-left: 20px;
        margin-bottom: 30px;
        position: relative;
    }
    .list-item::before {
        content: '';
        position: absolute;
        left: -11px;
        top: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background-color: var(--pink-accent);
        border: 4px solid var(--card-bg);
    }
    .list-item h6 {
        font-weight: 700;
        color: var(--main-purple);
        margin-bottom: 2px;
    }
    .list-item .period {
        background-color: var(--pink-accent);
        color: var(--text-light);
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 0.8rem;
        display: inline-block;
        margin-bottom: 10px;
    }

    /* Skills Tags */
    .skill-tag {
        background-color: var(--main-purple);
        color: var(--text-light);
        padding: 4px 12px;
        border-radius: 5px;
        font-size: 0.85rem;
        display: inline-block;
        margin: 4px 4px 4px 0;
    }
    
    /* === FIX TOMBOL BACK === */
    .btn-back-home {
        background-color: var(--main-purple);
        color: var(--text-light);
        font-weight: 600;
        margin-bottom: 20px;
        transition: background-color 0.3s;
        display: none; /* ✅ Default hidden */
    }

    /* Responsifitas */
    @media (max-width: 768px) {
        .main-title {
            font-size: 2.5rem;
        }
        .summary-box {
            flex-direction: column;
            text-align: center;
        }
        .profile-img-header-container {
            margin: 0 auto 20px auto;
        }
        .summary-text-info {
            text-align: center;
        }
        .btn-back-home {
            width: 100%; 
        }
    }
</style>

</head>
<body>
    <div class="cv-container">
        
        <div id="landing-page">
            <div class="full-header">
                <h1 class="main-title">Curriculum Vitae</h1>
                <h3 class="main-subtitle"><?= $nama ?> | <?= $profesi ?></h3>
                
                <div class="summary-box mx-auto">
                    
                    <div class="profile-img-header-container">
                        <div class="profile-img-header">
                             <img src="<?= $foto_url ?>" alt="Foto Profil"> 
                        </div>
                    </div>

                    <div class="summary-text-info">
                        <h2>Hello!</h2>
                        <h3 class="fw-bold text-dark mb-3">I'm Firginia Lahwa Sakira</h3> 
                        <span class="summary-tag"><?= $spesialisasi ?></span>
                        <p class="mt-2">
                            <?= $tagline ?>
                        </p>
                        <div class="d-flex flex-wrap gap-3 small text-muted">
                            <span><i class="fa-solid fa-envelope me-1"></i> <?= $email ?></span>
                            <span><i class="fa-solid fa-phone me-1"></i> <?= $no_hp ?></span>
                        </div>
                        
                        <div class="mt-4 text-center text-md-start">
                            <button id="btn-show-about" class="btn btn-lg fw-bold btn-about-me">
                                <i class="fa-solid fa-address-card me-2"></i> About Me
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="main-content" id="about-section"> 
            
            <button id="btn-back-home" class="btn btn-back-home">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Home
            </button>

            <div class="section-title-numbered">
                ABOUT ME <span>00</span>
            </div>
            <div class="info-card">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center mb-3 mb-md-0">
                        <img src="<?= $foto_url ?>" class="img-fluid rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid var(--pink-accent);" alt="Foto Profil">
                    </div>
                    <div class="col-md-9">
                        <h5 class="fw-bold text-dark"><?= $nama ?></h5>
                        <p class="small text-muted mb-3"><?= $profesi ?></p>
                        <p><?= $tagline ?></p>
                        <div class="d-flex flex-wrap gap-3 small text-muted mt-3">
                            <span><i class="fa-solid fa-envelope me-1"></i> <?= $email ?></span>
                            <span><i class="fa-solid fa-phone me-1"></i> <?= $no_hp ?></span>
                            <span class="small m-0 mb-1"><i class="fa-solid fa-location-dot me-2 text-danger"></i> <?= $alamat ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                
                <div class="col-12">
                    
                    <div class="section-title-numbered">
                        WORK EXPERIENCES <span>01</span>
                    </div>
                    <div class="info-card p-4"> 
                        <?php 
                        if (is_array($pengalaman) && !empty($pengalaman)):
                            foreach ($pengalaman as $exp): 
                        ?>
                        <div class="list-item">
                            <span class="period"><i class="fa-solid fa-calendar-alt me-1"></i> <?= $exp['tahun'] ?? '' ?></span>
                            <h6><i class="fa-solid fa-briefcase me-1 text-primary"></i> <?= $exp['posisi'] ?? 'Posisi' ?></h6>
                            <p class="m-0 fw-bold"><i class="fa-solid fa-building me-1 text-info"></i> <?= $exp['institusi'] ?? 'Institusi' ?></p>
                            <p class="small text-muted mt-2 mb-0"><i class="fa-solid fa-circle-info me-1 text-secondary"></i> <?= $exp['deskripsi'] ?? '' ?></p>
                        </div>
                        <?php 
                            endforeach; 
                        else:
                        ?>
                        <p class="text-muted small">Data pengalaman belum tersedia.</p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- ✅ BAGIAN PENDIDIKAN YANG SUDAH DIPERBAIKI -->
                    <div class="section-title-numbered">
                        EDUCATION <span>02</span>
                    </div>
                    <div class="info-card p-4"> 
                        <?php 
                        if (is_array($pendidikan) && !empty($pendidikan)):
                            foreach ($pendidikan as $edu): 
                        ?>
                        <div class="list-item">
                            <span class="period"><i class="fa-solid fa-calendar-alt me-1"></i> <?= $edu['tahun'] ?? '' ?></span>
                            <h6><i class="fa-solid fa-graduation-cap me-1 text-success"></i> <?= $edu['institusi'] ?? 'Nama Institusi' ?></h6>
                            <p class="m-0 fw-bold"><i class="fa-solid fa-book-open me-1 text-warning"></i> <?= $edu['jurusan'] ?? 'Jurusan' ?> (<?= $edu['level'] ?? '' ?>)</p>
                            
                            <?php if (isset($edu['ipk']) && $edu['ipk'] > 0): ?>
                            <p class="small fw-bold text-success mt-2 mb-0" style="color: var(--pink-accent) !important;">
                                <i class="fa-solid fa-star me-1"></i> IPK: <?= number_format((float)$edu['ipk'], 2) ?>
                            </p>
                            <?php endif; ?>

                            <p class="small text-muted mt-2 mb-0"><i class="fa-solid fa-circle-info me-1 text-secondary"></i> <?= $edu['deskripsi'] ?? '' ?></p>
                        </div>
                        <?php 
                            endforeach; 
                        else:
                        ?>
                        <p class="text-muted small">Data pendidikan belum tersedia.</p>
                        <?php endif; ?>
                    </div>

                    <div class="section-title-numbered">
                        SKILLS & EXPERTISE <span>03</span>
                    </div>
                    <div class="info-card">
                        <p class="small text-muted mb-3">
                            <i class="fa-solid fa-lightbulb me-1 text-primary"></i> Kemampuan teknis dan *soft skill* yang relevan.
                        </p>
                        <div class="mb-2">
                            <?php 
                            if (is_array($keahlian) && !empty($keahlian)):
                                foreach ($keahlian as $skill): 
                            ?>
                                <span class="skill-tag"><i class="fa-solid fa-tag me-1"></i> <?= $skill['nama'] ?? 'Skill' ?></span>
                            <?php 
                                endforeach; 
                            else:
                            ?>
                                <span class="skill-tag"><i class="fa-solid fa-tag me-1"></i> Teamwork</span>
                                <span class="skill-tag"><i class="fa-solid fa-tag me-1"></i> Leadership</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="section-title-numbered">
                        PROJECTS & PORTFOLIO <span>04</span>
                    </div>
                    <div class="info-card">
                        <?php 
                        if (is_array($proyek) && !empty($proyek)):
                            foreach ($proyek as $proj): 
                        ?>
                        <div class="list-item" style="border-left: 0; padding-left: 0;">
                            <h6 class="text-dark"><i class="fa-solid fa-laptop-code me-1 text-danger"></i> <?= $proj['nama'] ?? 'Nama Proyek' ?></h6>
                            <p class="m-0 small fw-bold"><i class="fa-solid fa-calendar-alt me-1 text-muted"></i> (<?= $proj['tahun'] ?? 'Tahun' ?>)</p>
                            <p class="m-0 small text-muted mt-2"><i class="fa-solid fa-circle-info me-1 text-secondary"></i> <?= $proj['deskripsi'] ?? '' ?></p>
                        </div>
                        <hr class="my-3">
                        <?php 
                            endforeach; 
                        else:
                        ?>
                        <p class="text-muted small">Data proyek belum tersedia.</p>
                        <?php endif; ?>
                    </div>

                    <div class="section-title-numbered">
                        CONTACT & HOBBIES <span>05</span>
                    </div>
                    <div class="info-card">
                        <h6 class="fw-bold mb-3 mt-2"><i class="fa-solid fa-address-book me-1 text-primary"></i> CONTACT DETAILS</h6>
                        <p class="small m-0 mb-1"><i class="fa-solid fa-envelope me-2 text-primary"></i> <?= $email ?></p>
                        <p class="small m-0 mb-1"><i class="fa-solid fa-phone me-2 text-success"></i> <?= $no_hp ?></p>
                        <p class="small m-0 mb-1"><i class="fa-solid fa-location-dot me-2 text-danger"></i> <?= $alamat ?></p>
                        <p class="small m-0 mb-1"><i class="fa-brands fa-linkedin me-2 text-info"></i> LinkedIn Profile</p>
                        
                        <h6 class="fw-bold mb-3 mt-4"><i class="fa-solid fa-heart me-1 text-pink-accent"></i> HOBBIES</h6>
                        <div class="d-flex gap-3">
                            <i class="fa-solid fa-music hobby-icon" title="Music"></i>
                            <i class="fa-solid fa-book-open-reader hobby-icon" title="Reading"></i>
                            <i class="fa-solid fa-code hobby-icon" title="Coding"></i>
                            <i class="fa-solid fa-pencil-ruler hobby-icon" title="Design"></i>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const landingPage = document.getElementById('landing-page');
            const aboutSection = document.getElementById('about-section');
            const btnShowAbout = document.getElementById('btn-show-about');
            const btnBackHome = document.getElementById('btn-back-home');

            function showAbout() {
                landingPage.style.display = 'none';
                aboutSection.style.display = 'block';
                btnBackHome.style.display = 'inline-block'; 
                window.scrollTo(0, 0); 
            }

            function showLanding() {
                aboutSection.style.display = 'none';
                landingPage.style.display = 'block';
                btnBackHome.style.display = 'none'; 
                window.scrollTo(0, 0); 
            }

            if (btnShowAbout) {
                btnShowAbout.addEventListener('click', showAbout);
            }

            if (btnBackHome) {
                btnBackHome.addEventListener('click', showLanding);
            }

            // ✅ FIX: Default show landing page, hide about section
            showLanding(); 
        });
    </script>
</body>
</html>