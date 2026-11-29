<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somo, Cura - التقرير الزمني للقراءات السابقة (Timeline)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="timeline-page">
    <div class="wow-backdrop">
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

    <div class="container position-relative" style="max-width: 780px; z-index: 1;">
        <!-- شريط علوي للعودة -->
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-4 border shadow-sm"
            style="border-color: #fbcfe8 !important;">
            <span class="fw-bold text-custom-pink fs-5">
                <i class="bi bi-heart-pulse-fill me-1"></i> Somo, Cura
            </span>
            <a href="patient-dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold">
                <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
            </a>
        </div>

        <!-- بطاقة التقرير الزمني -->
        <div class="card-custom p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div>
                    <h4 class="fw-bold text-dark mb-1">
                        <i class="bi bi-clock-history text-custom-pink me-2"></i>التقرير الزمني للقراءات السابقة
                        (Timeline)
                    </h4>
                    <p class="text-muted small mb-0">متابعة تسلسل قراءات الضغط والسكر وحالتك الصحية عبر الأيام.</p>
                </div>
                <a href="new-reading.php" class="btn btn-custom-pink btn-sm px-4 py-2">
                    <i class="bi bi-plus-circle me-1"></i> إضافة قراءة جديدة
                </a>
            </div>

            <!-- قائمة القراءات الزمنية -->
            <div class="timeline-item d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-success rounded-circle p-1 me-2">&nbsp;</span>
                    <strong class="text-dark">قراءة ضغط الدم: 120/80 | السكر: 110</strong>
                    <div class="text-muted small mt-1">الحالة: مستقرة - تم الفحص صباحاً</div>
                </div>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-2">اليوم، 08:30 ص</span>
            </div>

            <div class="timeline-item d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-success rounded-circle p-1 me-2">&nbsp;</span>
                    <strong class="text-dark">قراءة ضغط الدم: 118/79 | السكر: 105</strong>
                    <div class="text-muted small mt-1">الحالة: مستقرة - التزام بالروتين والأدوية</div>
                </div>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-2">أمس</span>
            </div>

            <div class="timeline-item d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-warning rounded-circle p-1 me-2">&nbsp;</span>
                    <strong class="text-dark">قراءة ضغط الدم: 130/85 | السكر: 125</strong>
                    <div class="text-muted small mt-1">الحالة: تنبيه بسيطة - ارتفاع طفيف مؤقت</div>
                </div>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-2">قبل 3 أيام</span>
            </div>

            <div class="d-grid mt-4">
                <a href="patient-dashboard.php" class="btn btn-light border rounded-pill py-2 fw-bold text-muted">
                    العودة للوحة التحكم
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SOMO/public/js/main.js"></script>
</body>

</html>
