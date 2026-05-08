@extends('component.main')
@section('content')

<!-- BACKGROUND -->
<div class="fixed inset-0 noise"></div>

<!-- HERO SECTION -->
<section class="relative overflow-hidden bg-black
                h-[520px]
                sm:h-[620px]
                md:h-[720px]
                lg:h-[700px]
                xl:h-[700px]">

    <!-- HERO IMAGE -->
    <img
        src="{{ asset('assets/image/hero-banner.jpg') }}"
        alt="Hero Banner"
        class="absolute inset-0
               w-full h-full
               object-cover
               object-center
               scale-[1.02]
               opacity-90"
    >

    <!-- TOP RED ATMOSPHERE -->
    <div class="absolute inset-0
                bg-[radial-gradient(circle_at_top,rgba(170,0,0,0.78),transparent_38%)]">
    </div>

    <!-- CENTER CINEMATIC GLOW -->
    <div class="absolute inset-0
                bg-[radial-gradient(circle_at_center,rgba(255,80,0,0.15),transparent_32%)]">
    </div>

    <!-- SIDE VIGNETTE -->
    <div class="absolute inset-y-0 left-0
                w-[22%]
                bg-gradient-to-r
                from-black
                via-black/80
                to-transparent">
    </div>

    <div class="absolute inset-y-0 right-0
                w-[22%]
                bg-gradient-to-l
                from-black
                via-black/80
                to-transparent">
    </div>

    <!-- TOP HEADER SHADOW -->
    <div class="absolute top-0 left-0
                w-full h-28
                bg-gradient-to-b
                from-black/80
                via-black/40
                to-transparent">
    </div>

    <!-- BOTTOM DARK FADE -->
    <div class="absolute bottom-0 left-0
                w-full
                h-[180px]
                sm:h-[220px]
                md:h-[260px]
                bg-gradient-to-t
                from-black
                via-black/95
                to-transparent">
    </div>

    <!-- SOFT OVERLAY -->
    <div class="absolute inset-0 bg-black/15"></div>

    <!-- PARTICLES -->
    <div class="absolute inset-0 pointer-events-none">

        <span class="absolute top-[18%] left-[38%]
                     w-2 h-2 rounded-full
                     bg-[#ffb000]
                     blur-[1px]
                     opacity-70">
        </span>

        <span class="absolute top-[26%] left-[45%]
                     w-1.5 h-1.5 rounded-full
                     bg-[#ff7a00]
                     opacity-80">
        </span>

        <span class="absolute top-[30%] right-[36%]
                     w-2 h-2 rounded-full
                     bg-[#ffb000]
                     blur-[2px]
                     opacity-70">
        </span>

        <span class="absolute top-[42%] right-[32%]
                     w-1 h-1 rounded-full
                     bg-[#ff4800]
                     opacity-80">
        </span>

        <span class="absolute top-[35%] left-[28%]
                     w-1.5 h-1.5 rounded-full
                     bg-[#ffb000]
                     opacity-70">
        </span>

    </div>

    <!-- CENTER GLOW -->
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">

        <div class="w-[280px]
                    sm:w-[360px]
                    md:w-[480px]
                    lg:w-[620px]

                    h-[280px]
                    sm:h-[360px]
                    md:h-[480px]
                    lg:h-[620px]

                    rounded-full
                    bg-[radial-gradient(circle,rgba(255,90,0,0.22),transparent_68%)]
                    blur-3xl
                    opacity-70">
        </div>

    </div>

    <!-- OPTIONAL NOISE TEXTURE -->
    <div class="absolute inset-0 opacity-[0.04]
                mix-blend-screen
                bg-[url('https://www.transparenttextures.com/patterns/asfalt-dark.png')]">
    </div>

</section>


<!-- PROFILE SECTION -->
<section class="relative z-30 -mt-32 sm:-mt-40 lg:-mt-52">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- MAIN FLEX -->
        <div class="flex flex-col lg:flex-row items-center lg:items-end gap-8 lg:gap-10">

            <!-- PROFILE IMAGE -->
            <div class="relative shrink-0">

                <!-- RED GLOW -->
                <div class="absolute
                            inset-0
                            rounded-full
                            bg-[#ff003c]/40
                            blur-3xl
                            scale-110">
                </div>

                <!-- PROFILE WRAPPER -->
                <div class="relative
                            w-32 h-32
                            sm:w-40 sm:h-40
                            md:w-48 md:h-48
                            lg:w-[220px] lg:h-[220px]
                            rounded-full
                            p-[4px]
                            bg-gradient-to-br
                            from-[#ff003c]
                            via-[#ff003c]
                            to-[#320008]
                            shadow-[0_0_70px_rgba(255,0,60,0.45)]">

                    <!-- INNER RING -->
                    <div class="w-full h-full rounded-full bg-black p-[3px]">

                        <img
                            src="{{ asset('assets/image/artist.png') }}"
                            alt="Artist"
                            class="w-full h-full rounded-full object-cover object-center"
                        >

                    </div>

                </div>

                <!-- LIGHT REFLECTION -->
                <div class="absolute
                            top-5 left-6
                            w-4 h-4
                            sm:w-5 sm:h-5
                            rounded-full
                            bg-white/70
                            blur-[2px]">
                </div>

            </div>

            <!-- RIGHT CONTENT -->
            <div class="flex-1 text-center lg:text-left">

                <!-- AUDIO BARS -->
                <div class="hidden sm:flex items-end justify-center lg:justify-start gap-[4px] h-14 mb-4 overflow-hidden">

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

                <!-- NAME -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3">
<h1
    class="text-[42px] sm:text-6xl md:text-7xl lg:text-[88px] xl:text-[96px]"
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
</h1>

                    <!-- VERIFIED -->
                    <img
                        src="https://img.icons8.com/?size=100&id=j3uTLpeUWUEV&format=png&color=FFF700"
                        alt="Verified"
                        class="w-7 h-7
                               lg:w-9 lg:h-9
                               mt-1 lg:mt-3
                               object-contain"
                    >

                </div>

                <!-- SUBTITLE -->
                <p class="mt-3
                          text-[#a4a4a4]
                          text-sm
                          sm:text-base
                          lg:text-xl
                          xl:text-2xl
                          font-light
                          max-w-3xl
                          leading-relaxed">

                    Original Hindi Songs, Ghazals, Rap & Emotional Music

                </p>

                <!-- STATS -->
                <div class="flex flex-wrap
                            justify-center lg:justify-start
                            gap-5 sm:gap-8
                            mt-6">

                    <div class="flex items-end gap-2">

                        <h3 class="text-[#f2a71b]
                                   text-2xl
                                   sm:text-3xl
                                   lg:text-4xl
                                   leading-none
                                   font-medium">

                            2.4M

                        </h3>

                        <p class="text-[#9d9d9d]
                                  text-sm
                                  mb-[4px]">

                            subscribers

                        </p>

                    </div>

                    <div class="flex items-end gap-2">

                        <h3 class="text-[#f2a71b]
                                   text-2xl
                                   sm:text-3xl
                                   lg:text-4xl
                                   leading-none
                                   font-medium">

                            128M

                        </h3>

                        <p class="text-[#9d9d9d]
                                  text-sm
                                  mb-[4px]">

                            total views

                        </p>

                    </div>

                    <div class="flex items-end gap-2">

                        <h3 class="text-[#f2a71b]
                                   text-2xl
                                   sm:text-3xl
                                   lg:text-4xl
                                   leading-none
                                   font-medium">

                            42

                        </h3>

                        <p class="text-[#9d9d9d]
                                  text-sm
                                  mb-[4px]">

                            songs

                        </p>

                    </div>

                </div>

                <!-- BUTTONS -->
                <div class="flex flex-wrap
                            justify-center lg:justify-start
                            gap-4
                            mt-8">

                    <!-- YOUTUBE -->
                    <a href="#"
                       class="h-12 sm:h-14
                              px-6 sm:px-8
                              rounded-full
                              bg-[#ff003c]
                              text-white
                              text-sm sm:text-base
                              font-semibold
                              flex items-center gap-3
                              shadow-[0_0_40px_rgba(255,0,60,0.45)]
                              hover:scale-105
                              transition-all duration-300">

                        <img
                            src="https://img.icons8.com/?size=100&id=15979&format=png&color=FFFFFF"
                            class="w-5 h-5 sm:w-6 sm:h-6"
                        >

                        Subscribe on YouTube

                    </a>

                    <!-- SPOTIFY -->
                    <a href="#"
                       class="h-12 sm:h-14
                              px-6 sm:px-8
                              rounded-full
                              border border-[#2b2b2b]
                              bg-[#0c0c0c]/90
                              backdrop-blur-xl
                              text-white
                              text-sm sm:text-base
                              font-medium
                              flex items-center gap-3
                              hover:border-[#f2a71b]
                              transition-all duration-300">

                        <img
                            src="https://img.icons8.com/?size=100&id=381&format=png&color=FFFFFF"
                            class="w-5 h-5 sm:w-6 sm:h-6"
                        >

                        Listen on Spotify

                    </a>

                    <!-- RELEASE -->
                    <a href="#"
                       class="h-12 sm:h-14
                              px-6 sm:px-8
                              rounded-full
                              border border-[#5a4300]
                              bg-[#120d00]/70
                              text-[#f2a71b]
                              text-sm sm:text-base
                              font-medium
                              flex items-center gap-3
                              hover:bg-[#1b1300]
                              transition-all duration-300">

                        <img
                            src="https://img.icons8.com/?size=100&id=1950&format=png&color=d39217"
                            class="w-5 h-5 sm:w-6 sm:h-6"
                        >

                        Latest Release

                    </a>

                    <!-- NOTIFY -->
                    <a href="#"
                       class="h-12 sm:h-14
                              px-6 sm:px-8
                              rounded-full
                              border border-[#2b2b2b]
                              bg-[#0c0c0c]/90
                              backdrop-blur-xl
                              text-white
                              text-sm sm:text-base
                              font-medium
                              flex items-center gap-3
                              hover:border-[#ff003c]
                              transition-all duration-300">

                        <img
                            src="https://img.icons8.com/?size=100&id=aXC32wqYD4It&format=png&color=FFFFFF"
                            class="w-5 h-5 sm:w-6 sm:h-6"
                        >

                        Notify Me

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FEATURED VIDEOS -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-32">

    <!-- HEADING -->
    <div class="mb-12">

        <h2 class="text-3xl sm:text-4xl font-semibold tracking-wide text-white">
            Featured Videos
        </h2>

        <p class="text-[#9d9d9d] mt-2 text-sm sm:text-base">
            Latest from the channel
        </p>

        <div class="w-20 h-[3px] bg-[#f2a71b] rounded-full mt-5"></div>

    </div>

    <!-- VIDEO GRID -->
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-8">

        <!-- CARD -->
       <div class="group">

    <!-- VIDEO CARD -->
    <div class="relative
                overflow-hidden
                rounded-[28px]
                border border-[#1e1e1e]
                bg-[#080808]
                transition-all duration-500
                hover:border-[#ff003c]/40
                hover:shadow-[0_0_40px_rgba(255,0,60,0.12)]">

        <!-- THUMB -->
        <div class="relative overflow-hidden aspect-video">

            <!-- IMAGE -->
            <img
                src="{{ asset('assets/image/rang-e-hina.jpeg') }}"
                alt="Video Thumbnail"
                class="w-full h-full
                       object-cover
                       group-hover:scale-110
                       transition-transform duration-700"
            >

            <!-- OVERLAY -->
            <div class="absolute inset-0
                        bg-gradient-to-t
                        from-black/70
                        via-black/20
                        to-transparent">
            </div>

            <!-- HOVER DARK -->
            <div class="absolute inset-0
                        bg-black/10
                        group-hover:bg-black/45
                        transition duration-500">
            </div>

            <!-- PLAY BUTTON -->
        <!-- PLAY BUTTON -->
<button
    onclick="openVideo('https://www.youtube.com/embed/vTzN4yCVkwk?autoplay=1')"
    class="absolute inset-0
           flex items-center justify-center
           opacity-0
           group-hover:opacity-100
           transition-all duration-500">

    <!-- BUTTON WRAPPER -->
    <div class="relative
                flex items-center justify-center
                w-16 h-16
                sm:w-20 sm:h-20">

        <!-- OUTER GLOW -->
        <div class="absolute inset-0
                    rounded-full
                    bg-[#ff003c]/40
                    blur-2xl
                    scale-125">
        </div>

        <!-- RING -->
        <div class="absolute inset-0
                    rounded-full
                    border border-white/20">
        </div>

        <!-- MAIN BUTTON -->
        <div class="relative
                    w-full h-full
                    rounded-full
                    bg-[#ff003c]
                    flex items-center justify-center
                    shadow-[0_0_50px_rgba(255,0,60,0.45)]
                    transition-all duration-300
                    group-hover:scale-110">

            <!-- ICON -->
            <img
                src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                alt="Play"
                class="w-5 h-5
                       sm:w-6 sm:h-6
                       ml-1
                       object-contain"
            >

        </div>

    </div>

</button>

            <!-- DURATION -->
            <div class="absolute bottom-4 right-4">

                <div class="px-2.5 py-1
                            rounded-md
                            bg-black/80
                            backdrop-blur-xl
                            border border-white/10
                            text-white
                            text-xs
                            font-medium">

                    4:12

                </div>

            </div>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="pt-5 px-1">

        <!-- TITLE -->
        <h3 class="text-white
                   text-lg
                   sm:text-xl
                   font-semibold
                   leading-snug
                   line-clamp-2
                   group-hover:text-[#f2a71b]
                   transition duration-300">

            Rang e Hina - Jab Dekhta Hoon Tere Rang e Hina Ke Haath | Ghazal | Romantic Song | Love Song 2026 ❤️

        </h3>

        <!-- META -->
        <div class="flex items-center gap-2 mt-3 text-[#9d9d9d] text-sm">

            <span>
                1.2M views
            </span>

            <span class="w-1 h-1 rounded-full bg-[#666]"></span>

            <span>
                6 hours ago
            </span>

        </div>

    </div>

</div>

        <!-- CARD -->
    <!-- VIDEO CARD -->
<div class="group">

    <!-- CARD -->
    <div class="relative
                overflow-hidden
                rounded-[28px]
                border border-[#1f1f1f]
                bg-[#090909]
                hover:border-[#ff003c]/30
                hover:shadow-[0_0_40px_rgba(255,0,60,0.12)]
                transition-all duration-500">

        <!-- THUMBNAIL -->
        <div class="relative aspect-video overflow-hidden">

            <!-- IMAGE -->
            <img
                src="{{ asset('assets/image/bekadar.jpeg') }}"
                alt="Bekadar Thumbnail"
                class="w-full h-full
                       object-cover
                       group-hover:scale-110
                       transition-transform duration-700"
            >

            <!-- DARK OVERLAY -->
            <div class="absolute inset-0
                        bg-gradient-to-t
                        from-black/70
                        via-black/10
                        to-transparent">
            </div>

            <!-- HOVER OVERLAY -->
            <div class="absolute inset-0
                        bg-black/10
                        group-hover:bg-black/45
                        transition duration-500">
            </div>

            <!-- PLAY BUTTON -->
            <button
                onclick="openVideo('https://www.youtube.com/embed/Ocmfo5uOflQ?autoplay=1')"
                class="absolute inset-0
                       flex items-center justify-center
                       opacity-0
                       group-hover:opacity-100
                       transition-all duration-500">

                <div class="w-16 h-16
                            sm:w-20 sm:h-20
                            rounded-full
                            bg-[#ff003c]
                            flex items-center justify-center
                            shadow-[0_0_50px_rgba(255,0,60,0.45)]
                            hover:scale-110
                            transition duration-300">

                    <img
                        src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                        alt="Play"
                        class="w-5 h-5 sm:w-6 sm:h-6 ml-1"
                    >

                </div>

            </button>

            <!-- DURATION -->
            <div class="absolute bottom-4 right-4">

                <div class="px-2.5 py-1
                            rounded-md
                            bg-black/80
                            backdrop-blur-xl
                            border border-white/10
                            text-white
                            text-xs
                            font-medium">

                    4:12

                </div>

            </div>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="pt-5 px-1">

        <!-- TITLE -->
        <h3 class="text-white
                   text-lg
                   sm:text-xl
                   font-semibold
                   leading-snug
                   line-clamp-2
                   group-hover:text-[#f2a71b]
                   transition duration-300">

            Bekadar - Bekadar Bewafa | Love Song | Sad Song | Broken Heart 💔

        </h3>

        <!-- META -->
        <div class="flex items-center gap-2 mt-3 text-[#9d9d9d] text-sm">

            <span>
                846K views
            </span>

            <span class="w-1 h-1 rounded-full bg-[#666]"></span>

            <span>
                1 month ago
            </span>

        </div>

    </div>

</div>


<!-- VIDEO POPUP -->
<div id="videoModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/90 backdrop-blur-sm p-4">

    <!-- CLOSE -->
    <button
        onclick="closeVideo()"
        class="absolute top-5 right-5
               w-12 h-12
               rounded-full
               bg-white/10
               text-white
               hover:bg-[#ff003c]
               transition">

        <i class="fa-solid fa-xmark text-xl"></i>

    </button>

    <!-- VIDEO -->
    <div class="relative w-full max-w-5xl">

        <div class="aspect-video
                    rounded-3xl
                    overflow-hidden
                    border border-[#2a2a2a]
                    shadow-[0_0_60px_rgba(255,0,60,0.15)]">

            <iframe
                id="videoFrame"
                class="w-full h-full"
                src=""
                title="YouTube Video Player"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>

        </div>

    </div>

</div>



        <!-- CARD -->
        <!-- VIDEO CARD -->
<div class="group">

    <!-- CARD -->
    <div class="relative
                overflow-hidden
                rounded-[28px]
                border border-[#1f1f1f]
                bg-[#090909]
                hover:border-[#ff003c]/30
                hover:shadow-[0_0_40px_rgba(255,0,60,0.12)]
                transition-all duration-500">

        <!-- THUMB -->
        <div class="relative aspect-video overflow-hidden">

            <!-- IMAGE -->
            <img
                src="{{ asset('assets/image/har-dafa.jpg') }}"
                alt="Har Dafaa"
                class="w-full h-full
                       object-cover
                       group-hover:scale-110
                       transition-transform duration-700"
            >

            <!-- CINEMATIC OVERLAY -->
            <div class="absolute inset-0
                        bg-gradient-to-t
                        from-black/75
                        via-black/15
                        to-transparent">
            </div>

            <!-- HOVER OVERLAY -->
            <div class="absolute inset-0
                        bg-black/10
                        group-hover:bg-black/45
                        transition duration-500">
            </div>

            <!-- PLAY BUTTON -->
            <button
                onclick="openVideo('https://www.youtube.com/embed/1FMe57VyUyw?autoplay=1')"
                class="absolute inset-0
                       flex items-center justify-center
                       opacity-0
                       group-hover:opacity-100
                       transition-all duration-500">

                <div class="w-16 h-16
                            sm:w-20 sm:h-20
                            rounded-full
                            bg-[#ff003c]
                            flex items-center justify-center
                            shadow-[0_0_50px_rgba(255,0,60,0.45)]
                            hover:scale-110
                            transition duration-300">

                    <img
                        src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                        alt="Play"
                        class="w-5 h-5 sm:w-6 sm:h-6 ml-1"
                    >

                </div>

            </button>

            <!-- DURATION -->
            <div class="absolute bottom-4 right-4">

                <div class="px-2.5 py-1
                            rounded-md
                            bg-black/80
                            backdrop-blur-xl
                            border border-white/10
                            text-white
                            text-xs
                            font-medium">

                    4:12

                </div>

            </div>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="pt-5 px-1">

        <!-- TITLE -->
        <h3 class="text-white
                   text-lg
                   sm:text-xl
                   font-semibold
                   leading-snug
                   line-clamp-2
                   group-hover:text-[#f2a71b]
                   transition duration-300">

            Har Dafaa - Seene Se Mere Nikal Jaata Hai | Love Vibes ❤️

        </h3>

        <!-- META -->
        <div class="flex items-center gap-2 mt-3 text-[#9d9d9d] text-sm">

            <span>
                523K views
            </span>

            <span class="w-1 h-1 rounded-full bg-[#666]"></span>

            <span>
                3 months ago
            </span>

        </div>

    </div>

</div>

    </div>

</section>

<!-- VIDEO POPUP -->
<div id="videoModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/90 backdrop-blur-sm p-4">

    <!-- CLOSE -->
    <button
        onclick="closeVideo()"
        class="absolute top-6 right-6 w-12 h-12 rounded-full bg-white/10 text-white hover:bg-[#ff003c] transition">

        <i class="fa-solid fa-xmark text-xl"></i>

    </button>

    <!-- VIDEO -->
    <div class="relative w-full max-w-5xl">

        <div class="aspect-video rounded-3xl overflow-hidden border border-[#2a2a2a] shadow-[0_0_60px_rgba(255,0,60,0.15)]">

            <iframe
                id="videoFrame"
                class="w-full h-full"
                src=""
                title="Video Player"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>

        </div>

    </div>

</div>



<!-- SHORTS SECTION -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-28">

    <!-- HEADER -->
    <div class="mb-12">

        <h2 class="text-3xl sm:text-4xl font-semibold tracking-wide text-white">
            Shorts
        </h2>

        <p class="text-[#8b8b8b] mt-2 text-sm sm:text-base">
            Quick hits from latest music moments
        </p>

        <div class="w-20 h-[3px] bg-[#f2a71b] rounded-full mt-5"></div>

    </div>

    <!-- SHORTS GRID -->
    <div class="grid
                grid-cols-2
                md:grid-cols-3
                lg:grid-cols-4
                gap-4 sm:gap-6">

        <!-- SHORT CARD -->
       <div class="group">

    <!-- CARD -->
    <div class="relative
                overflow-hidden
                rounded-[28px]
                border border-[#1f1f1f]
                bg-[#090909]
                transition-all duration-500
                hover:border-[#ff003c]/30
                hover:-translate-y-1
                hover:shadow-[0_15px_50px_rgba(255,0,60,0.12)]">

        <!-- IMAGE WRAPPER -->
        <div class="relative aspect-[9/16] overflow-hidden">

            <!-- IMAGE -->
            <img
                src="{{ asset('assets/image/short1.jpg') }}"
                alt="Short"
                class="w-full h-full
                       object-cover
                       object-center
                       transition-transform duration-700
                       group-hover:scale-110"
            >

            <!-- DARK OVERLAY -->
            <div class="absolute inset-0
                        bg-gradient-to-t
                        from-black/90
                        via-black/15
                        to-transparent">
            </div>

            <!-- HOVER OVERLAY -->
            <div class="absolute inset-0
                        bg-black/10
                        group-hover:bg-black/40
                        transition duration-500">
            </div>

                <!-- TOP TAGS -->
                    <div class="absolute top-4 left-4 right-4 flex items-center justify-between">

                            <!-- SHORT TAG -->
                            <div class="px-3 py-1
                                        rounded-full
                                        bg-black/70
                                        backdrop-blur-xl
                                        border border-white/10
                                        text-white
                                        text-[11px]
                                        font-medium
                                        uppercase
                                        tracking-wide">

                                Short

                            </div>

                            <!-- TRENDING TAG -->
                            <div class="px-3 py-1
                                        rounded-full
                                        bg-[#ff003c]/90
                                        backdrop-blur-xl
                                        text-white
                                        text-[11px]
                                        font-semibold
                                        tracking-wide
                                        shadow-[0_0_20px_rgba(255,0,60,0.25)]">

                                Trending

                            </div>

                    </div>

            <!-- PLAY BUTTON -->
            <button
                onclick="openShort('https://www.youtube.com/embed/jmpZpC0Mjqg?autoplay=1')"
                class="absolute inset-0
                       z-10
                       flex items-center justify-center
                       opacity-0
                       scale-95
                       group-hover:opacity-100
                       group-hover:scale-100
                       transition-all duration-300">

                <!-- BUTTON -->
                <div class="relative
                            flex items-center justify-center
                            w-14 h-14
                            sm:w-16 sm:h-16
                            md:w-[72px] md:h-[72px]">

                    <!-- GLOW -->
                    <div class="absolute
                                inset-0
                                rounded-full
                                bg-[#ff003c]/35
                                blur-2xl
                                scale-[1.4]">
                    </div>

                    <!-- GLASS -->
                    <div class="absolute
                                inset-0
                                rounded-full
                                border border-white/10
                                bg-white/[0.05]
                                backdrop-blur-xl">
                    </div>

                    <!-- MAIN BUTTON -->
                    <div class="relative
                                w-full h-full
                                rounded-full
                                bg-gradient-to-br
                                from-[#ff2558]
                                via-[#ff003c]
                                to-[#b3002d]
                                flex items-center justify-center
                                shadow-[0_12px_45px_rgba(255,0,60,0.45)]
                                group-hover:scale-110
                                transition-all duration-300">

                        <!-- INNER BORDER -->
                        <div class="absolute
                                    inset-[2px]
                                    rounded-full
                                    border border-white/10">
                        </div>

                        <!-- ICON -->
                        <img
                            src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                            alt="Play"
                            class="relative
                                   z-10
                                   w-4 h-4
                                   sm:w-5 sm:h-5
                                   md:w-6 md:h-6
                                   ml-[3px]
                                   object-contain"
                        >

                    </div>

                </div>

            </button>

            <!-- CATEGORY TAGS -->
            <div class="absolute bottom-20 left-4 right-4 z-20">

                <div class="flex flex-wrap gap-2">

                    <!-- LOVE -->
                    <span class="px-2.5 py-1
                                 rounded-full
                                 bg-black/60
                                 backdrop-blur-xl
                                 border border-white/10
                                 text-white/80
                                 text-[10px]
                                 uppercase
                                 tracking-wide">

                        Love Song

                    </span>

                    <!-- HINDI -->
                    <span class="px-2.5 py-1
                                 rounded-full
                                 bg-black/60
                                 backdrop-blur-xl
                                 border border-white/10
                                 text-white/80
                                 text-[10px]
                                 uppercase
                                 tracking-wide">

                        Hindi

                    </span>

                    <!-- VIRAL -->
                    <span class="px-2.5 py-1
                                 rounded-full
                                 bg-[#f2a71b]/15
                                 border border-[#f2a71b]/20
                                 text-[#f2a71b]
                                 text-[10px]
                                 uppercase
                                 tracking-wide">

                        Viral

                    </span>

                </div>

            </div>

            <!-- BOTTOM META -->
            <div class="absolute bottom-4 left-4 right-4 z-20">

                <div class="flex items-center justify-between">

                    <!-- VIEWS -->
                    <span class="text-white text-sm font-medium">
                        1.2M views
                    </span>

                    <!-- TIME -->
                    <span class="text-[#d0d0d0] text-xs">
                        6 hours ago
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

       <!-- SHORT CARD -->
        <div class="group">

            <div class="relative
                        overflow-hidden
                        rounded-[28px]
                        border border-[#1f1f1f]
                        bg-[#090909]
                        transition-all duration-500
                        hover:border-[#ff003c]/30
                        hover:-translate-y-1
                        hover:shadow-[0_15px_50px_rgba(255,0,60,0.12)]">

                <!-- IMAGE WRAPPER -->
                <div class="relative aspect-[9/16] overflow-hidden">

                    <!-- IMAGE -->
                    <img
                        src="{{ asset('assets/image/short2.jpg') }}"
                        alt="Short"
                        class="w-full h-full
                            object-cover
                            object-center
                            transition-transform duration-700
                            group-hover:scale-110"
                    >

                    <!-- DARK OVERLAY -->
                    <div class="absolute inset-0
                                bg-gradient-to-t
                                from-black/90
                                via-black/20
                                to-transparent">
                    </div>

                    <!-- HOVER OVERLAY -->
                    <div class="absolute inset-0
                                bg-black/10
                                group-hover:bg-black/40
                                transition duration-500">
                    </div>

                    <!-- TOP TAGS -->
                    <div class="absolute top-4 left-4 right-4 flex items-center justify-between">

                            <!-- SHORT TAG -->
                            <div class="px-3 py-1
                                        rounded-full
                                        bg-black/70
                                        backdrop-blur-xl
                                        border border-white/10
                                        text-white
                                        text-[11px]
                                        font-medium
                                        uppercase
                                        tracking-wide">

                                Short

                            </div>

                            <!-- TRENDING TAG -->
                            <div class="px-3 py-1
                                        rounded-full
                                        bg-[#ff003c]/90
                                        backdrop-blur-xl
                                        text-white
                                        text-[11px]
                                        font-semibold
                                        tracking-wide
                                        shadow-[0_0_20px_rgba(255,0,60,0.25)]">

                                Trending

                            </div>

                    </div>

                    <!-- PLAY BUTTON -->
                    <button
                        onclick="openShort('https://www.youtube.com/embed/shrGIXDTpj0?autoplay=1')"
                        class="absolute inset-0
                            flex items-center justify-center
                            opacity-0
                            scale-95
                            group-hover:opacity-100
                            group-hover:scale-100
                            transition-all duration-300">

                        <!-- BUTTON -->
                        <div class="relative
                                    flex items-center justify-center
                                    w-14 h-14
                                    sm:w-16 sm:h-16
                                    md:w-[72px] md:h-[72px]">

                            <!-- GLOW -->
                            <div class="absolute
                                        inset-0
                                        rounded-full
                                        bg-[#ff003c]/35
                                        blur-2xl
                                        scale-[1.4]">
                            </div>

                            <!-- GLASS -->
                            <div class="absolute
                                        inset-0
                                        rounded-full
                                        border border-white/10
                                        bg-white/[0.05]
                                        backdrop-blur-xl">
                            </div>

                            <!-- BUTTON -->
                            <div class="relative
                                        w-full h-full
                                        rounded-full
                                        bg-gradient-to-br
                                        from-[#ff2558]
                                        via-[#ff003c]
                                        to-[#b3002d]
                                        flex items-center justify-center
                                        shadow-[0_12px_45px_rgba(255,0,60,0.45)]
                                        group-hover:scale-110
                                        transition-all duration-300">

                                <!-- INNER BORDER -->
                                <div class="absolute
                                            inset-[2px]
                                            rounded-full
                                            border border-white/10">
                                </div>

                                <!-- ICON -->
                                <img
                                    src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                                    alt="Play"
                                    class="relative
                                        z-10
                                        w-4 h-4
                                        sm:w-5 sm:h-5
                                        md:w-6 md:h-6
                                        ml-[3px]
                                        object-contain"
                                >

                            </div>

                        </div>

                    </button>

                    <!-- BOTTOM CONTENT -->
                    <div class="absolute bottom-4 left-4 right-4">

                        <!-- TITLE -->
                        <h3 class="text-white
                                text-sm
                                sm:text-base
                                font-semibold
                                leading-snug
                                line-clamp-2">

                            Emotional Love Vibes ❤️

                        </h3>

                        <!-- META -->
                        <div class="flex items-center gap-2 mt-2">

                            <span class="text-white/90 text-xs sm:text-sm">
                                2.4M views
                            </span>

                            <span class="w-1 h-1 rounded-full bg-white/40"></span>

                            <span class="text-white/70 text-xs sm:text-sm">
                                6 hours ago
                            </span>

                        </div>

                        <!-- CATEGORY TAGS -->
                        <div class="flex flex-wrap gap-2 mt-3">

                            <span class="px-2.5 py-1
                                        rounded-full
                                        bg-white/10
                                        backdrop-blur-xl
                                        border border-white/10
                                        text-white/80
                                        text-[10px]
                                        uppercase tracking-wide">

                                Love Song

                            </span>

                            <span class="px-2.5 py-1
                                        rounded-full
                                        bg-white/10
                                        backdrop-blur-xl
                                        border border-white/10
                                        text-white/80
                                        text-[10px]
                                        uppercase tracking-wide">

                                Hindi

                            </span>

                            <span class="px-2.5 py-1
                                        rounded-full
                                        bg-[#f2a71b]/15
                                        border border-[#f2a71b]/20
                                        text-[#f2a71b]
                                        text-[10px]
                                        uppercase tracking-wide">

                                Viral

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- SHORT CARD -->
        <div class="group">

            <!-- CARD -->
            <div class="relative
                        overflow-hidden
                        rounded-[28px]
                        border border-[#1f1f1f]
                        bg-[#090909]
                        transition-all duration-500
                        hover:border-[#ff003c]/30
                        hover:-translate-y-1
                        hover:shadow-[0_15px_50px_rgba(255,0,60,0.12)]">

                <!-- IMAGE WRAPPER -->
                <div class="relative aspect-[9/16] overflow-hidden">

                    <!-- IMAGE -->
                    <img
                        src="{{ asset('assets/image/short3.jpg') }}"
                        alt="Short"
                        class="w-full h-full
                               object-cover
                               object-center
                               transition-transform duration-700
                               group-hover:scale-110"
                    >

                    <!-- DARK OVERLAY -->
                    <div class="absolute inset-0
                                bg-gradient-to-t
                                from-black/85
                                via-black/15
                                to-transparent">
                    </div>

                    <!-- HOVER OVERLAY -->
                    <div class="absolute inset-0
                                bg-black/10
                                group-hover:bg-black/40
                                transition duration-500">
                    </div>

                    <!-- PLAY BUTTON -->
                  
                        <button
                            onclick="openShort('https://www.youtube.com/embed/ovqI28AHjIA?autoplay=1')"
                            class="absolute inset-0
                                flex items-center justify-center
                                opacity-0
                                scale-95
                                group-hover:opacity-100
                                group-hover:scale-100
                                transition-all duration-300">

                            <!-- BUTTON CONTAINER -->
                            <div class="relative
                                        flex items-center justify-center
                                        w-14 h-14
                                        sm:w-16 sm:h-16
                                        md:w-[74px] md:h-[74px]">

                                <!-- OUTER GLOW -->
                                <div class="absolute
                                            inset-0
                                            rounded-full
                                            bg-[#ff003c]/35
                                            blur-2xl
                                            scale-[1.45]">
                                </div>

                                <!-- GLASS LAYER -->
                                <div class="absolute
                                            inset-0
                                            rounded-full
                                            border border-white/10
                                            bg-white/[0.05]
                                            backdrop-blur-xl">
                                </div>

                                <!-- MAIN BUTTON -->
                                <div class="relative
                                            w-full h-full
                                            rounded-full
                                            bg-gradient-to-br
                                            from-[#ff2558]
                                            via-[#ff003c]
                                            to-[#b3002d]
                                            flex items-center justify-center
                                            shadow-[0_12px_45px_rgba(255,0,60,0.45)]
                                            group-hover:scale-110
                                            transition-all duration-300">

                                    <!-- INNER BORDER -->
                                    <div class="absolute
                                                inset-[2px]
                                                rounded-full
                                                border border-white/10">
                                    </div>

                                    <!-- PLAY ICON -->
                                    <img
                                        src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                                        alt="Play"
                                        class="relative
                                            z-10
                                            w-4 h-4
                                            sm:w-5 sm:h-5
                                            md:w-6 md:h-6
                                            ml-[3px]
                                            object-contain"
                                    >

                                </div>

                            </div>

                        </button>

                    <!-- TOP LABEL -->
                    <div class="absolute top-4 left-4">

                        <div class="px-3 py-1
                                    rounded-full
                                    bg-black/70
                                    backdrop-blur-xl
                                    border border-white/10
                                    text-white
                                    text-[11px]
                                    font-medium
                                    uppercase
                                    tracking-wide">

                            Short

                        </div>

                    </div>

                    <!-- BOTTOM META -->
                    <div class="absolute bottom-4 left-4 right-4">

                        <div class="flex items-center justify-between">

                            <span class="text-white text-sm font-medium">
                                1.2M views
                            </span>

                            <span class="text-[#d0d0d0] text-xs">
                                6 hours ago
                            </span>

                        </div>

                    </div>

                </div>

            </div>
            

        </div>

        <!-- SHORT CARD -->
        <div class="group">

            <!-- CARD -->
            <div class="relative
                        overflow-hidden
                        rounded-[28px]
                        border border-[#1f1f1f]
                        bg-[#090909]
                        transition-all duration-500
                        hover:border-[#ff003c]/30
                        hover:-translate-y-1
                        hover:shadow-[0_15px_50px_rgba(255,0,60,0.12)]">

                <!-- IMAGE WRAPPER -->
                <div class="relative aspect-[9/16] overflow-hidden">

                    <!-- IMAGE -->
                    <img
                        src="{{ asset('assets/image/short4.jpg') }}"
                        alt="Short"
                        class="w-full h-full
                               object-cover
                               object-center
                               transition-transform duration-700
                               group-hover:scale-110"
                    >

                    <!-- DARK OVERLAY -->
                    <div class="absolute inset-0
                                bg-gradient-to-t
                                from-black/85
                                via-black/15
                                to-transparent">
                    </div>

                    <!-- HOVER OVERLAY -->
                    <div class="absolute inset-0
                                bg-black/10
                                group-hover:bg-black/40
                                transition duration-500">
                    </div>

                    <!-- PLAY BUTTON -->
                    <!-- PLAY BUTTON -->
<button
    onclick="openShort('https://www.youtube.com/embed/-h6x51bLg7A?autoplay=1')"
    class="absolute inset-0
           flex items-center justify-center
           opacity-0
           scale-90
           group-hover:opacity-100
           group-hover:scale-100
           transition-all duration-300">

    <!-- BUTTON WRAPPER -->
    <div class="relative
                flex items-center justify-center
                w-14 h-14
                sm:w-16 sm:h-16
                md:w-[72px] md:h-[72px]">

        <!-- OUTER CINEMATIC GLOW -->
        <div class="absolute
                    inset-0
                    rounded-full
                    bg-[#ff003c]/35
                    blur-2xl
                    scale-[1.4]">
        </div>

        <!-- GLASS RING -->
        <div class="absolute
                    inset-0
                    rounded-full
                    border border-white/15
                    bg-white/5
                    backdrop-blur-xl">
        </div>

        <!-- MAIN BUTTON -->
        <div class="relative
                    w-full h-full
                    rounded-full
                    bg-gradient-to-br
                    from-[#ff2558]
                    via-[#ff003c]
                    to-[#b3002d]
                    flex items-center justify-center
                    shadow-[0_12px_40px_rgba(255,0,60,0.45)]
                    group-hover:scale-110
                    transition-all duration-300">

            <!-- INNER HIGHLIGHT -->
            <div class="absolute
                        inset-[2px]
                        rounded-full
                        border border-white/10">
            </div>

            <!-- PLAY ICON -->
            <img
                src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                alt="Play"
                class="relative
                       z-10
                       w-4 h-4
                       sm:w-5 sm:h-5
                       md:w-6 md:h-6
                       ml-[3px]
                       object-contain"
            >

        </div>

    </div>

</button>

                    <!-- TOP LABEL -->
                    <div class="absolute top-4 left-4">

                        <div class="px-3 py-1
                                    rounded-full
                                    bg-black/70
                                    backdrop-blur-xl
                                    border border-white/10
                                    text-white
                                    text-[11px]
                                    font-medium
                                    uppercase
                                    tracking-wide">

                            Short

                        </div>

                    </div>

                    <!-- BOTTOM META -->
                    <div class="absolute bottom-4 left-4 right-4">

                        <div class="flex items-center justify-between">

                            <span class="text-white text-sm font-medium">
                                1.1M views
                            </span>

                            <span class="text-[#d0d0d0] text-xs">
                                16 hours ago
                            </span>

                        </div>

                    </div>

                </div>

            </div>
            

        </div>

    </div>

</section>


<!-- SHORT MODAL -->
<div id="shortModal"
     class="fixed inset-0 z-[9999]
            hidden items-center justify-center
            bg-black/90 backdrop-blur-md p-4">

    <!-- CLOSE -->
    <button
        onclick="closeShort()"
        class="absolute top-5 right-5
               w-12 h-12
               rounded-full
               bg-white/10
               backdrop-blur-xl
               border border-white/10
               text-white
               hover:bg-[#ff003c]
               transition duration-300">

        <i class="fa-solid fa-xmark text-xl"></i>

    </button>

    <!-- VIDEO -->
    <div class="relative
                w-full
                max-w-[360px]
                sm:max-w-[420px]">

        <div class="aspect-[9/16]
                    overflow-hidden
                    rounded-[32px]
                    border border-[#2a2a2a]
                    shadow-[0_0_70px_rgba(255,0,60,0.18)]">

            <iframe
                id="shortFrame"
                class="w-full h-full"
                src=""
                title="YouTube Short"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>

        </div>

    </div>

</div>


<!-- LATEST SONGS -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-32">

    <!-- HEADER -->
    <div class="mb-12">

        <div class="flex items-center gap-3">

            <!-- ICON -->
            <div class="w-10 h-10 rounded-full
                        bg-[#120d00]
                        border border-[#3d2c00]
                        flex items-center justify-center">

                <img
                    src="https://img.icons8.com/?size=100&id=8113&format=png&color=f2a71b"
                    alt="Music"
                    class="w-5 h-5"
                >

            </div>

            <!-- TITLE -->
            <h2 class="text-3xl sm:text-4xl font-semibold tracking-wide text-white">
                Latest Songs
            </h2>

        </div>

        <!-- SUBTITLE -->
        <p class="text-[#8b8b8b] mt-4 text-sm sm:text-base">
            Stream now on all platforms
        </p>

        <!-- LINE -->
        <div class="w-20 h-[3px] bg-[#f2a71b] rounded-full mt-5"></div>

    </div>

    <!-- SONG GRID -->
    <div class="grid
                grid-cols-1
                sm:grid-cols-2
                lg:grid-cols-4
                gap-6">

        <!-- SONG CARD -->
        <div class="group">

            <!-- CARD -->
            <div class="relative
                        overflow-hidden
                        rounded-[28px]
                        border border-[#1f1f1f]
                        bg-[#090909]
                        p-4
                        transition-all duration-500
                        hover:border-[#ff003c]/30
                        hover:-translate-y-1
                        hover:shadow-[0_15px_50px_rgba(255,0,60,0.12)]">

                <!-- IMAGE WRAPPER -->
                <div class="relative overflow-hidden rounded-[22px]">

                    <!-- IMAGE -->
                    <img
                        src="{{ asset('assets/image/magroor.jpg') }}"
                        alt="Tanhaai"
                        class="w-full aspect-square
                               object-cover
                               object-center
                               transition-transform duration-700
                               group-hover:scale-110"
                    >

                    <!-- OVERLAY -->
                    <div class="absolute inset-0
                                bg-gradient-to-t
                                from-black/85
                                via-black/15
                                to-transparent">
                    </div>

                    <!-- HOVER OVERLAY -->
                    <div class="absolute inset-0
                                bg-black/10
                                group-hover:bg-black/45
                                transition duration-500">
                    </div>

                    <!-- PLAY BUTTON -->
                    <button
                       onclick="openSong('https://www.youtube.com/embed/0m0jdvgcv4I?autoplay=1')"
                        class="absolute inset-0
                               flex items-center justify-center
                               opacity-0
                               scale-95
                               group-hover:opacity-100
                               group-hover:scale-100
                               transition-all duration-300">

                        <!-- BUTTON -->
                        <div class="relative
                                    flex items-center justify-center
                                    w-14 h-14
                                    sm:w-16 sm:h-16
                                    rounded-full
                                    bg-[#ff003c]/95
                                    backdrop-blur-xl
                                    border border-white/10
                                    shadow-[0_12px_45px_rgba(255,0,60,0.45)]
                                    group-hover:scale-110
                                    transition-all duration-300">

                            <!-- GLOW -->
                            <div class="absolute
                                        inset-0
                                        rounded-full
                                        bg-[#ff003c]/30
                                        blur-2xl
                                        scale-125">
                            </div>

                            <!-- ICON -->
                            <img
                                src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                                alt="Play"
                                class="relative
                                       z-10
                                       w-5 h-5
                                       sm:w-6 sm:h-6
                                       ml-[2px]
                                       object-contain"
                            >

                        </div>

                    </button>

                    <!-- TOP TAG -->
                    <div class="absolute top-4 left-4">

                        <span class="px-3 py-1
                                     rounded-full
                                     bg-black/70
                                     backdrop-blur-xl
                                     border border-white/10
                                     text-red-500
                                     text-[11px]
                                     font-medium
                                     uppercase
                                     tracking-wide">

                            New Release

                        </span>

                    </div>

                </div>

                <!-- CONTENT -->
                <div class="mt-5">

                    <!-- TITLE -->
                    <h3 class="text-white
                               text-xl
                               font-semibold
                               leading-snug
                               transition duration-300
                               group-hover:text-[#f2a71b]">

                        Magroor – Kitne Masoom ✨ | Special Edition | Qawwali Vibes | Aaftaab |

                    </h3>

                    <!-- TAG -->
                    <span class="inline-flex
                                 items-center
                                 mt-4
                                 px-3 py-1
                                 rounded-full
                                 bg-[#171717]
                                 border border-[#2a2a2a]
                                 text-[#f2a71b]
                                 text-xs
                                 font-medium
                                 tracking-wide">

                        Ghazal

                    </span>

                </div>

            </div>

        </div>

        <!-- SONG CARD -->
        <div class="group">

            <div class="relative
                        overflow-hidden
                        rounded-[28px]
                        border border-[#1f1f1f]
                        bg-[#090909]
                        p-4
                        transition-all duration-500
                        hover:border-[#ff003c]/30
                        hover:-translate-y-1
                        hover:shadow-[0_15px_50px_rgba(255,0,60,0.12)]">

                <div class="relative overflow-hidden rounded-[22px]">

                    <img
                        src="{{ asset('assets/image/short4.jpg') }}"
                        alt="Bheegi Yaadein"
                        class="w-full aspect-square object-cover object-center
                               transition-transform duration-700
                               group-hover:scale-110"
                    >

                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"></div>

                    <div class="absolute inset-0 bg-black/10 group-hover:bg-black/45 transition duration-500"></div>

                    <!-- PLAY -->
                    <button
                    onclick="openSong('https://www.youtube.com/embed/rnhqlWPTMJM?autoplay=1')"
                        class="absolute inset-0
                               flex items-center justify-center
                               opacity-0
                               scale-95
                               group-hover:opacity-100
                               group-hover:scale-100
                               transition-all duration-300">

                        <div class="relative
                                    flex items-center justify-center
                                    w-14 h-14
                                    sm:w-16 sm:h-16
                                    rounded-full
                                    bg-[#ff003c]/95
                                    backdrop-blur-xl
                                    border border-white/10
                                    shadow-[0_12px_45px_rgba(255,0,60,0.45)]
                                    group-hover:scale-110
                                    transition-all duration-300">

                            <div class="absolute inset-0 rounded-full bg-[#ff003c]/30 blur-2xl scale-125"></div>

                            <img
                                src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                                alt="Play"
                                class="relative z-10
                                       w-5 h-5
                                       sm:w-6 sm:h-6
                                       ml-[2px]"
                            >

                        </div>

                    </button>

                </div>

                <!-- CONTENT -->
                <div class="mt-5">

                    <h3 class="text-white text-xl font-semibold group-hover:text-[#f2a71b] transition duration-300">
                     Dard ke Sivaa – Teri Ashiqui Mein | Broken Heart | Love Song💔|
                    </h3>

                    <span class="inline-flex mt-4 px-3 py-1 rounded-full
                                 bg-[#171717]
                                 border border-[#2a2a2a]
                                 text-[#f2a71b]
                                 text-xs font-medium">

                        Sad Song

                    </span>

                </div>

            </div>

        </div>

        <!-- SONG CARD -->
        <div class="group">

            <div class="relative
                        overflow-hidden
                        rounded-[28px]
                        border border-[#1f1f1f]
                        bg-[#090909]
                        p-4
                        transition-all duration-500
                        hover:border-[#ff003c]/30
                        hover:-translate-y-1
                        hover:shadow-[0_15px_50px_rgba(255,0,60,0.12)]">

                <div class="relative overflow-hidden rounded-[22px]">

                    <img
                        src="{{ asset('assets/image/rain.jpg') }}"
                        alt="RAIN - English Version"
                        class="w-full aspect-square object-cover object-center
                               transition-transform duration-700
                               group-hover:scale-110"
                    >

                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"></div>

                    <div class="absolute inset-0 bg-black/10 group-hover:bg-black/45 transition duration-500"></div>

                    <!-- PLAY -->
                    <button
                     onclick="openSong('https://www.youtube.com/embed/QOvs-f6XFEk?autoplay=1')"
                        class="absolute inset-0
                               flex items-center justify-center
                               opacity-0
                               scale-95
                               group-hover:opacity-100
                               group-hover:scale-100
                               transition-all duration-300">

                        <div class="relative
                                    flex items-center justify-center
                                    w-14 h-14
                                    sm:w-16 sm:h-16
                                    rounded-full
                                    bg-[#ff003c]/95
                                    backdrop-blur-xl
                                    border border-white/10
                                    shadow-[0_12px_45px_rgba(255,0,60,0.45)]
                                    group-hover:scale-110
                                    transition-all duration-300">

                            <div class="absolute inset-0 rounded-full bg-[#ff003c]/30 blur-2xl scale-125"></div>

                            <img
                                src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                                alt="Play"
                                class="relative z-10 w-5 h-5 sm:w-6 sm:h-6 ml-[2px]"
                            >

                        </div>

                    </button>

                </div>

                <div class="mt-5">

                    <h3 class="text-white text-xl font-semibold group-hover:text-[#f2a71b] transition duration-300">
                        RAIN - English Version | English Ghazal Fusion | Sad Song 💔
                    </h3>

                    <span class="inline-flex mt-4 px-3 py-1 rounded-full
                                 bg-[#171717]
                                 border border-[#2a2a2a]
                                 text-[#f2a71b]
                                 text-xs font-medium">
                                Fusion
                    </span>

                </div>

            </div>

        </div>

        <!-- SONG CARD -->
        <div class="group">

            <div class="relative
                        overflow-hidden
                        rounded-[28px]
                        border border-[#1f1f1f]
                        bg-[#090909]
                        p-4
                        transition-all duration-500
                        hover:border-[#ff003c]/30
                        hover:-translate-y-1
                        hover:shadow-[0_15px_50px_rgba(255,0,60,0.12)]">

                <div class="relative overflow-hidden rounded-[22px]">

                    <img
                        src="{{ asset('assets/image/dooriyan.jpg') }}"
                        alt="Tere Saath"
                        class="w-full aspect-square object-cover object-center
                               transition-transform duration-700
                               group-hover:scale-110"
                    >

                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"></div>

                    <div class="absolute inset-0 bg-black/10 group-hover:bg-black/45 transition duration-500"></div>

                    <!-- PLAY -->
                    <button
                        onclick="openSong('https://www.youtube.com/embed/bakZ9I_VOy0?autoplay=1')"
                        class="absolute inset-0
                               flex items-center justify-center
                               opacity-0
                               scale-95
                               group-hover:opacity-100
                               group-hover:scale-100
                               transition-all duration-300">

                        <div class="relative
                                    flex items-center justify-center
                                    w-14 h-14
                                    sm:w-16 sm:h-16
                                    rounded-full
                                    bg-[#ff003c]/95
                                    backdrop-blur-xl
                                    border border-white/10
                                    shadow-[0_12px_45px_rgba(255,0,60,0.45)]
                                    group-hover:scale-110
                                    transition-all duration-300">

                            <div class="absolute inset-0 rounded-full bg-[#ff003c]/30 blur-2xl scale-125"></div>

                            <img
                                src="https://img.icons8.com/?size=100&id=59862&format=png&color=FFFFFF"
                                alt="Play"
                                class="relative z-10 w-5 h-5 sm:w-6 sm:h-6 ml-[2px]"
                            >

                        </div>

                    </button>

                </div>

                <div class="mt-5">

                    <h3 class="text-white text-xl font-semibold group-hover:text-[#f2a71b] transition duration-300">
                       Dooriyaan - Jo Tere Ishq Mein | Sad Song | Love Song 2026 💔
                    </h3>

                    <span class="inline-flex mt-4 px-3 py-1 rounded-full
                                 bg-[#171717]
                                 border border-[#2a2a2a]
                                 text-[#f2a71b]
                                 text-xs font-medium">

                        Romantic

                    </span>

                </div>

            </div>

        </div>

    </div>

    <!-- FILTER TAGS -->
    <div class="flex flex-wrap justify-center gap-3 mt-12">

        <button class="px-5 py-2 rounded-full bg-[#111] border border-[#2a2a2a] text-white hover:border-[#ff003c] transition">
            #Ghazal
        </button>

        <button class="px-5 py-2 rounded-full bg-[#111] border border-[#2a2a2a] text-white hover:border-[#ff003c] transition">
            #Sad Song
        </button>

        <button class="px-5 py-2 rounded-full bg-[#111] border border-[#2a2a2a] text-white hover:border-[#ff003c] transition">
            #Rap
        </button>

        <button class="px-5 py-2 rounded-full bg-[#111] border border-[#2a2a2a] text-white hover:border-[#ff003c] transition">
            #Romantic
        </button>

        <button class="px-5 py-2 rounded-full bg-[#111] border border-[#2a2a2a] text-white hover:border-[#ff003c] transition">
            #Dance Beat
        </button>

    </div>

</section>

<!-- SONG MODAL -->
<div id="songModal"
     class="fixed inset-0 z-[9999]
            hidden items-center justify-center
            bg-black/90 backdrop-blur-md p-4">

    <!-- CLOSE -->
    <button
        onclick="closeSong()"
        class="absolute top-5 right-5
               w-12 h-12
               rounded-full
               bg-white/10
               border border-white/10
               text-white
               hover:bg-[#ff003c]
               transition">

        <i class="fa-solid fa-xmark text-xl"></i>

    </button>

    <!-- VIDEO -->
    <div class="relative w-full max-w-5xl">

        <div class="aspect-video
                    overflow-hidden
                    rounded-[32px]
                    border border-[#2a2a2a]
                    shadow-[0_0_70px_rgba(255,0,60,0.18)]">

            <iframe
                id="songFrame"
                class="w-full h-full"
                src=""
                title="Song Video"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
            </iframe>

        </div>

    </div>

</div>




<!-- BIG BANNER -->
<!-- UPCOMING RELEASE -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-32">

    <!-- MAIN CARD -->
    <div class="relative
                overflow-hidden
                rounded-[36px]
                border border-[#241516]
                bg-[#070707]
                min-h-[520px]
                flex items-center">

        <!-- BACKGROUND IMAGE -->
        <img
            src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?q=80&w=2070&auto=format&fit=crop"
            alt="Upcoming Song"
            class="absolute inset-0
                   w-full h-full
                   object-cover
                   opacity-[0.18]"
        >

        <!-- DARK OVERLAY -->
        <div class="absolute inset-0
                    bg-gradient-to-r
                    from-black
                    via-[#140102]/95
                    to-[#1d0002]/85">
        </div>

        <!-- RED LIGHT BEAM -->
        <div class="absolute
                    top-[-20%]
                    left-[38%]
                    w-[220px]
                    h-[140%]
                    bg-[#ff003c]/20
                    blur-[90px]
                    rotate-[18deg]">
        </div>

        <!-- RIGHT PARTICLES -->
        <div class="absolute
                    right-[-5%]
                    bottom-[-10%]
                    w-[500px]
                    h-[500px]
                    rounded-full
                    bg-[#ff6a00]/10
                    blur-[120px]">
        </div>

        <!-- GOLD PARTICLES -->
        <div class="absolute right-0 bottom-0 opacity-70">

            <img
                src="https://images.unsplash.com/photo-1516280440614-37939bbacd81?q=80&w=2070&auto=format&fit=crop"
                class="w-[420px] h-[420px] object-cover mix-blend-screen opacity-20"
            >

        </div>

        <!-- CONTENT -->
        <div class="relative z-20
                    w-full
                    px-8 py-14
                    sm:px-12
                    lg:px-16">

            <div class="max-w-2xl">

                <!-- COMING SOON -->
                <div class="inline-flex items-center gap-3
                            px-5 py-2
                            rounded-full
                            bg-[#f2a71b]
                            shadow-[0_0_30px_rgba(242,167,27,0.35)]">

                    <!-- LIVE DOT -->
                    <span class="relative flex h-3 w-3">

                        <span class="absolute inline-flex h-full w-full rounded-full bg-black/40 opacity-75 animate-ping"></span>

                        <span class="relative inline-flex rounded-full h-3 w-3 bg-black"></span>

                    </span>

                    <span class="text-black
                                 text-xs
                                 sm:text-sm
                                 font-bold
                                 tracking-[0.18em]
                                 uppercase">

                        Coming Soon

                    </span>

                </div>

                <!-- TITLE -->
                <div class="mt-10 leading-[0.9]">

                    <h2 class="text-[15px]
                               sm:text-[30px]
                               md:text-[60px]
                               lg:text-[90px]
                               font-black
                               uppercase
                               tracking-[-0.04em]">

                        <span class="text-[#ff234f]">
                            Marz - 
                        </span>

                        <br>

                        <span class="text-white">
                        Mar Mar Ke Bhi Jiya
                        </span>

                    </h2>

                </div>

                <!-- DESCRIPTION -->
                <p class="mt-8
                          text-[#b6b6b6]
                          text-base
                          sm:text-lg
                          lg:text-xl
                          leading-relaxed
                          max-w-xl">

                    A soulful original Ghazal written by Ravi Verma 'Aaftaab'.
                    This track captures the emotions of love, heartbreak, and unspoken feelings.

                </p>


                <!-- MUSIC PLATFORMS -->
                <div class="flex flex-wrap items-center gap-4 mt-12">

                    <!-- SPOTIFY -->
                    <div class="flex items-center gap-2
                                px-4 py-2
                                rounded-full
                                bg-white/[0.04]
                                border border-white/10
                                backdrop-blur-xl">

                        <img
                            src="https://img.icons8.com/?size=100&id=381&format=png&color=1DB954"
                            class="w-5 h-5"
                        >

                        <span class="text-sm text-white/90">
                            Spotify
                        </span>

                    </div>

                    <!-- APPLE -->
                    <div class="flex items-center gap-2
                                px-4 py-2
                                rounded-full
                                bg-white/[0.04]
                                border border-white/10
                                backdrop-blur-xl">

                        <img
                            src="https://img.icons8.com/?size=100&id=63788&format=png&color=FFFFFF"
                            class="w-5 h-5"
                        >

                        <span class="text-sm text-white/90">
                            Apple Music
                        </span>

                    </div>

                    <!-- YOUTUBE -->
                    <div class="flex items-center gap-2
                                px-4 py-2
                                rounded-full
                                bg-white/[0.04]
                                border border-white/10
                                backdrop-blur-xl">

                        <img
                            src="https://img.icons8.com/?size=100&id=19318&format=png&color=FF0000"
                            class="w-5 h-5"
                        >

                        <span class="text-sm text-white/90">
                            YouTube Music
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ABOUT -->
<!-- ABOUT ARTIST -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-32">

    <!-- CARD -->
    <div class="relative
                overflow-hidden
                rounded-[36px]
                border border-[#1d1d1d]
                bg-[#070707]
                px-6 py-14
                sm:px-10 sm:py-16
                lg:px-20 lg:py-20
                text-center">

        <!-- BG GLOW -->
        <div class="absolute
                    top-[-120px]
                    left-1/2
                    -translate-x-1/2
                    w-[500px]
                    h-[300px]
                    bg-[#ff003c]/10
                    blur-[120px]">
        </div>

        <!-- GOLD GLOW -->
        <div class="absolute
                    bottom-[-100px]
                    right-[-80px]
                    w-[280px]
                    h-[280px]
                    bg-[#f2a71b]/10
                    rounded-full
                    blur-[100px]">
        </div>

        <!-- LIGHT LINE -->
        <div class="absolute inset-0 overflow-hidden">

            <div class="absolute
                        -left-[40%]
                        top-0
                        h-full
                        w-[30%]
                        rotate-12
                        bg-gradient-to-r
                        from-transparent
                        via-white/[0.03]
                        to-transparent
                        animate-[shine_7s_linear_infinite]">
            </div>

        </div>

        <!-- CONTENT -->
        <div class="relative z-20">

            <!-- TOP ICON -->
            <div class="flex justify-center">

                <div class="relative
                            w-16 h-16
                            rounded-full
                            bg-[#0f0f0f]
                            border border-[#2b2b2b]
                            flex items-center justify-center
                            shadow-[0_0_35px_rgba(255,0,60,0.12)]">

                    <!-- GLOW -->
                    <div class="absolute
                                inset-0
                                rounded-full
                                bg-[#ff003c]/10
                                blur-2xl">
                    </div>

                    <!-- ICON -->
                    <img
                        src="https://img.icons8.com/?size=100&id=227&format=png&color=f2a71b"
                        alt="Music"
                        class="relative z-10 w-7 h-7"
                    >

                </div>

            </div>

            <!-- TITLE -->
            <h2 class="mt-8
                       text-4xl
                       sm:text-5xl
                       lg:text-6xl
                       font-semibold
                       tracking-[0.04em]
                       text-white">

                About the Artist

            </h2>

            <!-- LINE -->
            <div class="flex justify-center mt-6">

                <div class="w-24 h-[4px]
                            rounded-full
                            bg-gradient-to-r
                            from-[#f2a71b]
                            via-[#ffcc4d]
                            to-[#f2a71b]
                            shadow-[0_0_20px_rgba(242,167,27,0.35)]">
                </div>

            </div>

            <!-- DESCRIPTION -->
            <p class="mt-10
                      max-w-4xl
                      mx-auto
                      text-[#b3b3b3]
                      text-base
                      sm:text-lg
                      lg:text-[22px]
                      leading-8
                      sm:leading-9
                      font-light">

                <span class="text-[#f2a71b] font-semibold">
                    Ravi Verma “Aftaab”
                </span>

                is an independent Indian music artist and songwriter creating
                original Hindi songs, emotional ghazals, rap tracks, and lyrical music.

                <br class="hidden sm:block">

                Through poetry and melody, he tells stories of love, longing,
                and the everyday city soul.

            </p>

            <!-- STATS -->
            <div class="flex flex-wrap
                        items-center
                        justify-center
                        gap-5
                        sm:gap-8
                        mt-12">

                <!-- ITEM -->
                <div class="group
                            min-w-[150px]
                            px-6 py-5
                            rounded-2xl
                            bg-white/[0.03]
                            border border-white/10
                            backdrop-blur-xl
                            hover:border-[#ff003c]/30
                            transition-all duration-300">

                    <h3 class="text-2xl sm:text-3xl font-bold text-white">
                        2.4M
                    </h3>

                    <p class="text-[#9a9a9a] text-sm mt-1">
                        Subscribers
                    </p>

                </div>

                <!-- ITEM -->
                <div class="group
                            min-w-[150px]
                            px-6 py-5
                            rounded-2xl
                            bg-white/[0.03]
                            border border-white/10
                            backdrop-blur-xl
                            hover:border-[#ff003c]/30
                            transition-all duration-300">

                    <h3 class="text-2xl sm:text-3xl font-bold text-white">
                        128M
                    </h3>

                    <p class="text-[#9a9a9a] text-sm mt-1">
                        Total Streams
                    </p>

                </div>

                <!-- ITEM -->
                <div class="group
                            min-w-[150px]
                            px-6 py-5
                            rounded-2xl
                            bg-white/[0.03]
                            border border-white/10
                            backdrop-blur-xl
                            hover:border-[#ff003c]/30
                            transition-all duration-300">

                    <h3 class="text-2xl sm:text-3xl font-bold text-white">
                        42+
                    </h3>

                    <p class="text-[#9a9a9a] text-sm mt-1">
                        Original Songs
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- OPTIONAL SHINE ANIMATION -->
<style>

@keyframes shine {

    0% {
        transform: translateX(-120%) rotate(12deg);
    }

    100% {
        transform: translateX(220%) rotate(12deg);
    }

}

</style>

<!-- FAN LOVE + STREAMING -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-32">

    <!-- FAN LOVE -->
    <div>

        <!-- HEADER -->
        <div class="flex items-start gap-4">

            <!-- ICON -->
            <div class="relative mt-1">

                <div class="absolute inset-0
                            bg-[#ff003c]/20
                            blur-xl
                            rounded-full">
                </div>

                <div class="relative
                            w-11 h-11
                            rounded-full
                            bg-[#0f0f0f]
                            border border-[#2b2b2b]
                            flex items-center justify-center">

                    <img
                        src="https://img.icons8.com/?size=100&id=7697&format=png&color=ff003c"
                        alt="Heart"
                        class="w-5 h-5"
                    >

                </div>

            </div>

            <!-- TITLE -->
            <div>

                <h2 class="text-3xl sm:text-4xl font-semibold tracking-wide text-white">
                    Fan Love
                </h2>

                <p class="text-[#8b8b8b] mt-2 text-sm sm:text-base">
                    What listeners are saying
                </p>

                <!-- LINE -->
                <div class="w-20 h-[3px]
                            rounded-full
                            bg-gradient-to-r
                            from-[#f2a71b]
                            to-[#ffb000]
                            mt-5">
                </div>

            </div>

        </div>

        <!-- TESTIMONIALS -->
        <div class="grid
                    grid-cols-1
                    md:grid-cols-2
                    lg:grid-cols-3
                    gap-6
                    mt-12">

            <!-- CARD -->
            <div class="group relative">

                <!-- GLOW -->
                <div class="absolute inset-0
                            rounded-[28px]
                            bg-[#ff003c]/0
                            group-hover:bg-[#ff003c]/10
                            blur-2xl
                            transition duration-500">
                </div>

                <!-- CARD -->
                <div class="relative
                            h-full
                            rounded-[28px]
                            border border-[#1f1f1f]
                            bg-[#090909]
                            p-7
                            transition-all duration-500
                            hover:border-[#ff003c]/20
                            hover:-translate-y-1">

                    <!-- TOP -->
                    <div class="flex items-center gap-4">

                        <!-- AVATAR -->
                        <div class="relative">

                            <div class="absolute inset-0
                                        rounded-full
                                        bg-[#ff003c]/30
                                        blur-xl">
                            </div>

                            <div class="relative
                                        w-14 h-14
                                        rounded-full
                                        bg-gradient-to-br
                                        from-[#ff003c]
                                        to-[#c00030]
                                        flex items-center justify-center
                                        text-white
                                        font-semibold
                                        text-lg
                                        border border-white/10">

                                A

                            </div>

                        </div>

                        <!-- INFO -->
                        <div>

                            <h3 class="text-white font-semibold text-lg">
                                Aman K.
                            </h3>

                            <p class="text-[#8d8d8d] text-sm">
                                2 days ago
                            </p>

                        </div>

                    </div>

                    <!-- REVIEW -->
                    <p class="mt-6
                              text-[#c1c1c1]
                              leading-8
                              text-[15px]">

                        Bhai aapki awaaz mein dil hai.
                        Ghazal sun ke aankh nam ho gayi. 🤍

                    </p>

                </div>

            </div>

            <!-- CARD -->
            <div class="group relative">

                <div class="absolute inset-0
                            rounded-[28px]
                            bg-[#ff003c]/0
                            group-hover:bg-[#ff003c]/10
                            blur-2xl
                            transition duration-500">
                </div>

                <div class="relative
                            h-full
                            rounded-[28px]
                            border border-[#1f1f1f]
                            bg-[#090909]
                            p-7
                            transition-all duration-500
                            hover:border-[#ff003c]/20
                            hover:-translate-y-1">

                    <div class="flex items-center gap-4">

                        <div class="relative">

                            <div class="absolute inset-0 rounded-full bg-[#ff003c]/30 blur-xl"></div>

                            <div class="relative
                                        w-14 h-14
                                        rounded-full
                                        bg-gradient-to-br
                                        from-[#ff003c]
                                        to-[#c00030]
                                        flex items-center justify-center
                                        text-white
                                        font-semibold
                                        text-lg
                                        border border-white/10">

                                P

                            </div>

                        </div>

                        <div>

                            <h3 class="text-white font-semibold text-lg">
                                Priya S.
                            </h3>

                            <p class="text-[#8d8d8d] text-sm">
                                5 days ago
                            </p>

                        </div>

                    </div>

                    <p class="mt-6
                              text-[#c1c1c1]
                              leading-8
                              text-[15px]">

                        Tanhaai is on repeat for a week now.
                        Pure poetry & soulful vibes.

                    </p>

                </div>

            </div>

            <!-- CARD -->
            <div class="group relative">

                <div class="absolute inset-0
                            rounded-[28px]
                            bg-[#ff003c]/0
                            group-hover:bg-[#ff003c]/10
                            blur-2xl
                            transition duration-500">
                </div>

                <div class="relative
                            h-full
                            rounded-[28px]
                            border border-[#1f1f1f]
                            bg-[#090909]
                            p-7
                            transition-all duration-500
                            hover:border-[#ff003c]/20
                            hover:-translate-y-1">

                    <div class="flex items-center gap-4">

                        <div class="relative">

                            <div class="absolute inset-0 rounded-full bg-[#ff003c]/30 blur-xl"></div>

                            <div class="relative
                                        w-14 h-14
                                        rounded-full
                                        bg-gradient-to-br
                                        from-[#ff003c]
                                        to-[#c00030]
                                        flex items-center justify-center
                                        text-white
                                        font-semibold
                                        text-lg
                                        border border-white/10">

                                R

                            </div>

                        </div>

                        <div>

                            <h3 class="text-white font-semibold text-lg">
                                Rohit M.
                            </h3>

                            <p class="text-[#8d8d8d] text-sm">
                                1 week ago
                            </p>

                        </div>

                    </div>

                    <p class="mt-6
                              text-[#c1c1c1]
                              leading-8
                              text-[15px]">

                        Rap aur ghazal dono mein master.
                        Independent artists deserve more love!

                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- STREAMING -->
    <div class="mt-32 text-center">

        <!-- TITLE -->
        <h2 class="text-4xl sm:text-5xl font-semibold tracking-wide text-white">
            Listen Everywhere
        </h2>

        <!-- LINE -->
        <div class="flex justify-center mt-5">

            <div class="w-24 h-[4px]
                        rounded-full
                        bg-gradient-to-r
                        from-[#f2a71b]
                        to-[#ffb000]">
            </div>

        </div>

        <!-- PLATFORMS -->
        <div class="flex flex-wrap
                    justify-center
                    gap-5
                    mt-14">

            <!-- ITEM -->
            <a href="#"
               class="group relative">

                <!-- GLOW -->
                <div class="absolute inset-0
                            rounded-[24px]
                            bg-[#ff003c]/0
                            group-hover:bg-[#ff003c]/10
                            blur-2xl
                            transition duration-500">
                </div>

                <!-- CARD -->
                <div class="relative
                            min-w-[210px]
                            h-[92px]
                            rounded-[24px]
                            border border-[#1f1f1f]
                            bg-[#090909]
                            px-8
                            flex items-center gap-5
                            hover:border-[#ff003c]/25
                            hover:-translate-y-1
                            transition-all duration-300">

                    <!-- ICON -->
                    <div class="relative">

                        <div class="absolute inset-0
                                    rounded-full
                                    bg-[#ff003c]/30
                                    blur-xl">
                        </div>

                        <div class="relative
                                    w-8 h-8
                                    rounded-full
                                    bg-[#ff003c]
                                    flex items-center justify-center
                                    shadow-[0_0_25px_rgba(255,0,60,0.35)]">

                            <img
                                src="https://img.icons8.com/?size=100&id=37325&format=png&color=FFFFFF"
                                class="w-6 h-6"
                            >

                        </div>

                    </div>

                    <!-- TEXT -->
                    <span class="text-white text-xl font-medium">
                        YouTube
                    </span>

                </div>

            </a>

            <!-- SPOTIFY -->
            <a href="#"
               class="group relative">

                <div class="absolute inset-0 rounded-[24px] bg-[#1DB954]/0 group-hover:bg-[#1DB954]/10 blur-2xl transition duration-500"></div>

                <div class="relative
                            min-w-[210px]
                            h-[92px]
                            rounded-[24px]
                            border border-[#1f1f1f]
                            bg-[#090909]
                            px-8
                            flex items-center gap-5
                            hover:border-[#1DB954]/25
                            hover:-translate-y-1
                            transition-all duration-300">

                    <div class="relative">

                        <div class="absolute inset-0 rounded-full bg-[#1DB954]/30 blur-xl"></div>

                     <div class="relative
                                    w-8 h-8
                                    rounded-full
                                    bg-[#ff003c]
                                    flex items-center justify-center
                                    shadow-[0_0_25px_rgba(255,0,60,0.35)]">

                            <img
                                src="https://img.icons8.com/?size=100&id=381&format=png&color=FFFFFF"
                                class="w-6 h-6"
                            >

                    </div>

                    </div>

                    <span class="text-white text-xl font-medium">
                        Spotify
                    </span>

                </div>

            </a>

            <!-- APPLE -->
            <a href="#"
               class="group relative">

                <div class="absolute inset-0 rounded-[24px] bg-white/0 group-hover:bg-white/5 blur-2xl transition duration-500"></div>

                <div class="relative
                            min-w-[210px]
                            h-[92px]
                            rounded-[24px]
                            border border-[#1f1f1f]
                            bg-[#090909]
                            px-8
                            flex items-center gap-5
                            hover:border-white/20
                            hover:-translate-y-1
                            transition-all duration-300">

                    <div class="relative">

                        <div class="absolute inset-0 rounded-full bg-white/20 blur-xl"></div>

                          <div class="relative
                                    w-8 h-8
                                    rounded-full
                                    bg-[#ff003c]
                                    flex items-center justify-center
                                    shadow-[0_0_25px_rgba(255,0,60,0.35)]">

                            <img
                                src="https://img.icons8.com/?size=100&id=EHtxO8ZmA602&format=png&color=FFFFFF"
                                class="w-6 h-6"
                            >

                    </div>

                    </div>

                    <span class="text-white text-xl font-medium">
                        Apple Music
                    </span>

                </div>

            </a>

            <!-- INSTAGRAM -->
            <a href="#"
               class="group relative">

                <div class="absolute inset-0 rounded-[24px] bg-[#ff003c]/0 group-hover:bg-[#ff003c]/10 blur-2xl transition duration-500"></div>

                <div class="relative
                            min-w-[210px]
                            h-[92px]
                            rounded-[24px]
                            border border-[#1f1f1f]
                            bg-[#090909]
                            px-8
                            flex items-center gap-5
                            hover:border-[#ff003c]/25
                            hover:-translate-y-1
                            transition-all duration-300">

                    <div class="relative">

                        <div class="absolute inset-0 rounded-full bg-[#ff003c]/30 blur-xl"></div>

                        <div class="relative
                                    w-8 h-8
                                    rounded-full
                                    bg-[#ff003c]
                                    flex items-center justify-center">

                            <img
                                src="https://img.icons8.com/?size=100&id=32292&format=png&color=FFFFFF"
                                class="w-6 h-6"
                            >

                        </div>

                    </div>

                    <span class="text-white text-xl font-medium">
                        Instagram
                    </span>

                </div>

            </a>

        </div>

    </div>

</section>




<!-- SCRIPT -->
<script>

    const modal = document.getElementById('videoModal');
    const frame = document.getElementById('videoFrame');

    function openVideo(url) {

        frame.src = url + "?autoplay=1";
        modal.classList.remove('hidden');
        modal.classList.add('flex');

    }

    function closeVideo() {

        frame.src = "";
        modal.classList.add('hidden');
        modal.classList.remove('flex');

    }

    // CLOSE ON BACKDROP CLICK
    modal.addEventListener('click', function(e){

        if(e.target === modal){

            closeVideo();

        }

    });

</script>

<!-- SCRIPT -->
<script>

    const shortModal = document.getElementById('shortModal');
    const shortFrame = document.getElementById('shortFrame');

    function openShort(url) {

        shortFrame.src = url;
        shortModal.classList.remove('hidden');
        shortModal.classList.add('flex');

    }

    function closeShort() {

        shortFrame.src = "";
        shortModal.classList.add('hidden');
        shortModal.classList.remove('flex');

    }

    // CLOSE ON OUTSIDE CLICK
    shortModal.addEventListener('click', function(e){

        if(e.target === shortModal){

            closeShort();

        }

    });

</script>

<!-- SCRIPT -->
<script>

    const songModal = document.getElementById('songModal');
    const songFrame = document.getElementById('songFrame');

    function openSong(url){

        songFrame.src = url;
        songModal.classList.remove('hidden');
        songModal.classList.add('flex');

    }

    function closeSong(){

        songFrame.src = "";
        songModal.classList.add('hidden');
        songModal.classList.remove('flex');

    }

    songModal.addEventListener('click', function(e){

        if(e.target === songModal){

            closeSong();

        }

    });

</script>
@endsection
