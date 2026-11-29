<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الطبيب - Somo, Cura</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="doctor-dashboard-page">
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

    <!-- الشريط العلوي (Navbar) الخاص بالطبيب -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-custom-pink d-flex align-items-center gap-2" href="doctor-dashboard.php"
                style="font-size: 1.3rem;">
                <span>Somo, Cura</span>
                <i class="bi bi-heart-pulse-fill fs-4"></i>
            </a>

            <div class="d-flex align-items-center gap-4">

                <!-- 1. زر الإشعارات (الجرس) -->
                <div class="dropdown">
                    <button class="btn btn-light border-0 rounded-circle position-relative p-2" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false" title="التنبيهات"
                        style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-bell-fill fs-5 text-custom-pink"></i>
                        <span id="notifDot"
                            class="position-absolute top-0 start-0 translate-middle p-1 bg-danger border border-light rounded-circle">
                            <span class="visually-hidden">إشعارات جديدة</span>
                        </span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 p-3 rounded-4 mt-2"
                        style="width: 330px; font-family: 'Cairo', sans-serif; text-align: right;">
                        <li class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <h6 class="fw-bold text-dark m-0"><i class="bi bi-bell me-1"></i> تنبيهات العيادة</h6>
                            <span id="notifBadge" class="badge bg-custom-pink rounded-pill">جديد (2)</span>
                        </li>
                        <li class="mb-2">
                            <div class="p-2 rounded-3 bg-light small">
                                <div class="fw-bold text-dark"><i class="bi bi-calendar-plus text-success me-1"></i>
                                    حجز موعد جديد</div>
                                <div class="text-muted">قام المريض وسام جفال بحجز موعد لمتابعة السكري والغدد.</div>
                                <div class="text-end text-muted" style="font-size: 0.75rem;">منذ 10 دقائق</div>
                            </div>
                        </li>
                        <li class="mb-2">
                            <div class="p-2 rounded-3 bg-warning-subtle small">
                                <div class="fw-bold text-warning-emphasis"><i
                                        class="bi bi-exclamation-triangle-fill me-1"></i>
                                    تنبيه ذكاء اصطناعي</div>
                                <div class="text-muted">رصد ارتفاع مؤقت في قراءات السكر للمريض وسام جفال.</div>
                                <div class="text-end text-muted" style="font-size: 0.75rem;">منذ 25 دقيقة</div>
                            </div>
                        </li>
                        <li class="text-center pt-1">
                            <button type="button" id="markReadBtn"
                                class="btn btn-link btn-sm text-custom-pink text-decoration-none p-0">تحديد الكل
                                كمقروء</button>
                        </li>
                    </ul>
                </div>

                <!-- 2. قائمة الملف الشخصي للطبيب -->
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none gap-3 text-dark"
                        id="doctorDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="text-end" style="line-height: 1.3;">
                            <span class="fw-bold d-block small text-dark">د. أحمد المنصور</span>
                            <span class="text-muted" style="font-size: 0.75rem;">استشاري الغدد والسكري</span>
                        </div>
                        <div class="bg-light border rounded-circle d-flex align-items-center justify-content-center text-custom-pink shadow-sm"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-person-badge-fill fs-5"></i>
                        </div>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-start shadow border-0 rounded-3 text-end mt-2"
                        aria-labelledby="doctorDropdown" style="font-family: 'Cairo', sans-serif; min-width: 215px;">
                        <li>
                            <h6 class="dropdown-header text-muted fw-bold">حساب الطبيب</h6>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="doctor-profile.php">
                                <i class="bi bi-person me-2 text-custom-pink"></i> الملف الشخصي
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="clinic-settings.php">
                                <i class="bi bi-gear me-2 text-secondary"></i> إعدادات العيادة
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item py-2 text-danger" href="login.php">
                                <i class="bi bi-box-arrow-right me-2"></i> تسجيل الخروج
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </nav>

    <!-- المحتوى الرئيسي -->
    <div class="container py-5">

        <!-- بطاقات الإحصائيات السريعة -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm p-3 rounded-4 bg-white text-center">
                    <h6 class="text-muted small">مواعيد اليوم</h6>
                    <h3 class="fw-bold text-custom-pink mt-2">3 مواعيد</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm p-3 rounded-4 bg-white text-center">
                    <h6 class="text-muted small">إجمالي المرضى المتابعين</h6>
                    <h3 class="fw-bold text-dark mt-2">18 مريضاً</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card border-0 shadow-sm p-3 rounded-4 bg-white text-center">
                    <h6 class="text-muted small">تنبيهات ذكاء اصطناعي (مراجعة)</h6>
                    <h3 class="fw-bold text-warning mt-2">1 حالة</h3>
                </div>
            </div>
        </div>

        <!-- جدول المواعيد وطلبات الحجز الواردة من الداشبورد -->
        <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold text-dark m-0">
                        <i class="bi bi-calendar-check text-custom-pink me-2"></i> طلبات المواعيد والمراجعات الطبية
                    </h4>
                    <p class="text-muted small mb-0 mt-1">الحجوزات الواردة من المرضى مع مؤشرات المتابعة والذكاء
                        الاصطناعي:</p>
                </div>
                <span class="badge bg-custom-pink rounded-pill px-3 py-2">طلبات نشطة (3)</span>
            </div>

            <!-- شريط بحث سريع في الجدول -->
            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search text-custom-pink"></i></span>
                        <input type="text" id="appointmentSearch" class="form-control bg-light"
                            placeholder="ابحث باسم المريض، القسم، أو الحالة...">
                    </div>
                </div>
            </div>

            <div class="table-responsive border rounded-3">
                <table class="table table-hover align-middle mb-0 text-center" id="appointmentsTable">
                    <thead class="table-light">
                        <tr>
                            <th class="text-nowrap">اسم المريض</th>
                            <th class="text-nowrap">القسم الطبي</th>
                            <th class="text-nowrap">تاريخ الموعد</th>
                            <th>ملاحظات / مؤشر الذكاء الاصطناعي</th>
                            <th class="text-nowrap">الحالة</th>
                            <th class="text-nowrap">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold text-nowrap">وسام جفال</td>
                            <td class="text-nowrap">الغدد الصماء والسكري</td>
                            <td class="text-nowrap" dir="ltr">2026-11-28</td>
                            <td>
                                متابعة السكر التراكمي والأدوية
                                <span class="badge bg-warning-subtle text-warning-emphasis ms-1">مؤشر تنبيه
                                    (AI)</span>
                            </td>
                            <td class="text-nowrap">
                                <span id="status-wisam"
                                    class="badge bg-warning-subtle text-warning-emphasis px-2 py-1 rounded-pill"
                                    style="font-size: 0.78rem;">
                                    قيد الانتظار
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center align-items-center gap-1 flex-nowrap">
                                    <button type="button" class="btn btn-sm btn-success rounded-pill action-btn"
                                        data-status-target="status-wisam" data-status-label="مؤكد"
                                        data-status-classes="bg-success-subtle text-success">قبول</button>

                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill action-btn"
                                        data-status-target="status-wisam" data-status-label="ملغى"
                                        data-status-classes="bg-danger-subtle text-danger">إلغاء</button>
                                    <a href="patient-record.php?patient=wisam"
                                        class="btn btn-sm btn-outline-primary rounded-pill action-btn">
                                        السجل الطبي
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-nowrap">سارة خالد</td>
                            <td class="text-nowrap">الغدد الصماء والسكري</td>
                            <td class="text-nowrap" dir="ltr">2026-11-29</td>
                            <td>
                                فحص دوري للسكر والتوأم الرقمي
                                <span class="badge bg-success-subtle text-success ms-1">مستقر (Stable)</span>
                            </td>
                            <td class="text-nowrap">
                                <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill"
                                    style="font-size: 0.78rem;">مؤكد</span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center align-items-center gap-1 flex-nowrap">
                                    <a href="patient-record.php?patient=sara"
                                        class="btn btn-sm btn-outline-primary rounded-pill action-btn">
                                        عرض السجل الطبي
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-nowrap">ليلى محمود</td>
                            <td class="text-nowrap">الغدد الصماء والسكري</td>
                            <td class="text-nowrap" dir="ltr">2026-11-30</td>
                            <td>
                                مراجعة جرعة الأنسولين والروتين اليومي
                                <span class="badge bg-success-subtle text-success ms-1">مستقر (Stable)</span>
                            </td>
                            <td class="text-nowrap">
                                <span id="status-layla"
                                    class="badge bg-warning-subtle text-warning-emphasis px-2 py-1 rounded-pill"
                                    style="font-size: 0.78rem;">
                                    قيد الانتظار
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center align-items-center gap-1 flex-nowrap">
                                    <button type="button" class="btn btn-sm btn-success rounded-pill action-btn"
                                        data-status-target="status-layla" data-status-label="مؤكد"
                                        data-status-classes="bg-success-subtle text-success">قبول</button>
                                    <a href="patient-record.php?patient=layla"
                                        class="btn btn-sm btn-outline-primary rounded-pill action-btn">
                                        السجل الطبي
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SOMO/public/js/main.js"></script>
</body>

</html>
