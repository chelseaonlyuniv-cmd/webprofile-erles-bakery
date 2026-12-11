document.addEventListener('DOMContentLoaded', () => {
    // 1. Scroll Reveal Observer
    const revealItems = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && revealItems.length > 0) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
        );

        revealItems.forEach((el) => observer.observe(el));
    } else {
        revealItems.forEach((el) => el.classList.add('is-visible'));
    }

    // 2. Mobile Drawer Navigation
    const drawerOverlay = document.querySelector('[data-drawer-overlay]');
    const drawerToggles = document.querySelectorAll('[data-drawer-toggle]');
    const drawerCloses = document.querySelectorAll('[data-drawer-close]');

    const setDrawerOpen = (isOpen) => {
        if (!drawerOverlay) {
            return;
        }
        drawerOverlay.classList.toggle('hidden', !isOpen);
        drawerOverlay.classList.toggle('flex', isOpen);
        document.body.style.overflow = isOpen ? 'hidden' : '';
    };

    drawerToggles.forEach((btn) => {
        btn.addEventListener('click', () => setDrawerOpen(true));
    });

    drawerCloses.forEach((btn) => {
        btn.addEventListener('click', () => setDrawerOpen(false));
    });

    if (drawerOverlay) {
        drawerOverlay.addEventListener('click', (e) => {
            if (e.target === drawerOverlay) {
                setDrawerOpen(false);
            }
        });
    }

    // 3. Category Tabs & Search Filter (Home & Katalog)
    document.querySelectorAll('[data-filter-root]').forEach((root) => {
        const buttons = root.querySelectorAll('[data-category-btn]');
        const cards = root.querySelectorAll('[data-product-card]');
        const searchInput = root.querySelector('[data-catalog-search]');
        const emptyState = root.querySelector('[data-empty-catalog]');
        const countLabel = root.querySelector('[data-catalog-count]');

        let activeCategory = 'Semua';
        let query = '';

        const updateFilter = () => {
            let visibleCount = 0;

            cards.forEach((card) => {
                const cardCat = card.getAttribute('data-category') || '';
                const cardText = (card.getAttribute('data-search-text') || '').toLowerCase();

                const matchCat = activeCategory === 'Semua' || cardCat === activeCategory;
                const matchSearch = query === '' || cardText.includes(query);

                if (matchCat && matchSearch) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }

            if (countLabel) {
                countLabel.textContent = `${visibleCount} Produk Ditampilkan`;
            }
        };

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeCategory = btn.getAttribute('data-category-btn') || 'Semua';

                buttons.forEach((b) => {
                    const isActive = b === btn;
                    b.classList.toggle('bg-erles-dark', isActive);
                    b.classList.toggle('text-white', isActive);
                    b.classList.toggle('shadow-md', isActive);
                    b.classList.toggle('bg-erles-card', !isActive);
                    b.classList.toggle('text-erles-dark', !isActive);
                });

                updateFilter();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                query = e.target.value.trim().toLowerCase();
                updateFilter();
            });
        }
    });

    // 4. Product Detail Quick-View Modal (100% Client-Side Profile Info)
    const modal = document.querySelector('[data-product-modal]');
    if (modal) {
        const modalImg = modal.querySelector('[data-modal-image]');
        const modalBadge = modal.querySelector('[data-modal-badge]');
        const modalCategory = modal.querySelector('[data-modal-category]');
        const modalName = modal.querySelector('[data-modal-name]');
        const modalPrice = modal.querySelector('[data-modal-price]');
        const modalDesc = modal.querySelector('[data-modal-desc]');
        const modalIngredients = modal.querySelector('[data-modal-ingredients]');
        const modalFreshness = modal.querySelector('[data-modal-freshness]');
        const modalWaLink = modal.querySelector('[data-modal-wa]');
        const modalCloses = modal.querySelectorAll('[data-modal-close]');

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        };

        document.querySelectorAll('[data-product-trigger]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const payload = JSON.parse(trigger.getAttribute('data-product-json') || '{}');
                if (!payload.name) {
                    return;
                }

                if (modalImg) {
                    modalImg.src = payload.image || '';
                    modalImg.alt = payload.name || '';
                }
                if (modalBadge) {
                    modalBadge.textContent = payload.badge || '';
                }
                if (modalCategory) {
                    modalCategory.textContent = payload.category || '';
                }
                if (modalName) {
                    modalName.textContent = payload.name || '';
                }
                if (modalPrice) {
                    modalPrice.textContent = payload.price || '';
                }
                if (modalDesc) {
                    modalDesc.textContent = payload.description || '';
                }
                if (modalIngredients) {
                    modalIngredients.textContent = payload.ingredients || '';
                }
                if (modalFreshness) {
                    modalFreshness.textContent = payload.freshness || '';
                }
                if (modalWaLink) {
                    const waBase = modal.getAttribute('data-wa-base') || 'https://wa.me/6282145346270';
                    const msg = encodeURIComponent(
                        `Halo Erles Bakery Malang, saya melihat profil katalog dan ingin menanyakan informasi produk *${payload.name}* (${payload.price}).`
                    );
                    modalWaLink.href = `${waBase}?text=${msg}`;
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            });
        });

        modalCloses.forEach((btn) => btn.addEventListener('click', closeModal));
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
    }

    // 5. FAQ Accordion
    document.querySelectorAll('[data-faq-list]').forEach((list) => {
        const items = list.querySelectorAll('[data-faq-item]');

        items.forEach((item) => {
            const trigger = item.querySelector('[data-faq-trigger]');
            const answer = item.querySelector('[data-faq-answer]');
            const icon = item.querySelector('[data-faq-icon]');

            if (!trigger || !answer) {
                return;
            }

            trigger.addEventListener('click', () => {
                const isOpen = !answer.classList.contains('hidden');

                items.forEach((other) => {
                    other.querySelector('[data-faq-answer]')?.classList.add('hidden');
                    other.querySelector('[data-faq-icon]')?.classList.remove('rotate-180');
                    other.querySelector('[data-faq-trigger]')?.setAttribute('aria-expanded', 'false');
                });

                if (!isOpen) {
                    answer.classList.remove('hidden');
                    icon?.classList.add('rotate-180');
                    trigger.setAttribute('aria-expanded', 'true');
                }
            });
        });
    });

    // 6. Live WIB Kitchen Status Indicator
    const statusNodes = document.querySelectorAll('[data-kitchen-status]');
    if (statusNodes.length > 0) {
        try {
            const nowWib = new Date(
                new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' })
            );
            const hour = nowWib.getHours();
            let text = 'Dapur Buka Hari Ini • 07.00 – 21.00 WIB';
            let dotClass = 'bg-emerald-500';

            if (hour >= 4 && hour < 7) {
                text = 'Sedang Memanggang Batch Subuh • Siap 06.30 WIB';
                dotClass = 'bg-amber-500';
            } else if (hour >= 7 && hour < 21) {
                text = 'Dapur Sedang Buka • Panggangan Segar Tersedia';
                dotClass = 'bg-emerald-500';
            } else {
                text = 'Dapur Istirahat • Memanggang Kembali Pukul 04.00 WIB';
                dotClass = 'bg-erles-red';
            }

            statusNodes.forEach((node) => {
                const label = node.querySelector('[data-status-label]');
                const dot = node.querySelector('[data-status-dot]');
                if (label) {
                    label.textContent = text;
                }
                if (dot) {
                    dot.className = `inline-block h-2.5 w-2.5 rounded-full animate-pulse ${dotClass}`;
                }
            });
        } catch {
            // Keep default server-rendered text
        }
    }

    // 7. Client-Side Contact Message Composer to WhatsApp (No Backend Needed)
    const waForm = document.querySelector('[data-wa-form]');
    if (waForm) {
        waForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(waForm);
            const name = String(formData.get('name') || '').trim();
            const topic = String(formData.get('topic') || 'Informasi Umum').trim();
            const message = String(formData.get('message') || '').trim();
            const phoneDigits = waForm.getAttribute('data-wa-digits') || '6282145346270';

            const formatted = [
                '*HALO ERLES BAKERY MALANG*',
                '',
                `*Nama:* ${name}`,
                `*Keperluan:* ${topic}`,
                '*Pesan:*',
                message,
            ].join('\n');

            window.open(
                `https://wa.me/${phoneDigits}?text=${encodeURIComponent(formatted)}`,
                '_blank',
                'noopener,noreferrer'
            );
        });
    }
});
