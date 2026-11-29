import QRCode from 'qrcode';

function initCustomSelects() {
    const closeAll = (exceptMenu = null) => {
        document.querySelectorAll('[data-cs-menu]').forEach((menu) => {
            if (menu !== exceptMenu) {
                menu.classList.add('hidden');
            }
        });
    };

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-cs-wrapper]')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAll();
        }
    });

    document.querySelectorAll('select[data-custom-select]').forEach((select) => {
        if (select.dataset.csInitialized === '1') return;
        select.dataset.csInitialized = '1';

        const compact = select.dataset.csSize === 'sm';
        select.classList.add('sr-only');
        select.setAttribute('tabindex', '-1');

        const wrapper = document.createElement('div');
        wrapper.setAttribute('data-cs-wrapper', 'true');
        wrapper.className = 'relative w-full';

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = compact
            ? 'w-full rounded-xl border border-slate-300 bg-white hover:border-emerald-500 px-3 py-1.5 text-xs font-semibold text-slate-800 flex items-center justify-between gap-2 shadow-2xs transition cursor-pointer'
            : 'w-full rounded-xl border border-slate-300 bg-white hover:border-emerald-500 px-3.5 py-2.5 text-sm font-semibold text-slate-800 flex items-center justify-between gap-2 shadow-2xs transition cursor-pointer';

        const labelSpan = document.createElement('span');
        labelSpan.className = 'truncate';

        const chevron = document.createElement('span');
        chevron.innerHTML = '<svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>';

        trigger.appendChild(labelSpan);
        trigger.appendChild(chevron);

        const menu = document.createElement('div');
        menu.setAttribute('data-cs-menu', 'true');
        menu.className = 'hidden absolute left-0 right-0 mt-1.5 z-50 min-w-[140px] rounded-2xl bg-white border border-slate-200 shadow-xl p-1.5 flex flex-col gap-0.5 max-h-60 overflow-y-auto';

        const syncUI = () => {
            const selectedOpt = select.options[select.selectedIndex];
            labelSpan.textContent = selectedOpt ? selectedOpt.textContent.trim() : '';

            menu.innerHTML = '';
            Array.from(select.options).forEach((opt, idx) => {
                const isSelected = idx === select.selectedIndex;
                const itemBtn = document.createElement('button');
                itemBtn.type = 'button';
                itemBtn.className = `w-full text-left px-3 py-2 rounded-xl text-xs font-semibold flex items-center justify-between gap-2 transition cursor-pointer ${
                    isSelected
                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                        : 'text-slate-700 hover:bg-slate-50 border border-transparent'
                }`;
                itemBtn.innerHTML = `
                    <span class="truncate">${opt.textContent.trim()}</span>
                    ${isSelected ? '<svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>' : ''}
                `;
                itemBtn.addEventListener('click', () => {
                    select.selectedIndex = idx;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    syncUI();
                    menu.classList.add('hidden');
                });
                menu.appendChild(itemBtn);
            });
        };

        trigger.addEventListener('click', () => {
            const wasHidden = menu.classList.contains('hidden');
            closeAll(menu);
            if (wasHidden) {
                syncUI();
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        });

        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);
        syncUI();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initCustomSelects();

    // Render crisp SVG QR codes for any element with data-qr-value
    document.querySelectorAll('[data-qr-value]').forEach(async (el) => {
        const value = el.getAttribute('data-qr-value');
        const size = parseInt(el.getAttribute('data-qr-size') || '180', 10);
        if (!value) return;

        try {
            const svg = await QRCode.toString(value, {
                type: 'svg',
                width: size,
                margin: 1,
                color: {
                    dark: '#0f172a',
                    light: '#ffffff',
                },
            });
            el.innerHTML = svg;
        } catch (err) {
            console.error('QR render failed:', err);
        }
    });

    // Auto-dismiss flash alerts after 5 seconds if marked
    document.querySelectorAll('[data-auto-dismiss]').forEach((el) => {
        setTimeout(() => {
            el.classList.add('opacity-0', 'transition-opacity', 'duration-300');
            setTimeout(() => el.remove(), 300);
        }, 5000);
    });

    // Logout confirmation modal
    const logoutModal = document.getElementById('logout-confirm-modal');
    if (logoutModal) {
        const openLogoutModal = () => logoutModal.classList.remove('hidden');
        const closeLogoutModal = () => logoutModal.classList.add('hidden');

        document.querySelectorAll('[data-open-logout-modal]').forEach((btn) => {
            btn.addEventListener('click', openLogoutModal);
        });

        document.querySelectorAll('[data-close-logout-modal]').forEach((btn) => {
            btn.addEventListener('click', closeLogoutModal);
        });

        logoutModal.addEventListener('click', (e) => {
            if (e.target === logoutModal) {
                closeLogoutModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !logoutModal.classList.contains('hidden')) {
                closeLogoutModal();
            }
        });
    }
});
