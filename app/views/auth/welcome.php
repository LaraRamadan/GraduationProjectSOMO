<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somo, Cura - SmartCare Hub</title>
    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Font (Cairo for professional Arabic typography) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="welcome-page">

    <!-- Navbar (أضفنا زر Get Started هنا في الأعلى) -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <i class="bi bi-heart-pulse-fill"></i> Somo, Cura
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="ssignup.php" class="btn btn-custom-pink btn-sm px-3 shadow-sm">Get Started</a>
                <a href="llogin.php" class="btn btn-outline-pink btn-sm px-3">Log In</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="container hero-section" style="margin-top: 60px;">
        <div class="row align-items-center mb-5">
            <div class="col-lg-7 text-center text-lg-start mb-4 mb-lg-0">
                <span
                    class="badge bg-white text-custom-pink border border-pink-subtle rounded-pill px-3 py-2 mb-3 shadow-sm">
                    <i class="bi bi-stars me-1"></i> منظومة مستشفى ذكي مصغر
                </span>
                <h1 class="hero-title display-5 mb-3">رعاية صحية تنبؤية أذكى <br>لمتابعة مستمرة وآمنة</h1>
                <p class="text-muted lead mb-4" style="font-size: 1.05rem;">
                    نظام صحي رقمي يربط المريض بالطبيب والصيدلي عبر <span class="fw-bold text-custom-pink">ملف صحي
                        إلكتروني موحد</span>، مدعوم بنماذج التعلم الآلي للتنبؤ بمستوى الخطر وتوضيح الأسباب للمساعدة في
                    اتخاذ القرار السريري.
                </p>
                <!-- زر Get Started الرئيسي الكبير والبارز في المنتصف -->
                <div class="d-flex justify-content-center justify-content-lg-start gap-3">
                    <a href="ssignup.php" class="btn btn-custom-pink btn-lg px-5 shadow-sm py-3 fw-bold">
                        <i class="bi bi-rocket-takeoff me-2"></i> Get Started (ابدأ الآن)
                    </a>
                    <a href="#about" class="btn btn-outline-pink btn-lg px-4 py-3">استكشف النظام</a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light position-relative">
                    <div class="icon-box mx-auto mb-3" style="width: 70px; height: 70px; font-size: 2rem;">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">مساعد طبي ذكي</h5>
                    <p class="text-muted small mb-3">النظام لا يقدم تشخيصاً نهائياً أو وصفات علاجية بديلة، بل يكشف
                        مؤشرات الخطر ويشرحها لترسل إلى المختصين.</p>
                    <div class="d-flex justify-content-center gap-2 text-muted small flex-wrap">
                        <span class="badge bg-light text-dark"><i class="bi bi-check-circle text-custom-pink me-1"></i>
                            ملف موحد</span>
                        <span class="badge bg-light text-dark"><i class="bi bi-check-circle text-custom-pink me-1"></i>
                            تنبؤ الخطر</span>
                        <span class="badge bg-light text-dark"><i class="bi bi-check-circle text-custom-pink me-1"></i>
                            دعم كبار السن</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Problem Statement Section -->
        <div id="about" class="row py-4">
            <div class="col-12">
                <div class="info-container">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="fw-bold text-custom-pink mb-3">ما هي المشكلة التي يعالجها المشروع؟</h3>
                            <p class="text-muted small mb-2">
                                تكون بيانات المريض في كثير من الأحيان موّزعة بين الوصفات الطبية الورقية، التطبيقات
                                المختلفة، نتائج المختبر، والقياسات المنزلية، مما يجعل متابعة الحالة الصحية صعبة خصوصاً
                                لمرضى الأمراض المزمنة وكبار السن الذين يحتاجون إلى متابعة طويلة.
                            </p>
                            <p class="text-muted small mb-0">
                                كما أن الأنظمة التقليدية تعرض الأرقام صماء دون إجابة عن تساؤلات جوهرية مثل: <span
                                    class="fw-bold text-dark">هل تغيرت حالة المريض عن النمط المعتاد؟ وما هي العوامل التي
                                    أدت إلى ارتفاع مستوى الخطر؟</span> هنا تأتي منصة <strong>SmartCare Hub</strong>
                                لتجمع البيانات وتحللها بذكاء.
                            </p>
                        </div>
                        <div class="col-md-4 text-center mt-4 mt-md-0">
                            <div class="p-3 bg-light rounded-4 border border-pink-subtle">
                                <i class="bi bi-hospital text-custom-pink display-4 mb-2 d-block"></i>
                                <h6 class="fw-bold text-dark">مستشفى مصغر متكامل</h6>
                                <p class="text-muted small mb-0">ربط الكادر الطبي والمريض في بيئة رقمية واحدة</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Grid -->
        <div id="features" class="row g-4 py-4">
            <div class="col-12 text-center mb-2">
                <h3 class="fw-bold text-custom-pink">الوحدات الأساسية في المنصة</h3>
                <p class="text-muted small">تقنيات هندسية وذكاء اصطناعي متكامل لخدمة المريض والكادر الطبي</p>
            </div>
            <div class="col-md-6">
                <div class="feature-card p-4">
                    <div class="icon-box">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <h5 class="fw-bold mb-2">التوأم الصحي التنبؤي</h5>
                    <p class="text-muted small mb-0">يستقبل قراءات السكر، الضغط، النبض، والنوم، ويستخدم خوارزميات
                        التصنيف وتحديد الشذوذ (Anomaly Detection) للتنبؤ بالمخاطر وتفسير أسبابها بناءً على الروتين
                        اليومي.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="feature-card p-4">
                    <div class="icon-box">
                        <i class="bi bi-capsule"></i>
                    </div>
                    <h5 class="fw-bold mb-2">مساعد الأدوية (PharmaGuard)</h5>
                    <p class="text-muted small mb-0">يستخدم تقنيات الـ OCR و NLP لقراءة الوصفات الطبية ذات الخطوط
                        الصعبة، واستخراج أسماء الأدوية وجداول الجرعات الصحيحة لمراجعتها من قبل الصيدلي.</p>
                </div>
            </div>
        </div>

        <!-- How It Works Section -->
        <div class="row g-4 py-4">
            <div class="col-12 text-center mb-2">
                <h3 class="fw-bold text-custom-pink">كيف تعمل المنصة؟</h3>
                <p class="text-muted small">رحلة متكاملة من إدخال البيانات وحتى اتخاذ القرار السريري</p>
            </div>
            <div class="col-md-4">
                <div class="step-box">
                    <div class="text-custom-pink fw-bold fs-4 mb-2">01</div>
                    <h6 class="fw-bold mb-2">إدخال الروتين والبيانات</h6>
                    <p class="text-muted small mb-0">يقوم المريض بتسجيل قراءات السكر والضغط والنشاط، أو رفع الوصفة
                        الطبية عبر الواجهة المخصصة (مع وجود واجهة مبسطة خصيصاً لكبار السن).</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-box">
                    <div class="text-custom-pink fw-bold fs-4 mb-2">02</div>
                    <h6 class="fw-bold mb-2">التحليل التنبؤي بالذكاء الاصطناعي</h6>
                    <p class="text-muted small mb-0">تعمل نماذج التعلم الآلي على تحليل التغيرات غير الطبيعية، وتوضيح
                        العوامل المؤثرة (مثل قلة النوم أو انخفاض النشاط) لرفع مستوى التنبيه.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-box">
                    <div class="text-custom-pink fw-bold fs-4 mb-2">03</div>
                    <h6 class="fw-bold mb-2">مراجعة الطبيب والصيدلي</h6>
                    <p class="text-muted small mb-0">يستعرض الطبيب خط زمني (Timeline) شامل لحالة المريض وقراءات الذكاء
                        الاصطناعي، بينما يراجع الصيدلي الوصفة لمنع أي تعارض دوائي.</p>
                </div>
            </div>
        </div>

        <!-- Target Audience Section -->
        <div class="row g-4 py-4">
            <div class="col-12 text-center mb-2">
                <h3 class="fw-bold text-custom-pink">من تستهدف المنصة؟</h3>
                <p class="text-muted small">أدوار ترتبط ببعضها داخل نظام المستشفى المصغر</p>
            </div>
            <div class="col-md-3 col-6">
                <div class="role-card">
                    <i class="bi bi-person-heart text-custom-pink fs-2 mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">المرضى</h6>
                    <p class="text-muted small mb-0">إدارة الملف الصحي، متابعة الأدوية، وواجهة خاصة ملائمة لكبار السن.
                    </p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="role-card">
                    <i class="bi bi-heart-pulse text-custom-pink fs-2 mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">الأطباء</h6>
                    <p class="text-muted small mb-0">مراجعة تقارير الخطر والاطلاع على التطور الزمني لحالة المريض الصحية.
                    </p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="role-card">
                    <i class="bi bi-prescription2 text-custom-pink fs-2 mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">الصيادلة</h6>
                    <p class="text-muted small mb-0">التحقق من الوصفات الطبية الرقمية ومنع التعارضات الدوائية المحتملة.
                    </p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="role-card">
                    <i class="bi bi-people text-custom-pink fs-2 mb-2 d-block"></i>
                    <h6 class="fw-bold mb-1">مقدمو الرعاية</h6>
                    <p class="text-muted small mb-0">تلقي تنبيهات عند وجود تغير في روتين كبار السن أو انخفاض الالتزام.
                    </p>
                </div>
            </div>
        </div>

        <!-- Project Goals & Security Section -->
        <div class="row g-4 py-4">
            <div class="col-12">
                <div class="info-container">
                    <h3 class="fw-bold text-custom-pink mb-3">أهداف المشروع والأمان الطبي</h3>
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h6 class="fw-bold text-dark"><i class="bi bi-bullseye text-custom-pink me-2"></i>أهداف
                                المنصة الأساسية</h6>
                            <p class="text-muted small mb-0">
                                تهدف المنصة إلى إنشاء ملف صحي إلكتروني موحد لكل مريض، عرض تطور الحالة عبر سجل زمني
                                (Timeline)، توفير تنبؤات مبكرة لمستوى الخطر، وتقليل الضغط والازحام في المستشفيات من خلال
                                الرعاية التنبؤية المسبقة.
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-dark"><i class="bi bi-shield-lock text-custom-pink me-2"></i>الأمان
                                وصلاحيات الاستخدام</h6>
                            <p class="text-muted small mb-0">
                                تعتمد المنصة على تطبيق صلاحيات دقيقة بحسب الدور (RBAC) لضمان سرية البيانات الطبية، مع
                                الالتزام التام بأن مخرجات الذكاء الاصطناعي هي "مؤشرات مساعدة للمختصين" وليست تشخيصاً
                                علاجياً مستقلاً.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-1 fw-medium text-dark">منصة Somo, Cura (SmartCare Hub) — مشروع تخرج كلية العلوم والتكنولوجيا /
                جامعة الزيتونة الأردنية (2026/2027)</p>
            <p class="mb-0 text-muted small">إشراف أكاديمي | النظام يعمل كمساعد طبي ذكي يعتمد على تفسير المؤشرات ولا
                يقدم تشخيصاً نهائياً مستقلاً.</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SOMO/public/js/main.js"></script>
</body>

</html>
