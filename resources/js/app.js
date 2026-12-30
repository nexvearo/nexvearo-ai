// Enable smooth scroll reveals only when JS executes
document.documentElement.classList.add('js-anim');

const ready = (fn) => {
    if (document.readyState !== 'loading') {
        fn();
    } else {
        document.addEventListener('DOMContentLoaded', fn);
    }
};

ready(() => {
    // 1. Top Announcement Bar dismiss
    const topBar = document.querySelector('[data-top-nav]');
    const topBarClose = document.querySelector('[data-top-nav-close]');
    const headerShell = document.querySelector('[data-header-shell]');

    const updateHeaderOffset = () => {
        if (!headerShell) return;
        const barVisible = topBar && !topBar.classList.contains('hidden');
        if (window.scrollY > 36) {
            headerShell.classList.add('is-scrolled');
            headerShell.style.top = '12px';
        } else {
            headerShell.classList.remove('is-scrolled');
            headerShell.style.top = barVisible ? '52px' : '16px';
        }
    };

    if (topBarClose && topBar) {
        topBarClose.addEventListener('click', () => {
            topBar.classList.add('hidden');
            updateHeaderOffset();
        });
    }

    window.addEventListener('scroll', updateHeaderOffset, { passive: true });
    updateHeaderOffset();

    // 2. Desktop Mega-Menu Controller
    const navItems = document.querySelectorAll('.nav-item[data-menu]');
    const closeAllMenus = () => {
        navItems.forEach((item) => {
            item.classList.remove('is-open');
            const trigger = item.querySelector('[data-menu-trigger]');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        });
    };

    navItems.forEach((item) => {
        let closeTimer = null;
        const trigger = item.querySelector('[data-menu-trigger]');

        const open = () => {
            if (closeTimer) clearTimeout(closeTimer);
            closeAllMenus();
            item.classList.add('is-open');
            if (trigger) trigger.setAttribute('aria-expanded', 'true');
        };

        const scheduleClose = () => {
            closeTimer = setTimeout(() => {
                item.classList.remove('is-open');
                if (trigger) trigger.setAttribute('aria-expanded', 'false');
            }, 140);
        };

        item.addEventListener('mouseenter', open);
        item.addEventListener('mouseleave', scheduleClose);

        if (trigger) {
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                if (item.classList.contains('is-open')) {
                    closeAllMenus();
                } else {
                    open();
                }
            });
        }
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.nav-item[data-menu]')) {
            closeAllMenus();
        }
    });

    // 3. Mobile Drawer Controller
    const mobileToggle = document.querySelector('[data-mobile-toggle]');
    const mobileDrawer = document.querySelector('[data-mobile-drawer]');
    const mobileClose = document.querySelectorAll('[data-mobile-close]');

    const setDrawerOpen = (open) => {
        if (!mobileDrawer) return;
        mobileDrawer.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
        if (mobileToggle) mobileToggle.setAttribute('aria-expanded', String(open));
    };

    if (mobileToggle) {
        mobileToggle.addEventListener('click', () => setDrawerOpen(true));
    }
    mobileClose.forEach((el) => el.addEventListener('click', () => setDrawerOpen(false)));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllMenus();
            setDrawerOpen(false);
        }
    });

    // 4. Scroll Reveal Observer
    const revealEls = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && revealEls.length) {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const delay = entry.target.getAttribute('data-delay') || '0';
                        entry.target.style.transitionDelay = `${delay}s`;
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
        );

        revealEls.forEach((el) => revealObserver.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // 5. Animated Number Counters
    const counterEls = document.querySelectorAll('[data-counter]');
    const animateCounter = (el) => {
        const target = parseFloat(el.getAttribute('data-target') || '0');
        const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
        const suffix = el.getAttribute('data-suffix') || '';
        const prefix = el.getAttribute('data-prefix') || '';
        const duration = 1200;
        const start = performance.now();

        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = target * eased;
            el.textContent = `${prefix}${current.toFixed(decimals)}${suffix}`;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = `${prefix}${target.toFixed(decimals)}${suffix}`;
            }
        };

        requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window && counterEls.length) {
        const counterObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.3 }
        );
        counterEls.forEach((el) => counterObserver.observe(el));
    }

    // 6. 5-Tab Platform Modules Switcher
    document.querySelectorAll('[data-tabs]').forEach((container) => {
        const buttons = container.querySelectorAll('[data-tab-btn]');
        const panels = container.querySelectorAll('[data-tab-panel]');

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-tab-btn');

                buttons.forEach((b) => {
                    const active = b === btn;
                    b.setAttribute('aria-selected', String(active));
                    b.classList.toggle('bg-[#142e6e]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('shadow-sm', active);
                    b.classList.toggle('text-secondary/70', !active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('hover:text-secondary', !active);
                });

                panels.forEach((panel) => {
                    const match = panel.getAttribute('data-tab-panel') === targetId;
                    panel.classList.toggle('is-active', match);
                });
            });
        });
    });

    // 7. Stakeholder Perspective Carousel
    document.querySelectorAll('[data-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-carousel-track]');
        const prevBtn = carousel.querySelector('[data-carousel-prev]');
        const nextBtn = carousel.querySelector('[data-carousel-next]');
        const dots = carousel.querySelectorAll('[data-carousel-dot]');

        if (!track) return;

        const scrollByCard = (dir) => {
            const card = track.querySelector('[data-carousel-slide]');
            const step = card ? card.getBoundingClientRect().width + 12 : 340;
            track.scrollBy({ left: dir * step, behavior: 'smooth' });
        };

        if (prevBtn) prevBtn.addEventListener('click', () => scrollByCard(-1));
        if (nextBtn) nextBtn.addEventListener('click', () => scrollByCard(1));

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                const cards = track.querySelectorAll('[data-carousel-slide]');
                if (cards[idx]) {
                    track.scrollTo({
                        left: cards[idx].offsetLeft - 8,
                        behavior: 'smooth',
                    });
                }
            });
        });

        const updateDots = () => {
            if (!dots.length) return;
            const maxScroll = Math.max(track.scrollWidth - track.clientWidth, 1);
            const ratio = Math.min(Math.max(track.scrollLeft / maxScroll, 0), 1);
            const activeIndex = Math.min(Math.round(ratio * (dots.length - 1)), dots.length - 1);
            dots.forEach((dot, i) => {
                dot.classList.toggle('w-8', i === activeIndex);
                dot.classList.toggle('bg-[#142e6e]', i === activeIndex);
                dot.classList.toggle('w-2', i !== activeIndex);
                dot.classList.toggle('bg-[#d7dde5]', i !== activeIndex);
            });
        };

        track.addEventListener('scroll', updateDots, { passive: true });
        updateDots();
    });

    // 8. FAQ Accordion
    document.querySelectorAll('[data-accordion]').forEach((accordion) => {
        const items = accordion.querySelectorAll('.accordion-item');
        items.forEach((item) => {
            const btn = item.querySelector('.accordion-trigger');
            if (!btn) return;
            btn.addEventListener('click', () => {
                const isOpen = item.getAttribute('data-state') === 'true';
                items.forEach((other) => {
                    other.setAttribute('data-state', 'false');
                    const otherBtn = other.querySelector('.accordion-trigger');
                    if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                });
                if (!isOpen) {
                    item.setAttribute('data-state', 'true');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        });
    });

    // 9. Pricing Monthly / Annual Billing Toggle
    document.querySelectorAll('[data-billing-toggle]').forEach((toggle) => {
        const btns = toggle.querySelectorAll('[data-billing-btn]');
        const prices = document.querySelectorAll('[data-price-monthly]');
        const periods = document.querySelectorAll('[data-billing-period]');

        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.getAttribute('data-billing-btn');
                btns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('bg-[#142e6e]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('text-secondary/70', !active);
                    b.setAttribute('aria-pressed', String(active));
                });

                prices.forEach((priceEl) => {
                    const val = priceEl.getAttribute(mode === 'annual' ? 'data-price-annual' : 'data-price-monthly');
                    if (val) priceEl.textContent = `$${val}`;
                });

                periods.forEach((periodEl) => {
                    periodEl.textContent = mode === 'annual' ? 'per month, billed annually' : 'per month, billed monthly';
                });

                document.querySelectorAll('input[data-billing-input]').forEach((input) => {
                    input.value = mode === 'annual' ? 'annual' : 'monthly';
                });
            });
        });
    });

    // 10. Interactive NVIDIA Showcase Stack Selector
    document.querySelectorAll('[data-nvidia-stack]').forEach((container) => {
        const triggers = container.querySelectorAll('[data-nvidia-btn]');
        const panels = container.querySelectorAll('[data-nvidia-panel]');

        triggers.forEach((btn) => {
            btn.addEventListener('click', () => {
                const key = btn.getAttribute('data-nvidia-btn');
                triggers.forEach((b) => {
                    const active = b === btn;
                    b.setAttribute('aria-selected', String(active));
                    b.classList.toggle('bg-[#142e6e]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('border-[#142e6e]', active);
                    b.classList.toggle('shadow-lg', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-secondary', !active);
                    b.classList.toggle('border-stroke-1', !active);
                });

                panels.forEach((panel) => {
                    const match = panel.getAttribute('data-nvidia-panel') === key;
                    panel.classList.toggle('hidden', !match);
                });
            });
        });
    });

    // 11. Nex X.1 Interactive Copilot & GPU Workload Sizer
    const chatRoot = document.querySelector('[data-nex-x1-chat]');
    const sizerRoot = document.querySelector('[data-nex-x1-sizer]');

    const escapeHtml = (str) =>
        String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

    const appendChatBubble = (container, role, text, meta = null) => {
        if (!container) return;
        const wrap = document.createElement('div');
        if (role === 'user') {
            wrap.className = 'flex justify-end';
            wrap.innerHTML = `<div class="max-w-[85%] rounded-2xl bg-[#142e6e] px-4 py-3 text-sm text-white leading-relaxed">${escapeHtml(text)}</div>`;
        } else {
            const sdks = Array.isArray(meta?.sdks_used)
                ? meta.sdks_used.map((s) => `<span class="rounded bg-white border border-stroke-1 px-2 py-0.5 font-mono text-[10px] text-secondary/65">${escapeHtml(s)}</span>`).join('')
                : '';
            const status = meta?.guardrail_status || 'Passed';
            const badgeCls = status === 'Passed' ? 'bg-[#e8fbc6] text-[#2a5400]' : 'bg-[#fdf7bc] text-[#6b5300]';
            const latency = meta?.latency_ms ? `${meta.latency_ms}ms` : '';

            wrap.className = 'rounded-2xl border border-stroke-1 bg-background-2 p-4 space-y-2.5 max-w-[92%]';
            wrap.innerHTML = `
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-[#142e6e]">Nex X.1 ${latency ? `<span class="font-mono font-normal text-secondary/45 ml-1">· ${escapeHtml(latency)}</span>` : ''}</span>
                    <span class="rounded-full ${badgeCls} px-2.5 py-0.5 text-[10px] font-semibold">NeMo Guardrails: ${escapeHtml(status)}</span>
                </div>
                <p class="text-sm leading-relaxed text-secondary/85 whitespace-pre-line">${escapeHtml(text)}</p>
                ${sdks ? `<div class="flex flex-wrap gap-1.5 pt-1">${sdks}</div>` : ''}
            `;
        }
        container.appendChild(wrap);
        container.scrollTop = container.scrollHeight;
    };

    const sendNexX1Message = async (message, context = null) => {
        if (!chatRoot) return;
        const endpoint = chatRoot.getAttribute('data-endpoint');
        const list = chatRoot.querySelector('[data-nex-x1-messages]');
        const input = chatRoot.querySelector('[data-nex-x1-input]');
        const sendBtn = chatRoot.querySelector('[data-nex-x1-send]');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        appendChatBubble(list, 'user', message);
        if (input) input.value = '';
        if (sendBtn) {
            sendBtn.disabled = true;
            sendBtn.textContent = '...';
        }

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ message, context }),
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                throw new Error(data.message || 'Unable to reach Nex X.1 right now.');
            }
            appendChatBubble(list, 'assistant', data.reply, data.meta);
        } catch (err) {
            appendChatBubble(list, 'assistant', err?.message || 'Connection error. Please try again.', {
                guardrail_status: 'Fallback',
                sdks_used: ['NeMo Guardrails'],
            });
        } finally {
            if (sendBtn) {
                sendBtn.disabled = false;
                sendBtn.textContent = 'Send';
            }
        }
    };

    if (chatRoot) {
        const form = chatRoot.querySelector('[data-nex-x1-form]');
        const input = chatRoot.querySelector('[data-nex-x1-input]');

        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            const text = (input?.value || '').trim();
            if (text.length < 2) return;
            sendNexX1Message(text);
        });

        chatRoot.querySelectorAll('[data-nex-x1-prompt]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const prompt = btn.getAttribute('data-nex-x1-prompt');
                if (prompt) sendNexX1Message(prompt);
            });
        });
    }

    if (sizerRoot) {
        const modelEl = sizerRoot.querySelector('[data-sizer-model]');
        const quantEl = sizerRoot.querySelector('[data-sizer-quant]');
        const modeEl = sizerRoot.querySelector('[data-sizer-mode]');
        const vramOut = sizerRoot.querySelector('[data-sizer-vram]');
        const gpuOut = sizerRoot.querySelector('[data-sizer-gpu]');
        const sdksOut = sizerRoot.querySelector('[data-sizer-sdks]');
        const sendSizerBtn = sizerRoot.querySelector('[data-sizer-send]');

        const computeSizing = () => {
            const paramsB = Number(modelEl?.value || 70);
            const quant = quantEl?.value || 'fp8';
            const mode = modeEl?.value || 'inference';

            const bytesPerParam = quant === 'fp16' ? 2 : quant === 'fp8' ? 1 : 0.55;
            const modeFactor = mode === 'training' ? 4.2 : mode === 'lora' ? 1.85 : 1.25;
            const vramGb = Math.max(12, Math.round(paramsB * bytesPerParam * modeFactor));

            let recommendedGpu = '1× NVIDIA L40S 48GB';
            if (vramGb > 320) recommendedGpu = '8× NVIDIA H100 SXM5';
            else if (vramGb > 160) recommendedGpu = '4× NVIDIA H100 SXM5';
            else if (vramGb > 80) recommendedGpu = '2× NVIDIA H100 SXM5';
            else if (vramGb > 48) recommendedGpu = '1× NVIDIA A100 80GB';

            const sdkLabel = mode === 'inference'
                ? 'NIM · TensorRT-LLM · Triton'
                : 'NeMo · CUDA · Triton';

            if (vramOut) vramOut.textContent = String(vramGb);
            if (gpuOut) gpuOut.textContent = recommendedGpu;
            if (sdksOut) sdksOut.textContent = sdkLabel;

            return {
                model_size: `${paramsB}B`,
                quantization: quant,
                mode,
                vram_gb: vramGb,
                recommended_gpu: recommendedGpu,
            };
        };

        [modelEl, quantEl, modeEl].forEach((el) => el?.addEventListener('change', computeSizing));
        computeSizing();

        sendSizerBtn?.addEventListener('click', () => {
            const ctx = computeSizing();
            const prompt = `Review my ${ctx.model_size} ${ctx.quantization.toUpperCase()} ${ctx.mode} workload (${ctx.vram_gb} GB VRAM -> ${ctx.recommended_gpu}).`;
            chatRoot?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            sendNexX1Message(prompt, ctx);
        });
    }
});
