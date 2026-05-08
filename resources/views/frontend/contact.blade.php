@extends('component.main')
@section('content')
<!-- TOP RED LINE -->
<div class="w-full h-[1px] bg-gradient-to-r from-transparent via-[#ff003c]/60 to-transparent"></div>

<!-- CONTACT SECTION -->
<section class="relative py-24 lg:py-32 overflow-hidden">

    <!-- BG GLOW -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[700px] h-[700px] bg-[#ff003c]/5 rounded-full blur-[140px]"></div>


    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8">


        <!-- HEADING -->
        <div class="text-center max-w-4xl mx-auto">

            <h2 class="text-5xl sm:text-6xl lg:text-7xl font-light tracking-[-0.04em] leading-none">

                <span class="text-white">
                    Get In
                </span>

                <span class="text-[#ff3b4d]">
                    Touch
                </span>

            </h2>


            <!-- LINE -->
            <div class="w-24 h-[4px] rounded-full bg-gradient-to-r from-[#f2a71b] to-[#ffb000] mx-auto mt-6 shadow-[0_0_20px_rgba(242,167,27,0.35)]"></div>


            <p class="text-[#b8a48b] text-lg mt-10 leading-9 max-w-3xl mx-auto">
                For collaborations, bookings, press inquiries or just to say hi.
            </p>

        </div>


        <!-- FORM -->
        <div class="max-w-3xl mx-auto mt-20">

            <div class="relative overflow-hidden rounded-[34px] border border-white/10 bg-[#070707] backdrop-blur-xl shadow-[0_0_50px_rgba(255,0,60,0.06)] p-8 sm:p-10 lg:p-12">

                <!-- FORM GLOW -->
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(255,0,60,0.06),transparent_40%)]"></div>


                <form class="relative z-10 space-y-8">


                    <!-- NAME -->
                    <div>

                        <label class="block text-[#c7b299] text-sm mb-3 tracking-wide">
                            Name
                        </label>

                        <input
                            type="text"
                            placeholder="Your name"
                            class="w-full h-16 px-6 rounded-2xl border border-white/10 bg-black/60 text-white placeholder:text-[#777] outline-none focus:border-[#ff003c]/60 focus:ring-4 focus:ring-[#ff003c]/10 transition duration-300"
                        >

                    </div>


                    <!-- EMAIL -->
                    <div>

                        <label class="block text-[#c7b299] text-sm mb-3 tracking-wide">
                            Email
                        </label>

                        <input
                            type="email"
                            placeholder="you@example.com"
                            class="w-full h-16 px-6 rounded-2xl border border-white/10 bg-black/60 text-white placeholder:text-[#777] outline-none focus:border-[#ff003c]/60 focus:ring-4 focus:ring-[#ff003c]/10 transition duration-300"
                        >

                    </div>


                    <!-- MESSAGE -->
                    <div>

                        <label class="block text-[#c7b299] text-sm mb-3 tracking-wide">
                            Message
                        </label>

                        <textarea
                            rows="6"
                            placeholder="Tell us more..."
                            class="w-full px-6 py-5 rounded-2xl border border-white/10 bg-black/60 text-white placeholder:text-[#777] outline-none resize-none focus:border-[#ff003c]/60 focus:ring-4 focus:ring-[#ff003c]/10 transition duration-300"
                        ></textarea>

                    </div>


                    <!-- BUTTON -->
                    <button
                        type="submit"
                        class="group relative w-full h-16 rounded-full overflow-hidden bg-[#ff003c] text-white font-semibold text-lg shadow-[0_0_35px_rgba(255,0,60,0.45)] hover:scale-[1.01] transition duration-300"
                    >

                        <!-- BUTTON GLOW -->
                        <div class="absolute inset-0 bg-gradient-to-r from-[#ff003c] via-[#ff1744] to-[#d1002f]"></div>

                        <!-- SHINE -->
                        <div class="absolute inset-0 -translate-x-full group-hover:translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition duration-1000"></div>

                        <span class="relative z-10 flex items-center justify-center gap-3">

                            <img
                                src="https://img.icons8.com/?size=100&id=85500&format=png&color=FFFFFF"
                                class="w-5 h-5"
                                alt="Send"
                            >

                            Send Message

                        </span>

                    </button>

                </form>

            </div>

        </div>


        <!-- SOCIAL -->
        <div class="flex items-center justify-center gap-5 mt-14">


            <!-- ICON -->
            <a href="#"
               class="group relative w-16 h-16 rounded-full border border-white/10 bg-[#0a0a0a] flex items-center justify-center hover:border-[#ff003c]/50 hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                <div class="absolute inset-0 bg-[#ff003c]/0 group-hover:bg-[#ff003c]/10 transition duration-300"></div>

                <img
                    src="https://img.icons8.com/?size=100&id=59813&format=png&color=FFFFFF"
                    class="relative z-10 w-5 h-5 opacity-80 group-hover:opacity-100"
                    alt="Mail"
                >

            </a>


            <!-- ICON -->
            <a href="#"
               class="group relative w-16 h-16 rounded-full border border-white/10 bg-[#0a0a0a] flex items-center justify-center hover:border-[#ff003c]/50 hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                <div class="absolute inset-0 bg-[#ff003c]/0 group-hover:bg-[#ff003c]/10 transition duration-300"></div>

                <img
                    src="https://img.icons8.com/?size=100&id=37325&format=png&color=FFFFFF"
                    class="relative z-10 w-5 h-5 opacity-80 group-hover:opacity-100"
                    alt="YouTube"
                >

            </a>


            <!-- ICON -->
            <a href="#"
               class="group relative w-16 h-16 rounded-full border border-white/10 bg-[#0a0a0a] flex items-center justify-center hover:border-[#ff003c]/50 hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                <div class="absolute inset-0 bg-[#ff003c]/0 group-hover:bg-[#ff003c]/10 transition duration-300"></div>

                <img
                    src="https://img.icons8.com/?size=100&id=381&format=png&color=FFFFFF"
                    class="relative z-10 w-5 h-5 opacity-80 group-hover:opacity-100"
                    alt="Instagram"
                >

            </a>


            <!-- ICON -->
            <a href="#"
               class="group relative w-16 h-16 rounded-full border border-white/10 bg-[#0a0a0a] flex items-center justify-center hover:border-[#ff003c]/50 hover:-translate-y-1 transition-all duration-300 overflow-hidden">

                <div class="absolute inset-0 bg-[#ff003c]/0 group-hover:bg-[#ff003c]/10 transition duration-300"></div>

                <img
                    src="https://img.icons8.com/?size=100&id=86840&format=png&color=FFFFFF"
                    class="relative z-10 w-5 h-5 opacity-80 group-hover:opacity-100"
                    alt="Music"
                >

            </a>

        </div>

    </div>

</section>


@endsection

