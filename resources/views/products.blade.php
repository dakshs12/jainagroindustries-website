<x-layouts.app>

    <div class="w-full overflow-clip bg-[#FCF8F2]">
@if(!request()->has('process_only'))
        <section class="relative w-full flex flex-col items-center justify-start pt-8 md:pt-14 pb-8 md:pb-12 bg-[#050505]">
            
            <img src="{{ asset('images/produce-hero.jpg') }}" 
                 alt="Premium Agricultural Produce" 
                 fetchpriority="high"
                 width="2000"
                 height="1333"
                 class="absolute inset-0 w-full h-full object-cover opacity-35">
            
            <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/40 to-transparent pointer-events-none"></div>
            <div class="absolute -bottom-[2px] left-0 w-full h-10 md:h-14 bg-gradient-to-t from-[#FCF8F2] to-transparent pointer-events-none z-0"></div>

            <div class="relative z-10 text-center px-4 max-w-4xl mx-auto w-full">
                <div class="inline-flex items-center justify-center gap-2 md:gap-4 mb-4 md:mb-6 opacity-0 translate-y-5" id="hero-subtitle">
                    <div class="w-8 md:w-12 h-[1px] bg-[#D4AF37]"></div>
                    <span class="text-[#D4AF37] uppercase tracking-[0.2em] md:tracking-[0.3em] text-xs md:text-sm font-bold">Premium Quality</span>
                    <div class="w-8 md:w-12 h-[1px] bg-[#D4AF37]"></div>
                </div>
                
                <h1 class="text-[2.25rem] leading-[1.1] sm:text-5xl md:text-6xl lg:text-7xl font-serif font-bold text-white mb-4 md:mb-6 opacity-0 translate-y-5 drop-shadow-lg" id="hero-title">
                    Our <span class="italic text-transparent bg-clip-text bg-gradient-to-r from-[#D4AF37] to-[#F3E5AB]">Produce.</span>
                </h1>
                
                <p class="text-gray-300 text-sm md:text-lg font-sans max-w-2xl mx-auto font-light leading-relaxed opacity-0 translate-y-5 px-2" id="hero-text">
                    Sourced directly from the fertile Malwa-Nimar region, processed with state-of-the-art sortex technology, and exported globally with unmatched consistency.
                </p>
            </div>
        </section>

        <section class="relative w-full pt-8 md:pt-10 pb-16 md:py-24 px-4 z-20 bg-[#FCF8F2]">
            <div class="max-w-7xl mx-auto">
                
                <div class="flex flex-wrap items-center justify-center gap-3 md:gap-6 mb-12 md:mb-16 filter-anim opacity-0 translate-y-5">
                    <button type="button" class="px-6 py-2 rounded-full border-2 border-[#1A2F24] bg-[#1A2F24] text-white font-sans font-bold text-sm md:text-base uppercase tracking-wider transition-all hover:shadow-lg">All</button>
                    <button type="button" class="px-6 py-2 rounded-full border-2 border-gray-300 bg-transparent text-gray-500 hover:border-[#D4AF37] hover:text-[#D4AF37] font-sans font-bold text-sm md:text-base uppercase tracking-wider transition-all">Pulses</button>
                    <button type="button" class="px-6 py-2 rounded-full border-2 border-gray-300 bg-transparent text-gray-500 hover:border-[#D4AF37] hover:text-[#D4AF37] font-sans font-bold text-sm md:text-base uppercase tracking-wider transition-all">Grains</button>
                    <button type="button" class="px-6 py-2 rounded-full border-2 border-gray-300 bg-transparent text-gray-500 hover:border-[#D4AF37] hover:text-[#D4AF37] font-sans font-bold text-sm md:text-base uppercase tracking-wider transition-all">Oil Seeds</button>
                </div>

                @php
                    $products = [
                        ['name' => 'Kabuli Chickpeas', 'category' => 'Pulses', 'specs' => 'Sizes: 42-44, 44-46, 58-60', 'desc' => 'Premium, sortex-clean white chickpeas known for their large size and excellent cooking quality.', 'img' => asset('images/product1.jpeg')],
                        ['name' => 'Desi Chickpeas', 'category' => 'Pulses', 'specs' => 'Grade: Machine Clean / Sortex', 'desc' => 'High-protein brown chickpeas sourced directly from the Malwa region, ideal for milling and splitting.', 'img' => asset('images/product9.jpeg')],
                        ['name' => 'Soybean Seeds', 'category' => 'Oil Seeds', 'specs' => 'Moisture: 10% Max', 'desc' => 'Non-GMO, high-oil content soybeans perfectly graded for industrial extraction and food processing.', 'img' => asset('images/product4.jpeg')],
                        ['name' => 'Yellow Maize', 'category' => 'Grains', 'specs' => 'Aflatoxin: Under 20 PPB', 'desc' => 'Golden yellow corn, naturally dried and carefully stored to maintain maximum nutritional value.', 'img' => asset('images/product2.jpeg')],
                        ['name' => 'Durum Wheat', 'category' => 'Grains', 'specs' => 'Protein: 12% Min', 'desc' => 'Hard, premium-grade wheat ideal for pasta, semolina, and high-end bakery applications.', 'img' => asset('images/product3.jpeg')],
                        ['name' => 'Green Peas', 'category' => 'Pulses', 'specs' => 'Color: 100% Natural Green', 'desc' => 'Vibrant, sortex-cleaned whole green peas offering a perfect balance of taste and firm texture.', 'img' => asset('images/product7.jpeg')],
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">
                    
                    @foreach($products as $product)
                        <div class="product-card group flex flex-col bg-white rounded-[2rem] overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.03)] border border-gray-100 hover:border-[#D4AF37]/50 hover:shadow-[0_20px_50px_rgba(212,175,55,0.15)] transition-all duration-500 transform hover:-translate-y-2">
                            
                            <div class="relative h-64 overflow-hidden w-full bg-gray-100">
                                <img src="{{ $product['img'] }}" alt="{{ $product['name'] }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                
                                <div class="absolute top-4 left-4 bg-[#1A2F24]/90 backdrop-blur-sm px-4 py-1.5 rounded-full">
                                    <span class="text-white text-[10px] md:text-xs font-bold uppercase tracking-widest">{{ $product['category'] }}</span>
                                </div>
                            </div>

                            <div class="p-6 md:p-8 flex flex-col flex-grow">
                                <h3 class="text-2xl md:text-3xl font-serif font-bold text-[#1A2F24] mb-2 group-hover:text-[#D4AF37] transition-colors leading-tight">
                                    {{ $product['name'] }}
                                </h3>
                                
                                <div class="flex items-center gap-2 mb-4">
                                    <svg class="w-4 h-4 text-[#D4AF37]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <span class="text-xs md:text-sm font-sans font-bold text-gray-500 uppercase tracking-wide">{{ $product['specs'] }}</span>
                                </div>

                                <p class="text-gray-600 font-sans text-sm md:text-base leading-relaxed mb-8 flex-grow">
                                    {{ $product['desc'] }}
                                </p>

                                <a href="/contact" class="inline-flex items-center justify-between w-full border-t border-gray-100 pt-4 group/btn mt-auto">
                                    <span class="text-[#1A2F24] font-bold font-sans uppercase tracking-wider text-sm group-hover/btn:text-[#D4AF37] transition-colors">Request Quote</span>
                                    <svg class="w-5 h-5 text-[#1A2F24] transform group-hover/btn:translate-x-2 group-hover/btn:text-[#D4AF37] transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                                </a>
                            </div>

                        </div>
                    @endforeach

                </div>
            </div>
        </section>
@endif

        {{-- DETAILED OUR PROCESS TIMELINE (Migrated from Homepage) --}}
        <section id="our-process" class="scroll-mt-24 lg:scroll-mt-28 py-24 md:py-32 bg-[#EBF4EC] relative overflow-hidden">
            <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 relative">
                
                <div class="text-center mb-12 md:mb-16 relative z-10 max-w-3xl mx-auto">
                    <h2 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-brand-charcoal mb-3 md:mb-4">
                        Our <span class="text-brand-gold">Process</span>
                    </h2>
                    <h3 class="font-serif text-xl sm:text-2xl md:text-3xl font-bold text-brand-charcoal leading-snug">
                        From Farm Sourcing to <span class="text-brand-gold">Global Supply</span>, <br class="hidden sm:inline">because Every Grain has a Story.
                    </h3>
                </div>

                @php
                    $processSteps = [
                        [
                            'num' => '1',
                            'badge' => 'STEP 01',
                            'title' => 'Procurement',
                            'img' => 'images/procurement.png',
                            'alt' => 'Procurement',
                            'bullets' => [
                                'Sourcing premium Kabuli Chana through our established Malwa–Nimar procurement network.',
                                'Building strong sourcing connections across <strong class="text-brand-charcoal font-semibold">Anjad, Singhana–Bikangaon, Sillod, Dhamnod, Khargone and Badnagar</strong>.',
                                'Selecting raw produce with a focus on grain size, appearance and quality.',
                            ],
                        ],
                        [
                            'num' => '2',
                            'badge' => 'STEP 02',
                            'title' => 'Initial Processing',
                            'img' => 'images/initial_processing.png',
                            'alt' => 'Initial Processing',
                            'bullets' => [
                                'Removing stones and heavy impurities through advanced destoning systems.',
                                'Eliminating metallic contaminants through precision magnetic separation.',
                                'Separating hollow and lightweight grains through gravity-based cleaning.',
                            ],
                        ],
                        [
                            'num' => '3',
                            'badge' => 'STEP 03',
                            'title' => 'Core Processing &mdash; Grading',
                            'img' => 'images/grading.png',
                            'alt' => 'Core Processing — Grading',
                            'bullets' => [
                                '<strong class="text-brand-charcoal font-semibold">700 MT per day processing capacity</strong> across our integrated operations.',
                                'Precision grading into uniform sizes using internationally recognised US count standards.',
                                'Segregating multiple size grades to meet diverse buyer specifications.',
                            ],
                        ],
                        [
                            'num' => '4',
                            'badge' => 'STEP 04',
                            'title' => 'Sortex Processing',
                            'img' => 'images/sortex_processing.png',
                            'alt' => 'Sortex Processing',
                            'bullets' => [
                                'Advanced optical sorting technology identifies unwanted discoloured grains.',
                                'Removing reddish, blackish and other visually defective particles with precision.',
                                'Enhancing colour uniformity for a cleaner, more consistent appearance.',
                            ],
                        ],
                        [
                            'num' => '5',
                            'badge' => 'STEP 05',
                            'title' => 'Quality Assurance',
                            'img' => 'images/quality_assurance.png',
                            'alt' => 'Quality Assurance',
                            'bullets' => [
                                'Independent laboratory testing through reputed agencies, including <strong class="text-brand-charcoal font-semibold">SGS, BBQ and others</strong>.',
                                'Evaluating moisture, defect percentage, grain count and foreign matter.',
                                'Maintaining quality checks to ensure consistency across every processed lot.',
                            ],
                        ],
                        [
                            'num' => '6',
                            'badge' => 'STEP 06',
                            'title' => 'Packaging & Dispatch',
                            'img' => 'images/packaging.png',
                            'alt' => 'Packaging & Dispatch',
                            'bullets' => [
                                'Offering PP bags, customised packaging and private-label solutions as per buyer requirements.',
                                'Facilitating efficient bulk loading and dispatch through established logistics channels.',
                                'Connecting domestic and international buyers through our integrated supply network.',
                            ],
                        ],
                    ];
                @endphp

                <div class="relative wrap-timeline">
                    <div class="absolute left-3.5 md:left-1/2 top-0 bottom-0 w-1 bg-gray-200 transform -translate-x-1/2 rounded-full z-0"></div>
                    <div id="timeline-progress" class="absolute left-3.5 md:left-1/2 top-0 w-1 bg-brand-gold transform -translate-x-1/2 rounded-full h-0 origin-top z-10"></div>

                    @foreach($processSteps as $step)
                        @php $isCardLeft = $loop->odd; @endphp
                        <div class="timeline-item relative flex flex-col md:flex-row items-stretch justify-between {{ $loop->last ? 'mb-0' : 'mb-12 md:mb-24' }} w-full gs-timeline-item pl-8 sm:pl-10 md:pl-0">
                            
                            <!-- Mobile Timeline Node -->
                            <div class="md:hidden absolute left-3.5 -translate-x-1/2 top-8 w-6 h-6 rounded-full bg-white border-2 border-gray-200 flex items-center justify-center z-20 timeline-node transition-colors duration-500 shadow-sm">
                                <span class="w-2 h-2 rounded-full bg-gray-200 node-inner transition-colors duration-500"></span>
                            </div>

                            <!-- Desktop-Only Image -->
                            <div class="hidden md:flex w-full md:w-[45%] {{ $isCardLeft ? 'md:pl-12 md:order-3' : 'md:pr-12 md:order-1' }} gs-timeline-image flex-col justify-center">
                                <div class="relative w-full h-[400px] rounded-2xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-gray-100 group">
                                    <img src="{{ asset($step['img']) }}" alt="{{ $step['alt'] }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy">
                                </div>
                            </div>

                            <!-- Desktop Center Node -->
                            <div class="hidden md:flex absolute left-1/2 w-12 h-12 rounded-full bg-white border-4 border-gray-200 items-center justify-center transform -translate-x-1/2 z-20 timeline-node transition-colors duration-500">
                                <span class="w-4 h-4 rounded-full bg-gray-200 node-inner transition-colors duration-500"></span>
                            </div>

                            <!-- Card (Unified on mobile, text-only on desktop) -->
                            <div class="w-full md:w-[45%] {{ $isCardLeft ? 'md:pr-12 md:order-1' : 'md:pl-12 md:order-3' }} flex flex-col justify-center">
                                <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 relative text-left card-content h-full flex flex-col justify-center overflow-hidden">
                                    
                                    <!-- Mobile Integrated Image Header -->
                                    <div class="md:hidden relative w-full h-44 sm:h-52 overflow-hidden bg-gray-100">
                                        <img src="{{ asset($step['img']) }}" alt="{{ $step['alt'] }}" class="w-full h-full object-cover" loading="lazy">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                                        <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md text-white border border-white/20 flex items-center gap-1.5 shadow-sm">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37]"></span>
                                            <span class="text-[11px] font-sans font-bold tracking-wider text-[#D4AF37]">{{ $step['badge'] }}</span>
                                        </div>
                                    </div>

                                    <div class="p-6 md:p-8">
                                        @if($isCardLeft)
                                            <div class="hidden md:block absolute top-1/2 -right-3 w-6 h-6 bg-white border-t border-r border-gray-100 transform -translate-y-1/2 rotate-45"></div>
                                        @else
                                            <div class="hidden md:block absolute top-1/2 -left-3 w-6 h-6 bg-white border-b border-l border-gray-100 transform -translate-y-1/2 rotate-45"></div>
                                        @endif

                                        <div class="flex items-center gap-3 md:gap-4 mb-4 md:mb-6 pb-3 md:pb-4 border-b border-gray-100">
                                            <span class="hidden md:flex w-10 h-10 rounded-full bg-brand-gold/10 text-brand-gold items-center justify-center font-bold text-lg font-serif">{{ $step['num'] }}</span>
                                            <h3 class="font-serif text-xl sm:text-2xl font-bold text-brand-charcoal">{!! $step['title'] !!}</h3>
                                        </div>

                                        <div class="space-y-3 md:space-y-4">
                                            @foreach($step['bullets'] as $bullet)
                                                <div class="border-l-2 border-brand-green pl-3.5 md:pl-4">
                                                    <p class="font-sans text-[14px] sm:text-[15px] font-medium text-brand-charcoal/80 leading-relaxed">{!! $bullet !!}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                <div class="mt-16 md:mt-24 text-center relative z-10 max-w-3xl mx-auto px-4">
                    <div class="w-16 h-0.5 bg-brand-gold/40 mx-auto mb-6"></div>
                    <p class="font-serif italic text-lg md:text-xl text-brand-charcoal font-medium leading-relaxed">
                        &ldquo;From the fields of Malwa–Nimar to markets across the world &mdash; every grain carries our commitment to quality.&rdquo;
                    </p>
                </div>
            </div>
        </section>

@if(!request()->has('process_only'))
        <section class="w-full py-20 bg-[#1A2F24] relative overflow-hidden">
            <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(#D4AF37 1px, transparent 1px); background-size: 30px 30px;"></div>
            
            <div class="relative z-10 max-w-4xl mx-auto px-4 text-center">
                <h2 class="text-3xl md:text-5xl font-serif text-white font-bold mb-6 leading-tight">
                    Looking for <span class="italic text-[#D4AF37]">Bulk Specifications?</span>
                </h2>
                <p class="text-gray-300 font-sans text-base md:text-xl leading-relaxed mb-10 max-w-2xl mx-auto">
                    Our team provides tailored packing, precise grading, and seamless global logistics. Reach out to discuss your exact requirements.
                </p>
                <a href="/contact" class="inline-block bg-[#D4AF37] text-[#1A2F24] px-10 py-4 rounded-full font-sans font-bold text-sm md:text-base uppercase tracking-wider hover:bg-white hover:shadow-[0_10px_30px_rgba(212,175,55,0.3)] transition-all duration-300 transform hover:-translate-y-1">
                    Contact Our Export Team
                </a>
            </div>
        </section>
@endif

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            gsap.registerPlugin(ScrollTrigger);
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // 1. HERO ANIMATIONS
            if (document.getElementById('hero-subtitle')) {
                if (prefersReducedMotion) {
                    gsap.set(["#hero-subtitle", "#hero-title", "#hero-text"], { opacity: 1, y: 0 });
                } else {
                    let heroTl = gsap.timeline();
                    heroTl.to("#hero-subtitle", { opacity: 1, y: 0, duration: 0.8, ease: "power3.out", delay: 0.2 })
                          .to("#hero-title", { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" }, "-=0.4")
                          .to("#hero-text", { opacity: 1, y: 0, duration: 0.8, ease: "power3.out" }, "-=0.4");
                }
            }

            // 2. FILTER BADGES ANIMATION
            if (document.querySelector('.filter-anim')) {
                if (prefersReducedMotion) {
                    gsap.set('.filter-anim', { y: 0, opacity: 1 });
                } else {
                    gsap.to('.filter-anim', {
                        y: 0, opacity: 1, duration: 1, ease: "power3.out",
                        scrollTrigger: { trigger: '.filter-anim', start: "top 90%" }
                    });
                }
            }

            // 3. PRODUCT CARDS SNAPPY CASCADE
            if (document.querySelector('.product-card') && !prefersReducedMotion) {
                gsap.fromTo('.product-card', 
                    { y: 40, opacity: 0 }, 
                    {
                        y: 0, 
                        opacity: 1, 
                        duration: 0.6, 
                        stagger: 0.1,
                        ease: "sine.out",
                        scrollTrigger: {
                            trigger: '.product-card',
                            start: "top 85%", 
                            toggleActions: "play none none reverse"
                        }
                    }
                );
            }

            // 4. ANIMATED CENTER TIMELINE (OUR PROCESS)
            if (document.querySelector('.wrap-timeline')) {
                gsap.to("#timeline-progress", {
                    height: "100%",
                    ease: "none",
                    scrollTrigger: {
                        trigger: ".wrap-timeline",
                        start: "top center", 
                        end: "bottom center", 
                        scrub: true, 
                    }
                });

                const timelineItems = gsap.utils.toArray('.gs-timeline-item');
                
                timelineItems.forEach((item, i) => {
                    const isLeftText = i % 2 === 0; 
                    const card = item.querySelector('.card-content');
                    const image = item.querySelector('.gs-timeline-image');
                    const nodes = item.querySelectorAll('.timeline-node');
                    const nodeInners = item.querySelectorAll('.node-inner');

                    if (!prefersReducedMotion) {
                        if (window.innerWidth >= 768) {
                            const cardXOffset = isLeftText ? -50 : 50;
                            const imageXOffset = isLeftText ? 50 : -50;

                            if (card) {
                                gsap.from(card, {
                                    x: cardXOffset,
                                    y: 30,
                                    opacity: 0,
                                    duration: 0.8,
                                    ease: "power3.out",
                                    scrollTrigger: {
                                        trigger: item,
                                        start: "top 80%", 
                                    }
                                });
                            }

                            if (image) {
                                gsap.from(image, {
                                    x: imageXOffset,
                                    y: 30,
                                    opacity: 0,
                                    duration: 0.8,
                                    delay: 0.2, 
                                    ease: "power3.out",
                                    scrollTrigger: {
                                        trigger: item,
                                        start: "top 80%", 
                                    }
                                });
                            }
                        } else if (card) {
                            gsap.fromTo(card, 
                                { y: 25, opacity: 0 },
                                {
                                    y: 0,
                                    opacity: 1,
                                    duration: 0.6,
                                    ease: "power2.out",
                                    scrollTrigger: {
                                        trigger: item,
                                        start: "top 90%",
                                    }
                                }
                            );
                        }
                    }

                    ScrollTrigger.create({
                        trigger: item,
                        start: "top center",
                        onEnter: () => {
                            nodes.forEach(n => {
                                n.classList.remove('border-gray-200');
                                n.classList.add('border-brand-gold');
                            });
                            nodeInners.forEach(ni => {
                                ni.classList.remove('bg-gray-200');
                                ni.classList.add('bg-brand-gold');
                            });
                        },
                        onLeaveBack: () => { 
                            nodes.forEach(n => {
                                n.classList.remove('border-brand-gold');
                                n.classList.add('border-gray-200');
                            });
                            nodeInners.forEach(ni => {
                                ni.classList.remove('bg-brand-gold');
                                ni.classList.add('bg-gray-200');
                            });
                        }
                    });
                });
            }

            // 5. ENSURE CLEAN HASH ANCHOR ALIGNMENT BELOW STICKY NAVBAR ON NAVIGATION
            if (window.location.hash) {
                const anchorTarget = document.querySelector(window.location.hash);
                if (anchorTarget) {
                    const snapToAnchor = () => {
                        anchorTarget.scrollIntoView({ behavior: 'instant', block: 'start' });
                        ScrollTrigger.refresh();
                    };
                    requestAnimationFrame(snapToAnchor);
                    window.addEventListener('load', snapToAnchor, { once: true });
                }
            }

        });
    </script>
</x-layouts.app>
