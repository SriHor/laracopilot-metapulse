<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - Theater Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-white min-h-screen">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-lg w-full text-center">
            <div class="mb-8">
                <i class="fas fa-theater-masks text-8xl text-purple-400 mb-6"></i>
                <h1 class="text-9xl font-bold text-purple-600 mb-4">404</h1>
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Page Not Found</h2>
                <p class="text-xl text-gray-600 mb-8">The page you're looking for seems to have taken an intermission. Let's get you back to the main stage!</p>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl p-8 mb-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">What can you do?</h3>
                <div class="space-y-3 text-left">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span>Check the URL for typos</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span>Go back to the homepage</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span>Browse our current events</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        <span>Contact our support team</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/" class="gradient-bg text-white px-8 py-4 rounded-full font-semibold hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    <i class="fas fa-home mr-2"></i>Back to Home
                </a>
                <a href="/events" class="bg-white text-purple-600 px-8 py-4 rounded-full font-semibold border-2 border-purple-200 hover:bg-purple-50 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    <i class="fas fa-calendar-alt mr-2"></i>View Events
                </a>
            </div>
        </div>
    </div>
</body>
</html>