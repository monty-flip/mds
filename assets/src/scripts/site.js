/**
 * Copyright: Monty
 * Theme: Flip180
 * Version: 0.2
 */
var flip = ( function($) { "use strict";
var flipPrv = {
    init: function() {
        this.dom();
        this.data();
        this.scrollModal();
        this.bind();
        this.header();
        this.animations();
        this.customPadding();
        this.accordion();
        this.modalVideo();
        this.parallax();
        this.parallax2();
        this.share();
        // this.sliderImages();
        // this.sliderImages2();
        // this.sliderExpandImages();
        // this.sliderPeople();
        // this.sliderPeople2();
        // this.sliderPeople3();
        // this.sliderPeople4();
        // this.logosSlider();
        this.logosSlider2();
        // this.video1();
        this.matchHeight();
        // this.chart();
        this.mobileHeight();
        // this.sliderFeaturedCards_1();
        // this.animExpandItems();
        // this.animCards1();
        // this.compareCards();
        // this.animPulse();
        // this.bioContent();
        // this.videoAutoPlay();
        // this.animMovingImages();
        this.caseStudiesToggle();
        this.dynamicAboutContent();
        this.animations2();
        this.lenisSmoothScroll();
    },
    dom: function() {
        this.$win 				= $( window );
        this.$doc 				= $( document );
        this.$body				= $( 'body' );
        this.$page 				= $( '#page' );
        this.$header 			= $( '#masthead' );
        this.$heroMenuRow		= $( '.hero-menu-row' );
        this.$modal				= $( '#modal' );
        this.$modalCustom		= this.$modal.find( '.content-custom' );
        this.$mobMenuOpen 		= $( '.mob-tr-open' );
        this.$mobMenuClose 		= $( '.mob-tr-close' );
        this.$mobSubMenuClose   = $( '.mob-tr-submenu-close' );
        this.$mobHead			= $( '#mobhead' );
        this.$mobMenu 			= this.$mobHead.find( '.mobile-navigation' ).add( $( '#mob-menu-wrap' ).find( '.mobile-navigation' ) );
        this.$mobMenuChildren	= this.$mobMenu.find( '.menu-item-has-children' );
        this.$toTopWrap			= $( '#to-top-wrap' );
        this.$toTopA 			= $( '#to-top-a' );
        this.resizeTo			= '';
        // this.$heroMenuRowOffsetTop	= $( '.hero-menu-row' ).offset().top;
    },
    data: function() {
        this.$docHeight			= this.$doc.height();
        this.$winWidth			= this.$win.width();
        this.$winHeight			= this.$win.height() + 1;
        this.$headerHeight      = this.$header.outerHeight( true );
        this.$wpAdminBarHeight = 0;
        this.$wpAdminBarHeightNeg = 0;
        if ( this.$body.hasClass( 'admin-bar' ) && ! this.$body.hasClass( 'tipi-builder-frame-inner' ) ) {
            this.$wpAdminBarHeight = this.$winWidth > 783 ? 32 : 46;
            this.$wpAdminBarHeightNeg = this.$wpAdminBarHeight * -1;
        }
    },
    bind: function() {
        this.$win.on( 'resize', this.resize.bind( this ) );
        this.$toTopA.on( 'click', this.toTopInit );
        this.$body.on( 'click', '.media-tr, .modal-tr', this.modalOn );
        this.$body.on( 'click', '.close, .fp-overlay', this.modalOff );
        this.$mobMenuClose.on( 'click', this.closeMobMenu.bind( this ) );
        this.$mobSubMenuClose.on( 'click', this.closeMobSubMenu.bind( this ) );
        // this.$body.on( 'click', '.menu-mobile a',  this.closeMobMenu.bind( this ) );
        // this.$body.on( 'click', '.menu-mobile a',  this.mobMenuClear );
        this.$mobMenuOpen.on( 'click', this.openMobMenu.bind( this ) );
    },
    openMobMenu: function( e ) {
        e.preventDefault();
        if ( this.$body.hasClass( 'mob-open' ) ) {
            this.$body.removeClass( 'mob-open' );
        } else {
            this.$body.addClass( 'mob-open' );
        }
    },
    mobMenuClear: function( e ) {
        this.$body.removeClass( 'mob-open' );
        $( '.mob-menu-wrap' ).removeClass( 'mob-submenu-categories-open' );
    },
    mobSubMenuClear: function( e ) {
        $( '.mob-menu-wrap' ).removeClass( 'mob-submenu-open active active-1 active-2 active-3 active-4 active-5 active-6' );
    },
    closeMobMenu: function( e ) {
        e.preventDefault();
        flipPrv.mobMenuClear();
    },
    closeMobSubMenu: function( e ) {
        e.preventDefault();
        flipPrv.mobSubMenuClear();
    },
    closeMobMenuAnchor: function ( e ) {
        $( '.menu-mobile a' ).on( 'click', function( e ) { 
            $( 'body' ).removeClass( 'mob-open' );
        });
    },
    mediaPlay: function() {
        flipPrv.video.play();
        // flipPrv.audio.play();
    },
    mediaStop: function() {
        // flipPrv.audio.pause();
        // flipPrv.video.pause();
    },
    scrollModal: function() {
        this.__detachScrollRouter = null;

        this.attachModalScrollRouter = () => {
            const scroller = document.querySelector('.fp-desription-wrap');
            if (!scroller) return;
            this.__detachScrollRouter = routeGlobalScrollTo(scroller);
        };

        this.detachModalScrollRouter = () => {
            if (typeof this.__detachScrollRouter === 'function') this.__detachScrollRouter();
            this.__detachScrollRouter = null;
        };

        function routeGlobalScrollTo(scroller) {
            const onWheel = (e) => {
                scroller.scrollBy({ top: e.deltaY || 0, behavior: 'auto' });
                e.preventDefault();
            };

            let startY = 0;
            const onTouchStart = (e) => { if (e.touches?.length) startY = e.touches[0].clientY; };
            const onTouchMove  = (e) => {
                if (!e.touches?.length) return;
                const y = e.touches[0].clientY;
                scroller.scrollBy({ top: startY - y, behavior: 'auto' });
                startY = y;
                e.preventDefault();
            };

            const keyStep  = () => Math.max(40, Math.round(scroller.clientHeight * 0.1));
            const pageStep = () => Math.max(200, Math.round(scroller.clientHeight * 0.9));
            const onKeyDown = (e) => {
                let d = 0;
                switch (e.key) {
                    case 'ArrowDown': d = +keyStep(); break;
                    case 'ArrowUp':   d = -keyStep(); break;
                    case 'PageDown':  d = +pageStep(); break;
                    case 'PageUp':    d = -pageStep(); break;
                    case ' ':         d = e.shiftKey ? -pageStep() : +pageStep(); break;
                    case 'Home': scroller.scrollTo({ top: 0 }); e.preventDefault(); return;
                    case 'End':  scroller.scrollTo({ top: scroller.scrollHeight }); e.preventDefault(); return;
                    default: return;
                }
                scroller.scrollBy({ top: d, behavior: 'auto' });
                e.preventDefault();
            };

            window.addEventListener('wheel', onWheel, { passive: false });
            window.addEventListener('touchstart', onTouchStart, { passive: false });
            window.addEventListener('touchmove', onTouchMove, { passive: false });
            window.addEventListener('keydown', onKeyDown, { passive: false });

            return () => {
                window.removeEventListener('wheel', onWheel, { passive: false });
                window.removeEventListener('touchstart', onTouchStart, { passive: false });
                window.removeEventListener('touchmove', onTouchMove, { passive: false });
                window.removeEventListener('keydown', onKeyDown, { passive: false });
            };
        }
    },
    modalOn: function( e ) {
        e.preventDefault();
        var trigger = $( this ),
            modalData = trigger.data(),
            modalOutput;
        if ( ! flipPrv.$body.hasClass( 'modal-skin-2' ) ) {
            if ( modalData.type == 'frame' ) {
                flipPrv.$modal.addClass( 'dark-overlay' ).removeClass( 'light-overlay' );
            } else {
                flipPrv.$modal.addClass( 'light-overlay' ).removeClass( 'dark-overlay' );
            }
        }
        if ( modalData.type == 'frame' ) {
            flipPrv.video = document.createElement('video');
            flipPrv.audio = new Audio();
            if ( modalData.source == 'ext' ) {
                if ( modalData.src === '' ) {
                    modalOutput = '<span class="embed-error">Embed video error</span>';
                } else {
                    modalOutput = '<iframe title="media" width="560" height="315"  class="frame" src="' + modalData.src + '" frameborder="0" seamless="seamless" allow="autoplay" allowfullscreen></iframe>';
                }
            } else {
                if ( modalData.format === 'video' ) {
                    if ( flipPrv.video.canPlayType( 'video/mp4;' ) ) {
                        flipPrv.video.type= 'video/mp4';
                        if ( modalData.srcA !== '' ) {
                            flipPrv.video.src = modalData.src;
                        }
                    } else {
                        flipPrv.video.type= 'video/ogg';
                            if ( modalData.srcB !== '' ) {
                            flipPrv.video.src = modalData.src;
                        }
                    }
                    flipPrv.video.setAttribute( 'controls', 'controls' );
                    flipPrv.video.setAttribute( 'controlsList', 'nodownload' );
                    flipPrv.mediaPlay();
                    modalOutput = flipPrv.video;
                    }
                    setTimeout(function() {
                        flipPrv.$modalCustom.addClass( 'ani-in' );
                    }, 350);
				}
            }

        if ( modalData.type == 'frame' ) {
            flipPrv.audio = new Audio();
            flipPrv.video = document.createElement( 'video' );
            flipPrv.$modalCustom.addClass( 'is-' + modalData.format ).append( modalOutput );
            flipPrv.$modal.addClass( 'active active-1' ).removeClass( 'inactive' );
            flipPrv.$body.addClass( 'modal-active' );
            flipPrv.$modalCustom.addClass( 'tipi-spin ani-in' );
            flipPrv.$modalCustom.append('<a href="#" class="close tl-x-wrap ux360-x-outer"><svg xmlns="http://www.w3.org/2000/svg" width="20.664" height="19.988" viewBox="0 0 20.664 19.988"><g id="Group_14200" data-name="Group 14200" transform="translate(-350.586 -127.461)"><path id="Line_1162" data-name="Line 1162" d="M18.164,18.739a1.246,1.246,0,0,1-.867-.35L-.867.9A1.25,1.25,0,0,1-.9-.867,1.25,1.25,0,0,1,.867-.9L19.031,16.589a1.25,1.25,0,0,1-.867,2.15Z" transform="translate(351.836 128.711)" fill="#000"/><path id="Line_1163" data-name="Line 1163" d="M0,18.739a1.246,1.246,0,0,1-.9-.383,1.25,1.25,0,0,1,.033-1.767L17.3-.9a1.25,1.25,0,0,1,1.767.033A1.25,1.25,0,0,1,19.031.9L.867,18.39A1.246,1.246,0,0,1,0,18.739Z" transform="translate(351.836 128.711)" fill="#000"/></g></svg></a>' );
            if ( modalData.source == 'ext' ) {
                flipPrv.$modalCustom.find('iframe').on( 'load', function() {
                    flipPrv.$modalCustom.addClass( 'frame-ldd' ).removeClass('tipi-spin');
                });
            }
        }

        if ( modalData.type == 'content-subscribe' ) {
            flipPrv.$modal.removeClass( 'active-6 active-5 active-4 active-3 active-2 active-1' );
            flipPrv.$modal.addClass( 'active active-3' ).removeClass( 'inactive' );
            flipPrv.$body.addClass( 'modal-active' );
        }

        if ( modalData.type == 'content-bio' ) {
            flipPrv.$modal.removeClass( 'active-6 active-5 active-4 active-3 active-2 active-1' );
            flipPrv.$modal.addClass( 'active active-4' ).removeClass( 'inactive' );
            flipPrv.$body.addClass( 'modal-active' );
            flipPrv.attachModalScrollRouter();
        }

        if ( modalData.type == 'content-download-resources' ) {

            var pdfUrl = modalData.download || trigger.attr('data-download') || '';
            var resTitle = modalData.resourcesTitle || trigger.attr('data-resources-title') || '';
            var resText = modalData.resText || trigger.attr('data-resources-text') || '';

            if (pdfUrl && pdfUrl.indexOf('http') !== 0) {
                pdfUrl = window.location.origin.replace(/\/$/, '') + '/' + pdfUrl.replace(/^\//, '');
            }
            // flipPrv.$modal.find('#download_link').val(pdfUrl);
            // flipPrv.$modal.find('#zf_redirect_url').val(pdfUrl);
            flipPrv.selectedDownloadUrl = pdfUrl;

            flipPrv.$modal.find('.content-download-resources .fp-resources-name').text(resTitle);
            flipPrv.$modal.find('.content-download-resources .fp-resources-text').text(resText);

            flipPrv.$modal.removeClass( 'active-6 active-5 active-4 active-3 active-2 active-1' );
            flipPrv.$modal.addClass( 'active active-5' ).removeClass( 'inactive' );
            flipPrv.$body.addClass( 'modal-active' );
        }

        if ( modalData.type == 'content-podcast-subscription' ) {
            flipPrv.$modal.removeClass( 'active-6 active-5 active-4 active-3 active-2 active-1' );
            flipPrv.$modal.addClass( 'active active-6' ).removeClass( 'inactive' );
            flipPrv.$body.addClass( 'modal-active' );
        }

        if ( modalData.type == 'content-newsletter' ) {
            flipPrv.$modal.removeClass( 'active-7 active-6 active-5 active-4 active-3 active-2 active-1' );
            flipPrv.$modal.addClass( 'active active-7' ).removeClass( 'inactive' );
            flipPrv.$body.addClass( 'modal-active' );
        }
        
        return false;
    },
    modalOff: function( e ) {
        if ( typeof( e ) !== 'undefined' ) {
            e.preventDefault();
        }
        // flipPrv.mediaStop();
        var to = 0;
        if ( flipPrv.$modalCustom.hasClass( 'ani-in' ) ) {
            flipPrv.$modalCustom.removeClass( 'ani-in' );
            to = 220;
        }

        flipPrv.$modal.removeClass( 'active active-qv active-11 active-10 active-9 active-8 active-7 active-6 active-5 active-4 active-3 active-2 active-1' ).addClass( 'inactive' );
        flipPrv.$body.removeClass( 'modal-active' );
        setTimeout( function() {
            flipPrv.$modalCustom.empty().removeClass( 'is-video is-audio' );
        }, to);

        flipPrv.detachModalScrollRouter();

        const modal = document.querySelector(".modal-wrap .content-bio .fp-row");
        if (modal) {
            modal.querySelector(".fp-name").textContent = "";
            modal.querySelector(".fp-job-position").textContent = "";
            modal.querySelector(".fp-company").textContent = "";
            modal.querySelector(".fp-desription").innerHTML = "";
            modal.querySelector(".fp-mask img").setAttribute("src", "");
        }
    },
    animations: function() {

        var blockToSee = document.getElementsByClassName('block-to-see');
        var blockToSeeObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('seen');
                    blockToSeeObs.unobserve(entry.target);
                }
            });
        }, { threshold: [0], rootMargin: '-350px 0px' });
    
        for (var i = blockToSee.length - 1; i >= 0; i--) {
            if (!blockToSee[i].classList.contains('seen')) {
                blockToSeeObs.observe(blockToSee[i]);
            }
        }

        var blockToSee2 = document.getElementsByClassName('block-to-see-2');
        var blockToSeeObs2 = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('seen');
                    blockToSeeObs2.unobserve(entry.target);
                }
            });
        }, { threshold: [0], rootMargin: '-150px 0px' });
    
        for (var i = blockToSee2.length - 1; i >= 0; i--) {
            if (!blockToSee2[i].classList.contains('seen')) {
                blockToSeeObs2.observe(blockToSee2[i]);
            }
        }
        
        var blockToSee3 = document.getElementsByClassName('block-to-see-3');
        var blockToSeeObs2 = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('seen');
                    blockToSeeObs2.unobserve(entry.target);
                }
            });
        }, { threshold: [0], rootMargin: '-400px 0px' });
    
        for (var i = blockToSee3.length - 1; i >= 0; i--) {
            if (!blockToSee3[i].classList.contains('seen')) {
                blockToSeeObs2.observe(blockToSee3[i]);
            }
        }

        $('.fp-btn-outline-1').hover(
            function() {
                const $this = $(this);
                $this.removeClass('active');
                setTimeout(function() {
                    $this.addClass('temp');
                }, 500);
            },
            function() {
                const $this = $(this);
                $this.addClass('active').removeClass('temp');
            }
        );

        // document.addEventListener("DOMContentLoaded", () => {
        //     gsap.to(".fp-mod-featured-book", { x: 250 });
        // });
    },		
    header: function() {
        if (this.$winWidth > 1100) {
            var lastScroll = window.pageYOffset || document.documentElement.scrollTop;
            var headerOffset = 0;

            function checkHeaderScroll() {
                if ($('body').hasClass('active-search')) return;

                if ($('.site-header').length > 0) {
                    var $header = $('.site-header');
                    var currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                    var headerHeight = $header.outerHeight();
                    var maxOffset = headerHeight;
                    var headerPinned = 'is-pinned';
                    var headerUnpinned = 'is-unpinned';

                    var delta = currentScroll - lastScroll;
                    headerOffset += delta;
                    if (headerOffset < 0) headerOffset = 0;
                    if (headerOffset > maxOffset) headerOffset = maxOffset;
                    $header.css('transform', 'translateY(' + (-headerOffset) + 'px)');

                    if (currentScroll > lastScroll && currentScroll > headerHeight) {
                        $header
                            .addClass(headerUnpinned)
                            .removeClass(headerPinned)
                            .removeClass('default');

                        $('body')
                            .addClass('header-is-unpinned')
                            .removeClass('header-is-pinned');
                    } else if (currentScroll < lastScroll && currentScroll > 10) {
                        $header
                            .addClass(headerPinned)
                            .removeClass(headerUnpinned)
                            .removeClass('default');

                        $('body')
                            .addClass('header-is-pinned')
                            .removeClass('header-is-unpinned');
                    } else if (currentScroll <= 5) {
                        $header
                            .removeClass(headerPinned)
                            .removeClass(headerUnpinned)
                            .removeClass('active')
                            .addClass('default');

                        $('body')
                            .removeClass('header-is-pinned header-is-unpinned');
                    }

                    if (currentScroll > 10) {
                        $header.addClass('active');
                    } else {
                        $header
                            .removeClass('active')
                            .addClass('default');
                    }

                    lastScroll = currentScroll;
                }
            }

            checkHeaderScroll();
            window.addEventListener('scroll', checkHeaderScroll);
        } else {
            function checkHeaderScroll() {
                if ($('.site-mob-header').length > 0) {
                    if (window.pageYOffset > 20) {
                        $('.site-mob-header').addClass('active');
                    } else {
                        $('.site-mob-header').removeClass('active');
                    }
                }
            }

            checkHeaderScroll();
            window.addEventListener('scroll', checkHeaderScroll);
        }

    },
    toTopInit: function( e ) {
        e.preventDefault();
        window.scroll({top: 0, behavior: 'smooth'});
    },
    foldMid: function() {
        window.addEventListener( 'scroll', function(e) {
            var top = window.pageYOffset || document.documentElement.scrollTop;
            if ( top > 400 ) {
                flipPrv.$toTopWrap.addClass( 'active' );
            } else {

                flipPrv.$toTopWrap.removeClass( 'active' );
            }
        });
    },
    customPadding: function() {
        var windowWidth = jQuery(window).outerWidth();
        if ( windowWidth > 1260 ) {
            var paddingWidth = (windowWidth - 1320) / 2;
            var paddingWidth2 = (windowWidth - 1000) / 2;
            var paddingWidth3 = (windowWidth - 1100) / 2;
            // $('.custom-padding-left').css({'padding-left' : paddingWidth});

            $('.custom-padding-left').css({
                'padding-left': paddingWidth,
                'padding-right': '15px'
            });

            $('.custom-padding-left-2').css({'padding-left' : paddingWidth2});
            $('.custom-padding-left-3').css({'padding-left' : paddingWidth3});

            $('.fp-slider-images-2 .fp-intro-text-slide.custom-padding-left').css({
                'min-width': (440 + paddingWidth) + 'px'
            });

            $('.page-id-25 .fp-slider-images-2 .fp-intro-text-slide.custom-padding-left').css({
                'min-width': (620 + paddingWidth) + 'px'
            });

            $('.page-id-29 .fp-slider-images-2 .fp-intro-text-slide.custom-padding-left').css({
                'min-width': (400 + paddingWidth) + 'px'
            });

            // $('.custom-padding-right').css({'padding-right' : paddingWidth});
        } else if ( windowWidth > 991 ) {
            var paddingWidth = (windowWidth - 945) / 2;
            $('.custom-padding-left').css({'padding-left' : paddingWidth});
            // $('.custom-padding-right').css({'padding-right' : paddingWidth});
        } else if ( windowWidth > 767 ) {
            var paddingWidth = (windowWidth - 723) / 2;
            $('.custom-padding-left').css({'padding-left' : paddingWidth});
            // $('.custom-padding-right').css({'padding-right' : paddingWidth});
        } else if ( windowWidth < 767 ) {
            // $('.custom-padding-left').css({'padding-left' : '30px'});

            $('.custom-padding-left').css({
                'padding-left': '20px',
                'padding-right': '20px'
            });

            // $('.custom-padding-right').css({'padding-right' : '18px'});
        };
    },
    matchHeight: function() {
        var getDivs = document.getElementsByClassName( 'match-height' ); 
        var arrayLength = getDivs.length;
        var heights = [];
        for (var i = 0; i < arrayLength; i++) {
            heights.push(getDivs[i].offsetHeight);
        }
        function getHighest() {
            return Math.max(...heights);
        }
        var tallest = getHighest();
        for (var i = 0; i < getDivs.length; i++) {
            getDivs[i].style.height = tallest + "px";
        }

        function applyMatchHeightBySelector(selector) {
            const elements = document.querySelectorAll(selector);
            let maxHeight = 0;

            // Reset heights first
            elements.forEach(el => el.style.height = 'auto');

            // Find max height
            elements.forEach(el => {
                const height = el.offsetHeight;
                if (height > maxHeight) maxHeight = height;
            });

            // Apply max height
            elements.forEach(el => el.style.height = maxHeight + 'px');
        }

        function matchHeights() {
            applyMatchHeightBySelector('.fp-slider-people-2 .fp-text');
            applyMatchHeightBySelector('.fp-slider-people-2 .fp-author-wrapper');
        }

        function handleResizeOrUpdate() {
            if (window.innerWidth > 767) {
                setTimeout(matchHeights, 100);
            }
        }

        function initMatchHeights() {
            if (window.innerWidth > 767) {
                matchHeights();
            }

            // On resize
            window.addEventListener('resize', handleResizeOrUpdate);

            // MutationObserver
            const sliderPeople2 = document.querySelector('.fp-slider-people-2');
            if (sliderPeople2) {
                const observer = new MutationObserver(handleResizeOrUpdate);
                observer.observe(sliderPeople2, {
                    childList: true,
                    subtree: true
                });
            }
        }

// Start after load
window.addEventListener('load', initMatchHeights);

    },
    mobMenu: function() {
        if (window.innerWidth < 767) {
            var menuItems = document.querySelectorAll('.mobile-navigation .menu-item-has-children');

            menuItems.forEach(function(menuItem) {
                menuItem.addEventListener('click', function(event) {
                    var rect = this.getBoundingClientRect();
                    var clickX = event.clientX;
        
                    if (clickX >= (rect.right - 10) && clickX <= rect.right) {
                        var isActive = this.classList.contains('active');
        
                        menuItems.forEach(function(item) {
                            item.classList.remove('active');
                        });
        
                        if (!isActive) {
                            this.classList.add('active');
                        }
                    }
                });
            });

            document.querySelectorAll('.mob-menu-wrap .vertical-menu li.menu-item-has-children').forEach(function(element) {
                var toggleDiv = document.createElement('div');
                toggleDiv.className = 'plus-minus-toggle-2 collapsed';
                element.appendChild(toggleDiv);
            });

            document.addEventListener("DOMContentLoaded", function() {
                const menuItems = document.querySelectorAll(".menu-mobile .menu-item-has-children");
                menuItems.forEach(function(item) {
                    const toggleButton = item.querySelector(".plus-minus-toggle-2");
                    toggleButton.addEventListener("click", function() {
                        item.classList.toggle("active");
                        $(this).toggleClass('collapsed');
                    });
                });
            });          
        }
    },
    parallax: function() {
        if ($('.fp-img-parallax').length > 0) {
            const parallaxImage = document.querySelector('.fp-img-parallax');
            let scrollPosition = 0;
        
            function smoothParallax() {
                const offset = window.scrollY;
                const speed = 0.5;
                const translateValue = offset * speed;
        
                parallaxImage.style.transform = `translateY(${translateValue}px)`;
        
                requestAnimationFrame(smoothParallax);
            }
        
            requestAnimationFrame(smoothParallax);
        }
    },
    parallax2: function() {
        if ($('.fp-sec-mask-1').length > 0) {
            const parallaxImg = document.querySelector('.fp-sec-mask-1 img');
            const parallaxSection = document.querySelector('.fp-sec-mask-1');
            
            window.addEventListener('scroll', function() {
                // Check if section is in viewport
                const rect = parallaxSection.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    // Calculate scroll position relative to the section
                    const scrollPosition = window.pageYOffset;
                    const sectionPosition = parallaxSection.offsetTop;
                    const windowHeight = window.innerHeight;
                    
                    // Calculate how far the section is through the viewport (0-1)
                    const sectionProgress = (windowHeight - rect.top) / (windowHeight + rect.height);
                    
                    // Apply a very subtle parallax (max movement is just 5% of image height)
                    const maxMove = parallaxImg.offsetHeight * 0.15;
                    const moveAmount = maxMove * sectionProgress;
                    
                    // Apply the parallax effect
                    parallaxImg.style.transform = `translateY(-${moveAmount}px)`;
                }
            });
        }
    },
    accordion: function() {
        "use strict";

        class Accordion {
            constructor(trigger) {
                this.trigger = trigger;
                this.panel = trigger.nextElementSibling;
                this.content = this.panel.querySelector('[data-accordion="content"]');

                trigger.addEventListener('click', () => this._toggleContent());

                // Teisingai nustato aukštį pirmam atidarytam elementui
                if (this.trigger.classList.contains('is-collapsed')) {
                    this._openContent(true);
                } else {
                    this._closeContent();
                }
            }

            _openContent(skipAnimation = false) {
                const contentHeight = this.content.scrollHeight + 'px';
                if (skipAnimation) {
                    this.panel.style.height = 'auto'; // leidžia nustatyti natūralų aukštį
                    this.panel.style.overflow = 'visible';
                } else {
                    this.panel.style.height = contentHeight;
                }
                this.trigger.classList.add('is-collapsed');
            }

            _closeContent() {
                this.panel.style.height = '0px';
                this.trigger.classList.remove('is-collapsed');
                this.panel.style.overflow = 'hidden';
            }

            _toggleContent() {
                const isOpen = this.trigger.classList.contains('is-collapsed');

                if (isOpen) {
                    this._closeContent();
                } else {
                    document.querySelectorAll('[data-accordion="trigger"]').forEach(t => {
                        if (t !== this.trigger) {
                            t.classList.remove('is-collapsed');
                            t.nextElementSibling.style.height = '0px';
                            t.nextElementSibling.style.overflow = 'hidden';
                        }
                    });

                    this._openContent();
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-accordion="trigger"]').forEach(trigger => {
                new Accordion(trigger);
            });
        });

          
    },
    modalVideo: function() {
        const videoCards = document.querySelectorAll('.fp-card-video, .fp-card-text-video-1');
    
        if (videoCards.length === 0) return;
        
        const modal = document.querySelector('.fp-video-modal');
        
        if (!modal) return;
        
        const modalVideo = modal.querySelector('video');
        const closeButton = modal.querySelector('.close-button');
        
        if (!modalVideo || !closeButton) return;
        
        videoCards.forEach(card => {
            card.addEventListener('click', () => {
                const videoSrc = card.getAttribute('data-video');
                if (!videoSrc) return;
                
                const videoSource = modalVideo.querySelector('source');
                if (videoSource) {
                    videoSource.src = videoSrc;
                    modalVideo.load();
                }
                
                modal.classList.add('show');
                
                setTimeout(() => {
                    modalVideo.play().catch(e => console.log('Auto-play prevented:', e));
                }, 300);
            });
        });
        
        closeButton.addEventListener('click', () => {
            closeModal(modal, modalVideo);
        });
        
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal(modal, modalVideo);
            }
        });
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                closeModal(modal, modalVideo);
            }
        });
        
        function closeModal(modal, modalVideo) {
            modalVideo.pause();
            
            modal.classList.remove('show');
            
            setTimeout(() => {
                const videoSource = modalVideo.querySelector('source');
                if (videoSource) {
                    videoSource.src = '';
                    modalVideo.load();
                }
            }, 300);
        }
    },
    share: function() {
        // Select share button and popup
        const shareButtons = document.querySelectorAll('.fp-btn-share');
        const sharePopup = document.getElementById('sharePopup');

        // Initialize popup state
        let isPopupOpen = false;
        let activeButton = null;

        // Add click event to all share buttons
        shareButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                // If popup is already open for this button, close it
                if (isPopupOpen && activeButton === this) {
                    sharePopup.style.display = 'none';
                    isPopupOpen = false;
                    activeButton = null;
                    return;
                }
                
                // Set active button
                activeButton = this;
                
                // Calculate position for popup
                const buttonRect = this.getBoundingClientRect();
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                
                // Position popup below the button
                // sharePopup.style.top = (buttonRect.bottom + scrollTop + 10) + 'px';
                // sharePopup.style.left = (buttonRect.left - 140 + buttonRect.width / 2) + 'px';
                
                // Show popup
                sharePopup.style.display = 'block';
                isPopupOpen = true;
                
                // Stop propagation to prevent immediate closing
                e.stopPropagation();
            });
        });

        // Close popup when clicking outside
        document.addEventListener('click', function(e) {
            if (isPopupOpen && !sharePopup.contains(e.target) && !e.target.classList.contains('fp-btn-share')) {
                sharePopup.style.display = 'none';
                isPopupOpen = false;
                activeButton = null;
            }
        });

        // Handle share options
        const shareOptions = document.querySelectorAll('.fp-share-option');
        shareOptions.forEach(option => {
            option.addEventListener('click', function() {
                const shareType = this.getAttribute('data-share-type');
                const currentUrl = window.location.href;
                const pageTitle = document.title;
                
                switch(shareType) {
                    case 'copy':
                        // Copy URL to clipboard with better error handling and fallback
                        copyToClipboard(currentUrl);
                        break;
                    case 'facebook':
                        window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentUrl)}`, '_blank');
                        break;
                    case 'linkedin':
                        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(currentUrl)}`, '_blank');
                        break;
                    case 'twitter':
                        window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(currentUrl)}&text=${encodeURIComponent(pageTitle)}`, '_blank');
                        break;
                }
                
                // Close popup after action
                sharePopup.style.display = 'none';
                isPopupOpen = false;
                activeButton = null;
            });
        });

        /**
         * Enhanced clipboard copy function with fallback
         * @param {string} text - The text to copy to clipboard
         */
        function copyToClipboard(text) {
            // Try the modern Clipboard API first
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text)
                    .then(() => {
                        showNotification('Link copied to clipboard!');
                    })
                    .catch(err => {
                        console.error('Failed to copy: ', err);
                        fallbackCopyToClipboard(text);
                    });
            } else {
                // Use fallback for non-secure contexts or older browsers
                fallbackCopyToClipboard(text);
            }
        }

        /**
         * Fallback clipboard copy method using document.execCommand
         * @param {string} text - The text to copy to clipboard
         */
        function fallbackCopyToClipboard(text) {
            try {
                // Create a temporary textarea element
                const textArea = document.createElement('textarea');
                
                // Set its value to the text to be copied
                textArea.value = text;
                
                // Make it invisible
                textArea.style.position = 'fixed';
                textArea.style.top = '0';
                textArea.style.left = '0';
                textArea.style.width = '2em';
                textArea.style.height = '2em';
                textArea.style.padding = '0';
                textArea.style.border = 'none';
                textArea.style.outline = 'none';
                textArea.style.boxShadow = 'none';
                textArea.style.background = 'transparent';
                
                // Add it to the document
                document.body.appendChild(textArea);
                
                // Select the text
                textArea.select();
                
                // Try to copy using the older command
                const successful = document.execCommand('copy');
                
                // Remove the temporary element
                document.body.removeChild(textArea);
                
                if (successful) {
                    showNotification('Link copied to clipboard!');
                } else {
                    showNotification('Unable to copy link. Please copy it manually.');
                }
            } catch (err) {
                console.error('Fallback copy failed: ', err);
                showNotification('Unable to copy link. Please copy it manually.');
            }
        }

        // Function to show copy notification
        function showNotification(message) {
            // Create notification if it doesn't exist
            let notification = document.querySelector('.fp-copy-notification');
            if (!notification) {
                notification = document.createElement('div');
                notification.className = 'fp-copy-notification';
                document.body.appendChild(notification);
            }
            
            // Set message and show
            notification.textContent = message;
            notification.style.opacity = '1';
            
            // Hide after 2 seconds
            setTimeout(() => {
                notification.style.opacity = '0';
            }, 2000);
        }
    },
    logosSlider: function() {
        const sliderEl3 = document.querySelector('.fp-mod-logos-slider');

        if (!(sliderEl3 instanceof Element)) {
            return;
        }

        new Swiper(sliderEl3, {
            loop: true,
            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
            },
            slidesPerView: 'auto',
            spaceBetween: 150,
            speed: 1000,
            initialSlide: 0,

            breakpoints: {
                0: {
                    spaceBetween: 50,
                },
                734: {
                    spaceBetween: 60,
                },
            }
        });
    },
    logosSlider2: function() {
        const sliderEl4= document.querySelector('.fp-mod-logos-slider-2');

        if (!(sliderEl4 instanceof Element)) {
            return;
        }

        new Swiper(sliderEl4, {
            loop: true,
            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
            },
            slidesPerView: 'auto',
            spaceBetween: 100,
            speed: 1000,
            initialSlide: 0,

            breakpoints: {
                0: {
                    spaceBetween: 50,
                },
                768: {
                    spaceBetween: 100,
                },
            }
        });
    },
    video1: function() {
        const videoBlock = document.querySelector('.fp-block-video');
        if (!videoBlock) return;

        const video = videoBlock.querySelector('.fp-video-preview');
        const watchBtn = document.querySelector('.fp-btn-watch-video');
        const closeBtn = document.querySelector('.fp-close-video');

        let hoverTimeout;
        let isManuallyPlaying = false;

        videoBlock.addEventListener('mouseenter', () => {
            if (isManuallyPlaying) return;

            hoverTimeout = setTimeout(() => {
                video.currentTime = 0;
                video.muted = true;
                video.play();
                videoBlock.classList.add('fullscreen');
            }, 2000);
        });

        videoBlock.addEventListener('mouseleave', () => {
            clearTimeout(hoverTimeout);

            if (isManuallyPlaying) return;

            video.muted = true;
            videoBlock.classList.remove('fullscreen');
        });

        closeBtn.addEventListener('click', (event) => {
            event.preventDefault();

            videoBlock.classList.remove('fullscreen');
            video.muted = true;
            isManuallyPlaying = false;
        });

    },
    sliderImages2: function() {
        const slider = document.querySelector('[data-cy="slider"]');
        if (!slider) return;
        slider.addEventListener('click', function (e) {
            const button = e.target.closest('.fp-card-expand-button-desktop');
            if (!button) return;

            const clickedItem = button.closest('.fp-slider-item');
            const parentList = clickedItem?.parentElement;
            if (!clickedItem || !parentList) return;

            const wasOpen = clickedItem.classList.contains('open');

            parentList.querySelectorAll('.fp-slider-item.open').forEach(item => {
                item.classList.remove('open');
            });

            if (!wasOpen) {
                clickedItem.classList.add('open');

                clickedItem.scrollIntoView({
                    behavior: 'smooth',
                    inline: 'start',
                    block: 'nearest'
                });
            }
        });

    },
    chart: function() {
        const charts = [
            { selector: '.chart-1', percentage: 46 },
            { selector: '.chart-2', percentage: 70 },
            { selector: '.chart-3', percentage: 78 },
            { selector: '.chart-4', percentage: 90 },
            { selector: '.chart-5', percentage: 94 },
            { selector: '.chart-6', percentage: 70 },
            { selector: '.chart-7', percentage: 68 }
        ];

        const applyChartStyles = () => {
            charts.forEach(chart => {
                const $pie = $(`.fp-block-stats.seen ${chart.selector} .pie`);
                if ($pie.length === 0) return;

                const radius = $pie.attr('r');
                const circumference = 2 * Math.PI * radius;

                const offset = circumference * (1 - chart.percentage / 100);
                $pie.css({
                    'stroke-dasharray': `${circumference}`,
                    'stroke-dashoffset': `${offset}`
                });
            });
        };

        const target = document.querySelector('.fp-block-stats');
        if (target) {
            const observer = new MutationObserver((mutations) => {
                mutations.forEach(mutation => {
                    if (mutation.attributeName === 'class' && target.classList.contains('seen')) {
                        applyChartStyles();
                    }
                });
            });

            observer.observe(target, { attributes: true });
        }

        const observer2 = new MutationObserver(mutations => {
            for (const mutation of mutations) {
                if (mutation.target.classList.contains('seen')) {
                    const animHeightEl = document.getElementById('animHeight');
                    const animYEl = document.getElementById('animY');

                    if (animHeightEl && animHeightEl.beginElement) {
                        animHeightEl.beginElement();
                    }
                    if (animYEl && animYEl.beginElement) {
                        animYEl.beginElement();
                    }
                }
            }
        });
        
        if (target) {
            observer2.observe(target, { attributes: true, attributeFilter: ['class'] });
        }
    },
    mobileHeight: function() {
        document.documentElement.style.setProperty('--vh', `${window.innerHeight * 0.01}px`);
    },
    videoAutoPlay: function() {
        const video = document.getElementById('mdsIntro');
        const SRC = '/wp-content/themes/mds/assets/videos/mds-manifesto-4.mp4';
        if (!video) return;

        let loaded = false;
        let playing = false;
        let loadObserver = null;
        let playObserver = null;

        function margins() {
            const vh = window.innerHeight || 0;
            return {
            load: `${Math.round(1.5 * vh)}px 0px ${Math.round(2 * vh)}px 0px`,
            play: `${Math.round(0.98 * vh)}px 0px 0px 0px`
            };
        }

        function setupObservers() {
            const m = margins();
            if (loadObserver) loadObserver.disconnect();
            if (playObserver) playObserver.disconnect();

            loadObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !loaded) {
                const source = document.createElement('source');
                source.src = SRC;
                source.type = 'video/mp4';
                video.appendChild(source);
                video.load();
                loaded = true;
                }
            });
            }, { root: null, rootMargin: m.load, threshold: 0 });

            playObserver = new IntersectionObserver((entries) => {
            entries.forEach(async entry => {
                if (entry.isIntersecting) {
                try {
                    video.loop = true;
                    if (!playing) {
                    await video.play();
                    playing = true;
                    }
                } catch (e) {
                    playing = false;
                }
                } else {
                video.currentTime = 0;
                if (!video.paused) video.pause();
                playing = false;
                }
            });
            }, { root: null, rootMargin: m.play, threshold: 0 });

            loadObserver.observe(video);
            playObserver.observe(video);
        }

        setupObservers();
        window.addEventListener('resize', setupObservers);
        window.addEventListener('orientationchange', setupObservers);
    },
    animMovingImages: function() {
        if (document.querySelector('#fpGrid')) {
            (() => {
                const grid   = document.getElementById('fpGrid');
                const states = ['state-1','state-2','state-3','state-4'];
                let i = states.findIndex(s => grid.classList.contains(s));
                if (i < 0){ i = 0; grid.classList.add(states[i]); }

                function flipToState(el, nextClass, duration = 800){
                    const items = Array.from(el.children);

                    const first = new Map(items.map(node => [node, node.getBoundingClientRect()]));

                    el.classList.remove(...states);
                    el.classList.add(nextClass);

                    const last = new Map(items.map(node => [node, node.getBoundingClientRect()]));

                    items.forEach(node => {
                    const f = first.get(node), l = last.get(node);
                    const dx = f.left - l.left;
                    const dy = f.top  - l.top;
                    const sx = f.width  / l.width;
                    const sy = f.height / l.height;

                    node.animate([
                        { transform: `translate(${dx}px, ${dy}px) scale(${sx}, ${sy})` },
                        { transform: 'translate(0,0) scale(1,1)' }
                    ], {
                        duration,
                        easing: 'cubic-bezier(.2,.8,.2,1)',
                        fill: 'both'
                    });
                    });
                }

                grid.addEventListener('click', () => {
                    i = (i + 1) % states.length;
                    flipToState(grid, states[i]);
                });

                setInterval(() => { i = (i + 1) % states.length; flipToState(grid, states[i]); }, 3000);
            })();
        }
    },
    
    animations2: function() {

        gsap.registerPlugin(ScrollTrigger);

        // Hero
        window.addEventListener('load', () => {
            const heroTimeline = gsap.timeline({
                defaults: {
                    duration: 1.8,
                    ease: "power4.out",
                }
            });

            const collaborateTimeline = gsap.timeline({
                defaults: {
                    duration: 3,
                    ease: "power4.out",
                }
            });

            heroTimeline
            .addLabel('start', 0)
            .from('.fp-sec-hero-home .fp-hero-image', {
                y: 25,
                scale: 1.03,
                duration: 1.8,
                ease: "power3.out",
            }, 'start')

            .from('.fp-sec-hero-home .fp-headline .fp-word-count-1', {
                autoAlpha: 0,
                x: -30,
            }, 'start')

            .from('.fp-sec-hero-home .fp-headline .fp-word-count-2', {
                autoAlpha: 0,
                x: 30,
            }, 'start')

            .addLabel('start2', 'start+=0.7')

            .from('.fp-sec-hero-home .fp-headline .fp-part-2', {
                autoAlpha: 0,
                y: 30,
            }, "start2")

            .from('.fp-sec-hero-home .fp-after-headline', {
                autoAlpha: 0,
                y: 20,
            }, "start2")

            .from('.fp-sec-hero-home .fp-gradient-1', {
                opacity: 0,
                duration: 3
            }, "-=1.0")

            .fromTo('.fp-sec-hero-home .fp-cta-mini-1',
                {
                    autoAlpha: 0,
                    x: -20,
                    backdropFilter: "blur(0px)",
                    backgroundColor: "rgba(0,0,0,0.5)",
                },
                {
                    autoAlpha: 1,
                    x: 0,
                    backdropFilter: "blur(22px)",
                    backgroundColor: "rgba(255,255,255,0)",
                    duration: 1.4,
                    ease: "power2.out",
                },
                "-=1.5"
            )

            .fromTo('.fp-sec-hero-home .fp-video-trigger-wrap',
                {
                    autoAlpha: 0,
                    x: 20,
                },
                {
                    autoAlpha: 1,
                    x: 0,
                    duration: 1,
                    ease: "power2.out",
                },
                "-=0.7"
            );

            collaborateTimeline
            .addLabel('start', 0)
            .from('.fp-sec-hero-collaborate .fp-headline .fp-part-1', {
                autoAlpha: 0,
                x: -40,
            }, 'start')

            .from('.fp-sec-hero-collaborate .fp-headline .fp-part-2', {
                autoAlpha: 0,
                x: 40,
            }, 'start')
        });

        gsap.utils.toArray(".fp-sec-whats-new .fp-anim-move-up").forEach((el) => {
            gsap.fromTo(
                el,
                { y: 20, opacity: 0 },
                {
                y: 0,
                opacity: 1,
                ease: "none",
                scrollTrigger: {
                    trigger: el,
                    start: "top 90%",
                    end: "top 60%",
                    scrub: true,
                }
                }
            );
        });

        gsap.from('.fp-about-profile .fp-col', {
            y: 30,
            opacity: 0.5,
            scrollTrigger: {
                trigger: '.fp-about-profile .fp-col',
                start: 'bottom bottom',
                end: 'top 10%',
                scrub: true,  
            },
            ease: 'power1.inOut'
        })

        // Auto video play
        // const video = document.querySelector(".fp-video-wrap video");

        // ScrollTrigger.create({
        //     trigger: ".fp-video-wrap",
        //     start: "bottom bottom",
        //     end: "bottom center",
        //     onUpdate: (self) => {
        //         if (self.progress > 0 && self.progress < 1) {
        //         if (self.direction === 1) {
        //             video.play();
        //         } else {
        //             video.pause();
        //         }
        //         } else {
        //             video.pause();
        //         }
        //     }
        // });

        const aboutSection = document.querySelector(".fp-about-content-1");

        if (aboutSection) {
            gsap.set(aboutSection, { backgroundColor: "#e5f0ec" });

            gsap.fromTo(
                aboutSection,
                { backgroundColor: "#e5f0ec" },
                {
                backgroundColor: "#f9f4ee",
                ease: "none",
                scrollTrigger: {
                    trigger: aboutSection,
                    start: "top top",
                    end: "bottom top",
                    scrub: true,
                    invalidateOnRefresh: true
                }
                }
            );

            window.addEventListener("load", () => {
                ScrollTrigger.refresh();
            });
        }

        

        let typeSplitFirstPass = new SplitType("[text-split]", {
            types: "lines",
            tagName: "div"
        });

        // Second split: Wrap each line's content for animation
        typeSplitFirstPass.lines.forEach(line => {
            new SplitType(line, {
            types: "lines",
            tagName: "div"
            });
        });

        // Ensure each line container from the first split has CSS for overflow hidden
        document.querySelectorAll("[text-split] .line").forEach(line => {
            line.style.overflow = 'hidden';
        });

        function createScrollTrigger(triggerElement, timeline) {
            ScrollTrigger.create({
            trigger: triggerElement,
            start: "top bottom",
            onLeaveBack: () => {
                timeline.progress(0);
                timeline.pause();
            }
            });
            ScrollTrigger.create({
                trigger: triggerElement,
                start: "top 80%",
                onEnter: () => timeline.play()
            });
        }
        $("[letters-slide-up]").each(function () {
            let tl = gsap.timeline({ paused: true });
            // Target the innermost line divs for animation
            tl.from($(this).find(".line > .line"), { y: 150, duration: 1.5, ease: "power4", stagger: 0.1 });
            createScrollTrigger($(this), tl);
        });
        gsap.set("[text-split]", { opacity: 1 });

        // Hover button border drawing
        const btn = document.querySelector(".fp-btn-outline-1");

        if ( btn ) {
            const border = btn.querySelector(".fp-border rect");

            btn.addEventListener("mouseenter", () => {
                gsap.to(border, { strokeDashoffset: 0, duration: 0.8, ease: "power2" });
            });

            btn.addEventListener("mouseleave", () => {
                gsap.to(border, { strokeDashoffset: 900, duration: 0.8, ease: "power2" });
            });
        }

        // Mouse move parallax
            const section = document.querySelector(".fp-sec-hero-movement");
            const mask = document.querySelector(".fp-mask");

            if (!section || !mask) return;

            const rect = section.getBoundingClientRect();
            const radius = Math.min(rect.width, rect.height) * 0.18;

            const moveX = gsap.quickTo(mask, "x", { duration: 1.4, ease: "expo.out" });
            const moveY = gsap.quickTo(mask, "y", { duration: 1.4, ease: "expo.out" });

            let isActive = false;

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            isActive = true;
                        } else {
                            isActive = false;
                            moveX(0);
                            moveY(0);
                        }
                    });
                },
                {
                    threshold: 0.2
                }
            );

            observer.observe(section);

            section.addEventListener("mousemove", (e) => {
                if (!isActive) return;

                const bounds = section.getBoundingClientRect();
                const relX = ((e.clientX - bounds.left) / bounds.width - 0.5) * 2;
                const relY = ((e.clientY - bounds.top) / bounds.height - 0.5) * 2;

                moveX(relX * radius);
                moveY(relY * radius);
            });

            section.addEventListener("mouseleave", () => {
                moveX(0);
                moveY(0);
            });
    },
    dynamicAboutContent: function() {
        const SELECTORS={
            hero:'.fp-sec-hero-about',
            heroBtns:'.fp-sec-hero-about .fp-btn',
            contentHost:'.fp-about-content-1',
            tplLife:'#tpl-life',
            tplWork:'#tpl-work',
            workSource:'#work-source',
            ctaHeading:'.js-cta-heading',
            readNow:'.js-read-now'
        };

        const ctaTexts={
            life:"In case you missed: Read about Melissa’s Work",
            work:"In case you missed: Read about Melissa’s Life"
        };

        function qs(s,r){return(r||document).querySelector(s)}
        function qsa(s,r){return Array.from((r||document).querySelectorAll(s))}

        const hero=qs(SELECTORS.hero);
        const host=qs(SELECTORS.contentHost);
        if(!host||!hero)return;

        const heroButtons=qsa(SELECTORS.heroBtns);
        heroButtons.forEach(btn=>{
            const txt=(btn.textContent||'').toLowerCase();
            if(!btn.dataset.view){
            if(txt.includes('life'))btn.dataset.view='life';
            if(txt.includes('work'))btn.dataset.view='work';
            }
        });

        const ctaHeadingEl=qs(SELECTORS.ctaHeading);
        const readNowBtn=qs(SELECTORS.readNow);
        const tplLife=qs(SELECTORS.tplLife);
        const tplWork=qs(SELECTORS.tplWork);
        const workSource=qs(SELECTORS.workSource);

        const lifeHTML=tplLife&&'content'in tplLife?tplLife.innerHTML:host.innerHTML;
        const workHTML=tplWork&&'content'in tplWork?tplWork.innerHTML:(workSource?workSource.innerHTML:'');

        let currentView='life';

        function setActive(view){
            heroButtons.forEach(b=>{
            const a=b.dataset.view===view;
            b.classList.toggle('is-active',a);
            b.setAttribute('aria-pressed',String(a));
            });
        }

        function render(view){
            host.innerHTML=view==='life'?lifeHTML:workHTML;
        }

        function updateCTA(view){
            if(!ctaHeadingEl)return;
            ctaHeadingEl.textContent=ctaTexts[view]||'';
            if(readNowBtn)
            readNowBtn.dataset.targetView=view==='life'?'work':'life';
        }

        function updateHeroHeadingStyle(view){
            if(!hero)return;
            hero.classList.toggle('is-work',view==='work');
        }

        function scrollTop(){
            window.scrollTo({top:0,behavior:'smooth'});
        }

        function setView(view,opt){
            if(view==='work'&&!workHTML)return;
            currentView=view;
            setActive(view);
            render(view);
            updateCTA(view);
            updateHeroHeadingStyle(view);
            if(opt&&opt.scrollTop)scrollTop();
        }

        heroButtons.forEach(btn=>{
            btn.addEventListener('click',e=>{
            e.preventDefault();
            const v=btn.dataset.view||'life';
            if(v===currentView)return;
            setView(v,{scrollTop:false});
            });
        });

        if(readNowBtn){
            readNowBtn.addEventListener('click',e=>{
            e.preventDefault();
            const t=readNowBtn.dataset.targetView||(currentView==='life'?'work':'life');
            setView(t,{scrollTop:true});
            });
        }

        setView('life',{scrollTop:false});
    },
    lenisSmoothScroll: function() {
        const lenis = new Lenis({
            autoRaf: true,
        });
    },
    caseStudiesToggle: function() {
        function initCaseStudiesToggle() {
            const items = document.querySelectorAll('.fp-loop-case-studies .item');
            const contentContainer = document.querySelector('.fp-item-content');
            
            if (items.length === 0 || !contentContainer) return;
            
            const headingEl = contentContainer.querySelector('.fp-heading');
            const textEl = contentContainer.querySelector('.fp-text');
            const authorEl = contentContainer.querySelector('.fp-meta .fp-author');
            const positionEl = contentContainer.querySelector('.fp-meta .fp-position');
            const companyLogoEl = contentContainer.querySelector('.fp-company-1 img');
            const btnEl = contentContainer.querySelector('.fp-btn');
            
            function updateContent(item) {
                const heading = item.dataset.heading || '';
                const text = item.dataset.text || '';
                const author = item.dataset.author || '';
                const position = item.dataset.position || '';
                const companyLogo = item.dataset.companyLogo || '';
                const btnText = item.dataset.btnText || 'Learn more';
                const btnLink = item.dataset.btnLink || '#';
                
                contentContainer.style.opacity = '0';
                
                setTimeout(() => {
                    if (headingEl) headingEl.textContent = heading;
                    if (textEl) textEl.textContent = text;
                    if (authorEl) authorEl.textContent = author;
                    if (positionEl) positionEl.textContent = position;
                    if (companyLogoEl) {
                        companyLogoEl.src = companyLogo;
                        companyLogoEl.alt = author;
                    }
                    if (btnEl) {
                        btnEl.textContent = btnText;
                        btnEl.href = btnLink;
                    }
                    
                    contentContainer.style.opacity = '1';
                    contentContainer.classList.remove('animating');
                    void contentContainer.offsetWidth;
                    contentContainer.classList.add('animating');
                }, 200);
            }
            
            items.forEach((item) => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    items.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                    updateContent(this);
                });
                
                item.style.cursor = 'pointer';
            });
            
            if (items.length > 0) {
                items[0].classList.add('active');
                updateContent(items[0]);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCaseStudiesToggle);
        } else {
            initCaseStudiesToggle();
        }
    },
    resize: function() {
        this.resizing = true;
        var width = this.$winWidth;
        this.data();
        var _this = this;
        clearTimeout( this.resizeTo );
        this.resizeTo = setTimeout( function() {
            if ( width !== _this.$winWidth ) {
                // _this.header();
                _this.matchHeight();
                _this.customPadding();
                // _this.horizontalScroll();
            }
            _this.resizing = false;
        }, 275 );
    },
};
flipPrv.init();
})(jQuery);