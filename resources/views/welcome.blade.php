<x-layouts.app>
    <div class="w-full overflow-x-clip">
@if(!request()->has('features_only'))
        {{-- SECTION 1: HERO SECTION (Left-Aligned Editorial Layout — Both Media Slides Preserved) --}}
        <section class="relative w-full min-h-[78dvh] md:h-[calc(100dvh-88px)] md:min-h-[580px] md:max-h-[860px] flex items-center bg-[#0A1912] overflow-hidden">
            
            <div class="absolute inset-0 w-full h-full z-0">
                <div class="swiper heroSwiper h-full w-full">
                    <div class="swiper-wrapper">
                        
                        <div class="swiper-slide relative">
                            <img src="{{ asset('images/welcome_bg.png') }}"
                                 fetchpriority="high"
                                 width="1672"
                                 height="941"
                                 class="absolute inset-0 w-full h-full object-cover object-center"
                                 alt="Jain Agro Industries campus and processing facility">
                            <div class="absolute inset-0 bg-gradient-to-r from-[#0A1912]/95 via-[#0A1912]/72 md:via-[#0A1912]/65 to-black/15"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0A1912]/70 via-transparent to-[#0A1912]/25"></div>
                        </div>

                        <div class="swiper-slide relative">
                            <video autoplay loop muted playsinline preload="metadata" class="absolute inset-0 w-full h-full object-cover object-center">
                                <source src="{{ asset('images/ship.MP4') }}" type="video/mp4">
                            </video>
                            <div class="absolute inset-0 bg-gradient-to-r from-[#0A1912]/95 via-[#0A1912]/72 md:via-[#0A1912]/65 to-black/15"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0A1912]/70 via-transparent to-[#0A1912]/25"></div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-12 md:py-16 pointer-events-none">
                <div class="max-w-2xl lg:max-w-3xl text-left">
                    
                    <h1 class="font-serif font-bold text-white text-4xl sm:text-5xl lg:text-6xl xl:text-[64px] leading-[1.1] tracking-tight drop-shadow-lg">
                        From Agricultural Origins <br class="hidden md:inline">
                        to <span class="text-[#D8B86A]">Global Markets.</span>
                    </h1>
                    
                    <p class="mt-4 md:mt-6 text-base sm:text-lg md:text-xl text-[#F7F1E5]/95 font-sans font-light max-w-lg leading-relaxed drop-shadow">
                        An Integrated Agricultural Enterprise Built on Trust Since 1981.
                    </p>
                    
                    <div class="mt-8 md:mt-10 flex flex-wrap items-center gap-3.5 sm:gap-4 pointer-events-auto">
                        <a href="/about"
                           class="inline-flex items-center gap-2 bg-[#D8B86A] hover:bg-[#C9A34E] text-[#12261C] font-sans font-semibold text-sm sm:text-base px-7 py-3.5 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D8B86A] group">
                            <span>Explore Our Business</span>
                            <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                        </a>
                        <a href="/products"
                           class="inline-flex items-center gap-2 bg-[#12261C]/70 hover:bg-[#12261C] text-white border border-[#D8B86A]/50 hover:border-[#D8B86A] backdrop-blur-sm font-sans font-medium text-sm sm:text-base px-7 py-3.5 rounded-full shadow-lg transition-all duration-300 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D8B86A] group">
                            <span>Explore Products</span>
                            <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                        </a>
                    </div>

                </div>
            </div>
        </section>

        {{-- SECTION 2: ABOUT JAI — FOUR DECADES OF TRUST --}}
        <section class="w-full py-16 md:py-24 bg-[#F7F1E5] relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

                    <div class="lg:col-span-6 gs-reveal">
                        <p class="text-xs font-sans font-bold tracking-[0.2em] uppercase text-[#826527] mb-3">
                            About Jain Agro Industries
                        </p>

                        <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-[#14281D] leading-tight mb-6">
                            Four Decades of Trust. <br class="hidden sm:inline">Generations of Growth.
                        </h2>

                        <div class="space-y-4 text-[#14281D]/80 font-sans text-base sm:text-[17px] leading-relaxed mb-8">
                            <p>
                                Built on the Badnagar roots of <strong class="font-semibold text-[#14281D]">Jain Traders</strong> and founded by <strong class="font-semibold text-[#14281D]">Shree Rajkumar Bilala</strong> in 1981, Jain Agro Industries carries forward generations of agricultural trading wisdom into a unified enterprise.
                            </p>
                            <p>
                                As a leading stockist and processor of agricultural commodities—with <strong class="font-semibold text-[#14281D]">Kabuli Chana</strong> at the heart of our trade—we unite strategic procurement, precision grading, optical sortex processing, and large-scale storage to serve domestic and global buyers with dependable consistency.
                            </p>
                        </div>

                        <a href="/about"
                           class="inline-flex items-center gap-2 bg-[#D8B86A] hover:bg-[#C9A34E] text-[#12261C] font-sans font-semibold text-sm sm:text-base px-7 py-3 rounded-full shadow-sm hover:shadow-md transition-all duration-300 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14281D] group">
                            <span>Know More About Us</span>
                            <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                        </a>
                    </div>

                    <div class="lg:col-span-6 gs-reveal-delayed">
                        <div class="rounded-2xl overflow-hidden shadow-[0_20px_50px_rgba(18,38,28,0.14)] border border-[#D4AF37]/30 bg-white">
                            <img src="{{ asset('images/founders.jpg') }}"
                                 alt="Founders and leadership of Jain Agro Industries"
                                 loading="lazy"
                                 width="1601"
                                 height="983"
                                 class="w-full h-auto aspect-[16/10] object-cover object-top block">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- SECTION 3: OUR BUSINESS UNITS (Preserved Existing Marquee) --}}
        <section class="py-16 md:py-24 bg-white border-y border-[#EDE5D6] overflow-hidden">
            
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 mb-16 text-center">
                <h3 class="font-serif text-3xl md:text-4xl font-bold text-brand-charcoal tracking-wide">Our Business Units</h3>
                <div class="w-16 h-1 bg-brand-gold mx-auto mt-5 rounded-full opacity-90"></div>
            </div>
            
            <div class="swiper businessUnitsSwiper w-full px-4">
                <div class="swiper-wrapper items-center">
                    
                    <div class="swiper-slide flex justify-center">
                        <img src="{{ asset('images/garvit-logo.png') }}" class="h-32 md:h-40 lg:h-48 w-auto object-contain transition-transform duration-300 hover:scale-110 cursor-pointer drop-shadow-sm" alt="Garvit Enterprises">
                    </div>

                    <div class="swiper-slide flex justify-center">
                        <img src="{{ asset('images/jain-traders-logo.png') }}" class="h-32 md:h-40 lg:h-48 w-auto object-contain transition-transform duration-300 hover:scale-110 cursor-pointer drop-shadow-sm" alt="Jain Traders">
                    </div>

                    <div class="swiper-slide flex justify-center">
                        <img src="{{ asset('images/manojkumar-rajkumar-logo.png') }}" class="h-32 md:h-40 lg:h-48 w-auto object-contain transition-transform duration-300 hover:scale-110 cursor-pointer drop-shadow-sm" alt="Manojkumar Rajkumar">
                    </div>

                    <div class="swiper-slide flex justify-center">
                        <img src="{{ asset('images/sortex-logo.png') }}" class="h-32 md:h-40 lg:h-48 w-auto object-contain transition-transform duration-300 hover:scale-110 cursor-pointer drop-shadow-sm" alt="Jain Sortex Plants">
                    </div>

                    <div class="swiper-slide flex justify-center">
                        <img src="{{ asset('images/warehouse-logo.png') }}" class="h-32 md:h-40 lg:h-48 w-auto object-contain transition-transform duration-300 hover:scale-110 cursor-pointer drop-shadow-sm" alt="Jain Warehouses">
                    </div>

                    <div class="swiper-slide flex justify-center">
                        <img src="{{ asset('images/cold-storage-logo.png') }}" class="h-32 md:h-40 lg:h-48 w-auto object-contain transition-transform duration-300 hover:scale-110 cursor-pointer drop-shadow-sm" alt="Jain Coldstorages">
                    </div>

                </div>
            </div>
        </section>
@endif

        {{-- SECTION 4: KEY FEATURES (Preserved Existing Glassmorphism Grid & Mobile Carousel) --}}
        <section id="key-features-section" class="w-full py-12 md:py-24 bg-[#132B13] relative overflow-hidden" aria-roledescription="carousel" aria-label="Key Features">
            <!-- Ambient Glassmorphism Backdrops: Subtle Gold & Deep Forest Glow Orbs -->
            <div class="absolute -top-32 -left-20 w-[28rem] h-[28rem] rounded-full bg-[#D8B86A]/10 blur-[110px] pointer-events-none"></div>
            <div class="absolute top-1/3 -right-20 w-[32rem] h-[32rem] rounded-full bg-[#245924]/30 blur-[120px] pointer-events-none"></div>
            <div class="absolute -bottom-28 left-1/4 w-[30rem] h-[30rem] rounded-full bg-[#D8B86A]/10 blur-[110px] pointer-events-none"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[40rem] h-[25rem] rounded-full bg-[#1E4A1E]/35 blur-[140px] pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
                <div class="text-center mb-6 md:mb-16">
                    <h2 class="text-3xl md:text-5xl font-serif font-bold text-white">
                        Key <span class="text-[#D8B86A]">Features</span>
                    </h2>

                    <!-- Mobile Swipe Hint Badge with Motion -->
                    <div class="flex md:hidden items-center justify-center mt-3">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-[#D8B86A]/40 shadow-[0_2px_10px_rgba(0,0,0,0.2)] text-[11px] font-sans font-medium text-[#F7F1E5]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D8B86A] animate-ping"></span>
                            <span>Swipe to explore features</span>
                            <svg class="w-3.5 h-3.5 text-[#D8B86A] animate-pulse ml-0.5" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Carousel Wrapper on Mobile / Grid on Desktop -->
                <div class="relative w-full">
                    <div id="features-scroller" 
                         class="flex md:grid md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:gap-8 overflow-x-auto md:overflow-visible snap-x snap-mandatory md:snap-none scroll-smooth pb-4 pt-1 md:py-0 overscroll-x-contain no-scrollbar -mx-4 px-4 sm:-mx-6 sm:px-6 md:mx-0 md:px-0 items-stretch"
                         tabindex="0"
                         role="group"
                         aria-label="Key features slides"
                         style="touch-action: manipulation; overscroll-behavior-x: contain;">
                    
                        <!-- Tile 1 -->
                        <div class="feature-card relative overflow-hidden rounded-2xl p-6 md:p-8 bg-white/95 backdrop-blur-xl border border-white/80 shadow-[0_12px_32px_rgba(0,0,0,0.22),inset_0_1px_1px_rgba(255,255,255,0.95)] flex flex-col items-center text-center group hover:bg-white hover:border-[#D8B86A]/70 hover:shadow-[0_20px_44px_rgba(0,0,0,0.32),inset_0_1px_1px_rgba(255,255,255,1)] hover:-translate-y-1.5 transition-all duration-300 w-[82vw] max-w-[320px] sm:w-[340px] md:w-auto flex-none md:flex-initial snap-center md:snap-align-none"
                             role="group" 
                             aria-roledescription="slide" 
                             aria-label="1 of 6">
                            <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-white/70 via-white/25 to-transparent pointer-events-none rounded-t-2xl"></div>
                            
                            <div class="relative z-10 w-12 h-12 md:w-16 md:h-16 rounded-full bg-[#D4AF37]/15 flex items-center justify-center mb-4 md:mb-6 text-[#9C7618] group-hover:scale-110 group-hover:bg-[#D4AF37] group-hover:text-white transition-all duration-300">
                                <svg class="w-6 h-6 md:w-8 md:h-8" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                            </div>
                            <h3 class="relative z-10 text-base sm:text-lg md:text-xl font-serif font-bold text-[#14281D] mb-2 md:mb-3 leading-snug">Strategic Malwa–Nimar Procurement Network</h3>
                            <p class="relative z-10 text-xs sm:text-sm text-[#14281D]/80 font-sans leading-relaxed">A dedicated procurement team and strategically located grading plants across key chickpea-producing belts, including Khargone, Dhamnod, Anjad, Sillod and Singhana.</p>
                        </div>

                        <!-- Tile 2 -->
                        <div class="feature-card relative overflow-hidden rounded-2xl p-6 md:p-8 bg-white/95 backdrop-blur-xl border border-white/80 shadow-[0_12px_32px_rgba(0,0,0,0.22),inset_0_1px_1px_rgba(255,255,255,0.95)] flex flex-col items-center text-center group hover:bg-white hover:border-[#D8B86A]/70 hover:shadow-[0_20px_44px_rgba(0,0,0,0.32),inset_0_1px_1px_rgba(255,255,255,1)] hover:-translate-y-1.5 transition-all duration-300 w-[82vw] max-w-[320px] sm:w-[340px] md:w-auto flex-none md:flex-initial snap-center md:snap-align-none"
                             role="group" 
                             aria-roledescription="slide" 
                             aria-label="2 of 6">
                            <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-white/70 via-white/25 to-transparent pointer-events-none rounded-t-2xl"></div>

                            <div class="relative z-10 w-12 h-12 md:w-16 md:h-16 rounded-full bg-[#D4AF37]/15 flex items-center justify-center mb-4 md:mb-6 text-[#9C7618] group-hover:scale-110 group-hover:bg-[#D4AF37] group-hover:text-white transition-all duration-300">
                                <svg class="w-6 h-6 md:w-8 md:h-8" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" /></svg>
                            </div>
                            <h3 class="relative z-10 text-base sm:text-lg md:text-xl font-serif font-bold text-[#14281D] mb-2 md:mb-3 leading-snug">Five Strategic Grading Plants</h3>
                            <p class="relative z-10 text-xs sm:text-sm text-[#14281D]/80 font-sans leading-relaxed">Five grading facilities across distinct procurement locations, with a combined processing capacity of <strong class="text-[#14281D] font-semibold">700 MT per day</strong>, focused on size uniformity, consistency and premium-quality selection.</p>
                        </div>

                        <!-- Tile 3 -->
                        <div class="feature-card relative overflow-hidden rounded-2xl p-6 md:p-8 bg-white/95 backdrop-blur-xl border border-white/80 shadow-[0_12px_32px_rgba(0,0,0,0.22),inset_0_1px_1px_rgba(255,255,255,0.95)] flex flex-col items-center text-center group hover:bg-white hover:border-[#D8B86A]/70 hover:shadow-[0_20px_44px_rgba(0,0,0,0.32),inset_0_1px_1px_rgba(255,255,255,1)] hover:-translate-y-1.5 transition-all duration-300 w-[82vw] max-w-[320px] sm:w-[340px] md:w-auto flex-none md:flex-initial snap-center md:snap-align-none"
                             role="group" 
                             aria-roledescription="slide" 
                             aria-label="3 of 6">
                            <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-white/70 via-white/25 to-transparent pointer-events-none rounded-t-2xl"></div>

                            <div class="relative z-10 w-12 h-12 md:w-16 md:h-16 rounded-full bg-[#D4AF37]/15 flex items-center justify-center mb-4 md:mb-6 text-[#9C7618] group-hover:scale-110 group-hover:bg-[#D4AF37] group-hover:text-white transition-all duration-300">
                                <svg class="w-6 h-6 md:w-8 md:h-8" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z" /></svg>
                            </div>
                            <h3 class="relative z-10 text-base sm:text-lg md:text-xl font-serif font-bold text-[#14281D] mb-2 md:mb-3 leading-snug">Advanced Optical Sortex Processing</h3>
                            <p class="relative z-10 text-xs sm:text-sm text-[#14281D]/80 font-sans leading-relaxed">A 10-chute Sortex facility equipped with imported advanced technology and a processing capacity of <strong class="text-[#14281D] font-semibold">150 MT per day</strong>, delivering precision sorting and superior colour uniformity.</p>
                        </div>

                        <!-- Tile 4 -->
                        <div class="feature-card relative overflow-hidden rounded-2xl p-6 md:p-8 bg-white/95 backdrop-blur-xl border border-white/80 shadow-[0_12px_32px_rgba(0,0,0,0.22),inset_0_1px_1px_rgba(255,255,255,0.95)] flex flex-col items-center text-center group hover:bg-white hover:border-[#D8B86A]/70 hover:shadow-[0_20px_44px_rgba(0,0,0,0.32),inset_0_1px_1px_rgba(255,255,255,1)] hover:-translate-y-1.5 transition-all duration-300 w-[82vw] max-w-[320px] sm:w-[340px] md:w-auto flex-none md:flex-initial snap-center md:snap-align-none"
                             role="group" 
                             aria-roledescription="slide" 
                             aria-label="4 of 6">
                            <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-white/70 via-white/25 to-transparent pointer-events-none rounded-t-2xl"></div>

                            <div class="relative z-10 w-12 h-12 md:w-16 md:h-16 rounded-full bg-[#D4AF37]/15 flex items-center justify-center mb-4 md:mb-6 text-[#9C7618] group-hover:scale-110 group-hover:bg-[#D4AF37] group-hover:text-white transition-all duration-300">
                                <svg class="w-6 h-6 md:w-8 md:h-8" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205l3 1m1.5.5l-1.5-.5M6.75 7.364V3h-3v18m3-13.636l10.5-3.819" /></svg>
                            </div>
                            <h3 class="relative z-10 text-base sm:text-lg md:text-xl font-serif font-bold text-[#14281D] mb-2 md:mb-3 leading-snug">Integrated Storage Infrastructure</h3>
                            <p class="relative z-10 text-xs sm:text-sm text-[#14281D]/80 font-sans leading-relaxed"><strong class="text-[#14281D] font-semibold">30,000 MT of in-house cold storage and 10,000 MT of warehousing capacity</strong>, supporting scientific storage, quality preservation and reliable year-round supply.</p>
                        </div>

                        <!-- Tile 5 -->
                        <div class="feature-card relative overflow-hidden rounded-2xl p-6 md:p-8 bg-white/95 backdrop-blur-xl border border-white/80 shadow-[0_12px_32px_rgba(0,0,0,0.22),inset_0_1px_1px_rgba(255,255,255,0.95)] flex flex-col items-center text-center group hover:bg-white hover:border-[#D8B86A]/70 hover:shadow-[0_20px_44px_rgba(0,0,0,0.32),inset_0_1px_1px_rgba(255,255,255,1)] hover:-translate-y-1.5 transition-all duration-300 w-[82vw] max-w-[320px] sm:w-[340px] md:w-auto flex-none md:flex-initial snap-center md:snap-align-none"
                             role="group" 
                             aria-roledescription="slide" 
                             aria-label="5 of 6">
                            <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-white/70 via-white/25 to-transparent pointer-events-none rounded-t-2xl"></div>

                            <div class="relative z-10 w-12 h-12 md:w-16 md:h-16 rounded-full bg-[#D4AF37]/15 flex items-center justify-center mb-4 md:mb-6 text-[#9C7618] group-hover:scale-110 group-hover:bg-[#D4AF37] group-hover:text-white transition-all duration-300">
                                <svg class="w-6 h-6 md:w-8 md:h-8" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.948c0-.621-.504-1.125-1.125-1.125H2.25C1.629 5.5 1.125 6.004 1.125 6.625v11c0 .621.504 1.125 1.125 1.125h1.5m10.5-11.25H3.375" /></svg>
                            </div>
                            <h3 class="relative z-10 text-base sm:text-lg md:text-xl font-serif font-bold text-[#14281D] mb-2 md:mb-3 leading-snug">Operational Excellence & Dispatch Capability</h3>
                            <p class="relative z-10 text-xs sm:text-sm text-[#14281D]/80 font-sans leading-relaxed">Streamlined operations and dedicated loading and unloading infrastructure, with a maximum dispatch capacity of <strong class="text-[#14281D] font-semibold">360 MT per day — equivalent to 15 containers</strong>.</p>
                        </div>

                        <!-- Tile 6 -->
                        <div class="feature-card relative overflow-hidden rounded-2xl p-6 md:p-8 bg-white/95 backdrop-blur-xl border border-white/80 shadow-[0_12px_32px_rgba(0,0,0,0.22),inset_0_1px_1px_rgba(255,255,255,0.95)] flex flex-col items-center text-center group hover:bg-white hover:border-[#D8B86A]/70 hover:shadow-[0_20px_44px_rgba(0,0,0,0.32),inset_0_1px_1px_rgba(255,255,255,1)] hover:-translate-y-1.5 transition-all duration-300 w-[82vw] max-w-[320px] sm:w-[340px] md:w-auto flex-none md:flex-initial snap-center md:snap-align-none"
                             role="group" 
                             aria-roledescription="slide" 
                             aria-label="6 of 6">
                            <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-white/70 via-white/25 to-transparent pointer-events-none rounded-t-2xl"></div>

                            <div class="relative z-10 w-12 h-12 md:w-16 md:h-16 rounded-full bg-[#D4AF37]/15 flex items-center justify-center mb-4 md:mb-6 text-[#9C7618] group-hover:scale-110 group-hover:bg-[#D4AF37] group-hover:text-white transition-all duration-300">
                                <svg class="w-6 h-6 md:w-8 md:h-8" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                            </div>
                            <h3 class="relative z-10 text-base sm:text-lg md:text-xl font-serif font-bold text-[#14281D] mb-2 md:mb-3 leading-snug">International Quality Benchmarks</h3>
                            <p class="relative z-10 text-xs sm:text-sm text-[#14281D]/80 font-sans leading-relaxed">Every container undergoes rigorous quality assessment against defined parameters, supported by testing through leading inspection and laboratory agencies such as <strong class="text-[#14281D] font-semibold">SGS and BBQ</strong>.</p>
                        </div>

                        <!-- Right edge spacer for clean mobile snap ending -->
                        <div class="w-2 flex-shrink-0 md:hidden" aria-hidden="true"></div>

                    </div>

                    <!-- Right edge subtle fade affordance hint on mobile -->
                    <div id="features-fade-hint" class="pointer-events-none absolute -right-4 sm:-right-6 top-0 bottom-4 w-16 bg-gradient-to-l from-[#132B13] via-[#132B13]/80 to-transparent md:hidden transition-opacity duration-300 z-10"></div>
                </div>

                <!-- Mobile Navigation Dots -->
                <div id="features-dots" class="flex md:hidden items-center justify-center gap-1.5 mt-2" aria-label="Feature navigation">
                    <button type="button" data-index="0" class="feature-dot p-2 -m-2 group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D8B86A] rounded-full" aria-label="Feature 1 of 6" aria-current="true">
                        <span class="dot-pill block h-1.5 rounded-full transition-all duration-300 w-6 bg-[#D8B86A]"></span>
                    </button>
                    <button type="button" data-index="1" class="feature-dot p-2 -m-2 group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D8B86A] rounded-full" aria-label="Feature 2 of 6">
                        <span class="dot-pill block h-1.5 rounded-full transition-all duration-300 w-2 bg-white/30 group-hover:bg-[#D8B86A]/60"></span>
                    </button>
                    <button type="button" data-index="2" class="feature-dot p-2 -m-2 group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D8B86A] rounded-full" aria-label="Feature 3 of 6">
                        <span class="dot-pill block h-1.5 rounded-full transition-all duration-300 w-2 bg-white/30 group-hover:bg-[#D8B86A]/60"></span>
                    </button>
                    <button type="button" data-index="3" class="feature-dot p-2 -m-2 group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D8B86A] rounded-full" aria-label="Feature 4 of 6">
                        <span class="dot-pill block h-1.5 rounded-full transition-all duration-300 w-2 bg-white/30 group-hover:bg-[#D8B86A]/60"></span>
                    </button>
                    <button type="button" data-index="4" class="feature-dot p-2 -m-2 group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D8B86A] rounded-full" aria-label="Feature 5 of 6">
                        <span class="dot-pill block h-1.5 rounded-full transition-all duration-300 w-2 bg-white/30 group-hover:bg-[#D8B86A]/60"></span>
                    </button>
                    <button type="button" data-index="5" class="feature-dot p-2 -m-2 group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D8B86A] rounded-full" aria-label="Feature 6 of 6">
                        <span class="dot-pill block h-1.5 rounded-full transition-all duration-300 w-2 bg-white/30 group-hover:bg-[#D8B86A]/60"></span>
                    </button>
                </div>

            </div>
        </section>

@if(!request()->has('features_only'))
        {{-- SECTION 5: OUR PRODUCTS — TOP 3 FLAGSHIP COMMODITIES --}}
        <section class="w-full py-16 md:py-24 bg-white border-t border-[#EDE5D6] relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 md:mb-14">
                    <div>
                        <p class="text-xs font-sans font-bold tracking-[0.2em] uppercase text-[#826527] mb-2.5">
                            Our Products
                        </p>
                        <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-[#14281D] leading-tight">
                            Quality Agricultural Commodities.
                        </h2>
                        <p class="mt-3 text-[#14281D]/75 font-sans text-base sm:text-lg max-w-2xl">
                            Trusted supply relationships across domestic and international markets.
                        </p>
                    </div>

                    <div class="hidden md:block shrink-0">
                        <a href="/products"
                           class="inline-flex items-center gap-2 bg-[#D8B86A] hover:bg-[#C9A34E] text-[#12261C] font-sans font-semibold text-sm lg:text-base px-7 py-3 rounded-full shadow-sm hover:shadow-md transition-all duration-300 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14281D] group">
                            <span>Explore All Products</span>
                            <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                        </a>
                    </div>
                </div>

                @php
                    $flagshipProducts = [
                        [
                            'name' => 'Kabuli Chana',
                            'tagline' => 'Sortex-clean, uniform white chickpeas graded to international count standards.',
                            'img' => 'images/product1.jpeg',
                            'alt' => 'Kabuli Chana flagship white chickpeas',
                        ],
                        [
                            'name' => 'Desi Chana',
                            'tagline' => 'High-protein Malwa–Nimar chana carefully cleaned for milling and splitting.',
                            'img' => 'images/product9.jpeg',
                            'alt' => 'Desi Chana premium chickpeas',
                        ],
                        [
                            'name' => 'Pulses',
                            'tagline' => 'Selected graded pulses processed for consistent purity, colour, and moisture.',
                            'img' => 'images/product7.jpeg',
                            'alt' => 'Selected graded pulses',
                        ],
                    ];
                @endphp

                <!-- Mobile: 2 products horizontal scroll | Desktop: 3-column grid -->
                <div class="relative -mx-4 sm:-mx-6 md:mx-0">
                    <div id="products-scroller"
                         class="flex md:grid md:grid-cols-3 gap-4 sm:gap-6 lg:gap-8 overflow-x-auto md:overflow-visible snap-x snap-mandatory md:snap-none motion-safe:scroll-smooth pb-3 pt-1 md:py-0 no-scrollbar px-4 sm:px-6 md:px-0 items-stretch"
                         tabindex="0"
                         role="region"
                         aria-label="Featured agricultural commodities"
                         style="touch-action: manipulation; overscroll-behavior-x: contain;">
                        @foreach($flagshipProducts as $product)
                            <a href="/products"
                               class="product-showcase-card group {{ $loop->index === 2 ? 'hidden md:flex' : 'flex' }} flex-col bg-[#F7F1E5] rounded-2xl overflow-hidden border border-[#E6DCC8] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14281D] w-[78vw] max-w-[300px] sm:w-[320px] md:w-auto flex-none md:flex-initial snap-start md:snap-align-none scroll-ml-4 sm:scroll-ml-6">
                                <div class="aspect-[4/3] w-full overflow-hidden bg-[#EDE5D6]">
                                    <img src="{{ asset($product['img']) }}"
                                         alt="{{ $product['alt'] }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 block">
                                </div>

                                <div class="p-6 flex flex-col flex-grow">
                                    <h3 class="font-serif text-xl sm:text-2xl font-bold text-[#14281D] mb-2 group-hover:text-[#826527] transition-colors leading-snug">
                                        {{ $product['name'] }}
                                    </h3>
                                    <p class="font-sans text-sm text-[#14281D]/75 leading-relaxed mb-5 flex-grow">
                                        {{ $product['tagline'] }}
                                    </p>
                                    <span class="inline-flex items-center gap-1.5 font-sans text-sm font-semibold text-[#826527] group-hover:text-[#14281D] transition-colors mt-auto">
                                        <span>View Details</span>
                                        <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                                    </span>
                                </div>
                            </a>
                        @endforeach

                        <!-- Right edge spacer for clean mobile scroll ending -->
                        <div class="w-2 flex-shrink-0 md:hidden" aria-hidden="true"></div>
                    </div>

                    <!-- Subtle right-edge fade affordance on mobile -->
                    <div id="products-fade-hint" class="pointer-events-none absolute right-0 top-0 bottom-3 w-10 bg-gradient-to-l from-white via-white/70 to-transparent md:hidden transition-opacity duration-300 z-10"></div>
                </div>

                <!-- Mobile Navigation Dots (2 Products) -->
                <div id="products-dots" class="flex md:hidden items-center justify-center gap-1.5 mt-2" aria-label="Featured products navigation">
                    <button type="button" data-index="0" class="product-dot p-2 -m-2 group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14281D] rounded-full" aria-label="Product 1 of 2" aria-current="true">
                        <span class="dot-pill block h-1.5 rounded-full transition-all duration-300 w-6 bg-[#826527]"></span>
                    </button>
                    <button type="button" data-index="1" class="product-dot p-2 -m-2 group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14281D] rounded-full" aria-label="Product 2 of 2">
                        <span class="dot-pill block h-1.5 rounded-full transition-all duration-300 w-2 bg-[#14281D]/20"></span>
                    </button>
                </div>

                <div class="mt-6 text-center md:hidden">
                    <a href="/products"
                       class="inline-flex items-center justify-center gap-2 bg-[#D8B86A] hover:bg-[#C9A34E] text-[#12261C] font-sans font-semibold text-sm px-7 py-3 rounded-full shadow-sm transition-all duration-300 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#14281D] group">
                        <span>Explore All Products</span>
                        <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                    </a>
                </div>

            </div>
        </section>

        {{-- SECTION 6: OUR PROCESS — COMPACT HORIZONTAL STRIP --}}
        <section class="w-full py-16 md:py-24 bg-[#13291E] text-white relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#1A5C2A]/35 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-[#D8B86A]/10 blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 md:mb-12">
                    <div>
                        <p class="text-xs font-sans font-bold tracking-[0.2em] uppercase text-[#D8B86A] mb-2.5">
                            Our Processes
                        </p>
                        <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
                            From Farm Sourcing to <span class="text-[#D8B86A]">Global Supply.</span>
                        </h2>
                    </div>

                    <a href="/products#our-process"
                       class="inline-flex items-center gap-2 border border-[#D8B86A]/70 text-[#F7F1E5] hover:bg-[#D8B86A] hover:text-[#12261C] font-sans font-medium text-sm lg:text-base px-7 py-3 rounded-full transition-all duration-300 active:scale-[0.98] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D8B86A] shrink-0 self-start md:self-auto group">
                        <span>Our Process Journey</span>
                        <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                    </a>
                </div>

                @php
                    $compactSteps = [
                        ['num' => '01', 'title' => 'Procurement', 'img' => 'images/procurement.png'],
                        ['num' => '02', 'title' => 'Initial Processing', 'img' => 'images/initial_processing.png'],
                        ['num' => '03', 'title' => 'Grading', 'img' => 'images/grading.png'],
                        ['num' => '04', 'title' => 'Sortex Processing', 'img' => 'images/sortex_processing.png'],
                        ['num' => '05', 'title' => 'Quality Assurance', 'img' => 'images/quality_assurance.png'],
                        ['num' => '06', 'title' => 'Packaging & Dispatch', 'img' => 'images/packaging.png'],
                    ];
                @endphp

                <!-- Mobile: horizontal scroll strip | Desktop: 3/6-col grid -->
                <div class="relative -mx-4 sm:-mx-6 md:mx-0">
                    <div id="process-scroller"
                         class="flex md:grid md:grid-cols-3 lg:grid-cols-6 gap-4 lg:gap-5 overflow-x-auto md:overflow-visible snap-x snap-mandatory md:snap-none motion-safe:scroll-smooth pb-3 pt-1 md:py-0 no-scrollbar px-4 sm:px-6 md:px-0 relative"
                         tabindex="0"
                         role="region"
                         aria-label="Our processing stages"
                         style="touch-action: manipulation; overscroll-behavior-x: contain;">
                        @foreach($compactSteps as $step)
                            <a href="/products#our-process"
                               class="process-step-card group flex flex-col focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#D8B86A] rounded-xl w-[66vw] max-w-[235px] sm:w-[220px] md:w-auto flex-none md:flex-initial snap-start md:snap-align-none scroll-ml-4 sm:scroll-ml-6">
                                <div class="flex items-center gap-2 mb-2.5 min-h-[28px]">
                                    <span class="w-6 h-6 rounded-full bg-[#D8B86A] text-[#12261C] text-[11px] font-sans font-bold flex items-center justify-center shrink-0 shadow-sm">
                                        {{ $step['num'] }}
                                    </span>
                                    <span class="text-[11px] font-sans font-semibold uppercase tracking-wider text-[#F7F1E5]/95 group-hover:text-[#D8B86A] transition-colors leading-tight">
                                        {{ $step['title'] }}
                                    </span>
                                </div>

                                <div class="relative mt-auto">
                                    <div class="aspect-[4/3] w-full rounded-xl overflow-hidden border border-white/15 bg-[#0D1E15] shadow-md group-hover:border-[#D8B86A]/60 transition-colors duration-300">
                                        <img src="{{ asset($step['img']) }}"
                                             alt="{{ $step['title'] }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 block">
                                    </div>

                                    @if(!$loop->last)
                                        <span aria-hidden="true" class="flex md:hidden lg:flex items-center justify-center absolute -right-[14px] lg:-right-[17px] top-1/2 -translate-y-1/2 text-[#D8B86A]/85 pointer-events-none z-20">
                                            <svg class="w-3 h-3 lg:w-3.5 lg:h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                            </svg>
                                        </span>
                                    @endif
                                </div>
                            </a>
                        @endforeach

                        <!-- Right edge spacer for clean mobile scroll ending -->
                        <div class="w-2 flex-shrink-0 md:hidden" aria-hidden="true"></div>
                    </div>

                    <!-- Subtle right-edge fade affordance on mobile -->
                    <div id="process-fade-hint" class="pointer-events-none absolute right-0 top-0 bottom-3 w-10 bg-gradient-to-l from-[#13291E] via-[#13291E]/70 to-transparent md:hidden transition-opacity duration-300 z-10"></div>
                </div>

                <!-- Mobile Navigation Dots & Swipe Affordance (6 Steps) -->
                <div class="flex md:hidden flex-col items-center gap-2.5 mt-3">
                    <div id="process-dots" class="flex items-center justify-center gap-1.5" aria-label="Process steps navigation">
                        @foreach($compactSteps as $step)
                            <button type="button" data-index="{{ $loop->index }}" class="process-dot p-2 -m-2 group focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D8B86A] rounded-full" aria-label="Step {{ $loop->iteration }} of {{ count($compactSteps) }}" @if($loop->first) aria-current="true" @endif>
                                <span class="dot-pill block h-1.5 rounded-full transition-all duration-300 {{ $loop->first ? 'w-6 bg-[#D8B86A]' : 'w-2 bg-white/25' }}"></span>
                            </button>
                        @endforeach
                    </div>
                    <p class="text-[11px] font-sans text-[#F7F1E5]/70 tracking-wide inline-flex items-center gap-1.5">
                        <span>Swipe horizontally through all 6 stages</span>
                        <span aria-hidden="true" class="text-[#D8B86A]">&rarr;</span>
                    </p>
                </div>

            </div>
        </section>
@endif
    </div>

    <style>
        .businessUnitsSwiper .swiper-wrapper {
            transition-timing-function: linear !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // 1. Initialize Hero Slider
            if (document.querySelector('.heroSwiper')) {
                new Swiper('.heroSwiper', {
                    loop: true,
                    effect: 'fade',
                    fadeEffect: { crossFade: true },
                    autoplay: prefersReducedMotion ? false : { delay: 5000, disableOnInteraction: false },
                    speed: prefersReducedMotion ? 0 : 1500,
                });
            }

            // 2. Initialize GSAP Scroll Animations for About JAI
            if (!prefersReducedMotion) {
                if (document.querySelector('.gs-reveal')) {
                    gsap.fromTo('.gs-reveal', 
                        { y: 40, opacity: 0 },
                        { 
                            y: 0, opacity: 1, duration: 1, ease: "power3.out",
                            scrollTrigger: { trigger: '.gs-reveal', start: "top 85%" }
                        }
                    );
                }

                if (document.querySelector('.gs-reveal-delayed')) {
                    gsap.fromTo('.gs-reveal-delayed', 
                        { y: 40, opacity: 0 },
                        { 
                            y: 0, opacity: 1, duration: 1, delay: 0.15, ease: "power3.out",
                            scrollTrigger: { trigger: '.gs-reveal-delayed', start: "top 85%" }
                        }
                    );
                }
            }

            // 3. Initialize Subsidiaries Carousel
            if (document.querySelector('.businessUnitsSwiper')) {
                new Swiper('.businessUnitsSwiper', {
                    loop: true,
                    speed: 4000, 
                    autoplay: prefersReducedMotion ? false : { delay: 0, disableOnInteraction: false, pauseOnMouseEnter: true },
                    slidesPerView: 2, 
                    spaceBetween: 30,
                    breakpoints: {
                        640: { slidesPerView: 2, spaceBetween: 40 }, 
                        768: { slidesPerView: 3, spaceBetween: 50 }, 
                        1024: { slidesPerView: 4, spaceBetween: 60 }, 
                    }
                });
            }

            // 4. GSAP Feature Cards Animation & Mobile Horizontal Carousel Nudge
            if (window.innerWidth >= 768) {
                if (!prefersReducedMotion) {
                    gsap.fromTo('.feature-card', 
                        { y: 50, opacity: 0 },
                        {
                            y: 0, 
                            opacity: 1, 
                            duration: 0.8, 
                            stagger: 0.15, 
                            ease: "power2.out",
                            scrollTrigger: {
                                trigger: '#key-features-section',
                                start: "top 85%",
                            }
                        }
                    );
                }
            } else {
                // Mobile Entry Animation
                if (!prefersReducedMotion) {
                    gsap.fromTo('.feature-card',
                        { opacity: 0, y: 30 },
                        {
                            opacity: 1,
                            y: 0,
                            duration: 0.7,
                            stagger: 0.08,
                            ease: "power2.out",
                            scrollTrigger: {
                                trigger: '#key-features-section',
                                start: "top 85%",
                            }
                        }
                    );
                }

                // Reusable Mobile Carousel Helper (Dots, Fade Affordance, Subtle Nudge)
                function setupMobileCarousel({
                    scrollerId,
                    triggerSelector,
                    cardSelector,
                    dotSelector,
                    fadeHintId,
                    activeDotClass,
                    inactiveDotClass,
                    nudgeDistance = -40,
                    inlineAlign = 'start',
                }) {
                    const scroller = document.getElementById(scrollerId);
                    if (!scroller) return;

                    if (!prefersReducedMotion) {
                        ScrollTrigger.create({
                            trigger: triggerSelector || scroller,
                            start: "top 80%",
                            once: true,
                            onEnter: () => {
                                gsap.timeline({ delay: 0.3 })
                                    .to(`${scroller.id ? '#' + scroller.id + ' ' : ''}${cardSelector}`, {
                                        x: nudgeDistance,
                                        duration: 0.45,
                                        ease: "power2.out",
                                        stagger: 0.02
                                    })
                                    .to(`${scroller.id ? '#' + scroller.id + ' ' : ''}${cardSelector}`, {
                                        x: 0,
                                        duration: 0.6,
                                        ease: "elastic.out(1, 0.55)",
                                        stagger: 0.02
                                    });
                            }
                        });
                    }

                    const dots = document.querySelectorAll(dotSelector);
                    const fadeHint = document.getElementById(fadeHintId);
                    const cards = Array.from(scroller.querySelectorAll(cardSelector)).filter(
                        (el) => el.offsetParent !== null
                    );

                    let ticking = false;
                    scroller.addEventListener('scroll', () => {
                        if (ticking) return;
                        ticking = true;
                        window.requestAnimationFrame(() => {
                            const scrollLeft = scroller.scrollLeft;
                            const maxScroll = scroller.scrollWidth - scroller.clientWidth;
                            const cardWidth = cards[0]?.offsetWidth || 260;
                            const gap = 16;

                            let activeIndex = Math.min(
                                dots.length - 1,
                                Math.max(0, Math.round(scrollLeft / (cardWidth + gap)))
                            );
                            if (maxScroll > 0 && scrollLeft >= maxScroll - 12) {
                                activeIndex = dots.length - 1;
                            }

                            dots.forEach((dot, idx) => {
                                const pill = dot.querySelector('.dot-pill');
                                if (!pill) return;
                                if (idx === activeIndex) {
                                    pill.className = `dot-pill block h-1.5 rounded-full transition-all duration-300 ${activeDotClass}`;
                                    dot.setAttribute('aria-current', 'true');
                                } else {
                                    pill.className = `dot-pill block h-1.5 rounded-full transition-all duration-300 ${inactiveDotClass}`;
                                    dot.removeAttribute('aria-current');
                                }
                            });

                            if (fadeHint) {
                                fadeHint.style.opacity = scrollLeft >= maxScroll - 20 ? '0' : '1';
                            }

                            ticking = false;
                        });
                    }, { passive: true });

                    dots.forEach((dot) => {
                        dot.addEventListener('click', () => {
                            const idx = parseInt(dot.getAttribute('data-index'), 10);
                            if (cards[idx]) {
                                cards[idx].scrollIntoView({
                                    behavior: prefersReducedMotion ? 'auto' : 'smooth',
                                    inline: inlineAlign,
                                    block: 'nearest'
                                });
                            }
                        });
                    });
                }

                setupMobileCarousel({
                    scrollerId: 'features-scroller',
                    triggerSelector: '#key-features-section',
                    cardSelector: '.feature-card',
                    dotSelector: '.feature-dot',
                    fadeHintId: 'features-fade-hint',
                    activeDotClass: 'w-6 bg-[#D8B86A]',
                    inactiveDotClass: 'w-2 bg-white/30 group-hover:bg-[#D8B86A]/60',
                    nudgeDistance: -50,
                    inlineAlign: 'center',
                });

                setupMobileCarousel({
                    scrollerId: 'products-scroller',
                    triggerSelector: '#products-scroller',
                    cardSelector: '.product-showcase-card',
                    dotSelector: '.product-dot',
                    fadeHintId: 'products-fade-hint',
                    activeDotClass: 'w-6 bg-[#826527]',
                    inactiveDotClass: 'w-2 bg-[#14281D]/20',
                    nudgeDistance: -36,
                    inlineAlign: 'start',
                });

                setupMobileCarousel({
                    scrollerId: 'process-scroller',
                    triggerSelector: '#process-scroller',
                    cardSelector: '.process-step-card',
                    dotSelector: '.process-dot',
                    fadeHintId: 'process-fade-hint',
                    activeDotClass: 'w-6 bg-[#D8B86A]',
                    inactiveDotClass: 'w-2 bg-white/25',
                    nudgeDistance: -40,
                    inlineAlign: 'start',
                });
            }

        });
    </script>
</x-layouts.app>
