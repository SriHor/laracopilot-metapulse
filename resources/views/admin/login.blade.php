<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BusinessPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .login-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .glass-effect { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .btn-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); transition: all 0.3s ease; }
        .btn-gradient:hover { background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(59, 130, 246, 0.4); }
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
    </style>
</head>
<body class="login-gradient min-h-screen flex items-center justify-center p-4">
    <!-- Animated Background Elements -->
    <div class="absolute top-20 left-10 w-20 h-20 bg-white/10 rounded-full animate-float"></div>
    <div class="absolute top-40 right-20 w-16 h-16 bg-white/20 rounded-full animate-float" style="animation-delay: -2s;"></div>
    <div class="absolute bottom-20 left-20 w-24 h-24 bg-white/15 rounded-full animate-float" style="animation-delay: -4s;"></div>

    <div class="w-full max-w-md">
        <!-- Login Form -->
        <div class="glass-effect rounded-2xl p-8 shadow-2xl">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-shield text-2xl text-white"></i>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Admin Login</h1>
                <p class="text-white/80">Access your admin panel</p>
            </div>

            @if(session('error'))
                <div class="bg-red-500/20 border border-red-500/50 text-white px-4 py-3 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <form action="/admin/login" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-white/80 text-sm font-medium mb-2">Email Address</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/50 focus:outline-none focus:border-blue-400 focus:bg-white/20 transition-all duration-300">
                </div>

                <div>
                    <label class="block text-white/80 text-sm font-medium mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 bg-white/10 border border-white/30 rounded-lg text-white placeholder-white/50 focus:outline-none focus:border-blue-400 focus:bg-white/20 transition-all duration-300">
                </div>

                <button type="submit" class="btn-gradient w-full py-3 rounded-lg text-white font-semibold text-lg shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login to Admin Panel
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-white/20">
                <p class="text-white/80 text-sm text-center mb-4">Demo Credentials:</p>
                <div class="space-y-2 text-sm">
                    @foreach($credentials as $cred)
                    <div class="glass-effect rounded-lg p-3">
                        <div class="flex justify-between items-center text-white">
                            <span class="font-medium">{{ $cred['role'] === 'admin' ? '👑 Admin' : ($cred['role'] === 'manager' ? '👔 Manager' : '👨‍💼 Supervisor') }}</span>
                            <span class="text-white/80">{{ $cred['name'] }}</span>
                        </div>
                        <div class="text-white/70 text-xs mt-1">
                            <span class="mr-4">📧 {{ $cred['email'] }}</span>
                            <span>🔑 {{ $cred['password'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="text-center mt-6">
                <a href="{{ route('home') }}" class="text-white/80 hover:text-white text-sm transition-colors duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Website
                </a>
            </div>
        </div>
    </div>
</body>
</html>