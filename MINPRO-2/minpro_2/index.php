<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "portofolio_db"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

$qProfile = mysqli_query($conn, "SELECT * FROM profile LIMIT 1");
$rowProfile = mysqli_fetch_assoc($qProfile);

$experiences = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM experiences ORDER BY id DESC"), MYSQLI_ASSOC);
$skills      = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM skills"), MYSQLI_ASSOC);
$certificates = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM certificates"), MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | <?php echo $rowProfile['name'] ?? 'Moreno Ferdinand'; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">Moreno<span class="text-primary">Porto.</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto fw-semibold">
                        <li class="nav-item"><a class="nav-link px-3" href="#home">Home</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="#about">About Me</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="#certificates">Certificates</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <section id="home" class="bg-light-gradient">
            <div class="container">
                <div class="row align-items-center min-vh-100 py-5">
                    <div class="col-lg-6 order-2 order-lg-1">
                        <h1 class="display-3 fw-800 text-dark">Halo, Saya <br>
                            <span class="text-gradient">{{ name }}</span>
                        </h1>
                        <p class="lead text-secondary my-4">{{ bio }}</p>
                        <a href="#about" class="btn btn-primary-gradient px-5 py-3 rounded-pill fw-bold border-0 shadow">Kenali Saya</a>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 text-center mb-5 mb-lg-0">
                        <img :src="profilePic" alt="Foto Profil" class="img-fluid custom-hero-img shadow-lg">
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="py-5">
            <div class="container">
                <h2 class="text-center fw-bold mb-5 section-title">About Me</h2>
                <div class="row g-5">
                    <div class="col-md-6">
                        <h3 class="h4 fw-bold mb-3"><i class="fas fa-user-circle text-primary me-2"></i>Siapa Saya?</h3>
                        <p class="text-secondary text-justify">{{ aboutMeText }}</p>

                        <h3 class="h4 fw-bold mt-4 mb-3"><i class="fas fa-briefcase text-primary me-2"></i>Pengalaman</h3>
                        <div class="experience-list">
                            <div v-for="exp in experiences" :key="exp.id" class="experience-item p-3 mb-3 border-start border-4 border-primary bg-white shadow-sm rounded">
                                <h6 class="fw-bold mb-1 text-dark">{{ exp.year }}</h6>
                                <p class="mb-0 small text-secondary">{{ exp.title }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h3 class="h4 fw-bold mb-4"><i class="fas fa-bolt text-primary me-2"></i>My Skills</h3>
                        <div v-for="skill in skills" :key="skill.id" class="skill-item mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-semibold">{{ skill.name }}</span>
                                <span class="fw-bold text-primary">{{ skill.value }}%</span>
                            </div>
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-primary-gradient" role="progressbar" :style="{ width: skill.value + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="certificates" class="py-5 bg-white">
            <div class="container">
                <h2 class="text-center fw-bold mb-5 section-title">Certificates</h2>
                <div class="row g-4">
                    <div class="col-md-4" v-for="cert in certificates" :key="cert.id">
                        <div class="card h-100 border-0 shadow-sm custom-card">
                            <img :src="cert.image" class="card-img-top" :alt="cert.title">
                            <div class="card-body text-center">
                                <h5 class="card-title fw-bold text-primary">{{ cert.title }}</h5>
                                <p class="card-text text-muted small">{{ cert.issuer }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-dark text-white py-5 text-center">
            <div class="container">
                <h5 class="fw-bold mb-3">{{ name }}</h5>
                <p class="small opacity-75 mb-0">&copy; 2026. Dibuat oleh Moreno Ferdinand Farhantino.</p>
            </div>
        </footer>
    </div>

    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const { createApp } = Vue

        createApp({
            data() {
                return {
                    name: '<?php echo $rowProfile['name'] ?? "Moreno Ferdinand Farhantino"; ?>',
                    bio: '<?php echo $rowProfile['bio'] ?? "Web Developer"; ?>',
                    profilePic: '<?php echo $rowProfile['image'] ?? "assets/images/pp.png"; ?>',
                    aboutMeText: '<?php echo addslashes($rowProfile['about_text'] ?? ""); ?>',
                    
                    // Data otomatis terisi sebanyak apapun isi di HeidiSQL
                    experiences: <?php echo json_encode($experiences) ?: '[]'; ?>,
                    skills: <?php echo json_encode($skills) ?: '[]'; ?>,
                    certificates: <?php echo json_encode($certificates) ?: '[]'; ?>
                }
            }
        }).mount('#app')
    </script>
</body>
</html>