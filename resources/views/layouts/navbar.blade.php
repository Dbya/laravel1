<nav class="bg-black shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="/">
                    <img class="h-12 w-12 rounded-full" src="{{ asset('images/dbya.png') }}" alt="Logo">
                </a>
            </div>

            <!-- Desktop Menu (Centered) -->
            <div class="hidden md:flex flex-1 justify-center space-x-10 items-center">
                <a href="#portfolio" class="text-white hover:text-blue-500 transition">Profile</a>
                <a href="#about" class="text-white hover:text-blue-500 transition">About</a>
                <a href="#content" class="text-white hover:text-blue-500 transition">Projects</a>
                <a href="#clients" class="text-white hover:text-blue-500 transition">Clients</a>
            </div>

            <!-- Call Button -->
            <div class="hidden md:flex">
                <a href="tel:+9779869408364" target="_blank"
                   class="ml-4 px-5 py-2 rounded-full text-white font-semibold
                          bg-gradient-to-r from-blue-600 to-purple-600
                          hover:from-purple-600 hover:to-blue-600
                          shadow-lg hover:shadow-xl transition-all duration-300">
                    Call
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center md:hidden">
                <button id="menuBtn" class="text-white focus:outline-none">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-black px-4 pb-4 space-y-2">
        <a href="#portfolio" class="block py-2 text-white hover:text-blue-500">Profile</a>
        <a href="#about" class="block py-2 text-white hover:text-blue-500">About</a>
        <a href="#content" class="block py-2 text-white hover:text-blue-500">Projects</a>
        <a href="#clients" class="block py-2 text-white hover:text-blue-500">Clients</a>
        <a href="tel:+9779869408364" target="_blank"
           class="block w-full text-center mt-2 px-5 py-2 rounded-full text-white font-semibold
                  bg-gradient-to-r from-blue-600 to-purple-600
                  hover:from-purple-600 hover:to-blue-600
                  shadow-lg hover:shadow-xl transition-all duration-300">
            Call
        </a>
    </div>
</nav>

<script>
    const menuBtn = document.getElementById("menuBtn");
    const mobileMenu = document.getElementById("mobileMenu");

    menuBtn.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden");
    });
</script>
