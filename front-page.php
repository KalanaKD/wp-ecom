<?php get_header(); ?>

<main class="relative z-20">

    <!-- ============================================================
         SECTION 1: HERO
         ============================================================ -->
    <section class="min-h-screen flex flex-col justify-center px-margin-mobile md:px-margin-desktop pt-36 sm:pt-40 md:pt-32 pb-16 relative overflow-hidden reveal">
        <div class="max-w-container-max mx-auto w-full grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-8 space-y-6 sm:space-y-8 md:space-y-10">
                <div class="inline-flex items-center gap-3 bg-surface-container-high/50 backdrop-blur-md px-4 py-2 rounded-full border border-white/20 bezier-transition hover:border-primary-container/30 group">
                    <div class="relative w-10 h-10 flex items-center justify-center flex-shrink-0">
                        <svg class="absolute inset-0 w-full h-full kinetic-rotate text-primary-container" viewBox="0 0 100 100">
                            <path d="M50 0L61.2 38.8L100 50L61.2 61.2L50 100L38.8 61.2L0 50L38.8 38.8Z" fill="currentColor" opacity="0.2"></path>
                        </svg>
                        <span class="material-symbols-outlined text-primary-container" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    <span class="text-label-caps tracking-[0.2em] uppercase text-on-surface-variant font-black">Certified Partner</span>
                </div>
                <h1 class="font-h1 text-[36px] leading-[1.1] xs:text-h1-mobile md:text-h1 max-w-4xl text-on-surface tracking-tight">
                    Get Expert Help with your Assignments.
                </h1>
                <p class="text-[15px] sm:text-body-lg text-on-surface-variant/80 max-w-2xl leading-relaxed">
                    Connect with qualified tutors for personalized help, or share your expertise and earn money.
                    Professional guidance tailored to your academic journey.
                </p>
                <div class="flex flex-wrap items-center gap-4 sm:gap-6 pt-4">
                    <div class="flex -space-x-3">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border-2 border-white bg-surface-dim overflow-hidden shadow-sm">
                            <img class="w-full h-full object-cover" src="<?php echo esc_url( cs_asset( 'images/avatar-student-1.jpg' ) ); ?>" alt="Student" />
                        </div>
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border-2 border-white bg-surface-dim overflow-hidden shadow-sm">
                            <img class="w-full h-full object-cover" src="<?php echo esc_url( cs_asset( 'images/avatar-student-2.jpg' ) ); ?>" alt="Student" />
                        </div>
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border-2 border-white bg-primary flex items-center justify-center text-white text-body-sm font-bold shadow-sm">+</div>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-h3 text-lg sm:text-xl font-bold">600+</span>
                        <span class="text-label-caps text-on-surface-variant/60 uppercase">Trusted Students</span>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-4 hidden lg:block relative">
                <div class="w-full aspect-[4/5] rounded-[3rem] overflow-hidden border border-white/40 shadow-2xl relative group">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000"
                        src="<?php echo esc_url( cs_asset( 'images/hero-expertise-hub.jpg' ) ); ?>"
                        alt="Expertise Hub" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-10 left-10 right-10">
                        <div class="flex flex-col gap-2">
                            <span class="text-white/60 text-label-caps tracking-widest uppercase">Expertise Hub</span>
                            <h3 class="text-white font-h3 text-2xl">360+ Verified Tutors</h3>
                        </div>
                    </div>
                </div>
                <div class="absolute -top-12 -right-12 w-32 h-32 glass-pill rounded-full flex items-center justify-center kinetic-rotate z-10">
                    <span class="material-symbols-outlined text-4xl text-primary-container">school</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION 2: ABOUT / STUDIO
         ============================================================ -->
    <section class="py-20 sm:py-28 md:py-32 bg-white px-margin-mobile md:px-margin-desktop relative reveal" id="studio">
        <div class="max-w-container-max mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 sm:gap-16 lg:gap-24 items-start">
                <div class="space-y-8 sm:space-y-10 md:space-y-12">
                    <div class="flex items-center gap-4 group">
                        <span class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-primary-container text-white flex items-center justify-center font-bold text-h3 group-hover:rotate-12 bezier-transition flex-shrink-0">1</span>
                        <span class="text-label-caps text-primary tracking-[0.3em] font-black uppercase">Introducing Chrisentia Solutions</span>
                    </div>
                    <h2 class="font-h2 text-[30px] leading-[1.15] sm:text-h2-mobile md:text-h2 text-on-surface">
                        Strategy-led academic support, delivering results for students globally.
                    </h2>
                    <p class="text-[15px] sm:text-body-lg text-on-surface-variant leading-relaxed max-w-xl">
                        Achieve academic excellence with guidance from highly qualified experts. Connect with
                        Masters graduates, Engineering professionals, and subject-matter specialists who provide
                        accurate, personalized support tailored to your learning goals.
                    </p>
                    <div class="grid grid-cols-1 xs:grid-cols-2 gap-6 sm:gap-8 pt-6 sm:pt-8 border-t border-outline-variant/30">
                        <div class="space-y-2">
                            <h4 class="font-bold text-primary">Global Access</h4>
                            <p class="text-body-sm text-on-surface-variant">Available 24/7 for students across all time zones.</p>
                        </div>
                        <div class="space-y-2">
                            <h4 class="font-bold text-primary">Verified Quality</h4>
                            <p class="text-body-sm text-on-surface-variant">Rigorous screening for every tutor on our network.</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 sm:gap-6 h-full">
                    <div class="mt-12 sm:mt-16 md:mt-24 rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl hover:-translate-y-4 transition-transform duration-500">
                        <img class="w-full h-full object-cover" src="<?php echo esc_url( cs_asset( 'images/about-image-1.jpg' ) ); ?>" alt="About Chrisentia 1" />
                    </div>
                    <div class="rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl hover:-translate-y-4 transition-transform duration-500 delay-100">
                        <img class="w-full h-full object-cover" src="<?php echo esc_url( cs_asset( 'images/about-image-2.jpg' ) ); ?>" alt="About Chrisentia 2" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION: TUTOR STATS
         ============================================================ -->
    <section class="py-20 sm:py-28 md:py-32 bg-surface-container-low/50 px-margin-mobile md:px-margin-desktop relative overflow-hidden reveal" id="tutor-stats">
        <div class="max-w-container-max mx-auto relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-16 space-y-4">
                <span class="text-label-caps text-primary tracking-[0.3em] font-black uppercase">Our Network</span>
                <h2 class="font-h2 text-[30px] sm:text-h2-mobile md:text-h2 text-on-surface">Tutors by Field &amp; Qualification</h2>
                <p class="text-[15px] sm:text-body-lg text-on-surface-variant">A growing pool of verified experts across every academic discipline.</p>
            </div>

            <div class="overflow-x-auto rounded-2xl">
                <table class="w-full min-w-[560px] border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant/30">
                            <th class="text-left py-4 px-4 sm:px-6 text-on-surface-variant text-label-caps tracking-widest uppercase font-bold">Field</th>
                            <th class="text-right py-4 px-4 sm:px-6 text-on-surface-variant text-label-caps tracking-widest uppercase font-bold">Bachelor's</th>
                            <th class="text-right py-4 px-4 sm:px-6 text-on-surface-variant text-label-caps tracking-widest uppercase font-bold">Master's</th>
                            <th class="text-right py-4 px-4 sm:px-6 text-on-surface-variant text-label-caps tracking-widest uppercase font-bold">PhD</th>
                        </tr>
                    </thead>
                    <tbody id="tutor-stats-body" class="text-on-surface">
                        <tr class="border-b border-outline-variant/20">
                            <td class="py-4 px-4 sm:px-6 font-medium">Mechanical</td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="112">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="21">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="6">0</span></td>
                        </tr>
                        <tr class="border-b border-outline-variant/20">
                            <td class="py-4 px-4 sm:px-6 font-medium">Electrical</td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="45">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="7">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="3">0</span></td>
                        </tr>
                        <tr class="border-b border-outline-variant/20">
                            <td class="py-4 px-4 sm:px-6 font-medium">Electronic</td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="26">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="3">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="9">0</span></td>
                        </tr>
                        <tr class="border-b border-outline-variant/20">
                            <td class="py-4 px-4 sm:px-6 font-medium">Computer Science &amp; IT</td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="56">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="9">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="5">0</span></td>
                        </tr>
                        <tr class="border-b border-outline-variant/20">
                            <td class="py-4 px-4 sm:px-6 font-medium">Civil</td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="42">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="13">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="2">0</span></td>
                        </tr>
                        <tr class="border-b border-outline-variant/20">
                            <td class="py-4 px-4 sm:px-6 font-medium">Business</td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="58">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="15">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold text-on-surface-variant/40">&mdash;</td>
                        </tr>
                        <tr>
                            <td class="py-4 px-4 sm:px-6 font-medium">Medical</td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold tabular-nums text-primary"><span class="count-up" data-target="26">0</span></td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold text-on-surface-variant/40">&mdash;</td>
                            <td class="py-4 px-4 sm:px-6 text-right font-bold text-on-surface-variant/40">&mdash;</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION: HOW IT WORKS
         ============================================================ -->
    <section class="py-20 sm:py-28 md:py-32 bg-surface-container-lowest px-margin-mobile md:px-margin-desktop relative overflow-hidden reveal" id="how-it-works">
        <div class="max-w-container-max mx-auto relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-14 sm:mb-20 space-y-4">
                <span class="text-label-caps text-primary tracking-[0.3em] font-black uppercase">The Process</span>
                <h2 class="font-h2 text-[30px] sm:text-h2-mobile md:text-h2 text-on-surface">How it Works</h2>
                <p class="text-[15px] sm:text-body-lg text-on-surface-variant">Our streamlined approach ensures you get the academic support you need, exactly when you need it.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 relative">
                <!-- Connector line (desktop only) -->
                <div class="step-connector hidden lg:block absolute top-[72px] h-px border-t-2 border-dashed border-outline-variant/40 z-0"></div>

                <!-- Step 1 -->
                <div class="group p-6 sm:p-8 rounded-[2rem] bg-white border border-outline-variant/30 hover:border-primary-container/40 hover:shadow-xl transition-all duration-500 flex flex-col items-center text-center relative z-10">
                    <div class="relative mb-6 sm:mb-8">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-primary-container/10 flex items-center justify-center group-hover:bg-primary-container/20 transition-colors duration-500">
                            <span class="material-symbols-outlined text-primary-container text-4xl sm:text-5xl" style="font-variation-settings: 'FILL' 1;">upload_file</span>
                        </div>
                        <span class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-primary-container text-white text-xs font-black flex items-center justify-center">1</span>
                    </div>
                    <div class="space-y-3 sm:space-y-4">
                        <h3 class="font-h3 text-xl sm:text-2xl font-bold text-on-surface">Submit Your Assignment</h3>
                        <p class="text-body-sm text-on-surface-variant">Upload your requirements and deadline. Our platform handles the rest with complete confidentiality.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="group p-6 sm:p-8 rounded-[2rem] bg-white border border-outline-variant/30 hover:border-primary-container/40 hover:shadow-xl transition-all duration-500 flex flex-col items-center text-center relative z-10">
                    <div class="relative mb-6 sm:mb-8">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-secondary-container/20 flex items-center justify-center group-hover:bg-secondary-container/40 transition-colors duration-500">
                            <span class="material-symbols-outlined text-secondary text-4xl sm:text-5xl" style="font-variation-settings: 'FILL' 1;">person_search</span>
                        </div>
                        <span class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-secondary text-white text-xs font-black flex items-center justify-center">2</span>
                    </div>
                    <div class="space-y-3 sm:space-y-4">
                        <h3 class="font-h3 text-xl sm:text-2xl font-bold text-on-surface">Match with an Expert</h3>
                        <p class="text-body-sm text-on-surface-variant">Our system pairs you with a verified tutor in minutes, ensuring the perfect fit for your specific domain.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="group p-6 sm:p-8 rounded-[2rem] bg-white border border-outline-variant/30 hover:border-primary-container/40 hover:shadow-xl transition-all duration-500 flex flex-col items-center text-center relative z-10">
                    <div class="relative mb-6 sm:mb-8">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-tertiary/10 flex items-center justify-center group-hover:bg-tertiary/20 transition-colors duration-500">
                            <span class="material-symbols-outlined text-tertiary text-4xl sm:text-5xl" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                        </div>
                        <span class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-tertiary text-white text-xs font-black flex items-center justify-center">3</span>
                    </div>
                    <div class="space-y-3 sm:space-y-4">
                        <h3 class="font-h3 text-xl sm:text-2xl font-bold text-on-surface">Achieve Excellence</h3>
                        <p class="text-body-sm text-on-surface-variant">Receive high-quality guidance and elevate your grades with personalized feedback and expert insights.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION: PROJECTS CAROUSEL
         ============================================================ -->
    <section class="py-20 sm:py-28 md:py-32 bg-surface-container-low/50 px-margin-mobile md:px-margin-desktop reveal" id="projects">
        <div class="max-w-container-max mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 sm:gap-8 mb-14 sm:mb-20">
                <div class="space-y-3 sm:space-y-4">
                    <span class="text-label-caps text-on-surface-variant uppercase tracking-widest">Our Work</span>
                    <h2 class="font-h2 text-[30px] sm:text-h2-mobile md:text-h2">Projects We've Delivered.</h2>
                </div>
                <p class="max-w-md text-[15px] sm:text-base text-on-surface-variant/80">A showcase of real assignments and projects completed by our expert tutors — spanning engineering, data analytics, business, computer science, and beyond.</p>
            </div>

            <!-- Overlapped Carousel Container -->
            <div class="relative w-full max-w-4xl mx-auto px-4 sm:px-8 flex items-center justify-center">
                <div class="relative w-full h-[300px] sm:h-[360px] md:h-[400px]" id="carouselWrapper">

                    <!-- Card 1 -->
                    <div class="project-card-overlay absolute top-0 left-1/2 w-[70%] sm:w-[62%] md:w-[54%] h-full rounded-[1.5rem] sm:rounded-[2rem] overflow-hidden cursor-pointer"
                        data-index="0" role="button" tabindex="0" aria-label="Project 1: Hydrodynamic CFD Analysis">
                        <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-[2000ms]"
                            src="<?php echo esc_url( cs_asset( 'images/submarine.jpeg' ) ); ?>"
                            alt="Hydrodynamic CFD Analysis" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="peek-hover-shade"></div>
                        <div class="absolute bottom-5 left-5 right-5 sm:bottom-6 sm:left-6 sm:right-6 z-10 transition-opacity duration-300 card-title">
                            <h3 class="text-white font-h3 text-lg sm:text-xl font-bold">Hydrodynamic CFD Analysis of DARPA SUBOFF Submarine</h3>
                        </div>
                        <div class="absolute inset-0 z-20 flex items-end p-5 sm:p-6 bg-black/70 opacity-0 pointer-events-none transition-opacity duration-300 card-description">
                            <div>
                                <h3 class="text-white font-h3 text-lg sm:text-xl font-bold">Hydrodynamic CFD Analysis of DARPA SUBOFF Submarine</h3>
                                <p class="text-white/80 text-sm mt-2">Performed Computational Fluid Dynamics (CFD) simulation and hydrodynamic analysis of the DARPA SUBOFF submarine geometry using ANSYS Fluent. The project focused on turbulence modelling, mesh optimization, drag prediction, and validation against experimental data to evaluate underwater performance.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="project-card-overlay absolute top-0 left-1/2 w-[70%] sm:w-[62%] md:w-[54%] h-full rounded-[1.5rem] sm:rounded-[2rem] overflow-hidden cursor-pointer"
                        data-index="1" role="button" tabindex="0" aria-label="Project 2: Supersonic Missile Aerodynamic Analysis">
                        <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-[2000ms]"
                            src="<?php echo esc_url( cs_asset( 'images/Supersonic Missile.png' ) ); ?>"
                            alt="Supersonic Missile Analysis" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="peek-hover-shade"></div>
                        <div class="absolute bottom-5 left-5 right-5 sm:bottom-6 sm:left-6 sm:right-6 z-10 transition-opacity duration-300 card-title">
                            <h3 class="text-white font-h3 text-lg sm:text-xl font-bold">Supersonic Missile Aerodynamic Analysis Using CFD</h3>
                        </div>
                        <div class="absolute inset-0 z-20 flex items-end p-5 sm:p-6 bg-black/70 opacity-0 pointer-events-none transition-opacity duration-300 card-description">
                            <div>
                                <h3 class="text-white font-h3 text-lg sm:text-xl font-bold">Supersonic Missile Aerodynamic Analysis Using CFD</h3>
                                <p class="text-white/80 text-sm mt-2">Performed high-speed aerodynamic simulation and optimization of a 2D supersonic missile using ANSYS Fluent. The study evaluated drag and lift performance under varying attack angles while applying advanced structured meshing and turbulence modelling techniques.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="project-card-overlay absolute top-0 left-1/2 w-[70%] sm:w-[62%] md:w-[54%] h-full rounded-[1.5rem] sm:rounded-[2rem] overflow-hidden cursor-pointer"
                        data-index="2" role="button" tabindex="0" aria-label="Project 3: Structural Design &amp; FEA">
                        <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-[2000ms]"
                            src="<?php echo esc_url( cs_asset( 'images/structural-design.png' ) ); ?>"
                            alt="Data Center Structural Design" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="peek-hover-shade"></div>
                        <div class="absolute bottom-5 left-5 right-5 sm:bottom-6 sm:left-6 sm:right-6 z-10 transition-opacity duration-300 card-title">
                            <h3 class="text-white font-h3 text-lg sm:text-xl font-bold">Structural Design &amp; Finite Element Analysis of an AI Data Center</h3>
                        </div>
                        <div class="absolute inset-0 z-20 flex items-end p-5 sm:p-6 bg-black/70 opacity-0 pointer-events-none transition-opacity duration-300 card-description">
                            <div>
                                <h3 class="text-white font-h3 text-lg sm:text-xl font-bold">Structural Design &amp; Finite Element Analysis of an AI Data Center</h3>
                                <p class="text-white/80 text-sm mt-2">Complete structural design and finite element analysis of a steel-framed AI Data Center including load assessment, wind evaluation, member sizing, structural verification, and foundation considerations using Australian design standards and SPACE GASS simulation.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="project-card-overlay absolute top-0 left-1/2 w-[70%] sm:w-[62%] md:w-[54%] h-full rounded-[1.5rem] sm:rounded-[2rem] overflow-hidden cursor-pointer"
                        data-index="3" role="button" tabindex="0" aria-label="Project 4: AI-Driven Surrogate Modelling">
                        <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-[2000ms]"
                            src="<?php echo esc_url( cs_asset( 'images/AI-Driven Surrogate.png' ) ); ?>"
                            alt="AI Surrogate Modelling" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="peek-hover-shade"></div>
                        <div class="absolute bottom-5 left-5 right-5 sm:bottom-6 sm:left-6 sm:right-6 z-10 transition-opacity duration-300 card-title">
                            <h3 class="text-white font-h3 text-lg sm:text-xl font-bold">AI-Driven Surrogate Modelling for Mechanical Performance Prediction of Lattice Structures</h3>
                        </div>
                        <div class="absolute inset-0 z-20 flex items-end p-5 sm:p-6 bg-black/70 opacity-0 pointer-events-none transition-opacity duration-300 card-description">
                            <div>
                                <h3 class="text-white font-h3 text-lg sm:text-xl font-bold">AI-Driven Surrogate Modelling for Mechanical Performance Prediction of Lattice Structures</h3>
                                <p class="text-white/80 text-sm mt-2">Developed a hybrid finite-element and machine-learning framework to predict mechanical performance of AFCC lattice structures under compression using surrogate models trained on simulation-generated datasets.</p>
                            </div>
                        </div>
                    </div>

                </div><!-- /#carouselWrapper -->

                <!-- Navigation Arrows -->
                <button id="carouselPrev"
                    class="absolute left-0 sm:-left-2 md:-left-6 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white border border-outline-variant shadow-lg hover:bg-primary-container hover:text-white hover:border-primary-container transition-all duration-300 z-40 flex items-center justify-center"
                    aria-label="Previous project">
                    <span class="material-symbols-outlined text-[18px] sm:text-[22px]">arrow_back</span>
                </button>
                <button id="carouselNext"
                    class="absolute right-0 sm:-right-2 md:-right-6 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white border border-outline-variant shadow-lg hover:bg-primary-container hover:text-white hover:border-primary-container transition-all duration-300 z-40 flex items-center justify-center"
                    aria-label="Next project">
                    <span class="material-symbols-outlined text-[18px] sm:text-[22px]">arrow_forward</span>
                </button>
            </div><!-- /.relative carousel outer -->

            <!-- Carousel Dots -->
            <div class="flex justify-center gap-3 mt-8 sm:mt-12" id="carouselDots"></div>

            <!-- Project Counter -->
            <p class="text-center text-sm sm:text-base text-on-surface-variant/60 mt-5 font-medium">
                <span id="currentProject">1</span> / <span id="totalProjects">4</span>
            </p>

        </div>
    </section>

    <!-- ============================================================
         SECTION: SPECIALIZED DOMAINS
         ============================================================ -->
    <section class="py-20 sm:py-28 md:py-32 bg-surface-container-low/50 px-margin-mobile md:px-margin-desktop reveal">
        <div class="max-w-container-max mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 sm:gap-8 mb-14 sm:mb-20">
                <div class="space-y-3 sm:space-y-4">
                    <span class="text-label-caps text-on-surface-variant uppercase tracking-widest">Fields of Excellence</span>
                    <h2 class="font-h2 text-[30px] sm:text-h2-mobile md:text-h2">Specialized Domains.</h2>
                </div>
                <p class="max-w-md text-[15px] sm:text-base text-on-surface-variant/80">From complex engineering projects to data analytics, our experts cover the spectrum of modern academic disciplines.</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">

                <?php
                $domains = [
                    ['icon' => 'architecture',            'color' => 'blue',    'label' => 'Civil Engineering'],
                    ['icon' => 'memory',                  'color' => 'violet',  'label' => 'Computer Science'],
                    ['icon' => 'settings',                'color' => 'amber',   'label' => 'Mechanical Engineering'],
                    ['icon' => 'bolt',                    'color' => 'emerald', 'label' => 'Electrical Engineering'],
                    ['icon' => 'developer_board',         'color' => 'pink',    'label' => 'Electronic Engineering'],
                    ['icon' => 'campaign',                'color' => 'orange',  'label' => 'Marketing'],
                    ['icon' => 'business_center',         'color' => 'blue',    'label' => 'Business Studies'],
                    ['icon' => 'smart_toy',               'color' => 'violet',  'label' => 'Robotics'],
                    ['icon' => 'stethoscope',             'color' => 'red',     'label' => 'Medicine'],
                    ['icon' => 'science',                 'color' => 'emerald', 'label' => 'Chemical Engineering'],
                    ['icon' => 'calculate',               'color' => 'amber',   'label' => 'Mathematics'],
                    ['icon' => 'join_inner',              'color' => 'pink',    'label' => 'Physics'],
                    ['icon' => 'biotech',                 'color' => 'blue',    'label' => 'Chemistry'],
                    ['icon' => 'precision_manufacturing', 'color' => 'violet',  'label' => 'Mechatronics'],
                    ['icon' => 'monitor_heart',           'color' => 'red',     'label' => 'Health Science'],
                    ['icon' => 'code',                    'color' => 'emerald', 'label' => 'Software Engineering'],
                    ['icon' => 'query_stats',             'color' => 'amber',   'label' => 'Data Science'],
                ];
                foreach ( $domains as $domain ) :
                    $c = esc_attr( $domain['color'] );
                ?>
                <div class="group flex items-center gap-3 sm:gap-4 bg-white border border-outline-variant/20 hover:border-primary-container/40 rounded-2xl p-3.5 sm:p-5 bezier-transition hover:shadow-md cursor-pointer">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-<?php echo $c; ?>-50 flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-<?php echo $c; ?>-600 text-[18px] sm:text-[20px]"><?php echo esc_html( $domain['icon'] ); ?></span>
                    </div>
                    <span class="text-[13px] sm:text-body-sm font-semibold text-on-surface"><?php echo esc_html( $domain['label'] ); ?></span>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION: UNIVERSITY / INSTITUTION MARQUEE
         ============================================================ -->
    <section class="py-14 sm:py-16 md:py-20 bg-white border-y border-outline-variant/10 overflow-hidden reveal">
        <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop mb-10 sm:mb-12">
            <p class="text-center text-label-caps text-on-surface-variant/40 tracking-[0.3em] sm:tracking-[0.4em] uppercase">Supporting Students From Top Institutions</p>
        </div>

        <!-- Australia Row -->
        <div class="mb-8">
            <div class="flex items-center gap-3 sm:gap-6 px-margin-mobile md:px-margin-desktop mb-4">
                <div class="h-px flex-1 bg-outline-variant/30"></div>
                <span class="text-[10px] sm:text-label-caps text-on-surface-variant/50 tracking-[0.2em] sm:tracking-[0.3em] uppercase whitespace-nowrap">🇦🇺 Australia</span>
                <div class="h-px flex-1 bg-outline-variant/30"></div>
            </div>
            <div class="marquee-container w-full overflow-hidden flex grayscale hover:grayscale-0 transition-all duration-700">
                <div class="marquee-content flex gap-10 sm:gap-16 items-center">
                    <?php
                    $au_unis = ['RMIT','Swinburne','La Trobe','Victoria','Curtin','Deakin','Monash','EIT','Melbourne Polytechnic','Torrens','Acknowledge Education'];
                    $au_all  = array_merge( $au_unis, $au_unis );
                    foreach ( $au_all as $i => $uni ) :
                    ?>
                    <?php if ( $i > 0 ) : ?><span class="text-outline-variant/40">•</span><?php endif; ?>
                    <span class="font-h3 text-lg sm:text-xl md:text-2xl font-black text-on-surface whitespace-nowrap"><?php echo esc_html( $uni ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- UK Row -->
        <div class="mb-8">
            <div class="flex items-center gap-3 sm:gap-6 px-margin-mobile md:px-margin-desktop mb-4">
                <div class="h-px flex-1 bg-outline-variant/30"></div>
                <span class="text-[10px] sm:text-label-caps text-on-surface-variant/50 tracking-[0.2em] sm:tracking-[0.3em] uppercase whitespace-nowrap">🇬🇧 United Kingdom</span>
                <div class="h-px flex-1 bg-outline-variant/30"></div>
            </div>
            <div class="marquee-container w-full overflow-hidden flex grayscale hover:grayscale-0 transition-all duration-700">
                <div class="marquee-content flex gap-10 sm:gap-16 items-center" style="animation-duration: 25s; animation-direction: reverse;">
                    <?php
                    $uk_base = ['Portsmouth','Wolverhampton','Northumbria'];
                    $uk_all  = array_merge( $uk_base, $uk_base, $uk_base, $uk_base );
                    foreach ( $uk_all as $i => $uni ) :
                    ?>
                    <?php if ( $i > 0 ) : ?><span class="text-outline-variant/40">•</span><?php endif; ?>
                    <span class="font-h3 text-lg sm:text-xl md:text-2xl font-black text-on-surface whitespace-nowrap"><?php echo esc_html( $uni ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Malaysia Row -->
        <div>
            <div class="flex items-center gap-3 sm:gap-6 px-margin-mobile md:px-margin-desktop mb-4">
                <div class="h-px flex-1 bg-outline-variant/30"></div>
                <span class="text-[10px] sm:text-label-caps text-on-surface-variant/50 tracking-[0.2em] sm:tracking-[0.3em] uppercase whitespace-nowrap">🇲🇾 Malaysia</span>
                <div class="h-px flex-1 bg-outline-variant/30"></div>
            </div>
            <div class="marquee-container w-full overflow-hidden flex grayscale hover:grayscale-0 transition-all duration-700">
                <div class="marquee-content flex gap-10 sm:gap-16 items-center" style="animation-duration: 20s;">
                    <?php
                    $my_base = ['Lincoln University','Swinburne'];
                    $my_all  = array_merge( $my_base, $my_base, $my_base, $my_base, $my_base );
                    foreach ( $my_all as $i => $uni ) :
                    ?>
                    <?php if ( $i > 0 ) : ?><span class="text-outline-variant/40">•</span><?php endif; ?>
                    <span class="font-h3 text-lg sm:text-xl md:text-2xl font-black text-on-surface whitespace-nowrap"><?php echo esc_html( $uni ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </section>

</main><!-- /#main -->

<!-- ============================================================
     SECTION: STUDENT TESTIMONIALS CAROUSEL (outside <main>)
     ============================================================ -->
<section class="py-20 sm:py-28 md:py-32 bg-background px-margin-mobile md:px-margin-desktop overflow-hidden reveal">
    <div class="max-w-container-max mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-16 space-y-4">
            <span class="text-label-caps text-primary tracking-[0.3em] font-black uppercase">Student Testimonials</span>
            <h2 class="font-h2 text-[30px] sm:text-h2-mobile md:text-h2 text-on-surface">Real Results. Real Students.</h2>
            <p class="text-[15px] sm:text-body-lg text-on-surface-variant">Don't just take our word for it — hear directly from students who've achieved excellence with Chrisentia.</p>
        </div>

        <div class="relative px-0 sm:px-8">
            <div class="overflow-hidden" id="testimonialTrack">
                <div class="flex gap-4 transition-transform duration-500 ease-[cubic-bezier(.22,1,.36,1)]" id="testimonialSlider">
                    <?php for ( $i = 1; $i <= 9; $i++ ) : ?>
                    <div class="testimonial-slide flex-shrink-0">
                        <div class="rounded-[1.5rem] overflow-hidden shadow-xl bg-[#0a1628] p-2">
                            <div class="rounded-[1rem] overflow-hidden">
                                <img src="<?php echo esc_url( cs_asset( 'images/fd-' . $i . '.jpeg' ) ); ?>"
                                    class="w-full object-cover"
                                    alt="Student feedback screenshot <?php echo esc_attr( $i ); ?>" />
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <button id="testimonialPrev"
                class="absolute left-1 sm:left-0 top-[45%] -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white border border-outline-variant shadow-md flex items-center justify-center hover:bg-primary-container hover:text-white hover:border-primary-container bezier-transition z-10">
                <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_back</span>
            </button>
            <button id="testimonialNext"
                class="absolute right-1 sm:right-0 top-[45%] -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white border border-outline-variant shadow-md flex items-center justify-center hover:bg-primary-container hover:text-white hover:border-primary-container bezier-transition z-10">
                <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_forward</span>
            </button>
        </div>

        <div class="flex justify-center gap-2 mt-8" id="testimonialDots"></div>
    </div>
</section>

<?php get_footer(); ?>
