{{-- Unified Frosted Login & Register Modal (Desktop & Mobile) --}}
@php
    $authSiteSetting = \App\Models\SiteSetting::cached();
    $authShowStatusIdentity = $authSiteSetting ? (bool) ($authSiteSetting->show_status_identity ?? true) : true;
    $authShowStudent = $authSiteSetting ? (bool) ($authSiteSetting->show_status_student ?? true) : true;
    $authShowNonStudent = $authSiteSetting ? (bool) ($authSiteSetting->show_status_non_student ?? false) : false;
    $authShowPartner = $authSiteSetting ? (bool) ($authSiteSetting->show_status_partner ?? true) : true;
    $authInstitutions = \Illuminate\Support\Facades\Cache::remember('auth_modal_institutions', 3600, function () {
        return \App\Models\DeliveryDistrict::where('district_name', '!=', '.select institution')
            ->orderBy('district_name', 'ASC')
            ->get();
    });
    $authTurnstileService = app(\App\Services\TurnstileService::class);
    $authTurnstileActive = $authTurnstileService->isActive();
    $authTurnstileSiteKey = $authTurnstileService->siteKey();
@endphp

@include('components.turnstile-script')

<div id="sgAuthModalOverlay" class="sg-am-overlay" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="sgAuthModalHeading">
    <div class="sg-am-backdrop" data-sg-am-close></div>

    <div class="sg-am-card" id="sgAuthModalCard">
        <div class="sg-am-accent" aria-hidden="true"></div>

        <div class="sg-am-header">
            <div class="sg-am-brand">
                <span class="sg-am-logo">
                    <img src="{{ asset('front/assets/imgs/theme/smart_5.png') }}" alt="Smart Groceries" />
                </span>
                <div>
                    <h3 class="sg-am-title" id="sgAuthModalHeading">Welcome back</h3>
                    <p class="sg-am-subtitle" id="sgAuthModalSub">Sign in for fast campus delivery</p>
                </div>
            </div>
            <button type="button" class="sg-am-close" data-sg-am-close aria-label="Close authentication modal">&times;</button>
        </div>

        {{-- Mode Switcher --}}
        <div class="sg-am-tabs" id="sgAuthTabs" role="tablist" aria-label="Authentication mode">
            <button type="button" class="sg-am-tab is-active" data-sg-am-tab="login" role="tab" aria-selected="true" aria-controls="sgAuthPaneLogin">
                Sign In
            </button>
            <button type="button" class="sg-am-tab" data-sg-am-tab="register" role="tab" aria-selected="false" aria-controls="sgAuthPaneRegister">
                Create Account
            </button>
        </div>

        <div class="sg-am-body">
            {{-- ===== SIGN IN PANE ===== --}}
            <div id="sgAuthPaneLogin" class="sg-am-pane is-active" role="tabpanel">
                <div id="sgAuthLoginAlert" class="sg-am-alert" style="display: none;"></div>

                <form id="sgAuthLoginForm" method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="sg-am-field">
                        <label for="sgAuthLoginEmail" class="sg-am-label">Username or Email</label>
                        <div class="sg-am-input-wrap">
                            <span class="sg-am-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <input type="text"
                                   id="sgAuthLoginEmail"
                                   name="email"
                                   class="sg-am-input"
                                   autocomplete="username"
                                   placeholder="Enter your username or email"
                                   required />
                        </div>
                        <span class="sg-am-err" data-field-err="email"></span>
                    </div>

                    <div class="sg-am-field">
                        <label for="sgAuthLoginPassword" class="sg-am-label">Password</label>
                        <div class="sg-am-input-wrap">
                            <span class="sg-am-input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <input type="password"
                                   id="sgAuthLoginPassword"
                                   name="password"
                                   class="sg-am-input sg-am-input--pw"
                                   autocomplete="current-password"
                                   placeholder="Enter your password"
                                   required />
                            <button type="button" class="sg-am-pw-toggle" data-sg-pw-toggle="sgAuthLoginPassword" aria-label="Toggle password visibility">
                                <svg class="sg-eye-open" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                <svg class="sg-eye-closed" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                            </button>
                        </div>
                        <span class="sg-am-err" data-field-err="password"></span>
                    </div>

                    <div class="sg-am-options">
                        <label class="sg-am-remember">
                            <input type="checkbox" name="remember" value="1" checked />
                            <span>Keep me signed in</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="sg-am-forgot">Forgot password?</a>
                    </div>

                    <button type="submit" class="sg-am-submit" id="sgAuthLoginSubmit">
                        <span class="sg-am-submit-text">Sign In</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </form>

                <p class="sg-am-switch-note">
                    New to Smart Groceries? <button type="button" class="sg-am-inline-link" data-sg-am-tab="register">Create a free account</button>
                </p>
            </div>

            {{-- ===== CREATE ACCOUNT PANE ===== --}}
            <div id="sgAuthPaneRegister" class="sg-am-pane" role="tabpanel">
                <div id="sgAuthRegAlert" class="sg-am-alert" style="display: none;"></div>

                <form id="sgAuthRegisterForm" method="POST" action="{{ route('register') }}" novalidate>
                    @csrf
                    <input type="hidden" name="ref" value="{{ request()->query('ref') }}" />
                    <input type="hidden" name="{{ \App\Services\RegistrationGuard::timestampFieldName() }}" id="sgAuthRegFormTs" value="{{ \App\Services\RegistrationGuard::generateTimestampToken() }}" />
                    <div style="position:absolute;left:-9999px;top:-9999px;width:1px;height:1px;overflow:hidden;opacity:0;pointer-events:none;" aria-hidden="true">
                        <label for="sgAuthRegHp">Website</label>
                        <input type="text" id="sgAuthRegHp" name="{{ \App\Services\RegistrationGuard::honeypotFieldName() }}" value="" tabindex="-1" autocomplete="off" data-honeypot="1" />
                    </div>

                    <div class="sg-am-grid-2">
                        <div class="sg-am-field">
                            <label for="sgAuthRegName" class="sg-am-label">Full Name</label>
                            <input type="text"
                                   id="sgAuthRegName"
                                   name="name"
                                   maxlength="80"
                                   class="sg-am-input sg-am-input--plain"
                                   autocomplete="name"
                                   placeholder="e.g. Kwame Mensah"
                                   required />
                            <span class="sg-am-err" data-field-err="name"></span>
                        </div>

                        <div class="sg-am-field">
                            <label for="sgAuthRegEmail" class="sg-am-label">Email Address</label>
                            <input type="email"
                                   id="sgAuthRegEmail"
                                   name="email"
                                   class="sg-am-input sg-am-input--plain"
                                   autocomplete="email"
                                   placeholder="you@example.com"
                                   required />
                            <span class="sg-am-err" data-field-err="email" id="sgAuthRegEmailErr"></span>
                        </div>
                    </div>

                    @if(!$authShowStatusIdentity)
                        <input type="hidden" name="status_identity" id="sgAuthRegStatus" value="student" />
                    @else
                        <div class="sg-am-field">
                            <label for="sgAuthRegStatus" class="sg-am-label">Who are you?</label>
                            <select name="status_identity" id="sgAuthRegStatus" class="sg-am-select" data-native-select required>
                                <option value="" disabled selected>-- Select Status Identity --</option>
                                @if($authShowStudent)
                                    <option value="student">Student</option>
                                @endif
                                @if($authShowNonStudent)
                                    <option value="non-student">Non-Student</option>
                                @endif
                                @if($authShowPartner)
                                    <option value="partner">Partner</option>
                                @endif
                            </select>
                            <span class="sg-am-err" data-field-err="status_identity"></span>
                        </div>
                    @endif

                    <div id="sgAuthRegInstWrap" class="sg-am-field" style="display: none;">
                        <label for="sgAuthRegInst" class="sg-am-label">Institution / Campus</label>
                        <select name="institution" id="sgAuthRegInst" class="sg-am-select" data-native-select>
                            <option value="" disabled selected>-- Select Institution --</option>
                            @foreach($authInstitutions as $inst)
                                <option value="{{ $inst->district_name }}">{{ $inst->district_name }}</option>
                            @endforeach
                        </select>
                        <span class="sg-am-err" data-field-err="institution"></span>
                    </div>

                    <div id="sgAuthRegNonStudentWrap" class="sg-am-field" style="display: none;">
                        <label for="sgAuthRegLocation" class="sg-am-label">Delivery Location</label>
                        <select name="location" id="sgAuthRegLocation" class="sg-am-select" data-native-select>
                            <option value="" disabled selected>-- Select Location --</option>
                        </select>
                        <span class="sg-am-err" data-field-err="location"></span>
                    </div>

                    <div id="sgAuthRegPartnerWrap" class="sg-am-field" style="display: none;">
                        <label for="sgAuthRegPartnerRes" class="sg-am-label">Location Type</label>
                        <select name="resident_type" id="sgAuthRegPartnerRes" class="sg-am-select" data-native-select>
                            <option value="" disabled selected>-- Select Location Type --</option>
                            <option value="resident">Resident (On-Campus Hall)</option>
                            <option value="non-resident">Non-Resident (Off-Campus / Hostel)</option>
                            <option value="location">Location for Non-Students</option>
                        </select>
                        <span class="sg-am-err" data-field-err="resident_type"></span>
                    </div>

                    <div id="sgAuthRegStudentWrap" style="display: none;">
                        <div class="sg-am-field">
                            <label for="sgAuthRegStudentRes" class="sg-am-label">Residence Type</label>
                            <select name="resident_type" id="sgAuthRegStudentRes" class="sg-am-select" data-native-select>
                                <option value="" disabled selected>-- Select Resident Type --</option>
                                <option value="resident">Resident (On-Campus Hall)</option>
                                <option value="non-resident">Non-Resident (Off-Campus Hostel)</option>
                            </select>
                            <span class="sg-am-err" data-field-err="resident_type"></span>
                        </div>

                        <div class="sg-am-grid-2">
                            <div class="sg-am-field">
                                <label for="sgAuthRegYearAdm" class="sg-am-label">Admission Year</label>
                                <select name="year_of_admission" id="sgAuthRegYearAdm" class="sg-am-select" data-native-select>
                                    <option value="">-- Select --</option>
                                    @for($y = date('Y'); $y >= date('Y') - 10; $y--)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                                <span class="sg-am-err" data-field-err="year_of_admission"></span>
                            </div>

                            <div class="sg-am-field">
                                <label for="sgAuthRegYearComp" class="sg-am-label">Completion Year</label>
                                <select name="year_of_completion" id="sgAuthRegYearComp" class="sg-am-select" data-native-select>
                                    <option value="">-- Select --</option>
                                    @for($y = date('Y'); $y <= date('Y') + 10; $y++)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                                <span class="sg-am-err" data-field-err="year_of_completion"></span>
                            </div>
                        </div>
                    </div>

                    <div class="sg-am-grid-2">
                        <div class="sg-am-field">
                            <label for="sgAuthRegPassword" class="sg-am-label">Password</label>
                            <div class="sg-am-input-wrap">
                                <input type="password"
                                       id="sgAuthRegPassword"
                                       name="password"
                                       class="sg-am-input sg-am-input--plain sg-am-input--pw"
                                       autocomplete="new-password"
                                       placeholder="Min. 8 chars"
                                       required />
                                <button type="button" class="sg-am-pw-toggle" data-sg-pw-toggle="sgAuthRegPassword" aria-label="Toggle password visibility">
                                    <svg class="sg-eye-open" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <svg class="sg-eye-closed" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                </button>
                            </div>
                            <span class="sg-am-err" data-field-err="password"></span>
                        </div>

                        <div class="sg-am-field">
                            <label for="sgAuthRegPasswordConf" class="sg-am-label">Confirm Password</label>
                            <div class="sg-am-input-wrap">
                                <input type="password"
                                       id="sgAuthRegPasswordConf"
                                       name="password_confirmation"
                                       class="sg-am-input sg-am-input--plain sg-am-input--pw"
                                       autocomplete="new-password"
                                       placeholder="Re-enter password"
                                       required />
                                <button type="button" class="sg-am-pw-toggle" data-sg-pw-toggle="sgAuthRegPasswordConf" aria-label="Toggle confirm password visibility">
                                    <svg class="sg-eye-open" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <svg class="sg-eye-closed" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                                </button>
                            </div>
                            <span class="sg-am-err" data-field-err="password_confirmation"></span>
                        </div>
                    </div>

                    @if($authTurnstileActive && $authTurnstileSiteKey)
                        <div class="sg-am-field">
                            <div id="sgModalTurnstile"></div>
                            <span class="sg-am-err" data-field-err="cf-turnstile-response"></span>
                        </div>
                    @endif

                    <button type="submit" class="sg-am-submit" id="sgAuthRegSubmit">
                        <span class="sg-am-submit-text">Create Account</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </form>

                <p class="sg-am-switch-note">
                    Already have an account? <button type="button" class="sg-am-inline-link" data-sg-am-tab="login">Sign in here</button>
                </p>
            </div>

            {{-- ===== REGISTRATION SUCCESS PANE ===== --}}
            <div id="sgAuthPaneSuccess" class="sg-am-pane sg-am-success" role="status">
                <div class="sg-am-success-icon" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                </div>
                <h4 class="sg-am-success-title">Check your email to activate!</h4>
                <p class="sg-am-success-desc">
                    We sent an activation link to your email address. Click the link in your inbox, then sign in to start ordering.
                </p>
                <div class="sg-am-success-actions">
                    <button type="button" class="sg-am-submit" data-sg-am-tab="login">Go to Sign In</button>
                    <button type="button" class="sg-am-secondary-btn" data-sg-am-close>Continue Browsing</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .sg-am-overlay {
        position: fixed;
        inset: 0;
        z-index: 10060;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px 12px;
    }

    .sg-am-overlay.is-open {
        display: flex;
    }

    .sg-am-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .sg-am-card {
        position: relative;
        width: 100%;
        max-width: 460px;
        max-height: 90vh;
        max-height: 90dvh;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        box-shadow: 0 28px 65px -16px rgba(15, 23, 42, 0.34);
        animation: sgAuthPop 0.18s ease-out;
        -webkit-overflow-scrolling: touch;
    }

    @keyframes sgAuthPop {
        from { opacity: 0; transform: translateY(-10px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .sg-am-accent {
        height: 4px;
        width: 100%;
        background: linear-gradient(90deg, #3bb77e 0%, #f59e0b 50%, #3bb77e 100%);
    }

    .sg-am-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 18px 10px;
    }

    .sg-am-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .sg-am-logo {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        padding: 5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sg-am-logo img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .sg-am-title {
        font-family: 'Outfit', 'Inter', sans-serif !important;
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #253d4e !important;
        margin: 0 !important;
        line-height: 1.2 !important;
    }

    .sg-am-subtitle {
        font-size: 12px;
        color: #64748b;
        margin: 2px 0 0;
        line-height: 1.3;
    }

    .sg-am-close {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: #f1f5f9;
        color: #475569;
        font-size: 20px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .sg-am-close:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .sg-am-tabs {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 4px;
        margin: 4px 18px 0;
        padding: 4px;
        border-radius: 999px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .sg-am-tab {
        height: 36px;
        border: none;
        border-radius: 999px;
        background: transparent;
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .sg-am-tab.is-active {
        background: #ffffff;
        color: #15803d;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }

    .sg-am-body {
        padding: 16px 18px 20px;
    }

    .sg-am-pane {
        display: none;
    }

    .sg-am-pane.is-active {
        display: block;
    }

    .sg-am-alert {
        padding: 10px 12px;
        border-radius: 11px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        font-size: 12.5px;
        font-weight: 600;
        margin-bottom: 12px;
        line-height: 1.4;
    }

    .sg-am-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .sg-am-field {
        margin-bottom: 12px;
    }

    .sg-am-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 5px;
    }

    .sg-am-input-wrap {
        position: relative;
    }

    .sg-am-input-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        display: inline-flex;
        pointer-events: none;
        z-index: 2;
    }

    .sg-am-input,
    .sg-am-select {
        width: 100%;
        height: 44px !important;
        border-radius: 11px !important;
        border: 1.5px solid #e2e8f0 !important;
        background: #f8fafc !important;
        color: #1e293b !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        padding: 0 12px 0 38px !important;
        outline: none !important;
        box-shadow: none !important;
        transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
    }

    .sg-am-input--plain,
    .sg-am-select {
        padding-left: 12px !important;
    }

    .sg-am-input--pw {
        padding-right: 40px !important;
    }

    .sg-am-select {
        appearance: none !important;
        -webkit-appearance: none !important;
        padding-right: 34px !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 11px center !important;
        background-size: 14px !important;
        cursor: pointer;
    }

    .sg-am-input:focus,
    .sg-am-select:focus {
        background: #ffffff !important;
        border-color: #3bb77e !important;
        box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.15) !important;
    }

    .sg-am-input.is-invalid,
    .sg-am-select.is-invalid {
        border-color: #ef4444 !important;
        background-color: #fef2f2 !important;
    }

    .sg-am-pw-toggle {
        position: absolute;
        right: 9px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #64748b;
        padding: 4px;
        display: inline-flex;
        align-items: center;
        cursor: pointer;
    }

    .sg-am-err {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: #dc2626;
        margin-top: 4px;
        line-height: 1.3;
    }

    .sg-am-err:empty {
        display: none;
    }

    .sg-am-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin: 2px 0 16px;
        font-size: 12.5px;
    }

    .sg-am-remember {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-weight: 600;
        color: #475569;
        margin: 0;
        cursor: pointer;
    }

    .sg-am-remember input {
        width: 15px;
        height: 15px;
        accent-color: #3bb77e;
    }

    .sg-am-forgot {
        color: #3bb77e !important;
        font-weight: 700;
        text-decoration: none !important;
    }

    #sgAuthModalOverlay button.sg-am-submit {
        width: 100%;
        height: 46px !important;
        min-height: 0 !important;
        padding: 0 20px !important;
        margin: 0 !important;
        line-height: 1 !important;
        border: none !important;
        border-radius: 12px !important;
        background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
        color: #ffffff !important;
        font-size: 14.5px !important;
        font-weight: 700 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(59, 183, 126, 0.28);
        transition: filter 0.16s ease, transform 0.16s ease;
    }

    #sgAuthModalOverlay button.sg-am-submit:hover:not(:disabled),
    #sgAuthModalOverlay button.sg-am-submit:focus {
        background: linear-gradient(135deg, #3bb77e 0%, #2ca36c 100%) !important;
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    #sgAuthModalOverlay button.sg-am-submit:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .sg-am-switch-note {
        text-align: center;
        font-size: 12.5px;
        color: #64748b;
        margin: 14px 0 0;
    }

    .sg-am-inline-link {
        border: none;
        background: transparent;
        padding: 0;
        color: #15803d;
        font-weight: 700;
        font-size: inherit;
        cursor: pointer;
        text-decoration: underline;
    }

    .sg-am-success {
        text-align: center;
        padding: 10px 6px 4px;
    }

    .sg-am-success-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        border-radius: 50%;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #15803d;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sg-am-success-title {
        font-size: 18px !important;
        font-weight: 800 !important;
        color: #253d4e !important;
        margin: 0 0 8px !important;
    }

    .sg-am-success-desc {
        font-size: 13.5px;
        color: #64748b;
        line-height: 1.5;
        margin: 0 0 18px;
    }

    .sg-am-success-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .sg-am-secondary-btn {
        width: 100%;
        height: 42px;
        border-radius: 11px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
    }

    /* Hide floating widgets while auth modal is open */
    body.sg-auth-modal-open #sgDeskFloatSearchBtn,
    body.sg-auth-modal-open #sg-mobile-radial-root,
    body.sg-auth-modal-open #complaint-floating-btn {
        display: none !important;
    }

    @media (max-width: 575.98px) {
        .sg-am-overlay {
            align-items: center;
            justify-content: center;
            padding: 14px 12px;
        }
        .sg-am-card {
            max-height: 90vh;
            max-height: 90dvh;
            border-radius: 20px;
        }
        .sg-am-grid-2 {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
</style>

<script>
    (function () {
        document.addEventListener('DOMContentLoaded', function () {
            var overlay = document.getElementById('sgAuthModalOverlay');
            var card = document.getElementById('sgAuthModalCard');
            var headingEl = document.getElementById('sgAuthModalHeading');
            var subEl = document.getElementById('sgAuthModalSub');
            var tabsWrap = document.getElementById('sgAuthTabs');
            var loginPane = document.getElementById('sgAuthPaneLogin');
            var regPane = document.getElementById('sgAuthPaneRegister');
            var successPane = document.getElementById('sgAuthPaneSuccess');
            var loginForm = document.getElementById('sgAuthLoginForm');
            var regForm = document.getElementById('sgAuthRegisterForm');
            var loginAlert = document.getElementById('sgAuthLoginAlert');
            var regAlert = document.getElementById('sgAuthRegAlert');

            if (!overlay || !loginForm || !regForm) return;

            var csrfToken = function () {
                var meta = document.querySelector('meta[name="csrf-token"]');
                return meta ? meta.getAttribute('content') : '';
            };

            function clearFormErrors(form, alertEl) {
                if (alertEl) {
                    alertEl.style.display = 'none';
                    alertEl.textContent = '';
                }
                form.querySelectorAll('.sg-am-err').forEach(function (el) { el.textContent = ''; });
                form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
            }

            function setButtonLoading(btn, isLoading, defaultLabel, loadingLabel) {
                if (!btn) return;
                btn.disabled = isLoading;
                var span = btn.querySelector('.sg-am-submit-text');
                if (span) span.textContent = isLoading ? loadingLabel : defaultLabel;
            }

            var modalTurnstileWidgetId = null;

            function ensureModalTurnstileRendered() {
                @if($authTurnstileActive && $authTurnstileSiteKey)
                var container = document.getElementById('sgModalTurnstile');
                if (!container || modalTurnstileWidgetId !== null) return;
                var attempts = 0;
                function tryRender() {
                    if (modalTurnstileWidgetId !== null) return;
                    if (window.turnstile && typeof window.turnstile.render === 'function') {
                        modalTurnstileWidgetId = window.turnstile.render('#sgModalTurnstile', {
                            sitekey: @json($authTurnstileSiteKey),
                            theme: 'light',
                            size: 'flexible'
                        });
                    } else if (attempts < 40) {
                        attempts++;
                        setTimeout(tryRender, 150);
                    }
                }
                tryRender();
                @endif
            }

            function resetModalTurnstile() {
                @if($authTurnstileActive && $authTurnstileSiteKey)
                if (modalTurnstileWidgetId !== null && window.turnstile && typeof window.turnstile.reset === 'function') {
                    try { window.turnstile.reset(modalTurnstileWidgetId); } catch (e) {}
                }
                @endif
            }

            function setAuthTab(tab) {
                var isReg = tab === 'register';
                var isSuccess = tab === 'success';

                if (tabsWrap) tabsWrap.style.display = isSuccess ? 'none' : 'grid';

                document.querySelectorAll('[data-sg-am-tab]').forEach(function (btn) {
                    if (btn.classList.contains('sg-am-tab')) {
                        var active = btn.getAttribute('data-sg-am-tab') === (isReg ? 'register' : 'login');
                        btn.classList.toggle('is-active', active);
                        btn.setAttribute('aria-selected', active ? 'true' : 'false');
                    }
                });

                loginPane.classList.toggle('is-active', !isReg && !isSuccess);
                regPane.classList.toggle('is-active', isReg && !isSuccess);
                successPane.classList.toggle('is-active', isSuccess);

                if (isSuccess) {
                    headingEl.textContent = 'Account created';
                    subEl.textContent = 'One quick step to activate';
                } else if (isReg) {
                    headingEl.textContent = 'Create your account';
                    subEl.textContent = 'Join Smart Groceries for fast campus delivery';
                    ensureModalTurnstileRendered();
                } else {
                    headingEl.textContent = 'Welcome back';
                    subEl.textContent = 'Sign in for fast campus delivery';
                }

                if (card) card.scrollTop = 0;
            }

            window.openSgAuthModal = function (tab) {
                var targetTab = tab === 'register' ? 'register' : 'login';

                // Close any open mobile drawer or search overlay cleanly
                document.body.classList.remove('mobile-menu-active');
                var mobWrap = document.querySelector('.mobile-header-active');
                if (mobWrap) mobWrap.classList.remove('sidebar-visible');
                var mobSearch = document.getElementById('sgMobSearchOverlay');
                if (mobSearch) mobSearch.classList.remove('is-open');
                var deskSearch = document.getElementById('sgDeskSearchOverlay');
                if (deskSearch) deskSearch.classList.remove('is-open');

                clearFormErrors(loginForm, loginAlert);
                clearFormErrors(regForm, regAlert);
                setAuthTab(targetTab);

                overlay.classList.add('is-open');
                overlay.setAttribute('aria-hidden', 'false');
                document.body.classList.add('sg-auth-modal-open');

                var focusEl = document.getElementById(targetTab === 'register' ? 'sgAuthRegName' : 'sgAuthLoginEmail');
                if (focusEl) {
                    setTimeout(function () { focusEl.focus(); }, 40);
                }
            };

            window.closeSgAuthModal = function () {
                overlay.classList.remove('is-open');
                overlay.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('sg-auth-modal-open');
            };

            document.addEventListener('click', function (e) {
                var trigger = e.target.closest('[data-sg-auth-modal]');
                if (trigger) {
                    if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
                    e.preventDefault();
                    window.openSgAuthModal(trigger.getAttribute('data-sg-auth-modal') || 'login');
                    return;
                }

                var tabBtn = e.target.closest('[data-sg-am-tab]');
                if (tabBtn && overlay.contains(tabBtn)) {
                    e.preventDefault();
                    setAuthTab(tabBtn.getAttribute('data-sg-am-tab'));
                    return;
                }

                var closeBtn = e.target.closest('[data-sg-am-close]');
                if (closeBtn && overlay.contains(closeBtn)) {
                    e.preventDefault();
                    window.closeSgAuthModal();
                    return;
                }

                var pwBtn = e.target.closest('[data-sg-pw-toggle]');
                if (pwBtn && overlay.contains(pwBtn)) {
                    var input = document.getElementById(pwBtn.getAttribute('data-sg-pw-toggle'));
                    if (!input) return;
                    var isPw = input.type === 'password';
                    input.type = isPw ? 'text' : 'password';
                    var eyeOpen = pwBtn.querySelector('.sg-eye-open');
                    var eyeClosed = pwBtn.querySelector('.sg-eye-closed');
                    if (eyeOpen) eyeOpen.style.display = isPw ? 'none' : 'inline';
                    if (eyeClosed) eyeClosed.style.display = isPw ? 'inline' : 'none';
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
                    window.closeSgAuthModal();
                }
            });

            // Conditional registration fields
            var statusEl = document.getElementById('sgAuthRegStatus');
            var instWrap = document.getElementById('sgAuthRegInstWrap');
            var instEl = document.getElementById('sgAuthRegInst');
            var nonStudWrap = document.getElementById('sgAuthRegNonStudentWrap');
            var locEl = document.getElementById('sgAuthRegLocation');
            var partnerWrap = document.getElementById('sgAuthRegPartnerWrap');
            var partnerResEl = document.getElementById('sgAuthRegPartnerRes');
            var studWrap = document.getElementById('sgAuthRegStudentWrap');
            var studResEl = document.getElementById('sgAuthRegStudentRes');
            var yearAdmEl = document.getElementById('sgAuthRegYearAdm');
            var yearCompEl = document.getElementById('sgAuthRegYearComp');

            function syncStatusFields() {
                if (!statusEl) return;
                var val = statusEl.value;

                if (val === 'student') {
                    instWrap.style.display = 'block';
                    studWrap.style.display = 'block';
                    nonStudWrap.style.display = 'none';
                    partnerWrap.style.display = 'none';

                    instEl.disabled = false;
                    studResEl.disabled = false;
                    yearAdmEl.disabled = false;
                    yearCompEl.disabled = false;
                    locEl.disabled = true; locEl.value = '';
                    partnerResEl.disabled = true; partnerResEl.value = '';
                } else if (val === 'non-student') {
                    instWrap.style.display = 'block';
                    nonStudWrap.style.display = 'block';
                    studWrap.style.display = 'none';
                    partnerWrap.style.display = 'none';

                    instEl.disabled = false;
                    locEl.disabled = false;
                    studResEl.disabled = true; studResEl.value = '';
                    yearAdmEl.disabled = true; yearAdmEl.value = '';
                    yearCompEl.disabled = true; yearCompEl.value = '';
                    partnerResEl.disabled = true; partnerResEl.value = '';
                    if (instEl.value) loadLocations(instEl.value);
                } else if (val === 'partner') {
                    instWrap.style.display = 'block';
                    partnerWrap.style.display = 'block';
                    studWrap.style.display = 'none';
                    nonStudWrap.style.display = 'none';

                    instEl.disabled = false;
                    partnerResEl.disabled = false;
                    locEl.disabled = true; locEl.value = '';
                    studResEl.disabled = true; studResEl.value = '';
                    yearAdmEl.disabled = true; yearAdmEl.value = '';
                    yearCompEl.disabled = true; yearCompEl.value = '';
                } else {
                    instWrap.style.display = 'none';
                    studWrap.style.display = 'none';
                    nonStudWrap.style.display = 'none';
                    partnerWrap.style.display = 'none';

                    instEl.disabled = true;
                    locEl.disabled = true;
                    partnerResEl.disabled = true;
                    studResEl.disabled = true;
                    yearAdmEl.disabled = true;
                    yearCompEl.disabled = true;
                }
            }

            function loadLocations(institutionName) {
                if (!locEl) return;
                if (!institutionName) {
                    locEl.innerHTML = '<option value="" disabled selected>-- Select Location --</option>';
                    return;
                }
                fetch("{{ url('/location-by-name/ajax') }}/" + encodeURIComponent(institutionName), {
                    headers: { 'Accept': 'application/json' }
                })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    locEl.innerHTML = '';
                    if (Array.isArray(data) && data.length > 0) {
                        locEl.insertAdjacentHTML('beforeend', '<option value="" disabled selected>-- Select Location --</option>');
                        data.forEach(function (item) {
                            var opt = document.createElement('option');
                            opt.value = item.location_name;
                            opt.textContent = item.location_name;
                            locEl.appendChild(opt);
                        });
                    } else {
                        locEl.insertAdjacentHTML('beforeend', '<option value="" disabled selected>No locations available</option>');
                    }
                })
                .catch(function () {
                    locEl.innerHTML = '<option value="" disabled selected>No locations available</option>';
                });
            }

            if (statusEl) {
                if (statusEl.tagName === 'SELECT') {
                    statusEl.addEventListener('change', syncStatusFields);
                }
                syncStatusFields();
            }

            if (instEl) {
                instEl.addEventListener('change', function () {
                    if (statusEl && statusEl.value === 'non-student') {
                        loadLocations(instEl.value);
                    }
                });
            }

            // Live email uniqueness check on register form
            var regEmailInput = document.getElementById('sgAuthRegEmail');
            var regEmailErr = document.getElementById('sgAuthRegEmailErr');
            var regSubmitBtn = document.getElementById('sgAuthRegSubmit');
            var emailTimer = null;

            if (regEmailInput) {
                regEmailInput.addEventListener('input', function () {
                    clearTimeout(emailTimer);
                    var val = regEmailInput.value.trim();
                    if (!val) {
                        regEmailInput.classList.remove('is-invalid');
                        if (regEmailErr) regEmailErr.textContent = '';
                        if (regSubmitBtn) regSubmitBtn.disabled = false;
                        return;
                    }
                    emailTimer = setTimeout(function () {
                        fetch("{{ url('/check-email-unique') }}?email=" + encodeURIComponent(val), {
                            headers: { 'Accept': 'application/json' }
                        })
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            if (data && data.unique === false) {
                                regEmailInput.classList.add('is-invalid');
                                if (regEmailErr) regEmailErr.textContent = 'This email has already been taken.';
                                if (regSubmitBtn) regSubmitBtn.disabled = true;
                            } else {
                                regEmailInput.classList.remove('is-invalid');
                                if (regEmailErr && regEmailErr.textContent === 'This email has already been taken.') {
                                    regEmailErr.textContent = '';
                                }
                                if (regSubmitBtn) regSubmitBtn.disabled = false;
                            }
                        })
                        .catch(function () {});
                    }, 320);
                });
            }

            // AJAX Sign In Submit
            loginForm.addEventListener('submit', function (e) {
                e.preventDefault();
                clearFormErrors(loginForm, loginAlert);

                var submitBtn = document.getElementById('sgAuthLoginSubmit');
                setButtonLoading(submitBtn, true, 'Sign In', 'Signing in...');

                fetch(loginForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken()
                    },
                    body: new FormData(loginForm)
                })
                .then(function (resp) {
                    return resp.json().then(function (data) {
                        return { ok: resp.ok, status: resp.status, data: data };
                    }).catch(function () {
                        return { ok: resp.ok, status: resp.status, data: {} };
                    });
                })
                .then(function (res) {
                    if (res.ok && res.data && res.data.success) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(res.data.message || 'Login successfully');
                        }
                        if (res.data.role && res.data.role !== 'user' && res.data.redirect) {
                            window.location.href = res.data.redirect;
                        } else {
                            window.location.reload();
                        }
                        return;
                    }

                    setButtonLoading(submitBtn, false, 'Sign In', 'Signing in...');

                    if (res.status === 419) {
                        loginAlert.textContent = 'Your session expired. Refreshing page...';
                        loginAlert.style.display = 'block';
                        setTimeout(function () { window.location.reload(); }, 900);
                        return;
                    }

                    var errors = (res.data && res.data.errors) ? res.data.errors : null;
                    if (errors) {
                        Object.keys(errors).forEach(function (field) {
                            var input = loginForm.querySelector('[name="' + field + '"]');
                            var errEl = loginForm.querySelector('[data-field-err="' + field + '"]');
                            if (input) input.classList.add('is-invalid');
                            if (errEl) errEl.textContent = errors[field][0] || 'Invalid value.';
                        });
                    } else {
                        loginAlert.textContent = (res.data && (res.data.error || res.data.message)) || 'Invalid credentials. Please try again.';
                        loginAlert.style.display = 'block';
                    }
                })
                .catch(function () {
                    setButtonLoading(submitBtn, false, 'Sign In', 'Signing in...');
                    loginAlert.textContent = 'Network error. Please try again.';
                    loginAlert.style.display = 'block';
                });
            });

            // AJAX Create Account Submit
            regForm.addEventListener('submit', function (e) {
                e.preventDefault();
                clearFormErrors(regForm, regAlert);

                setButtonLoading(regSubmitBtn, true, 'Create Account', 'Creating account...');

                fetch(regForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken()
                    },
                    body: new FormData(regForm)
                })
                .then(function (resp) {
                    return resp.json().then(function (data) {
                        return { ok: resp.ok, status: resp.status, data: data };
                    }).catch(function () {
                        return { ok: resp.ok, status: resp.status, data: {} };
                    });
                })
                .then(function (res) {
                    setButtonLoading(regSubmitBtn, false, 'Create Account', 'Creating account...');

                    if (res.ok && res.data && res.data.success) {
                        regForm.reset();
                        resetModalTurnstile();
                        syncStatusFields();
                        setAuthTab('success');
                        return;
                    }

                    resetModalTurnstile();

                    if (res.status === 419) {
                        regAlert.textContent = 'Your session expired. Refreshing page...';
                        regAlert.style.display = 'block';
                        setTimeout(function () { window.location.reload(); }, 900);
                        return;
                    }

                    if (res.status === 429) {
                        regAlert.textContent = 'Too many registration attempts. Please wait a few minutes and try again.';
                        regAlert.style.display = 'block';
                        return;
                    }

                    var errors = (res.data && res.data.errors) ? res.data.errors : null;
                    if (errors) {
                        var firstErrEl = null;
                        Object.keys(errors).forEach(function (field) {
                            var inputs = regForm.querySelectorAll('[name="' + field + '"]:not(:disabled)');
                            var errEls = regForm.querySelectorAll('[data-field-err="' + field + '"]');
                            inputs.forEach(function (inp) { inp.classList.add('is-invalid'); });
                            errEls.forEach(function (errEl) {
                                var container = errEl.closest('[style*="display: none"]');
                                if (!container) {
                                    errEl.textContent = errors[field][0] || 'Invalid value.';
                                    if (!firstErrEl) firstErrEl = errEl;
                                }
                            });
                        });
                        if (firstErrEl && typeof firstErrEl.scrollIntoView === 'function') {
                            firstErrEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    } else {
                        regAlert.textContent = (res.data && (res.data.error || res.data.message)) || 'Could not create account. Please check your details.';
                        regAlert.style.display = 'block';
                    }
                })
                .catch(function () {
                    setButtonLoading(regSubmitBtn, false, 'Create Account', 'Creating account...');
                    resetModalTurnstile();
                    regAlert.textContent = 'Network error. Please try again.';
                    regAlert.style.display = 'block';
                });
            });
        });
    })();
</script>
