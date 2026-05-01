<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">

    <!-- Primary Navigation -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left Side -->
            <div class="flex items-center">

                <!-- Text Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="text-xl font-bold text-blue-600 no-underline">
                        My Task App
                    </a>
                </div>

                <!-- Desktop Links -->
                <div class="hidden sm:flex sm:items-center sm:ms-10 space-x-6">

                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600 no-underline">
                        Home
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600 no-underline">
                            Dashboard
                        </a>
                    @endauth

                </div>
            </div>

            <!-- Right Side Desktop -->
            <div class="hidden sm:flex sm:items-center sm:space-x-4">

                @guest
                    <a href="{{ route('login') }}"
                       class="text-gray-700 hover:text-blue-600 no-underline">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded-md no-underline hover:bg-blue-700">
                        Signup
                    </a>
                @endguest

                @auth
                    <div class="relative">
                        <details class="group">
                            <summary class="list-none cursor-pointer text-gray-700 hover:text-blue-600">
                                {{ Auth::user()->name }}
                            </summary>

                            <div class="absolute right-0 mt-2 w-40 bg-white border rounded shadow-md z-50">

                                <a href="{{ route('profile.edit') }}"
                                   class="block px-4 py-2 text-gray-700 hover:bg-gray-100 no-underline">
                                    Profile
                                </a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        Logout
                                    </button>
                                </form>

                            </div>
                        </details>
                    </div>
                @endauth

            </div>

            <!-- Mobile Button -->
            <div class="sm:hidden flex items-center">
                <button @click="open = !open"
                        class="p-2 rounded-md text-gray-600 hover:bg-gray-100">
                    ☰
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="sm:hidden px-4 pb-4">

        <a href="{{ url('/') }}" class="block py-2 text-gray-700 no-underline">
            Home
        </a>

        @auth
            <a href="{{ route('dashboard') }}" class="block py-2 text-gray-700 no-underline">
                Dashboard
            </a>

            <a href="{{ route('profile.edit') }}" class="block py-2 text-gray-700 no-underline">
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block py-2 text-gray-700">
                    Logout
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="block py-2 text-gray-700 no-underline">
                Login
            </a>

            <a href="{{ route('register') }}" class="block py-2 text-gray-700 no-underline">
                Signup
            </a>
        @endguest

    </div>

</nav>