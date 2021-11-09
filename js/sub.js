/*
 * File       : sub.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2021-07-26 Mon
 *
 * Dependency : -
 *
 * SUMMARY:
 * 01) 청맥소개 (청맥인사, 청맥철학)
 */


/* **************************************** *
 * 01) 청맥소개 (청맥인사, 청맥철학)
 * **************************************** */

$(function () {
    var skr;

    soft_scroll();
    motion_control();
    launch_skrollr();

    function soft_scroll() {

        if (is_mobile() || is_mac_os() || is_browser_firefox()) return;

        var $window = $(window);

        if (soft_scroll_passive()) {
            window.addEventListener("wheel", soft_scroll_scrolling, {passive: false});
        } else {
            $window.on("mousewheel DOMMouseScroll", soft_scroll_scrolling);
        }

    }

    function soft_scroll_passive() {

        var supportsPassive = false;

        try {
            document.addEventListener("test", null, {
                get passive() {
                    supportsPassive = true
                }
            });
        } catch (e) {
        }

        return supportsPassive;

    }

    function soft_scroll_scrolling(event) {


        event.preventDefault();

        var $window = $(window);
        var scrollTime = 1;
        var scrollDistance = $window.height() / 2.5;
        var delta = 0;

        if (soft_scroll_passive()) {
            delta = event.wheelDelta / 120 || -event.originalEvent.detail / 3;
        } else {
            if (typeof event.originalEvent.deltaY != "undefined") {
                delta = -event.originalEvent.deltaY / 120;
            } else {
                delta = event.originalEvent.wheelDelta / 120 || -event.originalEvent.detail / 3;
            }
        }

        var scrollTop = $window.scrollTop();
        var finalScroll = scrollTop - parseInt(delta * scrollDistance);

        TweenMax.to($window, scrollTime, {
            scrollTo: {y: finalScroll, autoKill: true},
            ease: Power3.easeOut,
            overwrite: 5
        });
    }

    function motion_control() {

        if (is_mobile()) return;

        $('.anime_maintitle').each(function () {
            var $this = $(this);
            var tl = new TimelineLite({paused: true});
            $this.css('will-change', 'transform')
            TweenMax.set($this, {autoAlpha: 0, y: 50}); // avoid ie fouc
            tl.to($this, 1.4, motion_args({
                autoAlpha: 1, y: 0, ease: Back.easeOut, onComplete: function () {
                    $this.css('will-change', '')
                }
            }));
            $this.waypoint(function () {
                tl.play();
                this.destroy();
            }, {
                offset: "90%"
            });
        });

        $('.anime_subtitle').each(function () {
            var $this = $(this);
            var tl = new TimelineLite({paused: true});
            $this.css('will-change', 'transform')
            TweenMax.set($this, {autoAlpha: 0, y: 50}); // avoid ie fouc
            tl.to($this, 1.2, motion_args({
                autoAlpha: 1, y: 0, ease: Back.easeOut, onComplete: function () {
                    $this.css('will-change', '')
                }
            }));
            $this.waypoint(function () {
                tl.play();
                this.destroy();
            }, {
                offset: "90%"
            });
        });

        $('.jt_animate_btn').each(function () {
            var $this = $(this);
            var tl = new TimelineLite({paused: true});
            TweenMax.set($this, {autoAlpha: 0}); // avoid ie fouc
            tl.to($this, 1.2, {autoAlpha: 1, ease: Back.easeOut});
            $this.waypoint(function () {
                tl.play();
                this.destroy();
            }, {
                offset: "70%"
            });
        });

        $('.anime_description').each(function () {
            var $this = $(this);
            var tl = new TimelineLite({paused: true});

            if ($(window).width() > 1400) {
                var txt_original = $this.html();
                var txt_split = new SplitText($this, {type: "lines"});
                var lines = txt_split.lines; //an array of all the divs that wrap each character
                TweenMax.set(lines, {autoAlpha: 0, y: 30});
                tl.staggerTo(lines, 2.2, motion_args({
                    autoAlpha: 1, y: 0, ease: Back.easeOut, onComplete: function () {
                        $this.html(txt_original);
                    }
                }), 0.1, "+=0");
            } else {
                TweenMax.set($this, {autoAlpha: 0, y: 30});
                tl.to($this, 2.2, motion_args({autoAlpha: 1, y: 0, ease: Back.easeOut}));
            }

            $this.waypoint(function () {
                tl.play();
                this.destroy();
            }, {
                offset: "90%"
            });
        });

        $('.anime_img').each(function () {
            var $this = $(this);
            var off_set = $this.attr('data-offset');
            var tl = new TimelineLite({paused: true});

            if (off_set == undefined) {
                off_set = '100%';
            }

            if ($this.hasClass('anime_img_no_3d')) {
                tl.from($this, 1.6, {y: '50%', force3D: true, ease: Power3.easeOut});
            } else {
                TweenMax.set($this, {css: {transformPerspective: 400, transformStyle: "preserve-3d"}});
                tl.from($this, 1.6, {y: '40%', z: 40, rotationX: 4, force3D: true, ease: Power3.easeOut});
            }

            tl.from($this, 0.5, {autoAlpha: 0, ease: Power3.easeOut}, "-=1.6");

            $this.waypoint(function () {
                tl.play();
                this.destroy();
            }, {
                offset: off_set
            });

        });
    }

    function launch_skrollr() {
        if (!is_mobile()) {
            skr_init();
            $(window).on('load', function () {
                // load again when img a load
                if (skr != null) {
                    skr.refresh();
                }
            })
        }
    }

    function skr_init() {
        if ($(window).width() <= 1023) {
            if (skr != null) {
                skr.destroy();
            }
        } else {
            skr = skrollr.init({
                smoothScrolling: false,
                forceHeight: false
            });
        }
    }

    function motion_args(args) {
        if ($('html').hasClass('ie')) {
            args.rotation = 0.1;
        }

        return args
    }

    function is_mobile() {
        if ((/Android|iPhone|iPad|iPod|BlackBerry|Windows Phone/i).test(navigator.userAgent || navigator.vendor || window.opera) ||
            (/mac/i).test(navigator.userAgent || navigator.vendor || window.opera) && window.navigator.standalone != undefined) {
            return true
        } else {
            return false
        }
    }

    function is_mac_os() {
        return navigator.platform.indexOf('Mac') > -1;
    }

    function is_browser_firefox() {
        return /Firefox/.test(navigator.userAgent);
    }



    var scrollTop = window.scrollY || document.documentElement.scrollTop;
    var animationPosition = $(".scroll_down_anime").offset().top;
    var scrollCheck = 0;

    $(window).scroll(function () {
        scrollCheck++;

        if ($('.scroll_down_anime').css('display') === 'block') {
            if ($(document).scrollTop() >= animationPosition) {
                $('.scroll_down_anime').hide();
            }
        }
    });

    var firstmenu_move = setTimeout(function () {
        if ( scrollCheck == 0 ) { // no scroll
            if ( $(window).width() >= 1024 && scrollTop == 0 ) { // width 1024 above && scrollTop 0
                var timer = setTimeout(function () {
                    $("body").animate({
                        scrollTop: scrollPosition
                    }, anime_dura);
                }, 400)
            }
        }
    }, 1000);

});