<x-layout title="Create Account - Mofe Coffee">
    
    <!-- Breadcrumb Header -->
    <div class="w-full bg-[#1A1A1A] text-white relative">
        <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ asset('images/random/Premium-Coffee-Beans.webp') }}')"></div>
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl relative z-10 py-12">
            <div class="flex items-center gap-2 text-gray-300 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-white transition"><i class="ph ph-house"></i></a>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-gray-300">Account</span>
                <i class="ph ph-caret-right text-xs"></i>
                <span class="text-primary font-semibold">Creat Account</span>
            </div>
        </div>
    </div>

    <!-- Sign Up Form Section -->
    <section class="w-full py-20 lg:py-24 bg-gray-50 flex items-center justify-center min-h-[60vh]">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-8 lg:p-12 w-full max-w-[500px]">
            
            <h1 class="text-3xl font-bold text-gray-900 text-center mb-8">Create Account</h1>
            
            <form action="{{ route('register.post') }}" method="POST" class="flex flex-col gap-5">
                @csrf
                
                @if($errors->any())
                    <div class="bg-red-50 text-red-500 text-sm p-3 rounded-md border border-red-100">
                        {{ $errors->first() }}
                    </div>
                @endif
                
                <!-- Email -->
                <div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="w-full border border-gray-300 rounded-md py-3 px-4 focus:ring-primary focus:border-primary text-sm text-gray-900" required>
                </div>
                
                <!-- Password -->
                <div class="relative" x-data="{ show: false }">
                    <input :type="show ? 'text' : 'password'" name="password" placeholder="Password" class="w-full border border-gray-300 rounded-md py-3 px-4 focus:ring-primary focus:border-primary text-sm text-gray-900" required>
                    <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                        <i x-show="!show" class="ph ph-eye text-lg"></i>
                        <i x-show="show" style="display: none;" class="ph ph-eye-slash text-lg"></i>
                    </button>
                </div>

                <!-- Confirm Password -->
                <div class="relative" x-data="{ show: false }">
                    <input :type="show ? 'text' : 'password'" name="password_confirmation" placeholder="Confirm Password" class="w-full border border-gray-300 rounded-md py-3 px-4 focus:ring-primary focus:border-primary text-sm text-gray-900" required>
                    <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                        <i x-show="!show" class="ph ph-eye text-lg"></i>
                        <i x-show="show" style="display: none;" class="ph ph-eye-slash text-lg"></i>
                    </button>
                </div>
                
                <!-- Accept Terms -->
                <div class="flex items-center text-sm mt-1 mb-2">
                    <label class="flex items-center gap-2 cursor-pointer group text-gray-600 hover:text-gray-900 transition">
                        <div class="relative flex items-center justify-center w-5 h-5">
                            <input type="checkbox" name="terms" class="peer appearance-none w-5 h-5 border border-gray-300 rounded focus:ring-primary checked:bg-primary checked:border-primary transition cursor-pointer" required>
                            <i class="ph-bold ph-check text-white absolute opacity-0 peer-checked:opacity-100 text-xs pointer-events-none"></i>
                        </div>
                        <span>Accept all terms & Conditions</span>
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="w-full bg-primary hover:bg-red-700 transition text-white rounded-full font-bold py-3.5 shadow-md shadow-red-200 cursor-pointer">
                    Create Account
                </button>
                
                <!-- Login Link -->
                <div class="text-center text-sm text-gray-600 mt-2">
                    Already have account <a href="{{ route('login') }}" class="font-bold text-gray-900 hover:text-primary transition">Login</a>
                </div>

            </form>

        </div>
    </section>

</x-layout>
