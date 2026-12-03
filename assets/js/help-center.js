/*
 * DoorFall Marketing Studio
 * Help & Documentation enhancements.
 *
 * Publisher: DoorFall
 * Commercial distribution: BoxMarked.com
 */

(function () {
    'use strict';

    function init() {

        const root = document.querySelector('.dfms-help');

        if (!root) {
            return;
        }

        const search = root.querySelector(
            '#dfms-help-search-input'
        );

        const article = root.querySelector(
            '.dfms-help-article-content'
        );

        const sidebar = root.querySelector(
            '.dfms-help-sidebar'
        );

        /*
         * Keyboard search shortcut.
         */

        if (search) {

            document.addEventListener('keydown', function (event) {

                if (
                    event.defaultPrevented ||
                    event.ctrlKey ||
                    event.metaKey ||
                    event.altKey
                ) {
                    return;
                }

                const target = event.target;

                const editing = target instanceof Element &&
                    target.closest(
                        'input, textarea, select, [contenteditable]'
                    );

                if (event.key === '/' && !editing) {

                    event.preventDefault();

                    search.focus();
                    search.select();
                }

                if (
                    event.key === 'Escape' &&
                    document.activeElement === search
                ) {

                    search.value = '';
                }
            });
        }

        /*
         * Responsive documentation tables.
         */

        if (article) {

            article.querySelectorAll('table').forEach(
                function (table) {

                    if (
                        table.parentElement.classList.contains(
                            'dfms-help-table-scroll'
                        )
                    ) {
                        return;
                    }

                    const wrapper = document.createElement('div');

                    wrapper.className =
                        'dfms-help-table-scroll';

                    table.parentNode.insertBefore(
                        wrapper,
                        table
                    );

                    wrapper.appendChild(table);

                    function updateOverflow() {

                        const overflow =
                            wrapper.scrollWidth >
                            wrapper.clientWidth + 1;

                        if (overflow) {

                            wrapper.setAttribute('tabindex', '0');

                            wrapper.setAttribute(
                                'role',
                                'region'
                            );

                            wrapper.setAttribute(
                                'aria-label',
                                'Scrollable documentation table'
                            );

                        } else {

                            wrapper.removeAttribute('tabindex');
                            wrapper.removeAttribute('role');
                            wrapper.removeAttribute('aria-label');
                        }
                    }

                    updateOverflow();

                    if ('ResizeObserver' in window) {

                        const observer =
                            new ResizeObserver(updateOverflow);

                        observer.observe(wrapper);
                        observer.observe(table);

                    } else {

                        window.addEventListener(
                            'resize',
                            updateOverflow
                        );
                    }
                }
            );

            /*
             * Avoid duplicate article titles.
             */

            const title = root.querySelector(
                '.dfms-help-article-header ' +
                '.dfms-help-article-title'
            );

            const first = article.firstElementChild;

            function normalized(value) {

                return value
                    .replace(/\s+/g, ' ')
                    .trim()
                    .toLowerCase();
            }

            if (
                title &&
                first &&
                first.tagName === 'H2' &&
                normalized(first.textContent) ===
                    normalized(title.textContent)
            ) {

                if (first.id) {

                    title.id = first.id;

                    root.querySelectorAll(
                        '.dfms-help-toc nav a'
                    ).forEach(function (link) {

                        if (
                            link.getAttribute('href') ===
                            '#' + first.id
                        ) {
                            link.remove();
                        }
                    });
                }

                first.remove();
            }
        }

        /*
         * Mobile documentation navigation.
         */

        if (sidebar) {

            const navigation = sidebar.querySelector('nav');

            const heading = sidebar.querySelector(
                '.dfms-help-sidebar-title'
            );

            if (navigation && heading) {

                navigation.id =
                    'dfms-help-mobile-navigation';

                const toggle = document.createElement('button');

                toggle.type = 'button';

                toggle.className =
                    'dfms-help-mobile-toggle';

                toggle.setAttribute(
                    'aria-controls',
                    navigation.id
                );

                toggle.setAttribute(
                    'aria-expanded',
                    'false'
                );

                toggle.textContent = 'Browse articles';

                const arrow = document.createElement('span');

                arrow.className =
                    'dashicons dashicons-arrow-down-alt2';

                arrow.setAttribute('aria-hidden', 'true');

                toggle.appendChild(arrow);

                heading.insertAdjacentElement(
                    'afterend',
                    toggle
                );

                const mobile = window.matchMedia(
                    '(max-width: 782px)'
                );

                let expanded = false;

                function updateNavigation() {

                    toggle.hidden = !mobile.matches;

                    navigation.hidden =
                        mobile.matches && !expanded;

                    toggle.setAttribute(
                        'aria-expanded',
                        String(mobile.matches
                            ? expanded
                            : true)
                    );

                    arrow.className = expanded
                        ? 'dashicons dashicons-arrow-up-alt2'
                        : 'dashicons dashicons-arrow-down-alt2';

                    sidebar.classList.toggle(
                        'is-mobile-collapsed',
                        mobile.matches && !expanded
                    );
                }

                toggle.addEventListener('click', function () {

                    expanded = !expanded;

                    updateNavigation();
                });

                if (mobile.addEventListener) {

                    mobile.addEventListener(
                        'change',
                        updateNavigation
                    );

                } else {

                    mobile.addListener(updateNavigation);
                }

                updateNavigation();
            }
        }

        /*
         * Article contents navigation.
         */

        const toc = root.querySelector('.dfms-help-toc');

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        if (toc) {

            toc.querySelectorAll('nav a').forEach(
                function (link) {

                    link.addEventListener(
                        'click',
                        function (event) {

                            if (
                                event.ctrlKey ||
                                event.metaKey ||
                                event.shiftKey ||
                                event.altKey
                            ) {
                                return;
                            }

                            const hash =
                                link.getAttribute('href');

                            if (!hash || hash.charAt(0) !== '#') {
                                return;
                            }

                            const heading =
                                document.getElementById(
                                    hash.substring(1)
                                );

                            if (!heading) {
                                return;
                            }

                            event.preventDefault();

                            if (window.location.hash !== hash) {

                                window.history.pushState(
                                    null,
                                    '',
                                    hash
                                );
                            }

                            heading.setAttribute(
                                'tabindex',
                                '-1'
                            );

                            heading.focus({
                                preventScroll: true
                            });

                            heading.scrollIntoView({

                                behavior: reducedMotion.matches
                                    ? 'auto'
                                    : 'smooth',

                                block: 'start'
                            });
                        }
                    );
                }
            );
        }

        /*
         * Back to top.
         */

        const back = document.createElement('button');

        back.type = 'button';

        back.className = 'dfms-help-back-top';

        back.setAttribute(
            'aria-label',
            'Back to top of documentation'
        );

        back.hidden = true;

        const icon = document.createElement('span');

        icon.className =
            'dashicons dashicons-arrow-up-alt2';

        icon.setAttribute('aria-hidden', 'true');

        back.appendChild(icon);

        const label = document.createElement('span');

        label.textContent = 'Back to top';

        back.appendChild(label);

        root.appendChild(back);

        back.addEventListener('click', function () {

            const heading = root.querySelector(
                '.dfms-help-hero h1'
            );

            if (heading) {

                heading.setAttribute('tabindex', '-1');

                heading.focus({
                    preventScroll: true
                });
            }

            window.scrollTo({

                top: 0,

                behavior: reducedMotion.matches
                    ? 'auto'
                    : 'smooth'
            });
        });

        let scheduled = false;

        function updateBackButton() {

            if (scheduled) {
                return;
            }

            scheduled = true;

            window.requestAnimationFrame(function () {

                back.hidden = window.scrollY < 600;

                scheduled = false;
            });
        }

        window.addEventListener(
            'scroll',
            updateBackButton,
            { passive: true }
        );

        updateBackButton();
    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            init,
            { once: true }
        );

    } else {

        init();
    }

})();
