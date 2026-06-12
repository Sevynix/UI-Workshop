<footer class="w-full font-sans">
    <!-- Newsletter Section -->
    <div class="bg-gray-50 py-12 border-t border-gray-100">
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl flex flex-wrap lg:flex-nowrap justify-between items-center gap-8">
            <div class="max-w-md">
                <h3 class="text-2xl font-semibold text-gray-900 mb-2">Subscribe to our Newsletter</h3>
                <p class="text-sm text-gray-500 leading-relaxed">Get the latest updates on new seasonal coffee beans, brewing tips, and special promotions delivered straight to your inbox.</p>
            </div>
            
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-4 w-full lg:w-auto">
                <div class="flex-grow flex items-center border border-gray-200 rounded-full bg-white overflow-hidden w-full sm:w-80 lg:w-96">
                    <input type="email" placeholder="Your email address" class="flex-grow py-3 px-6 outline-none text-sm text-gray-700 w-full" />
                    <button class="bg-primary hover:bg-secondary transition text-white px-8 py-3 text-sm font-medium">
                        Subscribe
                    </button>
                </div>
                
                <div class="flex items-center gap-2 mt-4 sm:mt-0">
                    <a href="#" class="w-10 h-10 rounded-full bg-white hover:bg-primary hover:text-white text-gray-700 flex items-center justify-center transition">
                        <i class="ph ph-facebook-logo text-xl"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white hover:bg-primary hover:text-white text-gray-700 flex items-center justify-center transition">
                        <i class="ph ph-twitter-logo text-xl"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white hover:bg-primary hover:text-white text-gray-700 flex items-center justify-center transition">
                        <i class="ph ph-pinterest-logo text-xl"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white hover:bg-primary hover:text-white text-gray-700 flex items-center justify-center transition">
                        <i class="ph ph-instagram-logo text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer -->
    <div class="bg-[#1A1A1A] text-gray-300 py-16">
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            
            <!-- Brand Info -->
            <div class="lg:col-span-1 pr-4">
                <a href="{{ route('home') }}" class="inline-block mb-6">
                    <img src="{{ asset('images/logo.png') }}" alt="Mofe Coffee" class="h-10">
                </a>
                <p class="text-sm text-gray-400 mb-6 leading-relaxed">
                    We are passionate about sourcing the finest ethically grown coffee beans and roasting them to perfection. Experience the true taste of artisan coffee with Mofe.
                </p>
                <div class="flex items-center gap-2 text-sm">
                    <a href="tel:800123MOFE" class="whitespace-nowrap text-white hover:text-primary transition border-b border-primary pb-0.5">(800) 123-MOFE</a>
                    <span class="text-gray-500">or</span>
                    <a href="mailto:hello@mofecoffee.com" class="text-white hover:text-primary transition border-b border-primary pb-0.5">hello@mofecoffee.com</a>
                </div>
            </div>

            <!-- Links: Shop -->
            <div>
                <h4 class="text-white font-medium mb-6">Shop</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                    <li><a href="{{ route('menu') }}" class="hover:text-white transition">Our Menu</a></li>
                    <li><a href="{{ route('cart') }}" class="hover:text-white transition">Shopping Cart</a></li>
                    <li><a href="{{ route('checkout') }}" class="hover:text-white transition">Checkout</a></li>
                </ul>
            </div>

            <!-- Links: Information -->
            <div>
                <h4 class="text-white font-medium mb-6">Information</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">About Us</a></li>
                    <li><a href="{{ route('articles.index') }}" class="hover:text-white transition">Articles & Blog</a></li>
                </ul>
            </div>

            <!-- Links: My Account -->
            <div>
                <h4 class="text-white font-medium mb-6">My Account</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="{{ route('account.dashboard') }}" class="hover:text-white transition">Dashboard</a></li>
                    <li><a href="{{ route('account.orders') }}" class="hover:text-white transition">Order History</a></li>
                    <li><a href="{{ route('account.settings') }}" class="hover:text-white transition">Settings</a></li>
                </ul>
            </div>

        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="bg-[#1A1A1A] border-t border-[#333333] py-6">
        <div class="container mx-auto px-4 lg:px-8 max-w-7xl flex flex-wrap justify-between items-center gap-4 text-sm text-gray-400">
            <p>Mofe Coffee © 2026. All Rights Reserved.</p>
            <div class="flex items-center gap-2">
                <!-- Using placeholder icons for payments, or just text if icons unavailable -->
                <i class="ph ph-apple-logo text-2xl hover:text-white transition cursor-pointer"></i>
                <i class="ph ph-credit-card text-2xl hover:text-white transition cursor-pointer"></i>
                <!-- Real images could be used if they were in the assets, but I'll stick with phosphor for now to match the design's intent or I could just put generic secure payment text -->
                <span class="text-xs ml-2 flex items-center gap-1 border border-gray-600 rounded px-2 py-1"><i class="ph ph-lock-key"></i> Secure Payment</span>
            </div>
        </div>
    </div>
</footer>