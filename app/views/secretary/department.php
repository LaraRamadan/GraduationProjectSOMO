<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل القسم الطبي - Somo, Cura</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="department-page">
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

    <!-- Navbar -->
    <nav class="navbar navbar-light bg-white shadow-sm px-4 py-3 ">
        <div class="container">
            <a class="navbar-brand fw-bold text-custom-pink fs-4" href="patient-dashboard.php">
                <i class="bi bi-heart-pulse-fill me-2"></i>Somo, Cura
            </a>
            <a href="patient-dashboard.php#departments-section"
                class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-right me-1"></i> العودة للوحة المريض
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <!-- ترويسة القسم -->
        <div class="dept-header-banner p-4 p-md-5 mb-4 shadow-sm d-flex flex-column flex-md-row align-items-center justify-content-between gap-3"
            style="margin-top: -100px;">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white bg-opacity-25 rounded-circle p-3 fs-1 d-flex align-items-center justify-content-center"
                    style="width: 80px; height: 80px;" id="deptIcon">
                    <i class="bi bi-hospital"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-1" id="deptTitle">اسم القسم الطبي</h2>
                    <p class="mb-0 text-white-50" id="deptDoctor">الطبيب الاستشاري المشرف</p>
                </div>
            </div>
            <button id="bookDeptBtn" class="btn btn-light text-custom-pink fw-bold rounded-pill px-4 py-2 shadow-sm"
                data-bs-toggle="modal" data-bs-target="#bookDeptModal">
                <i class="bi bi-calendar-check me-1"></i> حجز موعد في القسم
            </button>
        </div>

        <div class="row g-4">
            <!-- العمود الأيمن: سجل القراءات وإضافة قراءة جديدة -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0"><i
                                class="bi bi-journal-medical text-custom-pink me-2"></i>سجل القراءات والفحوصات</h5>
                        <button class="btn btn-custom-pink btn-sm rounded-pill px-3" data-bs-toggle="modal"
                            data-bs-target="#addReadingModal">
                            <i class="bi bi-plus-lg me-1"></i> إضافة قراءة جديدة
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light small text-muted">
                                <tr>
                                    <th>الفحص / القراءة</th>
                                    <th>النتيجة</th>
                                    <th>التاريخ</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody id="deptTableBody">
                                <!-- تتعبأ ديناميكياً -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- العمود الأيسر: توصية الذكاء الاصطناعي -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white"
                    style="border-top: 4px solid #db2777 !important;">
                    <h5 class="fw-bold text-custom-pink mb-3"><i class="bi bi-cpu-fill me-2"></i>تحليل الذكاء الاصطناعي
                    </h5>
                    <p class="text-dark small lh-lg" id="deptAIAnalysis">جاري تحميل التحليل الذكي...</p>
                    <hr class="my-3 opacity-25">
                    <h6 class="fw-bold text-dark small mb-2">نصائح سريعة للقسم:</h6>
                    <ul class="small text-muted ps-3 mb-0" id="deptTips">
                        <!-- تتعبأ ديناميكياً -->
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal إضافة قراءة جديدة -->
    <div class="modal fade" id="addReadingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4 p-3">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">تسجيل قراءة جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="newReadingForm">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">نوع الفحص / القراءة</label>
                            <input type="text" id="readingName" class="form-control"
                                placeholder="مثال: سكر صائم / ضغط الدم" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">القيمة / النتيجة</label>
                            <input type="text" id="readingValue" class="form-control" placeholder="مثال: 110 mg/dL"
                                required>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-custom-pink rounded-pill">حفظ القراءة في السجل</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal حجز موعد -->
    <div class="modal fade" id="bookDeptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4 p-3">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">حجز موعد في القسم</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="bookDeptForm">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">اختر التاريخ المناسب</label>
                            <input type="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">الفترة الزمنية</label>
                            <select class="form-select">
                                <option>صباحاً (09:00 ص - 12:00 م)</option>
                                <option>مساءً (01:00 م - 05:00 م)</option>
                            </select>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-custom-pink rounded-pill">تأكيد الحجز</button>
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
