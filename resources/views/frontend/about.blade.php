@extends('component.main')
@section('content')

<!-- BG GLOW -->
<div class="fixed top-0 left-0 w-full h-full overflow-hidden pointer-events-none">

    <div class="absolute top-[-150px] left-[-100px] w-[500px] h-[500px] rounded-full bg-[#ff003c]/10 blur-[140px]"></div>

    <div class="absolute bottom-[-180px] right-[-100px] w-[500px] h-[500px] rounded-full bg-[#f2a71b]/10 blur-[140px]"></div>

</div>


<!-- HERO -->
<section class="relative overflow-hidden">

    <!-- BG -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(255,0,60,0.18),transparent_35%)]"></div>


    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-32">

        <div class="grid lg:grid-cols-2 gap-16 items-center">


            <!-- LEFT IMAGE -->
            <div class="relative max-w-[520px] mx-auto lg:mx-0">

                <!-- GLOW -->
                <div class="absolute inset-0 rounded-[36px] bg-[#ff003c]/10 blur-3xl scale-105"></div>

                <!-- IMAGE CARD -->
                <div class="relative overflow-hidden rounded-[36px] border border-white/10 bg-[#090909] shadow-[0_0_60px_rgba(255,0,60,0.08)]">

                    <img
                        src="{{ asset('assets/image/about.jpg') }}"
                        alt="Artist"
                        class="w-full h-full object-cover"
                    >

                    <!-- OVERLAY -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                </div>

            </div>


            <!-- RIGHT CONTENT -->
            <div>

                <!-- TAG -->
                <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full border border-[#2b2b2b] bg-white/[0.03] backdrop-blur-xl">

                    <div class="w-2.5 h-2.5 rounded-full bg-[#ff003c] animate-pulse"></div>

                    <span class="text-sm tracking-[0.18em] uppercase text-[#f2a71b] font-medium">
                        Artist Story
                    </span>

                </div>


                <!-- TITLE -->
                <div class="mt-8 leading-[0.9]">

                    <h2 class="text-5xl sm:text-6xl lg:text-7xl font-light tracking-[-0.04em]">

                        <span class="text-white">
                            The
                        </span>

                        <span class="text-[#f2a71b]">
                            Story
                        </span>

                    </h2>

                </div>


                <!-- LINE -->
                <div class="w-24 h-[4px] rounded-full bg-gradient-to-r from-[#f2a71b] to-[#ffb000] mt-8 shadow-[0_0_20px_rgba(242,167,27,0.4)]"></div>


                <!-- DESCRIPTION -->
                <div class="mt-10 space-y-8 text-[#c6c6c6] text-lg leading-10 max-w-2xl">

                    <p>

                        <span class="text-[#f2a71b] font-semibold">
                            Ravi Verma 'Aaftaab'
                        </span>

                        is an independent Indian music artist and songwriter weaving together the timeless traditions of

                        <span class="text-[#f2a71b]">
                            ghazal
                        </span>

                        and modern storytelling — across Hindi songs, rap, and emotional lyrical music.

                    </p>

                    <p>

                        Born from late-night verses and city echoes, his music is a quiet rebellion of feeling in a noisy world.
                        Every release is a page from a personal diary, set to melody.

                    </p>

                </div>


                <!-- MUSIC BARS -->
              <div class="flex items-end gap-[5px] mt-12 h-16">

    <span class="w-[5px] h-5 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1s ease-in-out infinite 0.1s;"></span>

    <span class="w-[5px] h-10 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.2s ease-in-out infinite 0.2s;"></span>

    <span class="w-[5px] h-14 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 0.9s ease-in-out infinite 0.3s;"></span>

    <span class="w-[5px] h-9 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.1s ease-in-out infinite 0.4s;"></span>

    <span class="w-[5px] h-12 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 0.8s ease-in-out infinite 0.5s;"></span>

    <span class="w-[5px] h-6 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.3s ease-in-out infinite 0.6s;"></span>

    <span class="w-[5px] h-4 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1s ease-in-out infinite 0.7s;"></span>

    <span class="w-[5px] h-7 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.4s ease-in-out infinite 0.8s;"></span>

    <span class="w-[5px] h-10 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.1s ease-in-out infinite 0.9s;"></span>

    <span class="w-[5px] h-5 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 0.9s ease-in-out infinite 1s;"></span>

    <span class="w-[5px] h-14 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.2s ease-in-out infinite 1.1s;"></span>

    <span class="w-[5px] h-6 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 0.8s ease-in-out infinite 1.2s;"></span>

    <span class="w-[5px] h-5 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1s ease-in-out infinite 1.3s;"></span>

    <span class="w-[5px] h-12 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.4s ease-in-out infinite 1.4s;"></span>

    <span class="w-[5px] h-11 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.1s ease-in-out infinite 1.5s;"></span>

    <span class="w-[5px] h-12 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 0.9s ease-in-out infinite 1.6s;"></span>

    <span class="w-[5px] h-12 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.3s ease-in-out infinite 1.7s;"></span>

    <span class="w-[5px] h-9 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1s ease-in-out infinite 1.8s;"></span>

    <span class="w-[5px] h-6 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.2s ease-in-out infinite 1.9s;"></span>

    <span class="w-[5px] h-12 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 0.8s ease-in-out infinite 2s;"></span>

    <span class="w-[5px] h-8 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.1s ease-in-out infinite 2.1s;"></span>

    <span class="w-[5px] h-10 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1.4s ease-in-out infinite 2.2s;"></span>

    <span class="w-[5px] h-5 rounded-full bg-[#f2a71b]"
          style="animation: musicBars 1s ease-in-out infinite 2.3s;"></span>

</div>

<style>
@keyframes musicBars {

    0%, 100% {
        transform: scaleY(1);
        opacity: 0.7;
    }

    50% {
        transform: scaleY(1.8);
        opacity: 1;
    }

}
</style>

            </div>

        </div>

    </div>

</section>


<!-- STATS -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 pb-24">

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">


        <!-- CARD -->
        <div class="group relative overflow-hidden rounded-[30px] border border-[#1f1f1f] bg-[#090909] p-8 hover:border-[#ff003c]/30 transition-all duration-500 hover:-translate-y-1">

            <div class="absolute inset-0 bg-[#ff003c]/0 group-hover:bg-[#ff003c]/5 transition duration-500"></div>

            <div class="relative z-10">

                <h3 class="text-4xl font-bold text-white">
                    2.4M
                </h3>

                <p class="mt-3 text-[#9d9d9d] uppercase tracking-[0.2em] text-xs">
                    Subscribers
                </p>

            </div>

        </div>


        <!-- CARD -->
        <div class="group relative overflow-hidden rounded-[30px] border border-[#1f1f1f] bg-[#090909] p-8 hover:border-[#ff003c]/30 transition-all duration-500 hover:-translate-y-1">

            <div class="absolute inset-0 bg-[#ff003c]/0 group-hover:bg-[#ff003c]/5 transition duration-500"></div>

            <div class="relative z-10">

                <h3 class="text-4xl font-bold text-white">
                    128M
                </h3>

                <p class="mt-3 text-[#9d9d9d] uppercase tracking-[0.2em] text-xs">
                    Total Streams
                </p>

            </div>

        </div>


        <!-- CARD -->
        <div class="group relative overflow-hidden rounded-[30px] border border-[#1f1f1f] bg-[#090909] p-8 hover:border-[#ff003c]/30 transition-all duration-500 hover:-translate-y-1">

            <div class="absolute inset-0 bg-[#ff003c]/0 group-hover:bg-[#ff003c]/5 transition duration-500"></div>

            <div class="relative z-10">

                <h3 class="text-4xl font-bold text-white">
                    42+
                </h3>

                <p class="mt-3 text-[#9d9d9d] uppercase tracking-[0.2em] text-xs">
                    Original Songs
                </p>

            </div>

        </div>


        <!-- CARD -->
        <div class="group relative overflow-hidden rounded-[30px] border border-[#1f1f1f] bg-[#090909] p-8 hover:border-[#ff003c]/30 transition-all duration-500 hover:-translate-y-1">

            <div class="absolute inset-0 bg-[#ff003c]/0 group-hover:bg-[#ff003c]/5 transition duration-500"></div>

            <div class="relative z-10">

                <h3 class="text-4xl font-bold text-white">
                    6+
                </h3>

                <p class="mt-3 text-[#9d9d9d] uppercase tracking-[0.2em] text-xs">
                    Years Journey
                </p>

            </div>

        </div>


    </div>

</section>


<!-- QUOTE SECTION -->
<section class="max-w-5xl mx-auto px-6 lg:px-8 pb-32">

    <div class="relative overflow-hidden rounded-[40px] border border-[#1f1f1f] bg-[#080808] p-10 sm:p-14 lg:p-20 text-center">

        <!-- GLOW -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(255,0,60,0.12),transparent_45%)]"></div>

        <!-- QUOTE -->
        <div class="relative z-10">

            <div class="text-[#f2a71b] text-7xl font-light leading-none">
                “
            </div>

            <p class="text-2xl sm:text-3xl lg:text-4xl leading-relaxed text-white font-light max-w-4xl mx-auto">

                Music is not just sound.
                It is memory, heartbreak,
                silence and hope — all breathing together.

            </p>

            <div class="mt-10">
<h3
    class="text-[32px] sm:text-4xl md:text-7xl lg:text-[68px] xl:text-[76px]"
    style="
        font-family: 'Allura', cursive;
        font-weight: 400;
        color: #ff1e3c;
        line-height: 1;
        letter-spacing: 1px;
        text-shadow: 0 0 18px rgba(255,30,60,0.25);
    "
>
    Aaftaab
</h3>
            </div>

        </div>

    </div>

</section>



@endsection