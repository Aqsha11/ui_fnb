// Centang syarat kata sandi secara langsung saat pengguna mengetik.
// Aturannya sama dengan App\Support\PasswordPolicy di server.
const checks = {
    length: (v) => v.length >= 8,
    upper: (v) => /\p{Lu}/u.test(v),
    lower: (v) => /\p{Ll}/u.test(v),
    number: (v) => /\p{N}/u.test(v),
    symbol: (v) => /[\p{Z}\p{S}\p{P}]/u.test(v),
};

function setup(list) {
    const input = document.getElementById(list.dataset.passwordChecklist);
    const confirm = list.dataset.passwordConfirm ? document.getElementById(list.dataset.passwordConfirm) : null;
    if (!input) return;

    const update = () => {
        const value = input.value;
        list.querySelectorAll('[data-rule]').forEach((item) => {
            const rule = item.dataset.rule;
            const ok = rule === 'match'
                ? value !== '' && confirm !== null && confirm.value === value
                : checks[rule]?.(value) ?? false;
            item.dataset.ok = ok ? '1' : '0';
            const state = item.querySelector('[data-rule-state]');
            if (state) state.textContent = ok ? 'terpenuhi' : 'belum terpenuhi';
        });
    };

    input.addEventListener('input', update);
    confirm?.addEventListener('input', update);
    input.setAttribute('aria-describedby', [input.getAttribute('aria-describedby'), list.id].filter(Boolean).join(' '));
    update();
}

document.querySelectorAll('[data-password-checklist]').forEach(setup);
