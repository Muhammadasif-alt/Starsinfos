const menu = document.getElementById('m');

document.querySelector('.burger')?.addEventListener('click', (event) => {
    const isOpen = menu.classList.toggle('open');
    event.currentTarget.setAttribute('aria-expanded', String(isOpen));
});

document.querySelectorAll('[data-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
        await navigator.clipboard.writeText(button.dataset.copy);
        button.textContent = 'Copied!';
    });
});

// Replaces native selects in the job filters with a styled list that fits the field width.
// The original select stays in the form, hidden, so submission is unchanged.
document.querySelectorAll('.jobs-search select, .jobs-filter select').forEach((select, index) => {
    const wrapper = document.createElement('div');
    wrapper.className = 'pick';

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'pick__button';
    button.setAttribute('aria-haspopup', 'listbox');
    button.setAttribute('aria-expanded', 'false');
    button.setAttribute('aria-label', select.getAttribute('aria-label') ?? select.closest('label')?.firstChild?.textContent.trim() ?? '');

    const list = document.createElement('ul');
    list.className = 'pick__list';
    list.id = `pick-${index}`;
    list.setAttribute('role', 'listbox');
    list.hidden = true;
    button.setAttribute('aria-controls', list.id);

    const options = [...select.options].map((option, i) => {
        const item = document.createElement('li');
        item.setAttribute('role', 'option');
        item.textContent = option.textContent;
        item.dataset.index = i;
        list.append(item);
        return item;
    });

    const sync = () => {
        button.textContent = select.options[select.selectedIndex].textContent;
        options.forEach((item, i) => item.setAttribute('aria-selected', String(i === select.selectedIndex)));
    };

    let active = select.selectedIndex;
    const highlight = (i) => {
        active = Math.max(0, Math.min(options.length - 1, i));
        options.forEach((item, n) => item.classList.toggle('is-active', n === active));
        options[active].scrollIntoView({ block: 'nearest' });
    };

    const open = (isOpen) => {
        list.hidden = !isOpen;
        button.setAttribute('aria-expanded', String(isOpen));
        if (isOpen) {
            highlight(select.selectedIndex);
        }
    };

    const choose = (i) => {
        select.selectedIndex = i;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        sync();
        open(false);
        button.focus();
    };

    button.addEventListener('click', () => open(list.hidden));
    list.addEventListener('click', (event) => {
        const item = event.target.closest('li');
        if (item) {
            choose(Number(item.dataset.index));
        }
    });
    button.addEventListener('keydown', (event) => {
        if (list.hidden && ['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key)) {
            event.preventDefault();
            open(true);
        } else if (!list.hidden) {
            if (event.key === 'ArrowDown') { event.preventDefault(); highlight(active + 1); }
            if (event.key === 'ArrowUp') { event.preventDefault(); highlight(active - 1); }
            if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); choose(active); }
            if (event.key === 'Escape' || event.key === 'Tab') { open(false); }
        }
    });
    document.addEventListener('click', (event) => {
        if (!wrapper.contains(event.target)) {
            open(false);
        }
    });

    select.classList.add('sr-only');
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');
    select.after(wrapper);
    wrapper.append(button, list);
    sync();
});

// Stars Infos new design interactions (2026-12-29)
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Scroll reveal + count-up
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        entry.target.querySelectorAll?.('[data-count]').forEach((el) => {
            const target = parseFloat(el.dataset.count);
            if (!target || reducedMotion) return;
            const suffix = el.textContent.replace(/[0-9.,]/g, '');
            const start = performance.now();
            const tick = (now) => {
                const p = Math.min(1, (now - start) / 1200);
                el.textContent = Math.round(target * p).toLocaleString() + suffix;
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        });
        revealObserver.unobserve(entry.target);
    });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal, .stats').forEach((el) => revealObserver.observe(el));

// Hero orbit 3D tilt
const orbit = document.querySelector('[data-orbit]');
if (orbit && !reducedMotion) {
    orbit.parentElement.addEventListener('mousemove', (event) => {
        const r = orbit.getBoundingClientRect();
        const x = (event.clientX - r.left) / r.width - 0.5;
        const y = (event.clientY - r.top) / r.height - 0.5;
        orbit.style.transform = `perspective(900px) rotateY(${x * 14}deg) rotateX(${-y * 14}deg)`;
    });
    orbit.parentElement.addEventListener('mouseleave', () => { orbit.style.transform = ''; });
}

// "Stars Infos, in motion" showcase: 2.5s slides, play/pause
document.querySelectorAll('[data-motion]').forEach((root) => {
    const slides = [...root.querySelectorAll('.motion__slide')];
    const bar = root.querySelector('[data-motion-progress]');
    const toggle = root.querySelector('[data-motion-toggle]');
    if (slides.length < 2) return;
    let index = 0, playing = !reducedMotion, timer = null, started = 0;
    const DURATION = 2500;
    const show = (next) => {
        slides[index].classList.remove('is-active');
        index = (next + slides.length) % slides.length;
        slides[index].classList.add('is-active');
        restart();
    };
    const restart = () => {
        clearTimeout(timer);
        if (bar) { bar.style.transition = 'none'; bar.style.width = '0'; }
        if (!playing) return;
        started = Date.now();
        requestAnimationFrame(() => {
            if (bar) { bar.style.transition = `width ${DURATION}ms linear`; bar.style.width = '100%'; }
        });
        timer = setTimeout(() => show(index + 1), DURATION);
    };
    root.querySelector('[data-motion-next]')?.addEventListener('click', () => show(index + 1));
    root.querySelector('[data-motion-prev]')?.addEventListener('click', () => show(index - 1));
    toggle?.addEventListener('click', () => {
        playing = !playing;
        toggle.textContent = playing ? '❚❚' : '▶';
        toggle.setAttribute('aria-label', playing ? 'Pause' : 'Play');
        restart();
    });
    if (toggle && !playing) toggle.textContent = '▶';
    restart();
});

// Goal picker: hover crossfade, no click needed
document.querySelectorAll('[data-goal]').forEach((root) => {
    const img = root.querySelector('[data-goal-img]');
    const title = root.querySelector('[data-goal-title]');
    const cat = root.querySelector('[data-goal-cat]');
    const panel = root.querySelector('[data-goal-panel]');
    root.querySelectorAll('[data-goal-item]').forEach((item) => {
        const activate = () => {
            root.querySelectorAll('[data-goal-item]').forEach((i) => i.classList.toggle('is-active', i === item));
            if (img && img.src !== item.dataset.img) {
                img.style.opacity = '0';
                const next = new Image();
                next.onload = () => { img.src = item.dataset.img; img.style.opacity = ''; };
                next.src = item.dataset.img;
            }
            if (title) title.textContent = item.dataset.title;
            if (cat) cat.textContent = item.dataset.cat;
            if (panel) panel.href = item.href;
        };
        item.addEventListener('mouseenter', activate);
        item.addEventListener('focus', activate);
    });
});

// Cookie consent
const cookieBar = document.querySelector('[data-cookie-bar]');
if (cookieBar && !localStorage.getItem('starsinfos-cookie-ok')) {
    cookieBar.hidden = false;
    cookieBar.querySelector('[data-cookie-accept]')?.addEventListener('click', () => {
        localStorage.setItem('starsinfos-cookie-ok', '1');
        cookieBar.hidden = true;
    });
}
