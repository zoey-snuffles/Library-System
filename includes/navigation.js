//burger menu for header

// Mobile navigation: built using JavaScript, with accessible open/close state.
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('menuToggle');
    const nav = document.getElementById('siteNavigation');
    if (!toggle || !nav) return;

    const setOpen = (open) => {
        nav.classList.toggle('is-open', open);
        toggle.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
    };
    toggle.addEventListener('click', () => setOpen(!nav.classList.contains('is-open')));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setOpen(false);
    });
    document.addEventListener('click', (event) => {
        if (!nav.contains(event.target) && !toggle.contains(event.target)) setOpen(false);
    });
    window.matchMedia('(min-width: 1121px)').addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });

    // Enhance the category <select> into a JavaScript dropdown. The original
    // select remains in the form so keyboard/no-JS submission still works.
    const category = document.getElementById('navCategory');
    if (category) {
        const wrapper = document.createElement('div');
        wrapper.className = 'js-dropdown';
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'js-dropdown-trigger';
        button.setAttribute('aria-haspopup', 'listbox');
        button.setAttribute('aria-expanded', 'false');
        button.setAttribute('aria-label', 'Choose book category');
        const choices = document.createElement('div');
        choices.className = 'js-dropdown-options';
        choices.setAttribute('role', 'listbox');
        choices.setAttribute('aria-label', 'Book categories');
        choices.id = 'categoryChoices';
        button.setAttribute('aria-controls', choices.id);
        const close = () => {
            wrapper.classList.remove('is-open');
            button.setAttribute('aria-expanded', 'false');
        };
        const update = () => {
            button.textContent = category.options[category.selectedIndex].textContent + ' ▾';
            choices.querySelectorAll('[role="option"]').forEach((choice) => {
                choice.setAttribute('aria-selected', String(choice.dataset.value === category.value));
            });
        };
        Array.from(category.options).forEach((option) => {
            const choice = document.createElement('button');
            choice.type = 'button';
            choice.className = 'js-dropdown-option';
            choice.setAttribute('role', 'option');
            choice.dataset.value = option.value;
            choice.textContent = option.textContent;
            choice.addEventListener('click', () => {
                category.value = option.value;
                category.dispatchEvent(new Event('change', {bubbles: true}));
                close();
                button.focus();
            });
            choices.appendChild(choice);
        });
        category.parentNode.insertBefore(wrapper, category);
        wrapper.append(category, button, choices);
        category.classList.add('select-enhanced');
        update();
        category.addEventListener('change', update);
        button.addEventListener('click', () => {
            const open = !wrapper.classList.contains('is-open');
            wrapper.classList.toggle('is-open', open);
            button.setAttribute('aria-expanded', String(open));
            if (open) (choices.querySelector('[aria-selected="true"]') || choices.firstElementChild)?.focus();
        });
        wrapper.addEventListener('keydown', (event) => {
            const items = Array.from(choices.children);
            const index = items.indexOf(document.activeElement);
            if (event.key === 'Escape') { close(); button.focus(); }
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                const next = (index + (event.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
                items[next].focus();
            }
        });
        document.addEventListener('click', (event) => {
            if (!wrapper.contains(event.target)) close();
        });
    }
});
