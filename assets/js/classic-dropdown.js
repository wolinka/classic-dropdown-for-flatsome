/**
 * Classic Dropdown for Flatsome
 */
(function($) {
    'use strict';

    $(document).ready(function() {

        // Keep a sub-menu inside the screen. Runs every time a sub-menu opens
        // (hover, keyboard focus or tap) and starts from the default position,
        // so the result follows the current window width.
        function placeSubmenu($item) {
            var $menu = $item.children('.sub-menu');
            if ($menu.length === 0) return;

            $menu.removeClass('flow-left').css({ 'left': '', 'right': '' });

            var viewportWidth = document.documentElement.clientWidth;
            var overflowsRight = $menu[0].getBoundingClientRect().right > viewportWidth;

            // First level: opens below its parent; align it to the parent's right edge.
            if ($item.hasClass('flatsome-classic-dropdown')) {
                if (overflowsRight) {
                    $menu.css({ 'left': 'auto', 'right': '0' });
                }
                return;
            }

            // Deeper levels: open to the left when there is no room on the right,
            // or when the parent box already opened to the left.
            var parentFlowsLeft = $item.parent().hasClass('flow-left');
            if (!overflowsRight && !parentFlowsLeft) return;

            $menu.addClass('flow-left');

            // No room on the left either: go back to the right if it fits there.
            if ($menu[0].getBoundingClientRect().left < 0 && !overflowsRight) {
                $menu.removeClass('flow-left');
            }
        }

        $('.has-classic-dropdown').on('mouseenter focusin', function() {
            placeSubmenu($(this));
        });

        // Touch Device Support (Double Tap to Go)
        // First tap opens submenu, second tap navigates to link.
        // This applies per interaction, not per device: on a laptop with a touch
        // screen a mouse click or the Enter key must follow the link right away.
        var lastPointerType = '';

        if (window.PointerEvent) {
            document.addEventListener('pointerdown', function(e) {
                lastPointerType = e.pointerType;
            }, true);
        } else {
            document.addEventListener('touchstart', function() {
                lastPointerType = 'touch';
            }, true);
        }

        document.addEventListener('keydown', function() {
            lastPointerType = '';
        }, true);

        $('.has-classic-dropdown > a').on('click', function(e) {
            if (lastPointerType !== 'touch') {
                return; // mouse or keyboard: navigate as usual
            }

            var $parent = $(this).parent();

            if (!$parent.hasClass('touch-opened')) {
                e.preventDefault(); // first tap only opens the sub-menu

                // Close other neighbors
                $parent.siblings('.touch-opened').removeClass('touch-opened')
                       .find('.touch-opened').removeClass('touch-opened');

                $parent.addClass('touch-opened');
                placeSubmenu($parent);
            }
        });

        // Close all when something outside the menus is tapped or clicked
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.has-classic-dropdown').length) {
                $('.touch-opened').removeClass('touch-opened');
            }
        });

    });

})(jQuery);
