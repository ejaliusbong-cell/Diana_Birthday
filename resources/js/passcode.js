export function setupPasscode(form, signal) {
    const letter = document.querySelector('.letter-inner');
    const open = letter.querySelector('[data-open-passcode]');
    const keys = form.querySelector('fieldset');
    const input = form.elements.passcode;
    const dots = form.querySelectorAll('.passcode-dots span');
    const count = form.querySelector('[data-digit-count]');
    const note = form.querySelector('.passcode-note');
    const hint = note.textContent;

    function update(value, error = '') {
        input.value = value;
        dots.forEach((dot, index) => dot.classList.toggle('filled', index < value.length));
        count.textContent = value.length ? `${value.length} dari 6 angka` : '';
        note.textContent = error || hint;
        form.classList.toggle('has-error', Boolean(error));
        if (value.length === 6) form.requestSubmit();
    }

    function back() {
        update('');
        form.hidden = true;
        letter.hidden = false;
        open.focus({ preventScroll: true });
    }

    open.addEventListener('click', () => {
        letter.hidden = true;
        form.hidden = false;
        form.focus({ preventScroll: true });
    });
    keys.addEventListener('click', (event) => {
        const key = event.target.closest('button');
        if (!key || keys.disabled) return;
        if (key.hasAttribute('data-back')) back();
        else if (key.hasAttribute('data-delete')) update(input.value.slice(0, -1));
        else update(input.value + key.dataset.digit);
    });
    document.addEventListener('keydown', (event) => {
        if (form.hidden || keys.disabled || event.ctrlKey || event.metaKey || event.altKey) return;
        if (/^[0-9]$/.test(event.key)) update(input.value + event.key);
        else if (event.key === 'Backspace' || event.key === 'Delete') update(input.value.slice(0, -1));
        else if (event.key === 'Escape') back();
        else return;
        event.preventDefault();
    }, { signal });
    document.addEventListener('paste', (event) => {
        if (form.hidden || keys.disabled) return;
        const code = event.clipboardData.getData('text').trim();
        if (/^[0-9]{6}$/.test(code)) {
            event.preventDefault();
            update(code);
        }
    }, { signal });

    return {
        checking() {
            keys.disabled = true;
            note.textContent = 'Sebentar, Ra…';
        },
        reset(error) {
            keys.disabled = false;
            update('', error);
            if (!form.hidden) form.focus({ preventScroll: true });
        },
    };
}
