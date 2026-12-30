<script>
(() => {
    const MONTHS = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    const DAYS = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    function pad2(n) {
        return String(n).padStart(2, '0');
    }

    function isoToIndo(iso) {
        const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec((iso || '').trim());
        if (!m) return '';
        return `${m[3]}/${m[2]}/${m[1]}`;
    }

    function indoToIso(indo) {
        const m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec((indo || '').trim());
        if (!m) return null;
        const day = parseInt(m[1], 10);
        const month = parseInt(m[2], 10);
        const year = parseInt(m[3], 10);
        if (year < 1900 || year > 2100 || month < 1 || month > 12 || day < 1 || day > 31) {
            return null;
        }
        const dt = new Date(year, month - 1, day);
        if (dt.getFullYear() !== year || dt.getMonth() !== month - 1 || dt.getDate() !== day) {
            return null;
        }
        return `${m[3]}-${m[2]}-${m[1]}`;
    }

    let popover = null;
    let activeTarget = null;
    let viewYear = new Date().getFullYear();
    let viewMonth = new Date().getMonth();

    function ensurePopover() {
        if (popover) return popover;
        popover = document.createElement('div');
        popover.id = 'situ-id-datepicker-popover';
        popover.className = 'fixed z-[9999] hidden w-72 rounded-2xl bg-white/95 backdrop-blur-xl border border-sky-200 shadow-[0_20px_50px_-12px_rgba(14,165,233,0.32)] p-3.5 select-none text-slate-800';
        popover.addEventListener('mousedown', (e) => e.stopPropagation());
        document.body.appendChild(popover);

        document.addEventListener('mousedown', (e) => {
            if (!popover || popover.classList.contains('hidden')) return;
            if (activeTarget && (activeTarget.wrapper.contains(e.target) || popover.contains(e.target))) return;
            closePopover();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closePopover();
        });

        window.addEventListener('resize', () => {
            if (activeTarget && !popover.classList.contains('hidden')) positionPopover();
        });

        window.addEventListener('scroll', () => {
            if (activeTarget && !popover.classList.contains('hidden')) positionPopover();
        }, true);

        return popover;
    }

    function closePopover() {
        if (popover) popover.classList.add('hidden');
        activeTarget = null;
    }

    function positionPopover() {
        if (!activeTarget || !popover) return;
        const rect = activeTarget.visibleInput.getBoundingClientRect();
        const popW = 288;
        const popH = popover.offsetHeight || 310;
        let left = rect.left;
        if (left + popW > window.innerWidth - 8) {
            left = Math.max(8, window.innerWidth - popW - 8);
        }
        let top = rect.bottom + 6;
        if (top + popH > window.innerHeight - 8 && rect.top - popH - 6 > 8) {
            top = rect.top - popH - 6;
        }
        popover.style.left = `${left}px`;
        popover.style.top = `${top}px`;
    }

    function renderPopover() {
        const pop = ensurePopover();
        const selectedIso = activeTarget ? activeTarget.hiddenInput.value : '';
        const today = new Date();
        const todayIso = `${today.getFullYear()}-${pad2(today.getMonth() + 1)}-${pad2(today.getDate())}`;

        const minYear = Math.min(1945, viewYear - 5);
        const maxYear = Math.max(today.getFullYear() + 10, viewYear + 5);

        let monthOptions = '';
        MONTHS.forEach((name, idx) => {
            monthOptions += `<option value="${idx}" ${idx === viewMonth ? 'selected' : ''}>${name}</option>`;
        });

        let yearOptions = '';
        for (let y = maxYear; y >= minYear; y--) {
            yearOptions += `<option value="${y}" ${y === viewYear ? 'selected' : ''}>${y}</option>`;
        }

        const firstDay = new Date(viewYear, viewMonth, 1).getDay();
        const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

        let gridHtml = '';
        for (let i = 0; i < firstDay; i++) {
            gridHtml += '<div></div>';
        }
        for (let d = 1; d <= daysInMonth; d++) {
            const iso = `${viewYear}-${pad2(viewMonth + 1)}-${pad2(d)}`;
            const isSelected = iso === selectedIso;
            const isToday = iso === todayIso;
            let cls = 'h-8 w-8 mx-auto rounded-lg text-xs font-medium flex items-center justify-center transition cursor-pointer ';
            if (isSelected) {
                cls += 'bg-gradient-to-br from-blue-600 to-sky-500 text-white font-bold shadow-sm';
            } else if (isToday) {
                cls += 'bg-sky-100 text-blue-700 font-bold border border-sky-300 hover:bg-sky-200';
            } else {
                cls += 'text-slate-700 hover:bg-sky-50 hover:text-blue-700';
            }
            gridHtml += `<button type="button" data-dp-iso="${iso}" class="${cls}">${d}</button>`;
        }

        pop.innerHTML = `
            <div class="flex items-center justify-between gap-1.5 mb-3">
                <button type="button" data-dp-nav="-1" class="w-7 h-7 rounded-lg border border-slate-200 hover:bg-sky-50 text-slate-600 flex items-center justify-center text-xs font-bold" title="Bulan sebelumnya">&lsaquo;</button>
                <div class="flex items-center gap-1 flex-1 justify-center">
                    <select data-dp-month class="px-1.5 py-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:border-blue-400">${monthOptions}</select>
                    <select data-dp-year class="px-1.5 py-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:border-blue-400">${yearOptions}</select>
                </div>
                <button type="button" data-dp-nav="1" class="w-7 h-7 rounded-lg border border-slate-200 hover:bg-sky-50 text-slate-600 flex items-center justify-center text-xs font-bold" title="Bulan berikutnya">&rsaquo;</button>
            </div>
            <div class="grid grid-cols-7 gap-1 mb-1 text-center">
                ${DAYS.map((d, idx) => `<div class="text-[10px] font-bold uppercase ${idx === 0 ? 'text-red-500' : 'text-slate-400'}">${d}</div>`).join('')}
            </div>
            <div class="grid grid-cols-7 gap-1 text-center mb-3">
                ${gridHtml}
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-sky-100 text-xs">
                <button type="button" data-dp-today class="px-2.5 py-1 rounded-lg bg-sky-50 hover:bg-sky-100 text-blue-700 font-semibold">Hari Ini</button>
                <button type="button" data-dp-clear class="px-2.5 py-1 rounded-lg hover:bg-slate-100 text-slate-500 font-medium">Kosongkan</button>
            </div>
        `;

        pop.querySelectorAll('[data-dp-nav]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const delta = parseInt(btn.dataset.dpNav, 10);
                viewMonth += delta;
                if (viewMonth < 0) { viewMonth = 11; viewYear--; }
                if (viewMonth > 11) { viewMonth = 0; viewYear++; }
                renderPopover();
            });
        });

        pop.querySelector('[data-dp-month]')?.addEventListener('change', (e) => {
            viewMonth = parseInt(e.target.value, 10);
            renderPopover();
        });

        pop.querySelector('[data-dp-year]')?.addEventListener('change', (e) => {
            viewYear = parseInt(e.target.value, 10);
            renderPopover();
        });

        pop.querySelectorAll('[data-dp-iso]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (activeTarget) {
                    activeTarget.setIso(btn.dataset.dpIso);
                }
                closePopover();
            });
        });

        pop.querySelector('[data-dp-today]')?.addEventListener('click', () => {
            if (activeTarget) {
                activeTarget.setIso(todayIso);
            }
            closePopover();
        });

        pop.querySelector('[data-dp-clear]')?.addEventListener('click', () => {
            if (activeTarget) {
                activeTarget.setIso('');
            }
            closePopover();
        });
    }

    function openPopover(target) {
        activeTarget = target;
        const iso = target.hiddenInput.value;
        const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso || '');
        if (m) {
            viewYear = parseInt(m[1], 10);
            viewMonth = parseInt(m[2], 10) - 1;
        } else {
            const now = new Date();
            viewYear = now.getFullYear();
            viewMonth = now.getMonth();
        }
        const pop = ensurePopover();
        pop.classList.remove('hidden');
        renderPopover();
        positionPopover();
    }

    function enhanceDateInput(input) {
        if (!input || input.dataset.idDateInit === '1') return;
        input.dataset.idDateInit = '1';

        const wasRequired = input.required;
        input.required = false;
        input.type = 'hidden';

        const wrapper = document.createElement('div');
        wrapper.className = 'relative w-full';

        const visibleInput = document.createElement('input');
        visibleInput.type = 'text';
        visibleInput.inputMode = 'numeric';
        visibleInput.maxLength = 10;
        visibleInput.placeholder = 'dd/mm/yyyy';
        visibleInput.autocomplete = 'off';
        visibleInput.required = wasRequired;
        visibleInput.className = (input.className ? input.className : 'w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm') + ' pr-9';
        visibleInput.value = isoToIndo(input.value);

        const calBtn = document.createElement('button');
        calBtn.type = 'button';
        calBtn.tabIndex = -1;
        calBtn.title = 'Pilih tanggal';
        calBtn.setAttribute('aria-label', 'Pilih tanggal');
        calBtn.className = 'absolute inset-y-0 right-0 flex items-center pr-2.5 text-slate-400 hover:text-blue-600 transition cursor-pointer';
        calBtn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>';

        wrapper.appendChild(visibleInput);
        wrapper.appendChild(calBtn);
        input.insertAdjacentElement('afterend', wrapper);

        const api = {
            hiddenInput: input,
            visibleInput,
            wrapper,
            setIso(iso) {
                input.value = iso || '';
                visibleInput.value = isoToIndo(iso);
                visibleInput.setCustomValidity('');
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        };

        calBtn.addEventListener('click', () => {
            if (activeTarget === api && popover && !popover.classList.contains('hidden')) {
                closePopover();
            } else {
                openPopover(api);
            }
        });

        visibleInput.addEventListener('input', () => {
            const digits = visibleInput.value.replace(/\D/g, '').slice(0, 8);
            let formatted = digits;
            if (digits.length > 4) {
                formatted = `${digits.slice(0, 2)}/${digits.slice(2, 4)}/${digits.slice(4)}`;
            } else if (digits.length > 2) {
                formatted = `${digits.slice(0, 2)}/${digits.slice(2)}`;
            }
            if (visibleInput.value !== formatted) {
                visibleInput.value = formatted;
            }

            if (digits.length === 0) {
                input.value = '';
                visibleInput.setCustomValidity('');
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
                return;
            }

            if (digits.length === 8) {
                const iso = indoToIso(formatted);
                if (iso) {
                    input.value = iso;
                    visibleInput.setCustomValidity('');
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                } else {
                    input.value = '';
                    visibleInput.setCustomValidity('Tanggal tidak valid. Gunakan format dd/mm/yyyy.');
                }
            } else {
                input.value = '';
                visibleInput.setCustomValidity('');
            }
        });

        visibleInput.addEventListener('blur', () => {
            const val = visibleInput.value.trim();
            if (val === '') {
                visibleInput.setCustomValidity('');
                return;
            }
            const iso = indoToIso(val);
            if (!iso) {
                visibleInput.setCustomValidity('Gunakan format tanggal dd/mm/yyyy yang valid (contoh: 31/12/2026).');
            } else {
                visibleInput.setCustomValidity('');
                if (input.value !== iso) {
                    input.value = iso;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        });

        visibleInput.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                openPopover(api);
            }
        });

        if (input.form && !input.form.dataset.idDateSubmitHook) {
            input.form.dataset.idDateSubmitHook = '1';
            input.form.addEventListener('submit', (e) => {
                const textInputs = input.form.querySelectorAll('input[data-id-date-visible="1"]');
                for (const el of textInputs) {
                    const val = el.value.trim();
                    if (val !== '' && !indoToIso(val)) {
                        el.setCustomValidity('Gunakan format tanggal dd/mm/yyyy yang valid (contoh: 31/12/2026).');
                        e.preventDefault();
                        el.reportValidity();
                        return;
                    }
                    el.setCustomValidity('');
                }
            }, true);
        }
        visibleInput.dataset.idDateVisible = '1';
    }

    window.initIndonesianDateInputs = function (root = document) {
        root.querySelectorAll('input[type="date"]').forEach(enhanceDateInput);
    };

    document.addEventListener('DOMContentLoaded', () => {
        window.initIndonesianDateInputs(document);
    });
})();
</script>
