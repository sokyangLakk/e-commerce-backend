<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - PowerCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        .brand-icon {
            background: linear-gradient(135deg, #f472b6, #a78bfa);
        }
        .input-field {
            background: #fdf5ff;
            border: 0.5px solid #f0d6f5;
            transition: border-color 0.2s, background 0.2s;
        }
        .input-field:focus {
            border-color: #f472b6;
            background: #fff5fb;
            outline: none;
        }
        .btn-login {
            background: linear-gradient(135deg, #f472b6, #c084fc);
        }
        .btn-login:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-6 py-12"
      style="background: linear-gradient(135deg, #fdf6f0 0%, #fce8f3 50%, #f0faf4 100%);">

    <div class="w-full max-w-md">

        {{-- Login Card --}}
        <div class="bg-white rounded-3xl p-10 shadow-xl" style="border: 0.5px solid #f3d6f0;">

            {{-- Brand at top --}}
            <div class="flex items-center gap-3 justify-center mb-8">
                <div class="brand-icon w-14 h-14 rounded-2xl flex items-center justify-center text-3xl">
                    🌸
                </div>
                <span class="text-2xl font-medium" style="color:#4a2d4e;">PowerCare Admin</span>
            </div>

            {{-- Card Header --}}
            <h2 class="text-3xl font-medium text-center mb-1" style="color:#3b1f42;">Welcome back ✨</h2>
            <p class="text-base text-center mb-8" style="color:#c4a0cc;">Sign in to your PowerCare account</p>

            {{-- Errors --}}
            @if($errors->any())
                <div class="rounded-xl px-4 py-3 mb-6 text-sm" style="background:#fff0f6; border:1px solid #fecdd3; color:#e11d48;">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1.5" style="color:#7a5c85;">Email</label>
                    <div class="relative">
                        <i class="ti ti-mail absolute left-4 top-1/2 -translate-y-1/2 text-lg pointer-events-none" style="color:#d4a8da;"></i>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="sokyang@gmail.com"
                            required
                            class="input-field w-full rounded-xl pl-11 pr-4 py-4 text-base"
                            style="color:#3b1f42;"
                        >
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1.5" style="color:#7a5c85;">Password</label>
                    <div class="relative">
                        <i class="ti ti-lock absolute left-4 top-1/2 -translate-y-1/2 text-lg pointer-events-none" style="color:#d4a8da;"></i>
                        <input
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            class="input-field w-full rounded-xl pl-11 pr-4 py-4 text-base"
                            style="color:#3b1f42;"
                        >
                    </div>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="btn-login w-full py-4 rounded-xl text-base font-medium text-white cursor-pointer border-0"
                >
                    Sign in to dashboard
                </button>

            </form>

            {{-- Footer --}}
            <p class="text-center mt-6 text-sm" style="color:#e0c4e8;">
                PowerCare admin access only
            </p>

        </div>
    </div>

</body>
</html>
