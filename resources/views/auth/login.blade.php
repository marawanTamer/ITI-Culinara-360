<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Burger Factory - Login</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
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
                      "tertiary-fixed-dim": "#cac6c2",
                      "teal-accent": "#14B8A6",
                      "orange-accent": "#F97316"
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
        .material-symbols-outlined {
          font-variation-settings:
          'FILL' 0,
          'wght' 400,
          'GRAD' 0,
          'opsz' 24
        }
        
        .input-glow:focus {
            box-shadow: 0 0 0 2px rgba(20, 184, 166, 0.3);
            border-color: #14B8A6;
        }

        .ai-glow {
            box-shadow: 0px 0px 8px rgba(20, 184, 166, 0.3);
        }
    </style>
</head>
<body class="bg-surface font-body-md text-on-surface h-screen w-screen overflow-hidden flex selection:bg-teal-accent selection:text-white">
<!-- Left Side: Hero Image -->
<div class="hidden lg:flex lg:w-1/2 relative bg-surface-variant flex-col justify-end p-container-padding-desktop">
<div class="absolute inset-0 z-0">
<div class="bg-cover bg-center w-full h-full" data-alt="A stunning, high-resolution close-up of a meticulously plated, modern culinary dish in a professional kitchen." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBefN5fJbrw26AB9uT93v3MP81kKuvgDHOh7gxTWdAK7T6RZjVQOCTZzAjUBumFfqGVIka2YwZ0RA-6sxESXgAZKFAXUuF8s3I1ZQY7m_erF2KwLJ10_RvCsx-FYRULSab8DnooGZ-BNe0i6EK7uVRMbk-x2L3eh_oUp1wxhWJO79VDZ1HfEjZ--h6aW49T2DX4cB9E0nuDASJE1JOVJI_RHNsqlEz3lcdmQzD_3mrwbmRovFaV0l60')"></div>
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-primary/20 to-transparent"></div>
</div>
<div class="relative z-10 text-white max-w-lg mb-stack-lg">
<h1 class="font-headline-xl text-headline-xl text-white mb-stack-sm drop-shadow-md">Precision in Every Course.</h1>
<p class="font-body-lg text-body-lg text-inverse-on-surface opacity-90">Burger Factory powers the world's most demanding kitchens, providing executive control and intelligent insights.</p>
</div>
</div>
<!-- Right Side: Login Form -->
<div class="w-full lg:w-1/2 flex items-center justify-center p-container-padding-mobile md:p-container-padding-desktop bg-surface">
<div class="w-full max-w-[440px] flex flex-col items-center">
<!-- Logo & Header -->
<div class="w-full flex flex-col items-center mb-stack-lg">
<img alt="Burger Factory Logo" class="w-20 h-20 mb-stack-md rounded-xl shadow-sm" src="/images/logo.jpg"/>
<h2 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary text-center">Login to Burger Factory</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-stack-sm text-center">Enter your credentials to access the admin console.</p>
</div>

<!-- Session Status -->
@if (session('status'))
    <div class="mb-4 font-medium text-sm text-teal-accent">
        {{ session('status') }}
    </div>
@endif

<!-- Form -->
<form method="POST" action="{{ route('login') }}" class="w-full bg-surface-container-lowest p-stack-lg rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow duration-300">
@csrf

<div class="mb-stack-md">
<label class="block font-label-md text-label-md text-on-surface-variant mb-unit uppercase tracking-wider" for="email">Email Address</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">mail</span>
<input class="w-full pl-10 pr-4 py-3 bg-surface border @error('email') border-error @else border-outline-variant @enderror rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline transition-all input-glow focus:outline-none" id="email" name="email" value="{{ old('email') }}" placeholder="chef@restaurant.com" required autofocus type="email"/>
</div>
@error('email')
    <p class="text-error text-xs mt-1">{{ $message }}</p>
@enderror
</div>

<div class="mb-stack-md">
<div class="flex justify-between items-center mb-unit">
<label class="block font-label-md text-label-md text-on-surface-variant uppercase tracking-wider" for="password">Password</label>
@if (Route::has('password.request'))
<a class="font-label-md text-label-md text-teal-accent hover:text-primary transition-colors" href="{{ route('password.request') }}">Forgot password?</a>
@endif
</div>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
<input class="w-full pl-10 pr-10 py-3 bg-surface border @error('password') border-error @else border-outline-variant @enderror rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline transition-all input-glow focus:outline-none" id="password" name="password" placeholder="••••••••" required type="password" autocomplete="current-password"/>
<button onclick="const pw=document.getElementById('password'); if(pw.type==='password'){pw.type='text'; this.innerHTML='<span class=\'material-symbols-outlined text-[20px]\'>visibility</span>';}else{pw.type='password'; this.innerHTML='<span class=\'material-symbols-outlined text-[20px]\'>visibility_off</span>';}" class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface focus:outline-none" type="button">
<span class="material-symbols-outlined text-[20px]">visibility_off</span>
</button>
</div>
@error('password')
    <p class="text-error text-xs mt-1">{{ $message }}</p>
@enderror
</div>

<div class="flex items-center mb-stack-lg">
<input class="h-4 w-4 rounded border-outline-variant text-teal-accent focus:ring-teal-accent bg-surface cursor-pointer" id="remember_me" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }}/>
<label class="ml-2 block font-body-md text-body-md text-on-surface-variant cursor-pointer" for="remember_me">
                        Remember me for 30 days
                    </label>
</div>
<button class="w-full flex justify-center items-center py-3 px-4 bg-primary text-white rounded-lg font-label-md text-label-md uppercase tracking-wider hover:bg-inverse-surface transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary shadow-sm hover:shadow-md" type="submit">
                    Login
                    <span class="material-symbols-outlined ml-2 text-[18px]">arrow_forward</span>
</button>
</form>
<!-- Footer Links -->
<div class="mt-stack-lg text-center">
<p class="font-body-md text-body-md text-on-surface-variant">
                    Don't have an account? 
                    <a class="font-body-md text-body-md text-teal-accent font-semibold hover:text-primary transition-colors" href="{{ route('register') }}">Request Access</a>
</p>
</div>
<!-- Trust Indicator / AI Highlight -->
<div class="mt-auto pt-stack-lg flex items-center justify-center gap-2 text-on-surface-variant opacity-70">
<span class="material-symbols-outlined text-[16px] text-teal-accent">verified_user</span>
<span class="font-label-md text-label-md">Secured by Epicurean Intelligence</span>
</div>
</div>
</div>
</body></html>