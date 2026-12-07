<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .bg-coffee-shop {
            background-image: url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-coffee-shop min-h-screen flex flex-col text-white relative">
    
    <div class="absolute inset-0 bg-black/70 z-0"></div>

    <nav class="relative z-10 p-6">
        <div class="max-w-7xl mx-auto">
            <a href="/" class="text-2xl font-bold tracking-tight">BookMySeat</a>
        </div>
    </nav>

    <main class="relative z-10 flex-grow flex items-center justify-center p-4">
        
        <div class="bg-[#242222] w-full max-w-2xl rounded-2xl shadow-2xl border border-gray-600/30 p-10 md:p-12">
            
            <div class="text-center mb-10">
                <i class="fab fa-pagelines text-4xl mb-4"></i> 
                <h2 class="text-3xl font-bold mb-2">Create an account</h2>
                <p class="text-gray-400 text-sm">Create an account to get started.</p>
            </div>

            @if($errors->any())
                <div class="bg-red-500/20 border border-red-500 text-red-300 text-sm p-4 rounded-lg mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/register" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Username</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="w-full bg-transparent border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gray-300 transition placeholder-gray-500"
                        placeholder="Enter Username" required>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="w-full bg-transparent border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gray-300 transition placeholder-gray-500"
                        placeholder="Enter Email address" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                        <input type="password" id="password" name="password"
                            class="w-full bg-transparent border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gray-300 transition placeholder-gray-500"
                            placeholder="Enter Password" required>
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Confirm password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="w-full bg-transparent border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-gray-300 transition placeholder-gray-500"
                            placeholder="Re-enter Password" required>
                    </div>
                </div>

                <div class="flex items-start mt-2">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox" required
                            class="w-4 h-4 bg-transparent border border-gray-600 rounded focus:ring-gray-500 focus:ring-offset-gray-800 accent-gray-500 cursor-pointer">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="text-gray-300 cursor-pointer">I agree to the <span class="font-bold text-white">terms and conditions</span></label>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-[#3d3333] hover:bg-[#4d4040] text-white font-semibold py-4 rounded-lg transition duration-300 mt-4 shadow-lg text-lg">
                    Register
                </button>
                
                <div class="text-center mt-6">
                    <p class="text-sm text-gray-400">
                        Already have an account? <a href="/login" class="text-white font-bold hover:underline underline-offset-2">Login here</a>
                    </p>
                </div>
            </form>
        </div>
    </main>
</body>
</html>