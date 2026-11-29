<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somo, Cura - تسجيل الروتين اليومي والأدوية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="daily-routine-page">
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

    <div class="container" style="max-width: 720px;">
        <!-- شريط علوي للعودة -->
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-4 border"
            style="border-color: #fbcfe8 !important;">
            <span class="fw-bold text-custom-pink fs-5">
                <i class="bi bi-heart-pulse-fill me-1"></i> Somo, Cura
            </span>
            <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold">
                <i class="bi bi-arrow-right me-1"></i> العودة للوحة التحكم
            </a>
        </div>

        <!-- بطاقة تسجيل الروتين اليومي -->
        <div class="card-custom p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                    style="width: 64px; height: 64px; background-color: #fce7f3; color: #db2777; font-size: 1.7rem;">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1">تسجيل الروتين اليومي والأدوية</h4>
                <p class="text-muted small mb-0">سجّل حالتك اليومية، خطوات المشي، وأخذ الأدوية ليقوم نظام التوأم الرقمي
                    (AI) بتحليلها.</p>
            </div>

            <div id="routine-success-msg" class="alert alert-success rounded-3 d-none mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> تم تسجيل الروتين اليومي بنجاح! سيقوم نظام التوأم الرقمي
                (AI) بتحليل حالتك الآن.
            </div>

            <form id="routine-form">
                <!-- حالة الأدوية -->
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">هل قمت بتناول أدوية اليوم؟</label>
                    <select class="form-select rounded-3" id="medication-status" required>
                        <option value="yes">نعم، تم تناول الجرعات بالكامل</option>
                        <option value="partial">تم تناول بعض الجرعات</option>
                        <option value="no">لم أتناول الأدوية بعد</option>
                    </select>
                </div>

                <!-- عدد خطوات المشي -->
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted">عدد خطوات المشي التقريبية اليوم</label>
                    <input type="number" class="form-control rounded-3" id="steps-count" placeholder="مثال: 3500 خطوة"
                        required>
                </div>

                <!-- الشعور العام -->
                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted">كيف تشعر اليوم؟</label>
                    <select class="form-select rounded-3" id="feeling-status" required>
                        <option value="good">بخير ومستقر</option>
                        <option value="tired">أشعر ببعض التعب أو الإرهاق</option>
                        <option value="pain">أعاني من آلام غير معتادة</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-custom-pink py-2.5">
                        إرسال وتحديث الروتين
                    </button>
                    <a href="javascript:history.back()"
                        class="btn btn-light border rounded-pill py-2 fw-bold text-muted">
                        إلغاء والعودة
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SOMO/public/js/main.js"></script>

</body>

</html>
