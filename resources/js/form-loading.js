/*
 * Status loading untuk form yang prosesnya lama (mis. registrasi yang mengirim email verifikasi).
 *
 * Pakai: <form data-loading="Membuat akun…" data-loading-hint="Teks kecil di bawah tombol (opsional)">
 * Saat dikirim: tombol submit dinonaktifkan dan menampilkan spinner + teks, mencegah klik ganda.
 * Kembali dengan tombol "Back" browser (bfcache): tombol dipulihkan.
 */
const SPINNER = '<svg class="size-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">'
    + '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-25"></circle>'
    + '<path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path></svg>';

function startLoading(form) {
    if (form.dataset.submitting === '1') return false;
    form.dataset.submitting = '1';
    form.setAttribute('aria-busy', 'true');

    form.querySelectorAll('button[type="submit"]').forEach((button) => {
        button.dataset.originalHtml = button.innerHTML;
        button.disabled = true;
        button.classList.add('cursor-wait', 'opacity-80');
        button.innerHTML = `${SPINNER}<span>${form.dataset.loading}</span>`;
    });

    if (form.dataset.loadingHint) {
        const hint = document.createElement('p');
        hint.className = 'form-loading-hint text-center text-xs text-ink-500';
        hint.setAttribute('role', 'status');
        hint.textContent = form.dataset.loadingHint;
        form.querySelector('button[type="submit"]')?.insertAdjacentElement('afterend', hint);
    }

    return true;
}

function stopLoading(form) {
    delete form.dataset.submitting;
    form.removeAttribute('aria-busy');
    form.querySelectorAll('button[type="submit"]').forEach((button) => {
        if (button.dataset.originalHtml !== undefined) button.innerHTML = button.dataset.originalHtml;
        button.disabled = false;
        button.classList.remove('cursor-wait', 'opacity-80');
    });
    form.querySelectorAll('.form-loading-hint').forEach((hint) => hint.remove());
}

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.dataset.loading) return;

    // Klik ganda saat masih memproses: abaikan.
    if (form.dataset.submitting === '1') {
        event.preventDefault();
        return;
    }

    // Biarkan handler lain (mis. konfirmasi) membatalkan dulu.
    setTimeout(() => {
        if (!event.defaultPrevented) startLoading(form);
    }, 0);
});

window.addEventListener('pageshow', (event) => {
    if (event.persisted) document.querySelectorAll('form[data-submitting="1"]').forEach(stopLoading);
});
