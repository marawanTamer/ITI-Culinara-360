<!DOCTYPE html>
<html class="h-full" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Culinara OS - Create Account</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "outline": "#76777b",
                        "inverse-on-surface": "#f4f0ef",
                        "outline-variant": "#c7c6ca",
                        "on-primary-fixed": "#1b1b1c",
                        "on-tertiary": "#ffffff",
                        "secondary": "#555f70",
                        "on-error": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "primary-fixed-dim": "#c8c6c7",
                        "on-secondary": "#ffffff",
                        "on-secondary-fixed": "#121c2a",
                        "on-surface-variant": "#46474a",
                        "tertiary-container": "#1c1b19",
                        "on-error-container": "#93000a",
                        "surface-container-low": "#f7f3f2",
                        "background": "#fdf8f8",
                        "on-secondary-fixed-variant": "#3d4757",
                        "on-tertiary-container": "#868380",
                        "primary": "#000000",
                        "on-background": "#1c1b1b",
                        "primary-fixed": "#e5e2e3",
                        "surface-container": "#f1edec",
                        "secondary-container": "#d6e0f4",
                        "surface-container-highest": "#e5e2e1",
                        "on-primary-container": "#858384",
                        "surface-bright": "#fdf8f8",
                        "tertiary-fixed": "#e6e2de",
                        "on-primary": "#ffffff",
                        "on-secondary-container": "#596374",
                        "on-primary-fixed-variant": "#474647",
                        "error": "#ba1a1a",
                        "secondary-fixed-dim": "#bdc7db",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed-variant": "#484644",
                        "surface": "#fdf8f8",
                        "surface-dim": "#ddd9d9",
                        "tertiary": "#000000",
                        "inverse-surface": "#313030",
                        "on-tertiary-fixed": "#1c1b19",
                        "primary-container": "#1b1b1c",
                        "surface-tint": "#5f5e5f",
                        "on-surface": "#1c1b1b",
                        "secondary-fixed": "#d9e3f7",
                        "surface-container-high": "#ebe7e7",
                        "surface-variant": "#e5e2e1",
                        "inverse-primary": "#c8c6c7",
                        "tertiary-fixed-dim": "#cac6c2"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "unit": "8px",
                        "stack-sm": "8px",
                        "stack-lg": "24px",
                        "gutter": "24px",
                        "container-padding-mobile": "16px",
                        "container-padding-desktop": "32px",
                        "stack-md": "16px"
                    },
                    "fontFamily": {
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"],
                        "label-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-xl": ["Inter"],
                        "data-mono": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-md": ["20px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "headline-xl": ["36px", { "lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "data-mono": ["14px", { "lineHeight": "20px", "fontWeight": "500" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "headline-lg": ["28px", { "lineHeight": "36px", "letterSpacing": "-0.01em", "fontWeight": "600" }]
                    }
                }
            }
        }
    </script>
<style>
        .input-focus-teal:focus-within {
            border-color: #14B8A6 !important;
            box-shadow: 0 0 8px rgba(20, 184, 166, 0.3) !important;
        }
        
        /* Ambient Background */
        .ambient-bg {
            background: linear-gradient(135deg, #fdf8f8 0%, #f1edec 100%);
        }
    </style>
</head>
<body class="h-full bg-background font-body-md text-on-surface antialiased overflow-hidden">
<div class="flex h-screen w-full">
<!-- Left Side: Visual / Branding Area (Hidden on Mobile) -->
<div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-primary items-center justify-center">
<!-- Background Image -->
<div class="absolute inset-0 w-full h-full bg-cover bg-center opacity-40 mix-blend-luminosity" data-alt="A high-end, modern commercial kitchen in the background, bustling but highly organized." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC0uPN3g0TvRv5KDXzCP2u8KEUeFNE4RemZPmA-XejdHIY-0nJuTOYY2wq90HEipit44QtnSu7fHlK_XmAezi65oo3y6HDMOrCi8oWWOIuowTL_05ij7r98emBqcV_ccFLK3U7DQpdSmxCoFDxQKWK0xHtAI5keV5tesfcodEh18w1mSUb17VLGq6nmP0mEO21G4WyUAPW7lEVvVyOZtBnnAH67C1G33v63eHrLiBaGFgADkme34QqS')"></div>
<!-- Overlay Gradient -->
<div class="absolute inset-0 bg-gradient-to-t from-primary/90 to-primary/20"></div>
<!-- Value Proposition Content -->
<div class="relative z-10 max-w-lg px-gutter text-on-primary text-center">
<div class="inline-flex items-center justify-center p-4 bg-surface-container-lowest/10 backdrop-blur-md rounded-xl border border-outline-variant/20 mb-stack-lg shadow-lg">
<span class="material-symbols-outlined text-[48px] text-[#14B8A6]" style="font-variation-settings: 'FILL' 1;">restaurant</span>
</div>
<h2 class="font-headline-xl text-headline-xl text-on-primary mb-stack-md">Master the Kitchen.</h2>
<p class="font-body-lg text-body-lg text-outline-variant">Join Culinara OS and bring Epicurean Intelligence to your operations. Streamline staffing, master inventory, and elevate your entire enterprise.</p>
<!-- Trust Indicators -->
<div class="flex items-center justify-center gap-stack-lg mt-stack-lg pt-stack-lg border-t border-outline-variant/30">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[#14B8A6]">verified</span>
<span class="font-label-md text-label-md text-outline-variant uppercase">Enterprise Grade</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[#14B8A6]">bolt</span>
<span class="font-label-md text-label-md text-outline-variant uppercase">Lightning Fast</span>
</div>
</div>
</div>
<!-- Decorative Elements -->
<div class="absolute top-1/4 -left-20 w-64 h-64 bg-[#14B8A6] rounded-full blur-[100px] opacity-20"></div>
<div class="absolute bottom-1/4 -right-20 w-96 h-96 bg-[#ea580c] rounded-full blur-[120px] opacity-10"></div>
</div>
<!-- Right Side: Registration Form -->
<div class="flex-1 flex flex-col justify-center px-container-padding-mobile sm:px-container-padding-desktop lg:px-24 xl:px-32 relative bg-surface z-10 shadow-2xl">
<!-- Form Container -->
<div class="w-full max-w-[440px] mx-auto">
<!-- Logo & Header -->
<div class="w-full flex flex-col items-center mb-stack-lg">
<img alt="Burger Factory Logo" class="w-20 h-20 mb-stack-md rounded-xl shadow-sm" src="/images/logo.jpg"/>
<h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary text-center">Create Account</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-stack-sm text-center">Configure your admin profile for Burger Factory.</p>
</div>

<!-- Registration Form -->
<form method="POST" action="{{ route('register') }}" class="space-y-stack-md mt-8">
@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
<!-- First Name -->
<div class="relative group input-focus-teal transition-all duration-200 rounded-lg">
<label class="block font-label-md text-label-md text-on-surface-variant mb-1 uppercase tracking-wider" for="firstName">First Name</label>
<div class="relative flex items-center">
<span class="absolute left-3 text-outline material-symbols-outlined pointer-events-none group-focus-within:text-[#14B8A6] transition-colors">person</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface-container-lowest border @error('firstName') border-error @else border-outline-variant @enderror rounded-lg text-on-surface font-body-md placeholder-outline-variant focus:outline-none focus:ring-0 transition-shadow shadow-sm" id="firstName" name="firstName" value="{{ old('firstName') }}" placeholder="Jane" required autofocus type="text"/>
</div>
@error('firstName')
    <p class="text-error text-xs mt-1">{{ $message }}</p>
@enderror
</div>

<!-- Last Name -->
<div class="relative group input-focus-teal transition-all duration-200 rounded-lg">
<label class="block font-label-md text-label-md text-on-surface-variant mb-1 uppercase tracking-wider" for="lastName">Last Name</label>
<div class="relative flex items-center">
<input class="w-full px-4 py-3 bg-surface-container-lowest border @error('lastName') border-error @else border-outline-variant @enderror rounded-lg text-on-surface font-body-md placeholder-outline-variant focus:outline-none focus:ring-0 transition-shadow shadow-sm" id="lastName" name="lastName" value="{{ old('lastName') }}" placeholder="Doe" required type="text"/>
</div>
@error('lastName')
    <p class="text-error text-xs mt-1">{{ $message }}</p>
@enderror
</div>
</div>

<!-- Business Email -->
<div class="relative group input-focus-teal transition-all duration-200 rounded-lg">
<label class="block font-label-md text-label-md text-on-surface-variant mb-1 uppercase tracking-wider" for="email">Business Email</label>
<div class="relative flex items-center">
<span class="absolute left-3 text-outline material-symbols-outlined pointer-events-none group-focus-within:text-[#14B8A6] transition-colors">mail</span>
<input autocomplete="email" class="w-full pl-10 pr-4 py-3 bg-surface-container-lowest border @error('email') border-error @else border-outline-variant @enderror rounded-lg text-on-surface font-body-md placeholder-outline-variant focus:outline-none focus:ring-0 transition-shadow shadow-sm" id="email" name="email" value="{{ old('email') }}" placeholder="jane@restaurant.com" required type="email"/>
</div>
@error('email')
    <p class="text-error text-xs mt-1">{{ $message }}</p>
@enderror
</div>

<!-- Branch / Organization Name -->
<div class="relative group input-focus-teal transition-all duration-200 rounded-lg">
<label class="block font-label-md text-label-md text-on-surface-variant mb-1 uppercase tracking-wider" for="branch">Branch Name</label>
<div class="relative flex items-center">
<span class="absolute left-3 text-outline material-symbols-outlined pointer-events-none group-focus-within:text-[#14B8A6] transition-colors">domain</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface-container-lowest border @error('branch') border-error @else border-outline-variant @enderror rounded-lg text-on-surface font-body-md placeholder-outline-variant focus:outline-none focus:ring-0 transition-shadow shadow-sm" id="branch" name="branch" value="{{ old('branch') }}" placeholder="Main Downtown Kitchen" required type="text"/>
</div>
@error('branch')
    <p class="text-error text-xs mt-1">{{ $message }}</p>
@enderror
</div>

<!-- Password -->
<div class="relative group input-focus-teal transition-all duration-200 rounded-lg">
<label class="block font-label-md text-label-md text-on-surface-variant mb-1 uppercase tracking-wider" for="password">Password</label>
<div class="relative flex items-center">
<span class="absolute left-3 text-outline material-symbols-outlined pointer-events-none group-focus-within:text-[#14B8A6] transition-colors">lock</span>
<input class="w-full pl-10 pr-10 py-3 bg-surface-container-lowest border @error('password') border-error @else border-outline-variant @enderror rounded-lg text-on-surface font-body-md placeholder-outline-variant focus:outline-none focus:ring-0 transition-shadow shadow-sm" id="password" name="password" placeholder="••••••••" required type="password" autocomplete="new-password"/>
<button aria-label="Toggle password visibility" class="absolute right-3 text-outline hover:text-on-surface transition-colors focus:outline-none" type="button" onclick="const pw=document.getElementById('password'); if(pw.type==='password'){pw.type='text'; this.innerHTML='<span class=\'material-symbols-outlined text-[20px]\'>visibility_off</span>';}else{pw.type='password'; this.innerHTML='<span class=\'material-symbols-outlined text-[20px]\'>visibility</span>';}">
<span class="material-symbols-outlined">visibility</span>
</button>
</div>
@error('password')
    <p class="text-error text-xs mt-1">{{ $message }}</p>
@else
    <p class="mt-2 text-xs text-on-surface-variant font-body-md">Must be at least 8 characters long.</p>
@enderror
</div>

<!-- Confirm Password -->
<div class="relative group input-focus-teal transition-all duration-200 rounded-lg mt-stack-md">
<label class="block font-label-md text-label-md text-on-surface-variant mb-1 uppercase tracking-wider" for="password_confirmation">Confirm Password</label>
<div class="relative flex items-center">
<span class="absolute left-3 text-outline material-symbols-outlined pointer-events-none group-focus-within:text-[#14B8A6] transition-colors">lock</span>
<input class="w-full pl-10 pr-10 py-3 bg-surface-container-lowest border @error('password_confirmation') border-error @else border-outline-variant @enderror rounded-lg text-on-surface font-body-md placeholder-outline-variant focus:outline-none focus:ring-0 transition-shadow shadow-sm" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required type="password" autocomplete="new-password"/>
<button aria-label="Toggle password visibility" class="absolute right-3 text-outline hover:text-on-surface transition-colors focus:outline-none" type="button" onclick="const pw=document.getElementById('password_confirmation'); if(pw.type==='password'){pw.type='text'; this.innerHTML='<span class=\'material-symbols-outlined text-[20px]\'>visibility_off</span>';}else{pw.type='password'; this.innerHTML='<span class=\'material-symbols-outlined text-[20px]\'>visibility</span>';}">
<span class="material-symbols-outlined">visibility</span>
</button>
</div>
@error('password_confirmation')
    <p class="text-error text-xs mt-1">{{ $message }}</p>
@enderror
</div>

<!-- Terms Checkbox -->
<div class="flex items-start mt-4 group">
<div class="flex items-center h-5">
<input class="h-4 w-4 text-[#14B8A6] border-outline-variant rounded focus:ring-[#14B8A6] focus:ring-2 focus:ring-offset-1 bg-surface-container-lowest transition-colors cursor-pointer" id="terms" name="terms" required type="checkbox"/>
</div>
<div class="ml-3 text-sm">
<label class="font-body-md text-body-md text-on-surface-variant cursor-pointer group-hover:text-on-surface transition-colors" for="terms">
                                I agree to the <a class="font-medium text-[#14B8A6] hover:underline underline-offset-2" href="#">Terms of Service</a> and <a class="font-medium text-[#14B8A6] hover:underline underline-offset-2" href="#">Privacy Policy</a>.
                            </label>
</div>
</div>

<!-- Submit Button -->
<div class="pt-2">
<button class="w-full flex justify-center items-center gap-2 py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-label-md text-white bg-[#14B8A6] hover:bg-[#0f9687] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#14B8A6] transition-all transform active:scale-[0.98]" type="submit">
<span>Create Account</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</form>

<!-- Login Link -->
<div class="mt-8 text-center">
<p class="font-body-md text-body-md text-on-surface-variant">
                        Already have an account? 
                        <a class="font-semibold text-primary hover:text-[#14B8A6] transition-colors underline-offset-4 hover:underline" href="{{ route('login') }}">Log in</a>
</p>
</div>
</div>
<!-- Footer -->
<div class="absolute bottom-6 w-full text-center left-0 lg:text-left lg:left-8 lg:w-auto">
<p class="font-label-md text-[10px] text-outline-variant uppercase tracking-widest">© 2024 Culinara OS. Epicurean Intelligence.</p>
</div>
</div>
</div>
</body></html>