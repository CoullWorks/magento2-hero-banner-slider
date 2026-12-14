/**
 * CoullWorks Banner Slider for Magento 2.
 *
 * @author    danrcoull <ttechitsolutions@gmail.com>
 * @copyright Copyright (c) 2020-2026 CoullWorks
 * @license   Proprietary — see LICENSE.txt
 * @link      https://github.com/CoullWorks/magento2-hero-banner-slider
 */
define(['uiComponent', 'jquery', 'mage/translate', 'slick'], function (Component, $, $t) {
    'use strict';

    /**
     * Whether the visitor has asked the operating system for less motion.
     *
     * @return {Boolean}
     */
    function prefersReducedMotion() {
        return !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    }

    /**
     * Markup for a Slick arrow with a translated, escaped label. Slick adds the slick-arrow class.
     *
     * @param {String} className
     * @param {String} label
     * @return {String}
     */
    function arrowHtml(className, label) {
        return $('<button>', {
            'class': className,
            type: 'button',
            'aria-label': label
        }).text(label).prop('outerHTML');
    }

    return Component.extend({
        /**
         * @param {Object} config Slick options, plus `autoplayControl` (true adds a Pause/Play button).
         * @param {HTMLElement} node
         * @return {Object}
         */
        initialize: function (config, node) {
            var $node = $(node),
                options = $.extend({}, config),
                autoplayControl = options.autoplayControl === true;

            delete options.autoplayControl;

            if (prefersReducedMotion()) {
                // No autoplay and no animated transition for visitors who asked for less motion.
                options.autoplay = false;
                options.speed = 0;
            }

            if (options.arrows !== false) {
                options.prevArrow = options.prevArrow || arrowHtml('slick-prev', $t('Previous slide'));
                options.nextArrow = options.nextArrow || arrowHtml('slick-next', $t('Next slide'));
            }

            $node.slick(options);

            if (autoplayControl && options.autoplay) {
                this.addAutoplayToggle($node, options.asNavFor);
            }

            return this;
        },

        /**
         * Add a Pause/Play button (WCAG 2.2.2) that stops the slider and any linked tabs strip together.
         *
         * @param {jQuery} $slider
         * @param {String|undefined} asNavFor Selector of the strip that follows this slider.
         */
        addAutoplayToggle: function ($slider, asNavFor) {
            var $button = $('<button>', {
                    type: 'button',
                    'class': 'cw-slider-autoplay-toggle'
                }),
                paused = false,
                render = function () {
                    $button
                        .text(paused ? $t('Play') : $t('Pause'))
                        .attr('aria-label', paused ? $t('Play automatic slide show') : $t('Pause automatic slide show'));
                },
                targets = function () {
                    var $all = $slider;

                    if (asNavFor) {
                        $all = $all.add($(asNavFor).filter('.slick-initialized'));
                    }

                    return $all;
                };

            $button.on('click', function () {
                paused = !paused;
                targets().slick(paused ? 'slickPause' : 'slickPlay');
                render();
            });

            render();
            $slider.prepend($button);
        }
    });
});
