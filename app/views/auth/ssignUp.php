<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somo, Cura - Sign Up</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SOMO/public/css/style.css">
</head>

<body class="signup-page">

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

    <div class="main-card">
        <div class="row g-0">
            <!-- الجزء الأيسر: اللوحة الترحيبية -->
            <div
                class="col-md-4 brand-side d-flex flex-column justify-content-center align-items-center text-center p-4">
                <div class="position-relative z-1">
                    <div class="icon-circle">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Somo, Cura</h4>
                    <p class="small opacity-75 mb-3">Join our platform for smarter daily healthcare management.</p>
                    <div
                        class="small opacity-90 bg-white text-custom-pink rounded-pill px-3 py-1.5 fw-medium d-inline-block shadow-sm">
                        <i class="bi bi-shield-lock me-1"></i> Your Data is Secure
                    </div>
                </div>
            </div>

            <!-- الجزء الأيمن: فورم إنشاء الحساب -->
            <div class="col-md-8 p-4 p-md-4">
                <div class="mb-3">
                    <h4 class="fw-bold text-dark mb-1" style="font-size: 1.3rem;">Create Account</h4>
                </div>

               <form>
                    <!-- Full Name & National ID -->
                    <div class="row mb-custom">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <label for="fullname" class="form-label">Full Name (Quadruple)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control py-1.5" id="fullname" name="fullname"
                                    placeholder="First Second Third Last" pattern="^\s*\S+(?:\s+\S+){3,}\s*$"
                                    title="Please enter your full quadruple name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="nationalId" class="form-label">National ID</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                <input type="text" class="form-control py-1.5" id="nationalId" name="nationalId"
                                    required>
                            </div>
                        </div>
                    </div>

                    <!-- Role & Gender -->
                    <div class="row mb-custom">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <label class="form-label">Register As</label>
                            <div class="dropdown w-100">
                                <button class="btn custom-dropdown-btn dropdown-toggle w-100 py-1.5" type="button"
                                    id="roleDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span><i class="bi bi-person-badge text-custom-pink me-2"></i><span
                                            id="selectedRoleText">Patient</span></span>
                                </button>
                                <ul class="dropdown-menu w-100 shadow-sm border-0" aria-labelledby="roleDropdownBtn">
                                    <li><a class="dropdown-item" href="#" data-select-target="role"
                                            data-select-text="selectedRoleText" data-select-label="Patient"
                                            data-select-value="patient">Patient</a></li>
                                    <li><a class="dropdown-item" href="#" data-select-target="role"
                                            data-select-text="selectedRoleText" data-select-label="Doctor"
                                            data-select-value="doctor">Doctor</a></li>
                                    <li><a class="dropdown-item" href="#" data-select-target="role"
                                            data-select-text="selectedRoleText" data-select-label="Secretary"
                                            data-select-value="secretary">Secretary</a></li>
                                </ul>
                            </div>
                            <input type="hidden" id="role" name="role" value="patient">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <div class="dropdown w-100">
                                <button class="btn custom-dropdown-btn dropdown-toggle w-100 py-1.5" type="button"
                                    id="genderDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span><i class="bi bi-gender-ambiguous text-custom-pink me-2"></i><span
                                            id="selectedGenderText">Female</span></span>
                                </button>
                                <ul class="dropdown-menu w-100 shadow-sm border-0" aria-labelledby="genderDropdownBtn">
                                    <li><a class="dropdown-item" href="#" data-select-target="gender"
                                            data-select-text="selectedGenderText" data-select-label="Female"
                                            data-select-value="female">Female</a></li>
                                    <li><a class="dropdown-item" href="#" data-select-target="gender"
                                            data-select-text="selectedGenderText" data-select-label="Male"
                                            data-select-value="male">Male</a></li>
                                </ul>
                            </div>
                            <input type="hidden" id="gender" name="gender" value="female">
                        </div>
                    </div>

                    <!-- Age & Phone Number -->
                    <div class="row mb-custom">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <label for="age" class="form-label">Age</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-heart"></i></span>
                                <input type="number" class="form-control py-1.5" id="age" name="age" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="tel" class="form-control py-1.5" id="phone" name="phone" required>
                            </div>
                        </div>
                    </div>

                    <!-- Location & Email -->
                    <div class="row mb-custom">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <label for="location" class="form-label">City</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" class="form-control py-1.5" id="location" name="location" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control py-1.5" id="email" name="email" required>
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control py-1.5" id="password" name="password" required>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid gap-2 mb-2">
                        <button type="submit" class="btn btn-custom-pink py-2 fw-bold">Sign Up</button>
                    </div>

                    <!-- Back to Login -->
                    <div class="text-center" style="font-size: 0.8rem;">
                        <span class="text-muted">Already have an account? </span>
                        <a href="llogin.php" class="login-link">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/SOMO/public/js/main.js"></script>
</body>

</html>
