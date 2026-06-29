(function() {
    function collapseNativeHeader(contents) {
        const container = contents.closest('.dashboard-grid-widget-container');

        if (!container || container.dataset.zdhHeaderCollapsed === '1') {
            return;
        }

        const header = container.querySelector(':scope > .dashboard-grid-widget-header');

        if (!header) {
            return;
        }

        const title = header.querySelector(':scope > h4');
        const actions = header.querySelector(':scope > .dashboard-grid-widget-actions');

        if (title) {
            title.style.display = 'none';
        }

        header.style.minHeight = '0';
        header.style.height = '0';
        header.style.margin = '0';
        header.style.padding = '0';
        header.style.border = '0';
        header.style.overflow = 'visible';
        header.style.position = 'relative';

        if (actions) {
            actions.style.position = 'absolute';
            actions.style.top = '4px';
            actions.style.right = '4px';
            actions.style.zIndex = '3';
        }

        contents.style.top = '0';
        contents.style.height = '100%';

        container.dataset.zdhHeaderCollapsed = '1';
    }

    function applyToAll() {
        document
            .querySelectorAll('.dashboard-grid-widget-contents.dashboard-widget-zabbix_dashboard_header')
            .forEach(collapseNativeHeader);
    }

    const observer = new MutationObserver(() => {
        applyToAll();
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            applyToAll();
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        }, {once: true});
    }
    else {
        applyToAll();
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }
})();
