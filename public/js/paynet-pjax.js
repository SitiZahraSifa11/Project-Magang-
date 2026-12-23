(function () {
    'use strict';

    if (typeof window.fetch !== 'function' || typeof window.DOMParser !== 'function') {
        return;
    }

    var EXCLUDED_PATHS = ['/login', '/logout', '/export', '/pdf'];
    var activeController = null;

    function getProgressBar() {
        var bar = document.getElementById('paynet-pjax-progress');
        if (!bar) {
            bar = document.createElement('div');
            bar.id = 'paynet-pjax-progress';
            bar.setAttribute('aria-hidden', 'true');
            document.body.appendChild(bar);
        }
        return bar;
    }

    function startProgress() {
        var bar = getProgressBar();
        bar.style.width = '30%';
        bar.classList.add('is-active');
        requestAnimationFrame(function () {
            bar.style.width = '75%';
        });
    }

    function finishProgress() {
        var bar = document.getElementById('paynet-pjax-progress');
        if (!bar) {
            return;
        }
        bar.style.width = '100%';
        setTimeout(function () {
            bar.classList.remove('is-active');
            bar.style.width = '0%';
        }, 180);
    }

    function shouldHandleLink(anchor, event) {
        if (!anchor || event.defaultPrevented) {
            return false;
        }
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return false;
        }
        if (anchor.hasAttribute('download') || anchor.hasAttribute('data-no-pjax') || anchor.hasAttribute('data-toggle')) {
            return false;
        }
        var target = anchor.getAttribute('target');
        if (target && target !== '_self') {
            return false;
        }

        var href = anchor.getAttribute('href');
        if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0 || href.indexOf('mailto:') === 0 || href.indexOf('tel:') === 0) {
            return false;
        }

        var url;
        try {
            url = new URL(anchor.href, window.location.href);
        } catch (e) {
            return false;
        }

        if (url.origin !== window.location.origin) {
            return false;
        }

        for (var i = 0; i < EXCLUDED_PATHS.length; i++) {
            if (url.pathname.indexOf(EXCLUDED_PATHS[i]) !== -1) {
                return false;
            }
        }

        return true;
    }

    function updateSidebarActive(targetUrl) {
        var links = document.querySelectorAll('.nav-sidebar .nav-link[href]');
        var targetPath = targetUrl.pathname.replace(/\/+$/, '') || '/';

        links.forEach(function (link) {
            link.classList.remove('active');
            try {
                var linkUrl = new URL(link.href, window.location.origin);
                var linkPath = linkUrl.pathname.replace(/\/+$/, '') || '/';
                if (linkPath === targetPath || (linkPath !== '/' && targetPath.indexOf(linkPath + '/') === 0)) {
                    link.classList.add('active');
                }
            } catch (e) {
                // Ignore malformed menu URLs.
            }
        });
    }

    function runPageInlineScripts(doc) {
        var wrapper = doc.querySelector('.wrapper');
        if (!wrapper) {
            return;
        }

        // Only execute inline page scripts rendered after .wrapper (AdminLTE @section('js')).
        var scripts = Array.prototype.slice.call(doc.body.querySelectorAll('script:not([src])'));
        scripts.forEach(function (oldScript) {
            if (wrapper.contains(oldScript)) {
                return;
            }
            var code = oldScript.textContent ? oldScript.textContent.trim() : '';
            if (!code) {
                return;
            }
            var newScript = document.createElement('script');
            newScript.textContent = code;
            document.body.appendChild(newScript);
            newScript.parentNode.removeChild(newScript);
        });
    }

    function cleanupOverlays() {
        document.querySelectorAll('.modal-backdrop').forEach(function (el) {
            el.remove();
        });
        document.body.classList.remove('modal-open');

        if (window.innerWidth < 992 && document.body.classList.contains('sidebar-open')) {
            document.body.classList.remove('sidebar-open');
            document.body.classList.add('sidebar-collapse');
        }
    }

    function navigate(url, pushState) {
        var currentWrapper = document.querySelector('.content-wrapper');
        if (!currentWrapper) {
            window.location.href = url;
            return;
        }

        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();

        startProgress();
        currentWrapper.setAttribute('aria-busy', 'true');

        fetch(url, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            },
            signal: activeController.signal
        })
            .then(function (response) {
                if (response.redirected && response.url.indexOf('/login') !== -1) {
                    window.location.href = response.url;
                    return null;
                }
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.text().then(function (html) {
                    return { html: html, finalUrl: response.url || url };
                });
            })
            .then(function (result) {
                if (!result) {
                    return;
                }

                var doc = new DOMParser().parseFromString(result.html, 'text/html');
                var nextWrapper = doc.querySelector('.content-wrapper');

                if (!nextWrapper) {
                    window.location.href = result.finalUrl;
                    return;
                }

                cleanupOverlays();

                currentWrapper.innerHTML = nextWrapper.innerHTML;
                currentWrapper.removeAttribute('aria-busy');

                if (doc.title) {
                    document.title = doc.title;
                }

                var nextCsrf = doc.querySelector('meta[name="csrf-token"]');
                var currentCsrf = document.querySelector('meta[name="csrf-token"]');
                if (nextCsrf && currentCsrf) {
                    currentCsrf.setAttribute('content', nextCsrf.getAttribute('content'));
                }

                var parsedUrl = new URL(result.finalUrl, window.location.origin);
                if (pushState) {
                    window.history.pushState({ pjax: true, url: parsedUrl.href }, doc.title || '', parsedUrl.href);
                }

                updateSidebarActive(parsedUrl);
                runPageInlineScripts(doc);
                window.scrollTo({ top: 0, behavior: 'auto' });
                finishProgress();
            })
            .catch(function (err) {
                if (err && err.name === 'AbortError') {
                    return;
                }
                currentWrapper.removeAttribute('aria-busy');
                finishProgress();
                window.location.href = url;
            });
    }

    document.addEventListener('click', function (event) {
        var anchor = event.target.closest('a[href]');
        if (!shouldHandleLink(anchor, event)) {
            return;
        }
        // Only intercept links inside the AdminLTE shell (sidebar, navbar, or content-wrapper).
        if (!anchor.closest('.main-sidebar, .content-wrapper, .main-header')) {
            return;
        }
        event.preventDefault();
        navigate(anchor.href, true);
    });

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form || form.tagName !== 'FORM') {
            return;
        }
        if (event.defaultPrevented || form.hasAttribute('data-no-pjax')) {
            return;
        }
        var method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method !== 'GET' || !form.closest('.content-wrapper')) {
            return;
        }

        var action = form.getAttribute('action') || window.location.pathname;
        var url;
        try {
            url = new URL(action, window.location.href);
        } catch (e) {
            return;
        }
        if (url.origin !== window.location.origin) {
            return;
        }

        var params = new URLSearchParams(new FormData(form));
        url.search = params.toString();

        event.preventDefault();
        navigate(url.href, true);
    });

    window.addEventListener('popstate', function () {
        navigate(window.location.href, false);
    });
})();
