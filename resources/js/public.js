// Interaksi ringan untuk halaman publik Pabalu (tanpa framework).

document.documentElement.classList.remove('no-js');

const header = document.getElementById('site-header');
const desktopQuery = window.matchMedia('(min-width: 1024px)');

if (header) {
    const updateHeader = () => {
        header.dataset.scrolled = window.scrollY > 8 ? 'true' : 'false';
    };
    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });
}

/* ---------- Progress scroll & tombol kembali ke atas ---------- */
const scrollProgress = document.getElementById('scroll-progress');
const backToTop = document.getElementById('back-to-top');

if (scrollProgress || backToTop) {
    const updateScrollUI = () => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const progress = max > 0 ? Math.min(100, (window.scrollY / max) * 100) : 0;

        if (scrollProgress) scrollProgress.style.width = `${progress}%`;
        if (backToTop) backToTop.classList.toggle('hidden', window.scrollY < 480);
    };

    updateScrollUI();
    window.addEventListener('scroll', updateScrollUI, { passive: true });
    window.addEventListener('resize', updateScrollUI);

    backToTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/* ---------- Dropdown navigasi desktop ---------- */
const navItems = Array.from(document.querySelectorAll('[data-nav-item]'));

const closeDropdown = (item) => {
    const trigger = item.querySelector('[data-nav-trigger]');
    const panel = trigger && document.getElementById(trigger.dataset.navTrigger);
    if (trigger) trigger.setAttribute('aria-expanded', 'false');
    if (panel) panel.hidden = true;
};

const closeAllDropdowns = () => navItems.forEach(closeDropdown);

const positionDropdown = (item, panel) => {
    if (!desktopQuery.matches) {
        panel.style.left = '';
        panel.style.right = '';
        return;
    }
    const itemRect = item.getBoundingClientRect();
    const width = panel.offsetWidth;
    const targetLeft = Math.min(Math.max(12, itemRect.left), Math.max(12, window.innerWidth - width - 12));
    panel.style.right = 'auto';
    panel.style.left = `${targetLeft - itemRect.left}px`;
};

const openDropdown = (item) => {
    closeAllDropdowns();
    const trigger = item.querySelector('[data-nav-trigger]');
    const panel = trigger && document.getElementById(trigger.dataset.navTrigger);
    if (trigger) trigger.setAttribute('aria-expanded', 'true');
    if (panel) {
        panel.hidden = false;
        positionDropdown(item, panel);
    }
};

navItems.forEach((item) => {
    const trigger = item.querySelector('[data-nav-trigger]');
    if (!trigger) return;

    trigger.addEventListener('click', () => {
        const isOpen = trigger.getAttribute('aria-expanded') === 'true';
        isOpen ? closeDropdown(item) : openDropdown(item);
    });

    item.addEventListener('mouseenter', () => {
        if (desktopQuery.matches) openDropdown(item);
    });

    item.addEventListener('mouseleave', () => {
        if (desktopQuery.matches) closeDropdown(item);
    });

    item.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => closeDropdown(item));
    });
});

document.addEventListener('click', (event) => {
    if (!event.target.closest('[data-nav-item]')) closeAllDropdowns();
});

window.addEventListener('resize', () => {
    navItems.forEach((item) => {
        const trigger = item.querySelector('[data-nav-trigger]');
        const panel = trigger && document.getElementById(trigger.dataset.navTrigger);
        if (panel && !panel.hidden) positionDropdown(item, panel);
    });
});

/* ---------- Menu mobile ---------- */
const mobileToggle = document.getElementById('mobile-menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');

if (mobileToggle && mobileMenu) {
    const setMobileMenu = (open) => {
        mobileMenu.hidden = !open;
        mobileToggle.setAttribute('aria-expanded', String(open));
        mobileToggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        mobileToggle.querySelector('use').setAttribute('href', open ? '#i-close' : '#i-menu');
    };

    mobileToggle.addEventListener('click', () => {
        setMobileMenu(mobileMenu.hidden);
    });

    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMobileMenu(false));
    });

    desktopQuery.addEventListener('change', (event) => {
        if (event.matches) setMobileMenu(false);
    });
}

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    closeAllDropdowns();
    if (mobileMenu && !mobileMenu.hidden) {
        mobileToggle?.click();
        mobileToggle?.focus();
    }
});

/* ---------- Tab fitur ---------- */
const tabList = document.querySelector('[role="tablist"]');

if (tabList) {
    const triggers = Array.from(tabList.querySelectorAll('[data-tab-trigger]'));
    const panels = Array.from(document.querySelectorAll('[data-tab-panel]'));

    const selectTab = (trigger, focus = false) => {
        const name = trigger.dataset.tabTrigger;
        triggers.forEach((button) => {
            const active = button === trigger;
            button.setAttribute('aria-selected', String(active));
            button.dataset.selected = String(active);
        });
        panels.forEach((panel) => {
            panel.hidden = panel.dataset.tabPanel !== name;
        });
        if (focus) trigger.focus();
    };

    selectTab(triggers[0]);

    triggers.forEach((trigger, index) => {
        trigger.addEventListener('click', () => selectTab(trigger));
        trigger.addEventListener('keydown', (event) => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            let nextIndex = index;
            if (event.key === 'ArrowRight') nextIndex = (index + 1) % triggers.length;
            if (event.key === 'ArrowLeft') nextIndex = (index - 1 + triggers.length) % triggers.length;
            if (event.key === 'Home') nextIndex = 0;
            if (event.key === 'End') nextIndex = triggers.length - 1;
            selectTab(triggers[nextIndex], true);
        });
    });
}

/* ---------- Tab testimoni ---------- */
const testiTabs = Array.from(document.querySelectorAll('[data-testi-tab]'));

if (testiTabs.length) {
    const testiPanels = Array.from(document.querySelectorAll('[data-testi-panel]'));

    const selectTesti = (tab, focus = false) => {
        const name = tab.dataset.testiTab;

        testiTabs.forEach((button) => {
            const active = button === tab;
            button.setAttribute('aria-selected', String(active));
            button.dataset.selected = String(active);
            button.classList.toggle('border-brand-600', active);
            button.classList.toggle('shadow-card', active);
            button.classList.toggle('border-ink-200', !active);
        });

        testiPanels.forEach((panel) => {
            panel.hidden = panel.dataset.testiPanel !== name;
        });

        if (focus) tab.focus();
    };

    selectTesti(testiTabs[0]);

    testiTabs.forEach((tab, index) => {
        tab.addEventListener('click', () => selectTesti(tab));

        tab.addEventListener('keydown', (event) => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;

            event.preventDefault();

            let nextIndex = index;
            if (event.key === 'ArrowRight') nextIndex = (index + 1) % testiTabs.length;
            if (event.key === 'ArrowLeft') nextIndex = (index - 1 + testiTabs.length) % testiTabs.length;
            if (event.key === 'Home') nextIndex = 0;
            if (event.key === 'End') nextIndex = testiTabs.length - 1;

            selectTesti(testiTabs[nextIndex], true);
        });
    });
}

/* ---------- Form newsletter (demo frontend) ---------- */
const newsletterForm = document.getElementById('newsletter-form');
const newsletterMessage = document.getElementById('newsletter-message');

if (newsletterForm && newsletterMessage) {
    newsletterForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const email = document.getElementById('newsletter-email');
        if (!email.checkValidity()) {
            newsletterMessage.textContent = 'Masukkan alamat email yang valid.';
            email.focus();
            return;
        }
        newsletterMessage.textContent = 'Terima kasih! Email Anda tercatat. (Demo frontend)';
        newsletterForm.reset();
    });
}

/* ---------- Animasi muncul saat scroll ---------- */
const revealElements = Array.from(document.querySelectorAll('.reveal'));

if (!('IntersectionObserver' in window)) {
    revealElements.forEach((element) => element.classList.add('is-visible'));
} else {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
    );
    revealElements.forEach((element) => observer.observe(element));
}

/* ---------- Widget chatbot ---------- */
const chatWidget = document.getElementById('chatbot');

if (chatWidget) {
    const chatPanel = document.getElementById('chatbot-panel');
    const chatToggle = document.getElementById('chatbot-toggle');
    const chatClose = document.getElementById('chatbot-close');
    const chatForm = document.getElementById('chatbot-form');
    const chatInput = document.getElementById('chatbot-input');
    const chatMessages = document.getElementById('chatbot-messages');
    const chatQuickButtons = Array.from(chatWidget.querySelectorAll('[data-chat-quick]'));
    const chatIconOpen = document.getElementById('chatbot-icon-open');
    const chatIconClose = document.getElementById('chatbot-icon-close');
    const chatWhatsapp = chatWidget.dataset.whatsapp || 'https://wa.me/6281234567890';

    const scrollChat = () => {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    };

    const addChatMessage = (text, from = 'bot', link = null) => {
        const row = document.createElement('div');
        row.className = `flex items-start gap-2 ${from === 'user' ? 'justify-end' : ''}`;

        if (from === 'bot') {
            const avatar = document.createElement('span');
            avatar.className = 'grid size-7 shrink-0 place-items-center rounded-full bg-brand-600 text-[10px] font-extrabold text-white';
            avatar.textContent = 'P';
            row.appendChild(avatar);
        }

        const bubble = document.createElement('div');
        bubble.className = from === 'user'
            ? 'max-w-[85%] rounded-2xl rounded-tr-sm bg-brand-600 px-3.5 py-2.5 text-white shadow-sm'
            : 'max-w-[85%] rounded-2xl rounded-tl-sm bg-white px-3.5 py-2.5 text-ink-700 shadow-sm';

        const paragraph = document.createElement('p');
        paragraph.textContent = text;
        bubble.appendChild(paragraph);

        if (link) {
            const anchor = document.createElement('a');
            anchor.href = link.href;
            anchor.textContent = link.label;
            anchor.className = 'mt-2 inline-flex items-center gap-1 text-xs font-bold text-brand-600 hover:text-brand-700';

            if (link.external) {
                anchor.target = '_blank';
                anchor.rel = 'noopener';
            }

            bubble.appendChild(anchor);
        }

        row.appendChild(bubble);
        chatMessages.appendChild(row);
        scrollChat();
    };

    const getChatReply = (message) => {
        const text = message.toLowerCase();

        if (/harga|paket|biaya|gratis|free/.test(text)) {
            return {
                text: 'Paket Free bisa dipakai untuk 1 outlet tanpa biaya. Paket berbayar menambah jumlah outlet, pengguna, dan fitur. Harga terbaru ada di halaman Harga.',
                link: { label: 'Lihat detail harga', href: '/harga' },
            };
        }

        if (/daftar|register|mulai|sign up|akun/.test(text)) {
            return {
                text: 'Untuk mulai, siapkan nama usaha dan outlet pertama Anda. Jika masih ragu, tim kami bisa bantu pendaftaran melalui WhatsApp.',
                link: { label: 'Daftar sekarang', href: '/register' },
            };
        }

        if (/kasir|transaksi|pos|jual/.test(text)) {
            return {
                text: 'Kasir Pabalu mencatat transaksi harian dengan cepat, termasuk struk dan alur dapur untuk warung/kafe.',
                link: { label: 'Pelajari kasir cepat', href: '/fitur/kasir-cepat' },
            };
        }

        if (/etalase|katalog|produk|pelanggan/.test(text)) {
            return {
                text: 'Etalase digital menampilkan produk Anda kepada calon pelanggan. Anda bisa mengaturnya dari satu akun yang sama dengan kasir.',
                link: { label: 'Pelajari etalase digital', href: '/produk/etalase-digital' },
            };
        }

        if (/outlet|multi|cabang/.test(text)) {
            return {
                text: 'Satu akun owner bisa mengelola beberapa outlet sesuai batas paketnya, lengkap dengan kasir per outlet dan kontrol kas harian.',
                link: { label: 'Pelajari multi-outlet', href: '/fitur/multi-outlet' },
            };
        }

        if (/shift|kas harian|stok|laporan/.test(text)) {
            return {
                text: 'Pabalu punya sistem shift untuk kontrol kas harian, stok otomatis, dan laporan penjualan yang mudah dibaca.',
                link: { label: 'Lihat semua fitur', href: '/fitur' },
            };
        }

        if (/tim|manusia|bantuan|wa|whatsapp|hubungi|kontak/.test(text)) {
            return {
                text: 'Tentu. Tim Pabalu siap membantu Anda langsung lewat WhatsApp.',
                link: { label: 'Chat tim Pabalu', href: chatWhatsapp, external: true },
            };
        }

        return {
            text: 'Saya bisa membantu soal paket & harga, cara daftar, fitur kasir, etalase, outlet, dan laporan. Atau hubungi tim kami langsung.',
            link: { label: 'Chat tim Pabalu', href: chatWhatsapp, external: true },
        };
    };

    const sendChatMessage = (message) => {
        const value = message.trim();

        if (!value) return;

        addChatMessage(value, 'user');
        chatInput.value = '';

        const typing = document.createElement('div');
        typing.className = 'flex items-center gap-2 text-xs text-ink-400';
        typing.textContent = 'Pabalu Assistant sedang mengetik…';
        chatMessages.appendChild(typing);
        scrollChat();

        window.setTimeout(() => {
            typing.remove();
            const reply = getChatReply(value);
            addChatMessage(reply.text, 'bot', reply.link);
        }, 550);
    };

    const setChatOpen = (open) => {
        chatPanel.hidden = !open;
        chatToggle.setAttribute('aria-expanded', String(open));
        chatToggle.setAttribute('aria-label', open ? 'Tutup chat Pabalu' : 'Buka chat Pabalu');
        chatIconOpen.classList.toggle('hidden', open);
        chatIconClose.classList.toggle('hidden', !open);

        if (open) {
            scrollChat();
            chatInput.focus();
        }
    };

    chatToggle.addEventListener('click', () => setChatOpen(chatPanel.hidden));
    chatClose.addEventListener('click', () => {
        setChatOpen(false);
        chatToggle.focus();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !chatPanel.hidden) {
            setChatOpen(false);
            chatToggle.focus();
        }
    });

    chatForm.addEventListener('submit', (event) => {
        event.preventDefault();
        sendChatMessage(chatInput.value);
    });

    chatQuickButtons.forEach((button) => {
        button.addEventListener('click', () => sendChatMessage(button.dataset.chatQuick));
    });
}

/* Tampilkan / sembunyikan kata sandi */
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.dataset.passwordToggle);
    if (!input) return;

    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
        button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.querySelector('use')?.setAttribute('href', show ? '#i-eye-off' : '#i-eye');
    });
});
