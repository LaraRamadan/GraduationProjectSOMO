<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الملف الشخصي للطبيب - Somo, Cura</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="doctor-profile-page">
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
    <nav class="navbar navbar-light bg-white shadow-sm py-3">

        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold text-custom-pink d-flex align-items-center gap-2 m-0"
                href="doctor-dashboard.php">
                <span>Somo, Cura</span>
                <i class="bi bi-heart-pulse-fill fs-4"></i>
            </a>
            <a href="doctor-dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
            </a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="text-center mb-4">
                        <div class="bg-light border rounded-circle d-inline-flex align-items-center justify-content-center text-custom-pink shadow-sm mb-3"
                            style="width: 85px; height: 85px;">
                            <i class="bi bi-person-badge-fill fs-1"></i>
                        </div>
                        <h4 class="fw-bold mb-1">د. أحمد المنصور</h4>
                        <span class="badge bg-custom-pink rounded-pill px-3 py-2">استشاري الغدد الصماء والسكري</span>
                    </div>

                    <div class="p-3 p-md-4 bg-light rounded-4 mb-4">
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">الرقم النقابي:</span>
                            <span class="fw-bold">JO-MED-8492</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">البريد الإلكتروني:</span>
                            <span class="fw-bold">dr.ahmad@somocura.jo</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">القسم والعيادة:</span>
                            <span class="fw-bold">الغدد الصماء والسكري - الطابق 3</span>
                        </div>
                        <div class="d-flex justify-content-between pt-2">
                            <span class="text-muted">سنوات الخبرة:</span>
                            <span class="fw-bold">12 سنة</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <a href="clinic-settings.php" class="btn btn-custom-pink rounded-pill px-4">
                            <i class="bi bi-gear me-1"></i> تعديل إعدادات العيادة
                        </a>
                        <a href="doctor-dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">
                            العودة للمواعيد
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SOMO/public/js/main.js"></script>
</body>

</html>
