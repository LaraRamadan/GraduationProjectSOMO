<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somo, Cura - استعادة كلمة المرور</title>
    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Font (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="forgot-password-page">

    <!-- خلفية واااو: Aurora + Tech Mesh + Animated Pulse -->
    <div class="wow-backdrop" aria-hidden="true">
        <div class="aurora-orb aurora-1"></div>
        <div class="aurora-orb aurora-2"></div>
        <div class="aurora-orb aurora-3"></div>
        <div class="tech-mesh"></div>

        <svg class="ecg-layer" viewBox="0 0 1440 180" preserveAspectRatio="none">
            <defs>
                <linearGradient id="pulseGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#db2777" stop-opacity="0.1" />
                    <stop offset="50%" stop-color="#db2777" stop-opacity="0.85" />
                    <stop offset="100%" stop-color="#9333ea" stop-opacity="0.2" />
                </linearGradient>
            </defs>
            <path class="ecg-path" fill="none" stroke="url(#pulseGrad)" stroke-width="2.5" stroke-linecap="round"
                stroke-linejoin="round"
                d="M0,95 L220,95 L255,95 L278,42 L305,142 L332,25 L356,125 L378,95 L660,95 L695,95 L718,48 L745,138 L772,32 L796,120 L818,95 L1120,95 L1155,95 L1178,45 L1205,140 L1232,28 L1256,122 L1278,95 L1440,95" />
            <circle cx="332" cy="25" r="4" fill="#db2777" opacity="0.65" />
            <circle cx="772" cy="32" r="4" fill="#db2777" opacity="0.65" />
            <circle cx="1232" cy="28" r="4" fill="#9333ea" opacity="0.65" />
        </svg>
    </div>

    <div class="container d-flex justify-content-center">
        <div class="card-box">
            <div class="text-center mb-4">
                <div class="icon-box mx-auto mb-3 d-flex align-items-center justify-content-center"
                    style="width: 60px; height: 60px; background-color: #fce7f3; color: #db2777; border-radius: 50px; font-size: 1.5rem;">
                    <i class="bi bi-key-fill"></i>
                </div>
                <h3 class="fw-bold text-dark mb-1">هل نسيت كلمة المرور؟</h3>
                <p class="text-muted small">أدخل بريدك الإلكتروني المسجل وسنرسل لك تعليمات استعادة الحساب.</p>
            </div>

            <form id="forgotPasswordForm">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">البريد الإلكتروني (Email Address)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i
                                class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control border-start-0 bg-light" placeholder="name@example.com"
                            required>
                    </div>
                </div>

                <button type="submit" class="btn btn-custom-pink w-100 py-2 shadow-sm mb-3">إرسال تعليمات
                    الاستعادة</button>

                <div class="text-center">
                    <a href="llogin.php" class="text-decoration-none small text-custom-pink fw-bold">
                        <i class="bi bi-arrow-right me-1"></i> العودة لتسجيل الدخول
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SOMO/public/js/main.js"></script>
</body>

</html>
