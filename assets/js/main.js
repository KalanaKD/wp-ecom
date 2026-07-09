/**
 * Chrisentia Solutions – Main JavaScript
 * All interactive features consolidated here.
 */

document.addEventListener( 'DOMContentLoaded', function () {

    /* ------------------------------------------------------------------
     * 1. London Time Display
     * ----------------------------------------------------------------- */
    var timeEl = document.getElementById( 'london-time' );
    if ( timeEl ) {
        var timeFormatter = new Intl.DateTimeFormat( [], {
            timeZone: 'Europe/London',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        } );
        function updateTime() {
            timeEl.textContent = timeFormatter.format( new Date() ) + ' GMT+1';
        }
        setInterval( updateTime, 1000 );
        updateTime();
    }

    /* ------------------------------------------------------------------
     * 2. Scroll-Triggered Reveal
     * ----------------------------------------------------------------- */
    var revealObserver = new IntersectionObserver( function ( entries ) {
        entries.forEach( function ( entry ) {
            if ( entry.isIntersecting ) {
                entry.target.classList.add( 'active' );
            }
        } );
    }, { threshold: 0.1 } );

    document.querySelectorAll( '.reveal' ).forEach( function ( el ) {
        revealObserver.observe( el );
    } );

    /* ------------------------------------------------------------------
     * 3. Scroll Progress Bar / Parallax / Nav Morph
     * ----------------------------------------------------------------- */
    var progressBar = document.getElementById( 'scroll-progress' );
    var parallaxBg  = document.getElementById( 'parallax-bg' );
    var mainNav     = document.getElementById( 'main-nav' );

    function onScroll() {
        var scrollY       = window.scrollY;
        var scrollHeight  = document.documentElement.scrollHeight - window.innerHeight;
        var scrollPercent = scrollHeight > 0 ? scrollY / scrollHeight : 0;

        if ( progressBar ) {
            progressBar.style.transform = 'scaleX(' + scrollPercent + ')';
        }

        if ( parallaxBg ) {
            parallaxBg.style.transform = 'translateY(' + ( scrollY * 0.15 ) + 'px)';
        }

        if ( mainNav ) {
            if ( scrollY > 50 ) {
                mainNav.classList.add( 'scrolled' );
            } else {
                mainNav.classList.remove( 'scrolled' );
            }
        }
    }

    window.addEventListener( 'scroll', onScroll, { passive: true } );
    window.dispatchEvent( new Event( 'scroll' ) ); // trigger once on load

    /* ------------------------------------------------------------------
     * 4. Tutor Stats Count-Up Animation
     * ----------------------------------------------------------------- */
    var statsBody = document.getElementById( 'tutor-stats-body' );
    if ( statsBody ) {
        var countEls = statsBody.querySelectorAll( '.count-up' );

        function animateCount( el ) {
            var target    = parseInt( el.dataset.target, 10 );
            var duration  = 1200;
            var startTime = performance.now();

            function step( now ) {
                var progress = Math.min( ( now - startTime ) / duration, 1 );
                var eased    = 1 - Math.pow( 1 - progress, 3 );
                el.textContent = Math.round( eased * target );
                if ( progress < 1 ) {
                    requestAnimationFrame( step );
                } else {
                    el.textContent = target;
                }
            }

            requestAnimationFrame( step );
        }

        var statsObserver = new IntersectionObserver( function ( entries, observer ) {
            entries.forEach( function ( entry ) {
                if ( entry.isIntersecting ) {
                    countEls.forEach( animateCount );
                    observer.disconnect();
                }
            } );
        }, { threshold: 0.3 } );

        statsObserver.observe( statsBody );
    }

    /* ------------------------------------------------------------------
     * 5. Mobile Navigation Toggle
     * ----------------------------------------------------------------- */
    var mobileMenuBtn  = document.getElementById( 'mobile-menu-btn' );
    var mobileNavPanel = document.getElementById( 'mobile-nav-panel' );

    if ( mobileMenuBtn && mobileNavPanel ) {
        mobileMenuBtn.addEventListener( 'click', function () {
            var isOpen = mobileNavPanel.classList.toggle( 'open' );
            mobileMenuBtn.classList.toggle( 'open', isOpen );
            mobileMenuBtn.setAttribute( 'aria-expanded', String( isOpen ) );
        } );

        mobileNavPanel.querySelectorAll( 'a' ).forEach( function ( link ) {
            link.addEventListener( 'click', function () {
                mobileNavPanel.classList.remove( 'open' );
                mobileMenuBtn.classList.remove( 'open' );
                mobileMenuBtn.setAttribute( 'aria-expanded', 'false' );
            } );
        } );
    }

    /* ------------------------------------------------------------------
     * 6. Project Carousel – Overlapped 3-UP Peek View
     * ----------------------------------------------------------------- */
    ( function () {
        var wrapper             = document.getElementById( 'carouselWrapper' );
        if ( ! wrapper ) return;

        var cards               = wrapper.querySelectorAll( '.project-card-overlay' );
        var prevBtn             = document.getElementById( 'carouselPrev' );
        var nextBtn             = document.getElementById( 'carouselNext' );
        var dotsContainer       = document.getElementById( 'carouselDots' );
        var currentProjectSpan  = document.getElementById( 'currentProject' );
        var totalProjectsSpan   = document.getElementById( 'totalProjects' );
        var currentIndex        = 0;
        var totalCards          = cards.length;

        if ( totalProjectsSpan ) totalProjectsSpan.textContent = totalCards;

        cards.forEach( function ( _, i ) {
            var dot = document.createElement( 'button' );
            dot.className = 'w-3 h-3 rounded-full bg-outline-variant transition-all duration-300';
            dot.setAttribute( 'aria-label', 'Go to project ' + ( i + 1 ) );
            dot.onclick = function () { goToSlide( i ); };
            if ( dotsContainer ) dotsContainer.appendChild( dot );
        } );

        function updateCarousel() {
            cards.forEach( function ( card, index ) {
                var distance = index - currentIndex;
                if ( distance >  totalCards / 2 ) distance -= totalCards;
                if ( distance < -totalCards / 2 ) distance += totalCards;

                card.classList.remove( 'is-active', 'is-peek' );

                if ( distance === 0 ) {
                    card.style.transform    = 'translateX(-50%) scale(1)';
                    card.style.zIndex       = 30;
                    card.style.opacity      = '1';
                    card.style.pointerEvents = 'auto';
                    card.classList.add( 'is-active' );
                } else if ( distance === -1 || distance === 1 ) {
                    var sideOffset = distance === -1 ? -98 : 98;
                    card.style.transform    = 'translateX(calc(-50% + ' + sideOffset + '%)) scale(0.82)';
                    card.style.zIndex       = 20;
                    card.style.opacity      = '1';
                    card.style.pointerEvents = 'auto';
                    card.classList.add( 'is-peek' );
                    card.classList.remove( 'show-description' );
                } else {
                    var farOffset = distance < 0 ? -180 : 180;
                    card.style.transform    = 'translateX(calc(-50% + ' + farOffset + '%)) scale(0.7)';
                    card.style.zIndex       = 0;
                    card.style.opacity      = '0';
                    card.style.pointerEvents = 'none';
                    card.classList.remove( 'show-description' );
                }
            } );

            if ( dotsContainer ) {
                dotsContainer.querySelectorAll( 'button' ).forEach( function ( dot, i ) {
                    dot.className = i === currentIndex
                        ? 'w-8 h-3 rounded-full bg-primary-container transition-all duration-300'
                        : 'w-3 h-3 rounded-full bg-outline-variant transition-all duration-300';
                } );
            }

            if ( currentProjectSpan ) currentProjectSpan.textContent = currentIndex + 1;
        }

        function goToSlide( n ) {
            currentIndex = ( n + totalCards ) % totalCards;
            updateCarousel();
        }

        if ( prevBtn ) prevBtn.addEventListener( 'click', function () { goToSlide( currentIndex - 1 ); } );
        if ( nextBtn ) nextBtn.addEventListener( 'click', function () { goToSlide( currentIndex + 1 ); } );

        cards.forEach( function ( card, index ) {
            card.addEventListener( 'click', function () {
                if ( index !== currentIndex ) {
                    goToSlide( index );
                } else {
                    card.classList.toggle( 'show-description' );
                }
            } );

            card.addEventListener( 'keydown', function ( e ) {
                if ( e.key === 'Enter' || e.key === ' ' ) {
                    e.preventDefault();
                    if ( index !== currentIndex ) {
                        goToSlide( index );
                    } else {
                        card.classList.toggle( 'show-description' );
                    }
                }
            } );
        } );

        document.addEventListener( 'keydown', function ( e ) {
            if ( wrapper.contains( document.activeElement ) || document.activeElement === document.body ) {
                if ( e.key === 'ArrowLeft'  ) goToSlide( currentIndex - 1 );
                if ( e.key === 'ArrowRight' ) goToSlide( currentIndex + 1 );
            }
        } );

        var startX = 0, startY = 0;
        wrapper.addEventListener( 'touchstart', function ( e ) {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
        }, { passive: true } );

        wrapper.addEventListener( 'touchend', function ( e ) {
            var diffX = startX - e.changedTouches[0].clientX;
            var diffY = startY - e.changedTouches[0].clientY;
            if ( Math.abs( diffX ) > Math.abs( diffY ) && Math.abs( diffX ) > 50 ) {
                goToSlide( diffX > 0 ? currentIndex + 1 : currentIndex - 1 );
            }
        } );

        updateCarousel();
    } )();

    /* ------------------------------------------------------------------
     * 7. Testimonial Carousel
     * ----------------------------------------------------------------- */
    ( function () {
        var slider = document.getElementById( 'testimonialSlider' );
        if ( ! slider ) return;

        var slides        = slider.querySelectorAll( '.testimonial-slide' );
        var dotsContainer = document.getElementById( 'testimonialDots' );
        var current       = 0;
        var GAP           = 16;

        if ( dotsContainer ) {
            slides.forEach( function ( _, i ) {
                var dot = document.createElement( 'button' );
                dot.className = 'w-2 h-2 rounded-full bg-outline-variant transition-all duration-300';
                dot.setAttribute( 'aria-label', 'Go to slide ' + ( i + 1 ) );
                dot.onclick = function () { goTo( i ); };
                dotsContainer.appendChild( dot );
            } );
        }

        function getVisibleCount() {
            var w = window.innerWidth;
            if ( w >= 1024 ) return 3;
            if ( w >= 640 )  return 2;
            return 1;
        }

        function getSlideWidth() {
            return slides[0].offsetWidth + GAP;
        }

        function goTo( n ) {
            var visible = getVisibleCount();
            var max     = Math.max( 0, slides.length - visible );
            current = Math.max( 0, Math.min( n, max ) );
            slider.style.transform = 'translateX(-' + ( current * getSlideWidth() ) + 'px)';

            if ( dotsContainer ) {
                dotsContainer.querySelectorAll( 'button' ).forEach( function ( d, i ) {
                    d.className = i === current
                        ? 'w-5 h-2 rounded-full bg-primary-container transition-all duration-300'
                        : 'w-2 h-2 rounded-full bg-outline-variant transition-all duration-300';
                } );
            }
        }

        var prevBtn = document.getElementById( 'testimonialPrev' );
        var nextBtn = document.getElementById( 'testimonialNext' );
        if ( prevBtn ) prevBtn.onclick = function () { goTo( current - 1 ); };
        if ( nextBtn ) nextBtn.onclick = function () { goTo( current + 1 ); };

        var startX = 0;
        slider.addEventListener( 'touchstart', function ( e ) {
            startX = e.touches[0].clientX;
        }, { passive: true } );

        slider.addEventListener( 'touchend', function ( e ) {
            var diff = startX - e.changedTouches[0].clientX;
            if ( Math.abs( diff ) > 50 ) goTo( diff > 0 ? current + 1 : current - 1 );
        } );

        var resizeTimer;
        window.addEventListener( 'resize', function () {
            clearTimeout( resizeTimer );
            resizeTimer = setTimeout( function () { goTo( current ); }, 150 );
        } );

        goTo( 0 );
    } )();

} ); // end DOMContentLoaded
