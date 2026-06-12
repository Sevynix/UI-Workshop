<x-account-layout title="Settings" active="settings" breadcrumb="Settings">
    
    @if(session('success'))
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 border border-green-200 flex items-center gap-3">
            <i class="ph-fill ph-check-circle text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 text-red-500 p-4 rounded-lg mb-6 border border-red-200">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Account Settings -->
    <form action="{{ route('account.settings.update') }}" method="POST" class="border border-gray-200 rounded-lg bg-white overflow-hidden mb-6">
        @csrf
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">Account Settings</h3>
        </div>
        <div class="p-6 flex flex-col gap-4">
            @php
                // Simple split of name
                $nameParts = explode(' ', $user->name, 2);
                $firstName = $nameParts[0];
                $lastName = $nameParts[1] ?? '';
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="col-span-1">
                    <label class="block text-sm text-gray-900 mb-1">First name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $firstName) }}" class="w-full border border-gray-300 rounded-md py-2.5 px-4 focus:ring-primary focus:border-primary text-sm" required>
                </div>

                <div class="col-span-1">
                    <label class="block text-sm text-gray-900 mb-1">Last name</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $lastName) }}" class="w-full border border-gray-300 rounded-md py-2.5 px-4 focus:ring-primary focus:border-primary text-sm">
                </div>

                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm text-gray-900 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border border-gray-300 rounded-md py-2.5 px-4 focus:ring-primary focus:border-primary text-sm" required>
                </div>
            </div>

            <div class="mt-2">
                <button type="submit" class="bg-primary hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-full transition text-sm cursor-pointer inline-block">
                    Save Changes
                </button>
            </div>
        </div>
    </form>

    <!-- Change Password -->
    <form action="{{ route('account.settings.update') }}" method="POST" class="border border-gray-200 rounded-lg bg-white overflow-hidden">
        @csrf
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">Change Password</h3>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            
            <div class="col-span-1 md:col-span-2 relative" x-data="{ show: false }">
                <label class="block text-sm text-gray-900 mb-1">Current Password</label>
                <input :type="show ? 'text' : 'password'" name="current_password" placeholder="Password" class="w-full border border-gray-300 rounded-md py-2.5 px-4 focus:ring-primary focus:border-primary text-sm pr-10">
                <button type="button" @click="show = !show" class="absolute right-4 bottom-2.5 text-gray-400 hover:text-gray-600 cursor-pointer">
                    <i x-show="!show" class="ph ph-eye text-lg"></i>
                    <i x-show="show" style="display: none;" class="ph ph-eye-slash text-lg"></i>
                </button>
            </div>

            <div class="col-span-1 relative" x-data="{ show: false }">
                <label class="block text-sm text-gray-900 mb-1">New Password</label>
                <input :type="show ? 'text' : 'password'" name="new_password" placeholder="Password" class="w-full border border-gray-300 rounded-md py-2.5 px-4 focus:ring-primary focus:border-primary text-sm pr-10">
                <button type="button" @click="show = !show" class="absolute right-4 bottom-2.5 text-gray-400 hover:text-gray-600 cursor-pointer">
                    <i x-show="!show" class="ph ph-eye text-lg"></i>
                    <i x-show="show" style="display: none;" class="ph ph-eye-slash text-lg"></i>
                </button>
            </div>

            <div class="col-span-1 relative" x-data="{ show: false }">
                <label class="block text-sm text-gray-900 mb-1">Confirm Password</label>
                <input :type="show ? 'text' : 'password'" name="new_password_confirmation" placeholder="Password" class="w-full border border-gray-300 rounded-md py-2.5 px-4 focus:ring-primary focus:border-primary text-sm pr-10">
                <button type="button" @click="show = !show" class="absolute right-4 bottom-2.5 text-gray-400 hover:text-gray-600 cursor-pointer">
                    <i x-show="!show" class="ph ph-eye text-lg"></i>
                    <i x-show="show" style="display: none;" class="ph ph-eye-slash text-lg"></i>
                </button>
            </div>

            <div class="col-span-1 md:col-span-2 mt-2">
                <button type="submit" class="bg-primary hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-full transition text-sm cursor-pointer inline-block">
                    Change Password
                </button>
            </div>
        </div>
    </form>

    <!-- Scroll Preservation Script -->
    <script>
        window.addEventListener('beforeunload', function() {
            sessionStorage.setItem('settingsScrollPos', window.scrollY);
        });

        window.addEventListener('DOMContentLoaded', function() {
            const scrollPos = sessionStorage.getItem('settingsScrollPos');
            if (scrollPos) {
                window.scrollTo(0, parseInt(scrollPos));
                sessionStorage.removeItem('settingsScrollPos');
            }
        });
    </script>

</x-account-layout>
