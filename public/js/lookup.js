document.querySelectorAll('[data-lookup]').forEach((form) => {
    const input = form.querySelector('input[name="q"]');
    const box = form.querySelector('[data-lookup-box]');
    if (!input || !box) return;

    let timer = null;
    let active = -1;
    let items = [];
    let controller = null;

    const esc = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    }[char]));

    const mark = (name, query) => {
        const at = name.toLowerCase().indexOf(query.toLowerCase());
        if (at < 0) return esc(name);
        return esc(name.slice(0, at)) + '<mark>' + esc(name.slice(at, at + query.length)) + '</mark>' + esc(name.slice(at + query.length));
    };

    const close = () => {
        box.hidden = true;
        box.innerHTML = '';
        input.setAttribute('aria-expanded', 'false');
        active = -1;
        items = [];
    };

    const paint = () => {
        box.querySelectorAll('[role="option"]').forEach((option, index) => {
            option.classList.toggle('on', index === active);
        });
    };

    const open = (matches, query) => {
        items = matches;
        active = -1;
        if (matches.length === 0) {
            box.innerHTML = '<p class="suggest-empty">' + esc(form.dataset.empty || 'Nothing matches that.') + '</p>';
        } else {
            box.innerHTML = matches.map((item) => {
                const detail = item.detail ? '<small>' + esc(item.detail) + '</small>' : '';
                const aside = item.aside ? '<span>' + esc(item.aside) + '</span>' : '';
                return '<a role="option" href="' + esc(item.url) + '"><span>' + mark(item.name, query) + detail + '</span>' + aside + '</a>';
            }).join('');
        }
        box.hidden = false;
        input.setAttribute('aria-expanded', 'true');
    };

    input.addEventListener('input', () => {
        clearTimeout(timer);
        const query = input.value.trim();
        if (query.length < 1) {
            close();
            return;
        }
        timer = setTimeout(async () => {
            controller?.abort();
            controller = new AbortController();
            const params = new URLSearchParams(new FormData(form));
            params.set('q', query);
            try {
                const response = await fetch(form.dataset.suggest + '?' + params.toString(), {
                    headers: { 'Accept': 'application/json' },
                    signal: controller.signal,
                });
                if (!response.ok) return;
                open(await response.json(), query);
            } catch (error) {
                if (error.name !== 'AbortError') close();
            }
        }, 160);
    });

    input.addEventListener('keydown', (event) => {
        if (box.hidden || items.length === 0) return;
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            active = (active + 1) % items.length;
            paint();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            active = (active - 1 + items.length) % items.length;
            paint();
        } else if (event.key === 'Enter' && active >= 0) {
            event.preventDefault();
            window.location = items[active].url;
        } else if (event.key === 'Escape') {
            close();
        }
    });

    document.addEventListener('click', (event) => {
        if (!form.contains(event.target)) close();
    });
});
