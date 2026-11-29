<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somo, Cura - الملف الشخصي للمريض</title>
    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Font (Cairo) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="patient-profile-page">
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

                <!-- بطاقة الملف الشخصي -->
                <div class="card-custom">
                    <div class="text-center">
                        <div class="profile-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-1" id="profile-name">اسم المريض</h3>
                        <p class="text-muted small">مريض مسجل في نظام Somo, Cura</p>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <h5 class="fw-bold mb-3" style="color: #db2777;"><i class="bi bi-info-circle me-2"></i>المعلومات
                        الشخصية والطبية</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small d-block">البريد الإلكتروني</span>
                                <strong class="text-dark">patient@somocura.com</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small d-block">رقم الهاتف</span>
                                <strong class="text-dark">+962 7XXXXXXXX</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small d-block">فصيلة الدم</span>
                                <strong class="text-dark">O+</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small d-block">العمر</span>
                                <strong class="text-dark">65 سنة</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3">
                                <span class="text-muted small d-block">الحالة الصحية العامة</span>
                                <strong class="text-success">مستقرة (Stable)</strong>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="button" class="btn btn-custom-pink px-4" data-bs-toggle="modal"
                            data-bs-target="#editProfileModal">
                            <i class="bi bi-pencil-square me-1"></i> تعديل بيانات الملف الشخصي
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal نافذة تعديل البيانات المنبثقة -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel"
        aria-hidden="true" style="font-family: 'Cairo', sans-serif; z-index: 1060;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem;">
                <div class="modal-header bg-light border-0">
                    <h5 class="modal-title fw-bold text-dark" id="editProfileModalLabel"><i
                            class="bi bi-pencil-square text-custom-pink me-2"></i>تعديل بيانات الحساب</h5>
                    <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="edit-profile-form">
                        <div class="mb-3 text-end">
                            <label class="form-label fw-bold small text-muted">الاسم الكامل</label>
                            <input type="text" class="form-control" id="edit-name" value="اسم المريض" required>
                        </div>
                        <div class="mb-3 text-end">
                            <label class="form-label fw-bold small text-muted">رقم الهاتف</label>
                            <input type="text" class="form-control" id="edit-phone" value="+962 7XXXXXXXX" required>
                        </div>
                        <div class="mb-3 text-end">
                            <label class="form-label fw-bold small text-muted">العمر</label>
                            <input type="text" class="form-control" id="edit-age" value="65 سنة" required>
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-custom-pink w-100 py-2 fw-bold">حفظ
                                التعديلات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SOMO/public/js/main.js"></script>
</body>

</html>
