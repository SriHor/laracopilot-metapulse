<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error - BusinessPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); }
        .glass-effect { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .btn-gradient { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); transition: all 0.3s ease; }
        .btn-gradient:hover { background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(59, 130, 246, 0.4); }
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        .pulse-red { animation: pulse-red 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse-red { 0%, 100% { opacity: 1; } 50% { opacity: .7; } }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <!-- Animated Background Elements -->
    <div class="absolute top-20 left-10 w-20 h-20 bg-white/10 rounded-full animate-float"></div>
    <div class="absolute top-40 right-20 w-16 h-16 bg-white/20 rounded-full animate-float" style="animation-delay: -2s;"></div>
    <div class="absolute bottom-20 left-20 w-24 h-24 bg-white/15 rounded-full animate-float" style="animation-delay: -4s;"></div>
    <div class="absolute bottom-40 right-10 w-18 h-18 bg-white/25 rounded-full animate-float" style="animation-delay: -1s;"></div>

    <div class="text-center max-w-lg">
        <div class="glass-effect rounded-3xl p-12 shadow-2xl">
            <!-- 500 Icon -->
            <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-8 pulse-red">
                <i class="fas fa-server text-4xl text-white"></i>
            </div>

            <!-- 500 Text -->
            <div class="mb-8">
                <h1 class="text-8xl md:text-9xl font-bold text-white opacity-90 mb-4">500</h1>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Server Error</h2>
                <p class="text-lg text-white/80 leading-relaxed">
                    Something went wrong on our end. Our technical team has been notified 
                    and is working to fix this issue as quickly as possible.
                </p>
            </div>

            <!-- Error Information -->
            <div class="glass-effect rounded-xl p-6 mb-8">
                <h3 class="text-xl font-semibold text-white mb-4">What happened?</h3>
                <div class="space-y-3 text-white/80 text-left">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle mr-3 text-blue-400 mt-1"></i>
                        <span>Our servers encountered an unexpected error</span>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-tools mr-3 text-yellow-400 mt-1"></i>
                        <span>Our technical team has been automatically notified</span>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-clock mr-3 text-green-400 mt-1"></i>
                        <span>We're working to resolve this issue quickly</span>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-shield-alt mr-3 text-purple-400 mt-1"></i>
                        <span>Your data is safe and secure</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/" class="btn-gradient px-8 py-3 rounded-xl text-white font-semibold text-lg shadow-lg">
                    <i class="fas fa-home mr-2"></i>Back to Home
                </a>
                <button onclick="location.reload()" class="glass-effect px-8 py-3 rounded-xl text-white font-semibold text-lg border-2 border-white/30 hover:bg-white/20 transition-all duration-300">
                    <i class="fas fa-redo mr-2"></i>Try Again
                </button>
            </div>

            <!-- Additional Help -->
            <div class="mt-8 pt-6 border-t border-white/20">
                <p class="text-white/70 text-sm mb-4">Need immediate assistance?</p>
                <div class="flex justify-center space-x-6">
                    <a href="mailto:support@businesspro.com" class="text-white/80 hover:text-white transition-colors duration-300">
                        <i class="fas fa-envelope mr-2"></i>Email Support
                    </a>
                    <a href="tel:+15551234567" class="text-white/80 hover:text-white transition-colors duration-300">
                        <i class="fas fa-phone mr-2"></i>Emergency Line
                    </a>
                </div>
            </div>

            <!-- Status Updates -->
            <div class="mt-6">
                <p class="text-white/60 text-xs">
                    For real-time status updates, visit our status page or follow us on social media
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-white/60 text-sm">© {{ date('Y') }} BusinessPro. All rights reserved.</p>
            <p class="text-white/50 text-xs mt-2">Made with ❤️ by LaraCopilot</p>
        </div>
    </div>

    <script>
        // Auto-refresh after 30 seconds
        setTimeout(function() {
            if (confirm('Would you like to try loading the page again?')) {
                location.reload();
            }
        }, 30000);
    </script>
</body>
</html>