<!-- HEADER -->
<header class="fixed top-0 left-0 w-full z-50 border-b border-[#151515] bg-black/90 backdrop-blur-xl">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="h-16 lg:h-[72px] flex items-center justify-between">

            <!-- LOGO -->
            <a href="#"
               class="flex items-center gap-3 shrink-0">

                <!-- ICON -->
                <div class="relative flex items-center justify-center
                            w-9 h-9 sm:w-10 sm:h-10
                            rounded-full
                            bg-[#ff003c]
                            shadow-[0_0_25px_rgba(255,0,60,0.35)]">

                    <div class="absolute inset-0 rounded-full bg-[#ff003c]/30 blur-xl"></div>

                    <img
                        src="https://img.icons8.com/?size=100&id=Ueu354VuqKYS&format=png&color=FFFFFF"
                        alt="Music"
                        class="relative z-10 w-4 h-4 sm:w-5 sm:h-5 object-contain"
                    >

                </div>

                <!-- TEXT -->
                <h1 class="uppercase tracking-[0.18em]
                           text-[11px] sm:text-sm
                           font-bold whitespace-nowrap">

                    <span class="text-white">
                        RAVI
                    </span>

                    <span class="text-[#ffb000]">
                        AAFTAAB
                    </span>

                </h1>

            </a>


            <!-- DESKTOP MENU -->
            <nav class="hidden md:flex items-center gap-7 lg:gap-9
                        text-[13px] lg:text-sm
                        text-[#9b9b9b] font-medium">

                <a href="#"
                   class="hover:text-white transition duration-300">
                    Home
                </a>

                <a href="#"
                   class="hover:text-white transition duration-300">
                    Songs
                </a>

                <a href="#"
                   class="hover:text-white transition duration-300">
                    Videos
                </a>

                <a href="#"
                   class="hover:text-white transition duration-300">
                    Shorts
                </a>

                <a href="{{ route('frontend.about') }}"
                   class="hover:text-white transition duration-300">
                    About
                </a>

                <a href="#"
                   class="hover:text-white transition duration-300">
                    Contact
                </a>

            </nav>


            <!-- MOBILE MENU BUTTON -->
            <button
                id="mobile-menu-btn"
                class="md:hidden flex items-center justify-center
                       w-10 h-10
                       rounded-xl
                       border border-[#222]
                       bg-[#0b0b0b]
                       text-white
                       hover:border-[#ff003c]/40
                       transition duration-300">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16" />

                </svg>

            </button>

        </div>

    </div>


    <!-- MOBILE MENU -->
    <div id="mobile-menu"
         class="hidden md:hidden border-t border-[#151515] bg-black/95 backdrop-blur-xl">

        <nav class="flex flex-col px-6 py-5 text-sm text-[#b3b3b3]">

            <a href="#"
               class="py-3 border-b border-[#111] hover:text-white transition">
                Home
            </a>

            <a href="#"
               class="py-3 border-b border-[#111] hover:text-white transition">
                Songs
            </a>

            <a href="#"
               class="py-3 border-b border-[#111] hover:text-white transition">
                Videos
            </a>

            <a href="#"
               class="py-3 border-b border-[#111] hover:text-white transition">
                Shorts
            </a>

            <a href="#"
               class="py-3 border-b border-[#111] hover:text-white transition">
                About
            </a>

            <a href="#"
               class="py-3 hover:text-white transition">
                Contact
            </a>

        </nav>

    </div>

</header>


<!-- MOBILE MENU SCRIPT -->
<script>

    const mobileMenuBtn =
        document.getElementById('mobile-menu-btn');

    const mobileMenu =
        document.getElementById('mobile-menu');

    mobileMenuBtn.addEventListener('click', () => {

        mobileMenu.classList.toggle('hidden');

    });

</script>