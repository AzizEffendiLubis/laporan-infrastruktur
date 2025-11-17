<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Laporan Infrastruktur RT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .hero-section {
            padding: 4rem 0;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .feature-card {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .btn-hero {
            padding: 1rem 3rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .stats-badge {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            display: inline-block;
            margin: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero-section">
            <div class="hero-card">
                <div class="text-center mb-5">
                    <h1 class="hero-title">
                        <i class="bi bi-buildings"></i><br>
                        Sistem Laporan<br>Infrastruktur RT
                    </h1>
                        <p class="lead text-muted mb-4">
                            Platform digital untuk melaporkan dan memantau perbaikan infrastruktur<br>
                            di <strong>RT 038/000, Kelurahan Simpang Rimbo</strong>
                        </p>
                    
                    <div class="mb-4">
                        <span class="stats-badge">
                            <i class="bi bi-lightning-fill"></i> Cepat & Mudah
                        </span>
                        <span class="stats-badge">
                            <i class="bi bi-shield-check"></i> Aman & Terpercaya
                        </span>
                        <span class="stats-badge">
                            <i class="bi bi-phone"></i> Mobile Friendly
                        </span>
                    </div>

                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-hero">
                            <i class="bi bi-person-plus"></i> Daftar Sebagai Warga
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-hero">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </div>
                </div>

                <div class="row g-4 mt-5">
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Lapor Mudah</h5>
                            <p class="text-muted mb-0">
                                Laporkan masalah infrastruktur dengan mudah melalui form online
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Pantau Status</h5>
                            <p class="text-muted mb-0">
                                Pantau perkembangan laporan Anda secara real-time
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <h5 class="fw-bold mb-3">Respon Cepat</h5>
                            <p class="text-muted mb-0">
                                Laporan langsung diteruskan ke RT dan Kelurahan
                            </p>
                        </div>
                    </div>
                </div>

                    <div class="mt-5 p-4 bg-light rounded-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="fw-bold mb-2">
                                    <i class="bi bi-shield-lock text-primary"></i> Untuk Petugas RT & Kelurahan
                                </h5>
                                <p class="text-muted mb-0">
                                    Sistem ini khusus untuk <strong>RT 038/000, Kelurahan Simpang Rimbo</strong>
                                </p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <a href="{{ route('login') }}" class="btn btn-outline-primary">
                                    <i class="bi bi-box-arrow-in-right"></i> Login Petugas
                                </a>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>