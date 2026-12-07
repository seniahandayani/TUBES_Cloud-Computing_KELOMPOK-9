<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        .bg-coffee-shop {
            background-image: url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }
        
        .glass-panel {
            background: rgba(30, 27, 27, 0.45);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
    </style>
</head>
<body class="bg-coffee-shop min-h-screen flex flex-col text-white relative">
    
    <div class="absolute inset-0 bg-black/50 z-0"></div>
    <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-black/90 to-transparent z-0"></div>

    <nav class="relative z-10 p-6 pt-8">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <a href="/" class="text-3xl font-extrabold tracking-tight text-white">BookMySeat</a>
        </div>
    </nav>

    <main class="relative z-10 flex-grow flex items-center justify-center p-4">
        
        <div class="w-full max-w-[900px] flex flex-col md:flex-row rounded-3xl overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.5)]">

            <div class="glass-panel w-full md:w-1/2 p-10 md:p-12 flex flex-col justify-between">
                <div>
                    <div class="flex items-center mb-4">
                        <h2 class="text-[28px] font-bold leading-snug tracking-wide">Let's Find<br>Your Seat</h2>
                        <i class="fas fa-mug-hot text-2xl ml-4 text-gray-200 mb-6"></i>
                    </div>
                    <div class="w-24 h-[2px] bg-white mb-8"></div>
                </div>

                <p class="text-[17px] text-gray-100 leading-relaxed mt-12 md:mt-24 font-medium pr-4">
                    Find nearby coffee shops, check table availability in real time, and reserve your favorite hangout spot easily with BookMySeat.
                </p>
            </div>

            <div class="bg-[#2A2626] w-full md:w-1/2 p-10 md:p-12 flex flex-col justify-center">
                
                <div class="text-center mb-8">
                    <i class="fab fa-pagelines text-4xl mb-4 text-white"></i> 
                    <h2 class="text-3xl font-bold mb-2 tracking-wide">Welcome Back!</h2>
                    <p class="text-gray-300 text-sm font-medium">Please log in your account.</p>
                </div>

                @if($errors->any())
                    <div class="bg-red-900/50 border border-red-500 text-red-200 text-sm p-3 rounded-lg mb-5 text-center">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="/login" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label for="email" class="block text-[15px] font-medium text-white mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="w-full bg-transparent border border-gray-500 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition placeholder-gray-400 text-sm"
                            placeholder="example@gmail.com" required>
                    </div>

                    <div>
                        <label for="password" class="block text-[15px] font-medium text-white mb-2">Password</label>
                        <input type="password" id="password" name="password"
                            class="w-full bg-transparent border border-gray-500 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition placeholder-gray-400 text-sm tracking-widest"
                            placeholder="* * * * * *" required>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <a href="#" class="text-sm text-gray-300 hover:text-white transition underline decoration-gray-400 underline-offset-4 font-medium">Forgot Password?</a>
                    </div>

                    <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-700"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-[#2A2626] text-gray-400">Atau masuk dengan</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="/auth/google" class="w-full flex items-center justify-center bg-[#1F1C1C] border border-gray-700 hover:bg-gray-800 text-white font-bold py-3 px-4 rounded-xl transition duration-200">
                            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5 mr-3">
                            Google
                        </a>
                    </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#413535] hover:bg-[#524444] text-white font-semibold py-3.5 rounded-xl transition duration-300 mt-4 shadow-md text-[15px]">
                        Login
                    </button>
                </form>

                <div class="text-center mt-8">
                    <p class="text-sm text-gray-300 font-medium">
                        Don't have an account? <a href="/register" class="text-white font-bold hover:underline underline-offset-2">Register here</a>
                    </p>
                </div>
            </div>

        </div>
    </main>
</body>
</html>