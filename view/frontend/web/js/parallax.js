/**
 * CoullWorks Banner Slider for Magento 2.
 *
 * @author    danrcoull <ttechitsolutions@gmail.com>
 * @copyright Copyright (c) 2020-2026 CoullWorks
 * @license   Proprietary — see LICENSE.txt
 * @link      https://github.com/CoullWorks/magento2-hero-banner-slider
 */
define(['uiComponent', 'jquery'], function (Component, $) {
    'use strict';

    /**
     * Whether the visitor has asked the operating system for less motion.
     *
     * @return {Boolean}
     */
    function prefersReducedMotion() {
        return !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    }

    return Component.extend({
        /**
         * @param {Object} config
         * @param {HTMLElement} node
         * @return {Object}
         */
        initialize: function (config, node) {
            var self = this,
                img = $(node),
                imgParent = img.parent(),
                scheduled = false;

            // Visitors who asked for less motion get a still image: the stylesheet already
            // places .img-parallax at the top of its box.
            if (prefersReducedMotion()) {
                return this;
            }

            // One recalculation per frame, however often the browser fires scroll.
            $(document).on('scroll', function () {
                if (scheduled) {
                    return;
                }
                scheduled = true;
                window.requestAnimationFrame(function () {
                    scheduled = false;
                    self.parallaxImage(img, imgParent);
                });
            });
            self.parallaxImage(img, imgParent);

            return this;
        },

        parallaxImage: function (img, imgParent) {
            var speed = img.data('speed') || -1,
                imgY = imgParent.offset().top,
                winY = $(document).scrollTop(),
                winH = $(document).height(),
                parentH = imgParent.innerHeight(),
                winBottom = winY + winH,
                imgPercent = 0;

            // Only transform while the block is within the viewport.
            if (winBottom > imgY && winY < imgY + parentH) {
                var imgBottom = (winBottom - imgY) * speed,
                    imgTop = winH + parentH;

                imgPercent = ((imgBottom / imgTop) * 100) + (50 - (speed * 50));
            }

            img.css({
                top: imgPercent + '%',
                transform: 'translate(-50%, -' + imgPercent + '%)'
            });
        }
    });
});
