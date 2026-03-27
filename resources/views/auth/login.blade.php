@extends('partials.layouts.master-auth')

@section('title', 'Sign In | SMT')

@section('css')
    @include('partials.head-css', ['auth' => 'layout-auth'])
@endsection

@section('content')

    <!-- START -->
    <div class="account-pages">
        <img src="{{ asset('assets/images/auth/auth_bg.jpeg') }}" alt="auth_bg" class="auth-bg light">
        <img src="{{ asset('assets/images/auth/auth_bg_dark.jpg') }}" alt="auth_bg_dark" class="auth-bg dark">
        <div class="container">
            <div class="justify-content-center row gy-0">

                <div class="col-lg-6 auth-banners">
                    <div class="bg-login card card-body m-0 h-100 border-0" style="background: linear-gradient(135deg, #1e1e3f 0%, #2d2d5a 50%, #1a3a5c 100%);">
                        <svg viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                        <!-- Background -->
                        <linearGradient id="bgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#1e1e3f;stop-opacity:1" />
                        <stop offset="50%" style="stop-color:#2d2d5a;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#1a3a5c;stop-opacity:1" />
                        </linearGradient>

                        <!-- Gradients -->
                        <linearGradient id="accent1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#6366f1;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#8b5cf6;stop-opacity:1" />
                        </linearGradient>

                        <linearGradient id="accent2" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#06b6d4;stop-opacity:1" />
                        </linearGradient>

                        <linearGradient id="accent3" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#f59e0b;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#ef4444;stop-opacity:1" />
                        </linearGradient>

                        <linearGradient id="accent4" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#06b6d4;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:1" />
                        </linearGradient>

                        <!-- Glass Effect -->
                        <filter id="glass" x="-50%" y="-50%" width="200%" height="200%">
                        <feGaussianBlur stdDeviation="2" result="blur"/>
                        <feMerge>
                        <feMergeNode in="blur"/>
                        <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                        </filter>

                        <!-- Glow -->
                        <filter id="modernGlow" x="-50%" y="-50%" width="200%" height="200%">
                        <feGaussianBlur stdDeviation="3" result="coloredBlur"/>
                        <feMerge>
                        <feMergeNode in="coloredBlur"/>
                        <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                        </filter>
                        </defs>

                        <!-- Background -->
                        <rect width="400" height="400" fill="url(#bgGrad)"/>

                        <!-- Title -->
                        <text x="200" y="40" font-family="system-ui, -apple-system, sans-serif" font-size="32" font-weight="700"
                        fill="url(#accent1)" text-anchor="middle" filter="url(#modernGlow)">
                        SMT
                        </text>
                        <text x="200" y="58" font-family="system-ui, -apple-system, sans-serif" font-size="11"
                        fill="#94a3b8" text-anchor="middle" letter-spacing="2">
                        SISTEM MANAJEMEN TERINTEGRASI
                        </text>

                        <!-- ISO 9001 -->
                        <g transform="translate(70, 110)">
                        <rect x="-35" y="-35" width="70" height="70" rx="16" fill="url(#accent1)" opacity="0.15" filter="url(#glass)"/>
                        <rect x="-30" y="-30" width="60" height="60" rx="12" fill="url(#accent1)" opacity="0.25"/>
                        <circle cx="0" cy="0" r="22" fill="url(#accent1)" filter="url(#modernGlow)">
                        <animate attributeName="opacity" values="1;0.8;1" dur="3s" repeatCount="indefinite"/>
                        </circle>
                        <path d="M-8,0 L-2,6 L10,-6" stroke="#fff" stroke-width="3.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <text x="0" y="38" font-family="system-ui, sans-serif" font-size="9" font-weight="600" fill="#fff" text-anchor="middle">ISO 9001</text>
                        </g>

                        <!-- ISO 14001 -->
                        <g transform="translate(330, 110)">
                        <rect x="-35" y="-35" width="70" height="70" rx="16" fill="url(#accent2)" opacity="0.15" filter="url(#glass)"/>
                        <rect x="-30" y="-30" width="60" height="60" rx="12" fill="url(#accent2)" opacity="0.25"/>
                        <circle cx="0" cy="0" r="22" fill="url(#accent2)" filter="url(#modernGlow)">
                        <animate attributeName="opacity" values="1;0.8;1" dur="3s" repeatCount="indefinite"/>
                        </circle>
                        <path d="M0,-18 Q8,-8 0,4 Q-8,-8 0,-18" fill="#fff" opacity="0.9"/>
                        <text x="0" y="38" font-family="system-ui, sans-serif" font-size="9" font-weight="600" fill="#fff" text-anchor="middle">ISO 14001</text>
                        </g>

                        <!-- ISO 45001 -->
                        <g transform="translate(70, 290)">
                        <rect x="-35" y="-35" width="70" height="70" rx="16" fill="url(#accent3)" opacity="0.15" filter="url(#glass)"/>
                        <rect x="-30" y="-30" width="60" height="60" rx="12" fill="url(#accent3)" opacity="0.25"/>
                        <circle cx="0" cy="0" r="22" fill="url(#accent3)" filter="url(#modernGlow)">
                        <animate attributeName="opacity" values="1;0.8;1" dur="3s" repeatCount="indefinite"/>
                        </circle>
                        <path d="M0,-16 L12,-8 L12,4 Q12,12 0,16 Q-12,12 -12,4 L-12,-8 Z" fill="#fff" opacity="0.9"/>
                        <text x="0" y="38" font-family="system-ui, sans-serif" font-size="9" font-weight="600" fill="#fff" text-anchor="middle">ISO 45001</text>
                        </g>

                        <!-- PDCA Cycle -->
                        <g transform="translate(330, 290)">
                        <rect x="-35" y="-35" width="70" height="70" rx="16" fill="url(#accent4)" opacity="0.15" filter="url(#glass)"/>
                        <rect x="-30" y="-30" width="60" height="60" rx="12" fill="url(#accent4)" opacity="0.25"/>
                        <circle cx="0" cy="0" r="22" fill="none" stroke="url(#accent4)" stroke-width="3" filter="url(#modernGlow)">
                        <animateTransform attributeName="transform" type="rotate" from="0 0 0" to="360 0 0" dur="8s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="0" cy="0" r="14" fill="url(#accent4)" opacity="0.3"/>
                        <text x="0" y="4" font-family="system-ui, sans-serif" font-size="10" font-weight="700" fill="#fff" text-anchor="middle">PDCA</text>
                        <text x="0" y="38" font-family="system-ui, sans-serif" font-size="9" font-weight="600" fill="#fff" text-anchor="middle">Cycle</text>
                        </g>

                        <!-- Connected Nodes -->
                        <g transform="translate(200, 200)">
                        <!-- Connection Lines -->
                        <line x1="-60" y1="-60" x2="60" y2="60" stroke="url(#accent1)" stroke-width="1.5" opacity="0.4"/>
                        <line x1="60" y1="-60" x2="-60" y2="60" stroke="url(#accent2)" stroke-width="1.5" opacity="0.4"/>
                        <line x1="-60" y1="-60" x2="60" y2="-60" stroke="url(#accent3)" stroke-width="1.5" opacity="0.3"/>
                        <line x1="-60" y1="60" x2="60" y2="60" stroke="url(#accent4)" stroke-width="1.5" opacity="0.3"/>

                        <!-- Corner Nodes -->
                        <circle cx="-60" cy="-60" r="8" fill="url(#accent1)" filter="url(#modernGlow)">
                        <animate attributeName="r" values="8;9;8" dur="2s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="60" cy="-60" r="8" fill="url(#accent2)" filter="url(#modernGlow)">
                        <animate attributeName="r" values="8;9;8" dur="2s" begin="0.5s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="-60" cy="60" r="8" fill="url(#accent3)" filter="url(#modernGlow)">
                        <animate attributeName="r" values="8;9;8" dur="2s" begin="1s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="60" cy="60" r="8" fill="url(#accent4)" filter="url(#modernGlow)">
                        <animate attributeName="r" values="8;9;8" dur="2s" begin="1.5s" repeatCount="indefinite"/>
                        </circle>

                        <!-- Center Hub -->
                        <circle cx="0" cy="0" r="20" fill="url(#accent1)" filter="url(#modernGlow)" opacity="0.9"/>
                        <circle cx="0" cy="0" r="14" fill="#1e1e3f"/>
                        <path d="M-4,0 L-1,4 L6,-5" stroke="#fff" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>

                        <!-- Orbiting Particles -->
                        <circle cx="0" cy="-28" r="3" fill="#fff" opacity="0.8">
                        <animateTransform attributeName="transform" type="rotate" from="0 0 0" to="360 0 0" dur="4s" repeatCount="indefinite"/>
                        </circle>
                        </g>

                        <!-- Floating Particles - Subtle Animation -->
                        <circle cx="50" cy="80" r="2" fill="#6366f1" opacity="0.5">
                        <animate attributeName="cy" values="80;70;80" dur="3s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="350" cy="320" r="2" fill="#10b981" opacity="0.5">
                        <animate attributeName="cy" values="320;310;320" dur="3s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="80" cy="350" r="1.5" fill="#f59e0b" opacity="0.4">
                        <animate attributeName="cx" values="80;90;80" dur="4s" repeatCount="indefinite"/>
                        </circle>
                        <circle cx="320" cy="50" r="1.5" fill="#06b6d4" opacity="0.4">
                        <animate attributeName="cx" values="320;310;320" dur="4s" repeatCount="indefinite"/>
                        </circle>
                        </svg>                        
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="auth-box card card-body m-0 h-100 border-0 justify-content-center">
                        <div class="mb-5 text-center d-flex justify-content-center gap-20">
                            <img height="50" alt="Logo" src="{{ asset('assets/images/plnndwarna.png') }}">
                            <img height="60" alt="Logo" src="{{ asset('assets/images/akujago2.png') }}">
                        </div>
                        <div class="mb-5 text-center"></div>
                        <div class="mb-5 text-center">
                            <h4 class="fw-normal">Welcome to <span class="fw-bold text-primary">SMT</span></h4>
                            <p class="text-muted mb-0">
                                <!-- Sistem Informasi Surat Perjalanan Dinas -->
                                Silahkan login menggunakan akun anda.
                            </p>
                        </div>
                        <form method="POST" action="{{ url('/login') }}" class="form-custom mt-10" id="formLogin">
                            @csrf

                            <div class="mb-5">
                                <label class="form-label" for="username">Username<span class="text-danger ms-1">*</span>
                                </label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username">
                            </div>

                            <div class="mb-5">
                                <label class="form-label" for="password">Password<span
                                        class="text-danger ms-1">*</span></label>
                                <div class="input-group">
                                    <input type="password" id="password" class="form-control" name="password"
                                        placeholder="Enter your password" data-visible="false">
                                    <a class="input-group-text bg-transparent toggle-password" href="javascript:;"
                                        data-target="password">
                                        <i class="ri-eye-off-line text-muted toggle-icon"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-sm-6">
                                    <div class="form-check form-check-sm d-flex align-items-center gap-2 mb-0">
                                        <input class="form-check-input" type="checkbox" value="remember-me"
                                            id="remember-me">
                                        <label class="form-check-label" for="remember-me">
                                            Remember me
                                        </label>
                                    </div>
                                </div>
                                <a href="auth-reset-password" class="col-sm-6 text-end">
                                    <span class="fs-14 text-muted">
                                        Forgot your password?
                                    </span>
                                </a>
                            </div>

                            <a href="index">
                                <button type="submit" class="btn btn-primary w-100">Login</button>

                                <!-- <button type="submit" class="btn btn-primary rounded-2 w-100 btn-loader">
                                    <span class="indicator-label">
                                        Sign In
                                    </span>
                                    <span class="indicator-progress flex gap-2 justify-content-center w-100">
                                        <span>Please Wait...</span>
                                        <i class="ri-loader-2-fill"></i>
                                    </span>
                                </button> -->
                            </a>
                            <!-- <div class="center-hr my-10 text-nowrap text-muted">Or with email</div>

                            <div class="d-flex flex-wrap align-items-center justify-content-center gap-2">
                                <button type="button" class="btn btn-outline-facebook icon-btn">
                                    <i class="ri-facebook-fill"></i>
                                </button>
                                <button type="button" class="btn btn-outline-google icon-btn">
                                    <i class="ri-google-fill"></i>
                                </button>
                                <button type="button" class="btn btn-outline-twitter icon-btn">
                                    <i class="ri-twitter-fill"></i>
                                </button>
                                <button type="button" class="btn btn-outline-instagram icon-btn">
                                    <i class="ri-instagram-fill"></i>
                                </button>
                            </div>
                            <p class="mb-0 mt-5 text-muted text-center">
                                Don't have an account ?
                                <a href="auth-signup" class="text-primary fw-medium text-decoraton-underline ms-1">
                                    Sign up
                                </a>
                            </p> -->
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('js')

    <!-- App js -->
    <script type="module" src="{{ asset('assets/js/app.js') }}"></script>
@endsection
