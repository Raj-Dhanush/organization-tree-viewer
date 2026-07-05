<?= view('layouts/header', ['pageTitle' => 'Organization Portal Login']) ?>

<div class="login-shell">
    <section class="login-frame">
        <div class="login-panel fade-in-up">
            <div class="panel-top">
                <div class="brand-badge">
                    <i class="bi bi-building"></i>
                    ELTRIVE Portal
                </div>
                <button id="themeToggle" class="btn btn-icon theme-switch" aria-label="Toggle theme"></button>
            </div>

            <h1>Organization Reporting Portal</h1>
            <p class="panel-copy">Modern internal reporting tools with secure access, flexible hierarchy exploration, and employee directory visibility for your organization.</p>

            <div class="feature-grid">
                <div class="feature-card">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Secure Login</span>
                </div>
                <div class="feature-card">
                    <i class="bi bi-sitemap"></i>
                    <span>Organization Hierarchy</span>
                </div>
                <div class="feature-card">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span>Reporting Structure</span>
                </div>
                <div class="feature-card">
                    <i class="bi bi-people-fill"></i>
                    <span>Employee Directory</span>
                </div>
            </div>

            <div class="hierarchy-graph" aria-hidden="true">
                <svg viewBox="0 0 360 170" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="60" cy="36" r="12" fill="rgba(15,157,88,.92)" />
                    <circle cx="300" cy="28" r="10" fill="rgba(15,157,88,.72)" />
                    <circle cx="90" cy="138" r="10" fill="rgba(15,157,88,.72)" />
                    <circle cx="240" cy="118" r="10" fill="rgba(15,157,88,.72)" />
                    <path d="M60 48L60 128" stroke="rgba(15,157,88,.45)" stroke-width="2" stroke-linecap="round"/>
                    <path d="M60 128L90 128" stroke="rgba(15,157,88,.45)" stroke-width="2" stroke-linecap="round"/>
                    <path d="M60 128L240 128" stroke="rgba(15,157,88,.45)" stroke-width="2" stroke-linecap="round"/>
                    <path d="M300 38L240 108" stroke="rgba(15,157,88,.25)" stroke-width="2" stroke-linecap="round"/>
                    <path d="M90 148L90 132" stroke="rgba(15,157,88,.25)" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </div>

        <div class="login-box fade-in-up" style="animation-delay: .15s;">
            <div class="card login-card">
                <div class="card-body">
                    <div class="login-head">
                        <div class="logo-block">
                            <img src="/LOGO.1jpg.jpg" alt="ELTRIVE Logo">
                            <span>
                                <strong>ELTRIVE</strong>
                                <small>Enterprise reporting access</small>
                            </span>
                        </div>
                    </div>
                    <h2 class="card-title">Sign in to continue</h2>
                    <p class="text-muted mb-3">Access the organization reporting portal with a secure login experience.</p>

                    <?php $loginError = session()->getFlashdata('error'); ?>
                    <?php if ($loginError): ?>
                        <div class="alert alert-danger border-0 shadow-sm mb-3 py-2 px-3 js-login-alert" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <span class="fw-semibold"><?= esc($loginError) ?></span>
                            </div>
                        </div>
                    <?php endif ?>

                    <form id="loginForm" class="needs-validation" novalidate method="post" action="/login">
                        <div class="mb-4 w-100">
                            <label for="email">Email address</label>
                            <div class="input-with-icon">
                                <span class="input-icon"><i class="bi bi-envelope-fill"></i></span>
                                <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" placeholder="Enter your company email" inputmode="email" autocomplete="email" required aria-label="Email address">
                            </div>
                            <div id = "emailError" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-4 w-100">
                            <label for="password">Password</label>
                            <div class="input-with-icon">
                                <span class="input-icon"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required aria-label="Password">
                                <button id="passwordToggle" class="password-toggle" type="button" aria-label="Show password">
                                    <i class="bi bi-eye-slash" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div id = "passwordError" class="invalid-feedback"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" value="" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">Remember me</label>
                            </div>
                            <a href="#" class="text-decoration-none">Forgot password?</a>
                        </div>
                        <div class="d-flex justify-content-center">
                            <button id="loginButton" type="submit" class="btn btn-eltrive btn-lg d-flex align-items-center justify-content-center gap-2">
                                <span id="loginSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                <span>Login</span>
                            </button>
                        </div>
                    </form>

                    <div class="login-footer">
                        © ELTRIVE Automations | Organization Reporting Portal
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?= view('layouts/footer') ?>