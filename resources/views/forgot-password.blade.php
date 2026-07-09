<x-layout title="Forgot Password - Mofe Coffee">
    
    <!-- Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-gray-300">Account</span>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">Forgot Password</span>
            </div>
        </div>
    </div>

    <!-- Forgot Password Form Section -->
    <section class="w-full py-20 lg:py-24 bg-gray-50 flex items-center justify-center min-h-[60vh]">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8 lg:p-12 w-full max-w-[500px]">
            
            <h1 class="text-3xl font-bold text-gray-900 text-center mb-4">Reset Password</h1>
            <p class="text-gray-600 text-center mb-8 text-sm">Enter your registered email address and your new password.</p>
            
            @if(session('status'))
                <div class="bg-green-50 text-green-600 text-sm p-4 rounded-md border border-green-200 mb-6 font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="flex flex-col gap-5">
                @csrf
                
                @if($errors->any())
                    <div class="bg-red-50 text-red-500 text-sm p-3 rounded-md border border-red-100">
                        {{ $errors->first() }}
                    </div>
                @endif
                
                <!-- Email -->
                <div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email Address" class="w-full border border-gray-300 rounded-md py-3 px-4 focus:ring-primary focus:border-primary text-sm text-gray-900" required>
                </div>
                
                <!-- Password -->
                <div class="relative" x-data="{ show: false }">
                    <input :type="show ? 'text' : 'password'" name="password" placeholder="New Password" class="w-full border border-gray-300 rounded-md py-3 px-4 focus:ring-primary focus:border-primary text-sm text-gray-900" required>
                    <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                        <i x-show="!show" class="ph ph-eye text-lg"></i>
                        <i x-show="show" style="display: none;" class="ph ph-eye-slash text-lg"></i>
                    </button>
                </div>
                
                <!-- Confirm Password -->
                <div class="relative" x-data="{ show: false }">
                    <input :type="show ? 'text' : 'password'" name="password_confirmation" placeholder="Confirm New Password" class="w-full border border-gray-300 rounded-md py-3 px-4 focus:ring-primary focus:border-primary text-sm text-gray-900" required>
                    <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                        <i x-show="!show" class="ph ph-eye text-lg"></i>
                        <i x-show="show" style="display: none;" class="ph ph-eye-slash text-lg"></i>
                    </button>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="w-full bg-primary hover:bg-red-700 transition text-white rounded-full font-bold py-3.5 shadow-md shadow-red-200 cursor-pointer mt-2">
                    Reset Password
                </button>
                
                <!-- Back Link -->
                <div class="text-center text-sm text-gray-600 mt-2">
                    Remember your password? <a href="{{ route('login') }}" class="font-bold text-gray-900 hover:text-primary transition">Login here</a>
                </div>

            </form>

        </div>
    </section>

</x-layout>
