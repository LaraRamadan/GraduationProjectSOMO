<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>السجل الطبي للمريض - Somo, Cura</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="patient-record-page">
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
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4 flex-wrap gap-2">
                <h4 class="fw-bold text-dark m-0">
                    <i class="bi bi-file-earmark-medical text-custom-pink me-2"></i> السجل الطبي للمريض:
                    <span class="text-custom-pink">سارة خالد</span>
                </h4>
                <a href="doctor-dashboard.php" class="btn btn-custom-pink btn-sm rounded-pill px-4">العودة للوحة
                    الطبيب</a>
            </div>

            <!-- معلومات المريض العامة -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <span class="text-muted small d-block">العمر / الجنس</span>
                        <span class="fw-bold text-dark">28 سنة / أنثى</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <span class="text-muted small d-block">الحالة الصحية العامة</span>
                        <span class="badge bg-success-subtle text-success px-2 py-1 mt-1">مستقرة (Stable)</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-3">
                        <span class="text-muted small d-block">التوأم الرقمي (Predictive Twin)</span>
                        <span class="fw-bold text-custom-pink">متزامن وممتاز</span>
                    </div>
                </div>
            </div>

            <!-- مؤشر وتوصيات الذكاء الاصطناعي -->
            <div class="p-3 p-md-4 rounded-4 mb-4 border"
                style="background-color: #fdf2f8; border-color: #fbcfe8 !important;">
                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                    <h6 class="fw-bold text-custom-pink m-0">
                        <i class="bi bi-cpu-fill me-1"></i> تحليل الذكاء الاصطناعي ومؤشر المخاطر
                    </h6>
                    <span class="badge bg-success rounded-pill px-3 py-1">Risk Status: Stable</span>
                </div>
                <p class="small text-dark mb-0">
                    بناءً على سجل الروتين اليومي والقراءات الحديثة، المؤشرات الحيوية ضمن النطاق الآمن مع التزام جيد
                    بالنوم والنشاط البدني. يُنصح بالاستمرار على الخطة الحالية ومتابعة القياس الصباحي بانتظام.
                </p>
            </div>

            <!-- قراءات الفحص السريري والقياسات الأخيرة -->
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-activity text-custom-pink me-1"></i> أحدث القراءات
                الحيوية</h6>
            <div class="table-responsive border rounded-3 mb-4">
                <table class="table table-sm text-center align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>نوع الفحص</th>
                            <th>القراءة الحالية</th>
                            <th>المعدل الطبيعي</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold">ضغط الدم</td>
                            <td>120/80 mmHg</td>
                            <td>120/80</td>
                            <td><span class="badge bg-success">طبيعي</span></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">مستوى السكر التراكمي</td>
                            <td>5.6%</td>
                            <td>أقل من 5.7%</td>
                            <td><span class="badge bg-success">مثالي</span></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">معدل نبضات القلب</td>
                            <td>75 نبضة/دقيقة</td>
                            <td>60 - 100</td>
                            <td><span class="badge bg-success">منتظم</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- الأدوية الحالية والالتزام -->
            <div class="p-3 bg-light rounded-3 mb-4">
                <h6 class="fw-bold text-dark small mb-2"><i class="bi bi-capsule text-custom-pink me-1"></i> الأدوية
                    الحالية والالتزام:</h6>
                <ul class="small text-muted mb-0 pe-3">
                    <li>ميتفورمين 500 ملغ — مرتين يومياً بعد الطعام (التزام ممتاز).</li>
                    <li>فيتامين D3 أسبوعي — منتظم حسب الجدول.</li>
                </ul>
            </div>

            <!-- سجل ملاحظات الطبيب وإضافة ملاحظة جديدة -->
            <div class="p-3 bg-light rounded-3">
                <h6 class="fw-bold text-dark small mb-2"><i class="bi bi-journal-text text-secondary me-1"></i> ملاحظات
                    المتابعة الطبية:</h6>
                <div id="notesList" class="small text-muted mb-3">
                    <p class="mb-1">• المريضة تلتزم بالحمية الغذائية والرياضة الخفيفة. قراءات الضغط والسكر مستقرة تماماً
                        ولا
                        توجد أعراض جانبية للأدوية الحالية.</p>
                </div>

                <form id="doctorNoteForm" class="d-flex gap-2 flex-column flex-sm-row">
                    <input type="text" id="newNoteInput" class="form-control form-control-sm rounded-pill px-3"
                        placeholder="أضف توصية أو ملاحظة طبية جديدة..." required>
                    <button type="submit" class="btn btn-custom-pink btn-sm rounded-pill px-4">إضافة ملاحظة</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SOMO/public/js/main.js"></script>
</body>

</html>
