<!DOCTYPE html>
<html>
<head>
    <title>Portfolio</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS (ANIMASI) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
    body {
        margin: 0;
        scroll-behavior: smooth;
        padding-top: 70px;
    }

    .section {
        padding: 100px 20px;
        text-align: center;
        color: white;
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }

    #home { background: linear-gradient(135deg, #6b91b3, #8fb6d9); }
    #tentang { background: linear-gradient(135deg, #3e5c76, #4f6d8a); }
    #skill { background: linear-gradient(135deg, #4f6d8a, #5a7fa3); }
    #pengalaman { background: linear-gradient(135deg, #5a7fa3, #6b91b3); }
    #kemampuan { background: linear-gradient(135deg, #6b91b3, #7aa3c7); }
    #project { background: linear-gradient(135deg, #5a7fa3, #6b91b3); }
    #kontak { background: linear-gradient(135deg, #2f3e5c, #1e2a38); }

    #home img {
        object-fit: cover;
        border: 4px solid white;
        transition: 0.3s;
    }

    #home img:hover {
        transform: scale(1.05);
    }

    .card {
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: rgba(0,0,0,0.8);">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Portfolio</a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#skill">Skill</a></li>
                <li class="nav-item"><a class="nav-link" href="#pengalaman">Pengalaman</a></li>
                <li class="nav-item"><a class="nav-link" href="#kemampuan">Kemampuan</a></li>
                <li class="nav-item"><a class="nav-link" href="#project">Project</a></li>
                <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HOME -->
<div id="home" class="section" data-aos="fade-up">
    <img src="images/project1.jpg" class="rounded-circle mb-3 shadow" width="150" height="150">
    <h1>SIFA AGUSTINA</h1>
    <p>"Membangun masa depan dengan kode sederhana."</p>
</div>

<!-- TENTANG -->
<div id="tentang" class="section" data-aos="fade-right">
    <h2>Tentang Saya</h2>
    <div class="container">
        <p>Halo! Saya <b>Sifa Agustina</b>, pelajar PPLG yang tertarik coding.</p>
        <p>Saya belajar HTML, CSS, PHP dan Laravel.</p>
        <p>Saya suka desain clean dan user-friendly.</p>
    </div>
</div>

<div id="skill" class="section" data-aos="fade-left">
    <h2>Skill</h2>

    <div class="container">
        <div class="row">

      <!-- HTML -->
            <div class="col-md-4 mb-4">
                <div class="card p-3 text-dark h-100">
                    <h4>🌐 HTML</h4>
                    <p>Membuat struktur dasar website dengan rapi dan terstruktur.</p>

                    <div class="progress">
                        <div class="progress-bar bg-success" style="width:90%">90%</div>
                    </div>
                </div>
            </div>

            <!-- CSS -->
            <div class="col-md-4 mb-4">
                <div class="card p-3 text-dark h-100">
                    <h4>🎨 CSS</h4>
                    <p>Mendesain tampilan website agar menarik dan responsive.</p>

                    <div class="progress">
                        <div class="progress-bar bg-info" style="width:85%">85%</div>
                    </div>
                </div>
            </div>

            <!-- Bootstrap -->
            <div class="col-md-4 mb-4">
                <div class="card p-3 text-dark h-100">
                    <h4>⚡ Bootstrap</h4>
                    <p>Membuat UI lebih cepat dengan komponen siap pakai.</p>

                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width:80%">80%</div>
                    </div>
                </div>
            </div>

            <!-- PHP -->
            <div class="col-md-4 mb-4">
                <div class="card p-3 text-dark h-100">
                    <h4>💻 PHP</h4>
                    <p>Membuat logika backend dan mengelola data.</p>

                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width:70%">70%</div>
                    </div>
                </div>
            </div>

            <!-- Laravel -->
            <div class="col-md-4 mb-4">
                <div class="card p-3 text-dark h-100">
                    <h4>🚀 Laravel</h4>
                    <p>Membangun aplikasi web menggunakan framework Laravel.</p>

                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width:65%">65%</div>
                    </div>
                </div>
            </div>

            <!-- UI Design -->
            <div class="col-md-4 mb-4">
                <div class="card p-3 text-dark h-100">
                    <h4>🖌️ UI Design</h4>
                    <p>Mendesain tampilan clean, modern, dan user-friendly.</p>

                    <div class="progress">
                        <div class="progress-bar bg-dark" style="width:75%">75%</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- KEMAMPUAN & PENGALAMAN PRIBADI -->
<div id="pengalaman" class="section" data-aos="fade-up">
    <h2>Kemampuan & Pengalaman Pribadi</h2>

    <div class="container">
        <div class="row justify-content-center">

            <!-- Kemampuan -->
            <div class="col-md-5 mb-4">
                <div class="card p-4 text-dark h-100">
                    <h4>🌸 Kemampuan</h4>
                    <ul>
                        <li>Bisa memasak makanan sederhana</li>
                        <li>Terbiasa mengatur waktu dengan baik</li>
                        <li>Mudah beradaptasi dengan lingkungan baru</li>
                        <li>Mampu bekerja sama dalam tim</li>
                        <li>Suka belajar hal baru</li>
                        <li>Teliti dan rapi dalam mengerjakan sesuatu</li>
                    </ul>
                </div>
            </div>

  


            <!-- Pengalaman -->
            <div class="col-md-5 mb-4">
                <div class="card p-4 text-dark h-100">
                    <h4>✨ Pengalaman</h4>
                    <ul>
                        <li>Pernah membantu orang tua di rumah</li>
                        <li>Terbiasa mengerjakan tugas secara mandiri</li>
                        <li>Pernah bekerja dalam kelompok saat project sekolah</li>
                        <li>Belajar mengatur tanggung jawab sejak dini</li>
                        <li>Mengikuti kegiatan sekolah dan kerja kelompok</li>
                        <li>Terbiasa menghadapi tantangan dan mencari solusi</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

    
<!-- VISI MISI -->
<div id="visimisi" class="section" data-aos="fade-up">
    <h2>Visi & Misi</h2>

    <div class="container">
        <div class="row justify-content-center">

            <!-- VISI -->
            <div class="col-md-5 mb-4">
                <div class="card p-4 text-dark h-100">
                    <h4>🎯 Visi</h4>
                    <p>
                        Menjadi pribadi yang terus berkembang, mandiri,
                        dan mampu memberikan manfaat bagi orang lain
                        melalui kemampuan yang saya miliki.
                    </p>
                </div>
            </div>

            <!-- MISI -->
            <div class="col-md-5 mb-4">
                <div class="card p-4 text-dark h-100">
                    <h4>🚀 Misi</h4>
                    <ul>
                        <li>Terus belajar dan meningkatkan kemampuan diri</li>
                        <li>Disiplin dan bertanggung jawab dalam setiap hal</li>
                        <li>Berani mencoba hal baru dan tidak mudah menyerah</li>
                        <li>Mengembangkan skill di bidang coding dan desain</li>
                        <li>Menjadi pribadi yang kreatif dan inovatif</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>


<div id="skill" class="section" data-aos="fade-left">
    <h2>Skill</h2>

    <div class="container">
        <div class="row justify-content-center">

            <!-- Card 1 -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="images/html.jpg" class="card-img-top">
                    <div class="card-body text-dark">
                        <h5 class="card-title">HTML & CSS</h5>
                        <p class="card-text">
                            Membuat struktur dan tampilan website yang rapi dan menarik.
                        </p>
                        <a href="#" class="btn btn-primary">lihat</a>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="images/php.jpg" class="card-img-top">
                    <div class="card-body text-dark">
                        <h5 class="card-title">PHP & Laravel</h5>
                        <p class="card-text">
                            Membuat sistem backend seperti login, register, dan dashboard.
                        </p>
                        <a href="#" class="btn btn-primary">lihat</a>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="images/ui.jpg" class="card-img-top">
                    <div class="card-body text-dark">
                        <h5 class="card-title">UI Design</h5>
                        <p class="card-text">
                            Mendesain tampilan website yang clean dan nyaman digunakan.
                        </p>
                        <a href="#" class="btn btn-primary">lihat</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
     
<!-- KONTAK -->
<div id="kontak" class="section" data-aos="fade-up">
    <h2>Kontak</h2>
    <p>Email: sifa@email.com</p>
    <p>No Telepon: 08**********</p>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
  AOS.init();
</script>

</body>
</html>