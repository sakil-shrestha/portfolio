<header class="fixed top-0 left-0 w-full bg-white shadow-sm border-b z-50">
    <div class="max-w-7xl mx-auto px-6 md:px-10 flex justify-between items-center py-4">
        <!-- Logo -->
        <h1 class="text-xl font-bold text-gray-900">Portfolio</h1>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center space-x-8 text-gray-700 font-medium">
            <a href="#about" class="nav-link">About</a>
            <a href="#skills" class="nav-link">Skills</a>
            <a href="#experience" class="nav-link">Experience</a>
            <a href="#projects" class="nav-link">Projects</a>
            <a href="#education" class="nav-link">Education</a>
            <a href="#blog" class="nav-link">Blog</a>
            <a href="#contact" class="nav-link">Contact</a>

            <!-- Login Button -->
            @auth
            <a href="{{ route('login') }}"
                class="login-button ml-4 px-4 py-2 bg-black text-white rounded-full font-medium hover:bg-gray-800 transition-all duration-300">
                <i class="fa-solid fa-right-to-bracket mr-2"></i>Login
            </a>
            @else
            <a href="{{ route('register') }}"
                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                Register
            </a>
            @endauth

        </nav>

        <!-- Mobile Menu Button -->
        <button id="menu-btn"
            class="md:hidden text-gray-700 text-2xl focus:outline-none focus:ring-2 focus:ring-gray-400">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobile-menu"
        class="hidden md:hidden flex flex-col items-center bg-white border-t text-gray-700 font-medium space-y-4 py-6 shadow-md">
        <a href="#about" class="nav-link">About</a>
        <a href="#skills" class="nav-link">Skills</a>
        <a href="#experience" class="nav-link">Experience</a>
        <a href="#projects" class="nav-link">Projects</a>
        <a href="#education" class="nav-link">Education</a>
        <a href="#blog" class="nav-link">Blog</a>
        <a href="#contact" class="nav-link">Contact</a>


        <a href="/login"
            class="px-6 py-2 bg-black text-white rounded-full font-medium hover:bg-gray-800 transition-all duration-300">
            <i class="fa-solid fa-right-to-bracket mr-2"></i>Login
        </a>
    </div>
</header>
