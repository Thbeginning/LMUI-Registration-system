<?php
// index.php - The Gamified Landing Page
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Landmark Metropolitan University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .hero {
            background: linear-gradient(135deg, var(--lmui-blue) 0%, #001f3f 100%);
            color: white;
            padding: 4rem 0;
            border-bottom: 5px solid var(--lmui-gold);
        }
        .step-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .step-icon {
            font-size: 2.5rem;
            color: var(--lmui-blue);
        }
        .cta-btn {
            background: var(--lmui-gold);
            color: var(--lmui-blue);
            font-weight: 800;
            padding: 1rem 3rem;
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .cta-btn:hover {
            background: #e6b800;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255, 204, 0, 0.4);
        }
        .hero-title {
            background: linear-gradient(180deg, #ffffff 30%, rgba(255,255,255,0.6) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-fill-color: transparent;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .hero-subtitle {
            color: rgba(255, 255, 255, 0.8);
        }
    </style>
</head>
<body class="bg-light">

    <!-- Hero Section -->
    <header class="hero text-center">
        <div class="container">
            <div class="mb-3">
                <div class="bg-white text-lmui-blue rounded-circle d-inline-flex align-items-center justify-content-center shadow-lg" style="width: 80px; height: 80px; font-weight: bold; font-size: 1.5rem;">LMUI</div>
            </div>
            <h1 class="display-4 fw-bold mb-2 hero-title">Welcome to Landmark Metropolitan University</h1>
            <p class="lead mb-4 hero-subtitle">The Future of Education Starts Here.</p>
            
            <div class="badge bg-success fs-6 px-3 py-2 rounded-pill shadow-sm animate-pulse">
                <i class="bi bi-check-circle-fill me-1"></i> Admissions for 2026/2027 are OPEN
            </div>
        </div>
    </header>

    <!-- Gamified Progress Section -->
    <div class="container my-5">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h2 class="fw-bold text-lmui-blue">You are 3 Steps Away!</h2>
                <p class="text-muted">Complete these simple steps to join the Landmark family.</p>
                <div class="progress mt-3" style="height: 10px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-lmui-gold" role="progressbar" style="width: 10%;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted small mt-1 fw-bold">
                    <span>Start</span>
                    <span>Finish</span>
                </div>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Step 1 -->
            <div class="col-md-4">
                <div class="card step-card h-100 p-4 text-center">
                    <div class="step-icon mb-3"><i class="bi bi-person-vcard-fill"></i></div>
                    <h5 class="fw-bold">Step 1: Bio-Data</h5>
                    <p class="text-muted small">Fill in your personal details and academic choices. Takes less than 2 minutes.</p>
                    <div class="mt-auto">
                        <span class="badge bg-warning text-dark">Pending</span>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="col-md-4">
                <div class="card step-card h-100 p-4 text-center opacity-50">
                    <div class="step-icon mb-3"><i class="bi bi-cloud-arrow-up-fill"></i></div>
                    <h5 class="fw-bold">Step 2: Payment</h5>
                    <p class="text-muted small">Pay the registration fee via MTN Mobile Money and upload the receipt.</p>
                    <div class="mt-auto">
                        <span class="badge bg-secondary">Locked</span>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="col-md-4">
                <div class="card step-card h-100 p-4 text-center opacity-50">
                    <div class="step-icon mb-3"><i class="bi bi-award-fill"></i></div>
                    <h5 class="fw-bold">Step 3: Admission</h5>
                    <p class="text-muted small">Receive your verified admission letter instantly via WhatsApp/SMS.</p>
                    <div class="mt-auto">
                        <span class="badge bg-secondary">Locked</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center mt-5">
            <a href="signup.php" class="btn cta-btn shadow-lg">
                Start Application <i class="bi bi-arrow-right-circle-fill ms-2"></i>
            </a>
            <div class="mt-3">
                <a href="login.php" class="text-white text-decoration-underline small opacity-75">Already applied? Check your status here.</a>
            </div>
            <p class="mt-3 text-muted small"><i class="bi bi-shield-lock-fill me-1"></i> Data sits safely on our servers.</p>
        </div>

    </div>

    <!-- Floating WhatsApp Support Button -->
    <a href="https://wa.me/2376XXXXXXXX?text=Hello%20LMUI,%20I%20need%20help%20with%20registration." target="_blank" class="btn btn-success rounded-circle shadow-lg d-flex align-items-center justify-content-center" style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; z-index: 1000;">
        <i class="bi bi-whatsapp fs-2"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
