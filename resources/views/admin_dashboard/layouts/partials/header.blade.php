<header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm">
    <div class="flex items-center">
        <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
            </svg>
        </button>
    </div>

    <div class="flex items-center gap-4">
        <div x-data="{ dropdownOpen: false }" class="relative">
            <button @click="dropdownOpen = !dropdownOpen"
                class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 focus:outline-none">
                <span class="hidden md:block font-medium">Administrator</span>
                <img class="w-8 h-8 rounded-full border border-gray-300" src="https://ui-avatars.com/api/?name=Admin"
                    alt="Admin">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <div x-show="dropdownOpen" @click.away="dropdownOpen = false"
                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 z-50 border border-gray-100"
                style="display: none;">
                {{-- Ganti link profile di dropdown header admin --}}
                <a href="{{ route('admin.profile.edit') }}"
                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 transition">
                    Edit Profile Admin
                </a>

                {{-- Tombol Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
