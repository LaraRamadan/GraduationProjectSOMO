<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somo, Cura - إعدادات الحساب</title>
    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Font (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="settings-page">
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

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <!-- زر العودة -->
                <div class="mb-3">
                    <a href="patient-dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-right me-1"></i> العودة لوحة التحكم
                    </a>
                </div>

                <!-- بطاقة الإعدادات -->
                <div class="card-custom">
                    <h3 class="fw-bold text-dark mb-4"><i class="bi bi-gear-fill text-custom-pink me-2"></i>إعدادات
                        الحساب والتفضيلات</h3>

                    <div class="list-group list-group-flush">
                        <!-- خيار وضع كبار السن -->
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <h6 class="fw-bold mb-1">وضع كبار السن (Senior Mode)</h6>
                                <p class="text-muted small mb-0">تكبير خطوط العرض والأزرار لتسهيل الاستخدام.</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="seniorModeSwitch"
                                    style="width: 50px; height: 25px; cursor: pointer;">
                            </div>
                        </div>

                        <!-- خيار إشعارات الأدوية -->
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <h6 class="fw-bold mb-1">تنبيهات وإشعارات الأدوية</h6>
                                <p class="text-muted small mb-0">استلام تنبيهات بمواعيد الجرعات الدوائية.</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" checked
                                    style="width: 50px; height: 25px; cursor: pointer;">
                            </div>
                        </div>

                        <!-- خيار تقارير الذكاء الاصطناعي -->
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <h6 class="fw-bold mb-1">التحديثات التلقائية للتوأم التنبؤي</h6>
                                <p class="text-muted small mb-0">السماح بتحليل الحالة الصحية دورياً.</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" checked
                                    style="width: 50px; height: 25px; cursor: pointer;">
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="button" id="saveSettingsBtn" class="btn btn-custom-pink px-4">
                            <i class="bi bi-check-circle me-1"></i> حفظ التغييرات
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SOMO/public/js/main.js"></script>
</body>

</html>
