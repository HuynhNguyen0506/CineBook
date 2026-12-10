document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.cb-nav-search').forEach((search) => {
        const toggle = search.querySelector('[data-search-toggle]');
        const input = search.querySelector('input[name="q"]');
        if (!toggle || !input) return;

        const closeSearch = () => {
            search.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        };

        toggle.addEventListener('click', () => {
            const shouldOpen = !search.classList.contains('open');
            search.classList.toggle('open', shouldOpen);
            toggle.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            if (shouldOpen) input.focus();
        });

        document.addEventListener('click', (event) => {
            if (!search.contains(event.target)) closeSearch();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeSearch();
        });
    });

    document.querySelectorAll('.cb-nav-search-form').forEach((form) => {
        const input = form.querySelector('input[name="q"]');
        if (!input) return;

        input.addEventListener('input', () => input.setCustomValidity(''));
        form.addEventListener('submit', (event) => {
            if (!input.value.trim()) {
                event.preventDefault();
                input.setCustomValidity('Vui lòng nhập tên phim cần tìm.');
                input.reportValidity();
            } else {
                input.setCustomValidity('');
                input.value = input.value.trim();
            }
        });
    });

    const trailerModal = document.querySelector('[data-trailer-modal]');
    if (trailerModal) {
        const trailerVideo = trailerModal.querySelector('[data-trailer-video]');
        const trailerIframe = trailerModal.querySelector('[data-trailer-iframe]');

        trailerModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            const source = trigger?.dataset.trailerSrc;
            if (!source) return;
            const title = trailerModal.querySelector('[data-trailer-title]');
            if (title) title.textContent = trigger.dataset.trailerTitle || 'Trailer';

            if (trigger.dataset.trailerKind === 'video' && trailerVideo) {
                trailerVideo.src = source;
                trailerVideo.classList.remove('d-none');
                trailerIframe?.classList.add('d-none');
                trailerIframe?.removeAttribute('src');
                return;
            }

            if (trailerIframe) {
                trailerIframe.src = getTrailerEmbedUrl(source);
                trailerIframe.classList.remove('d-none');
                trailerVideo?.classList.add('d-none');
                if (trailerVideo) {
                    trailerVideo.pause();
                    trailerVideo.removeAttribute('src');
                    trailerVideo.load();
                }
            }
        });

        trailerModal.addEventListener('hidden.bs.modal', () => {
            if (trailerVideo) {
                trailerVideo.pause();
                trailerVideo.removeAttribute('src');
                trailerVideo.load();
            }
            trailerIframe?.removeAttribute('src');
        });
    }

    function getTrailerEmbedUrl(source) {
        try {
            const url = new URL(source);
            const hostname = url.hostname.replace(/^www\./, '');

            if (hostname === 'youtu.be') {
                url.searchParams.set('autoplay', '1');
                url.searchParams.set('rel', '0');
                return `https://www.youtube.com/embed/${url.pathname.slice(1)}?${url.searchParams.toString()}`;
            }

            if (hostname === 'youtube.com' && url.pathname === '/watch' && url.searchParams.has('v')) {
                const videoId = url.searchParams.get('v');
                const embedUrl = new URL(`https://www.youtube.com/embed/${videoId}`);
                embedUrl.searchParams.set('autoplay', '1');
                embedUrl.searchParams.set('rel', '0');
                return embedUrl.toString();
            }

            url.searchParams.set('autoplay', '1');
            url.searchParams.set('rel', '0');
            return url.toString();
        } catch {
            return source;
        }
    }

    document.querySelectorAll('img.movie-poster, img.movie-detail-poster, img.hero-slide-poster').forEach((image) => {
        const replaceWithPosterPlaceholder = () => {
            const title = image.alt.replace(/^Poster\s*/, '') || 'CINEBOOK';
            const isHeroPoster = image.classList.contains('hero-slide-poster');
            const placeholder = document.createElement('div');
            const preservedClasses = Array.from(image.classList).filter((className) => (
                !['movie-poster', 'movie-detail-poster', 'hero-slide-poster'].includes(className)
            ));

            placeholder.className = isHeroPoster
                ? 'hero-slide-poster hero-slide-poster-empty'
                : image.classList.contains('movie-detail-poster')
                    ? 'movie-detail-poster poster-placeholder'
                    : ['movie-poster', 'poster-placeholder', ...preservedClasses].join(' ');
            placeholder.textContent = title;
            placeholder.setAttribute('role', 'img');
            placeholder.setAttribute('aria-label', `Poster ${title}`);
            image.replaceWith(placeholder);
        };

        image.addEventListener('error', replaceWithPosterPlaceholder, { once: true });
        if (image.complete && image.naturalWidth === 0) replaceWithPosterPlaceholder();
    });

    document.querySelectorAll('[data-showtime-picker]').forEach((picker) => {
        const cinemaButtons = Array.from(picker.querySelectorAll('[data-cinema-button]'));
        const showtimeButtons = Array.from(picker.querySelectorAll('[data-showtime-button]'));

        if (!cinemaButtons.length || !showtimeButtons.length) return;

        let selectedCinemaId = cinemaButtons[0].dataset.cinemaId;

        const updateShowtimes = () => {
            let firstAvailable = null;
            showtimeButtons.forEach((button) => {
                const available = button.dataset.cinemaId === selectedCinemaId;
                button.hidden = !available;
                button.classList.toggle('active', false);
                if (available && !firstAvailable) firstAvailable = button;
            });

            if (firstAvailable) firstAvailable.classList.add('active');
        };

        cinemaButtons.forEach((button) => {
            button.addEventListener('click', () => {
                cinemaButtons.forEach((item) => item.classList.remove('active'));
                button.classList.add('active');
                selectedCinemaId = button.dataset.cinemaId;
                updateShowtimes();
            });
        });

        updateShowtimes();
    });

    const cinemaList = document.querySelector('[data-cinema-list]');
    const cinemaSearch = document.querySelector('[data-cinema-search]');
    if (cinemaList && cinemaSearch) {
        const cinemaOptions = Array.from(cinemaList.querySelectorAll('[data-cinema-option]'));
        const emptyMessage = document.querySelector('[data-cinema-empty]');
        const moreButton = document.querySelector('[data-cinema-more]');
        let expanded = false;

        const updateCinemaList = () => {
            const searchTerm = cinemaSearch.value.trim().toLocaleLowerCase();
            let matchingIndex = 0;

            cinemaOptions.forEach((option) => {
                const matches = option.dataset.cinemaName.includes(searchTerm);
                const isSelected = option.getAttribute('aria-current') === 'page';
                option.hidden = !matches || (!searchTerm && !expanded && matchingIndex >= 7 && !isSelected);
                if (matches) matchingIndex += 1;
            });

            if (emptyMessage) emptyMessage.hidden = matchingIndex > 0;
            if (moreButton) {
                moreButton.hidden = searchTerm !== '' || matchingIndex <= 7;
                moreButton.textContent = expanded ? 'Thu gọn' : 'Xem thêm';
            }
        };

        cinemaSearch.addEventListener('input', () => {
            expanded = false;
            updateCinemaList();
        });

        moreButton?.addEventListener('click', () => {
            expanded = !expanded;
            updateCinemaList();
        });

        updateCinemaList();
    }

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) return;

        button.addEventListener('click', () => {
            const shouldShow = input.type === 'password';
            input.type = shouldShow ? 'text' : 'password';
            button.textContent = shouldShow ? 'Ẩn' : 'Hiện';
            button.setAttribute('aria-label', `${shouldShow ? 'Ẩn' : 'Hiện'} mật khẩu`);
        });
    });

    const avatarModal = document.getElementById('avatarUploadModal');
    const avatarInput = avatarModal?.querySelector('[data-avatar-input]');
    const avatarPreview = avatarModal?.querySelector('[data-avatar-preview]');
    const avatarPlaceholder = avatarModal?.querySelector('[data-avatar-placeholder]');
    const avatarFilename = avatarModal?.querySelector('[data-avatar-filename]');
    const avatarSubmit = avatarModal?.querySelector('[data-avatar-submit]');
    if (avatarInput && avatarPreview && avatarPlaceholder && avatarFilename && avatarSubmit) {
        let previewUrl = null;
        const allowedAvatarTypes = new Set(['image/jpeg', 'image/png', 'image/webp']);
        const allowedAvatarExtensions = new Set(['jpg', 'jpeg', 'png', 'webp']);

        avatarInput.addEventListener('change', () => {
            let file = avatarInput.files && avatarInput.files[0];
            const extension = file?.name.split('.').pop()?.toLowerCase();
            if (file && (!allowedAvatarTypes.has(file.type) || !allowedAvatarExtensions.has(extension))) {
                avatarInput.value = '';
                file = null;
                avatarFilename.textContent = 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.';
            }

            avatarSubmit.disabled = !file;
            if (!file) {
                if (!avatarFilename.textContent.startsWith('Chỉ chấp nhận')) {
                    avatarFilename.textContent = 'Chưa chọn tệp';
                }
                return;
            }

            avatarFilename.textContent = file.name;
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = URL.createObjectURL(file);
            avatarPreview.src = previewUrl;
            avatarPreview.classList.remove('d-none');
            avatarPlaceholder.classList.add('d-none');
        });

        if (avatarModal.dataset.showOnLoad === '1' && window.bootstrap) {
            window.bootstrap.Modal.getOrCreateInstance(avatarModal).show();
        }
    }

    const formatPrice = new Intl.NumberFormat('vi-VN');

    function initializeSeatSelection(root = document) {
        const seatInputs = Array.from(root.querySelectorAll('.seat input:not(:disabled)'));
        const selectedOutput = root.querySelector('#selected-seats');
        const totalOutput = root.querySelector('#seat-total');
        let selectedSeatType = null;

        function seatTypeOf(input) {
            return input.closest('.seat').classList.contains('vip') ? 'vip' : 'regular';
        }

        function applySeatTypeLock() {
            const selected = seatInputs.filter((input) => input.checked);
            selectedSeatType = selected.length ? seatTypeOf(selected[0]) : null;

            seatInputs.forEach((input) => {
                if (!selectedSeatType) {
                    input.disabled = false;
                    return;
                }
                input.disabled = seatTypeOf(input) !== selectedSeatType;
            });
        }

        function updateSeatSummary() {
            const selected = seatInputs.filter((input) => input.checked);
            const labels = selected.map((input) => {
                const seat = input.closest('.seat');
                const row = seat.parentElement.querySelector('.row-label').textContent.trim();
                return row + seat.querySelector('span').textContent.trim();
            });
            const total = selected.reduce((sum, input) => sum + Number(input.dataset.price || 0), 0);

            if (selectedOutput) selectedOutput.textContent = labels.length ? labels.join(', ') : 'Chưa chọn ghế';
            if (totalOutput) {
                totalOutput.textContent = `${formatPrice.format(total)}đ`;
                totalOutput.classList.remove('seat-total-updated');
                void totalOutput.offsetWidth;
                totalOutput.classList.add('seat-total-updated');
            }
        }

        seatInputs.forEach((input) => {
            input.addEventListener('change', () => {
                const selectedCount = seatInputs.filter((seat) => seat.checked).length;
                let rejected = false;
                if (input.checked) {
                    const requestedSeatType = seatTypeOf(input);
                    const currentType = selectedSeatType || requestedSeatType;
                    if (selectedSeatType && requestedSeatType !== currentType) {
                        input.checked = false;
                        rejected = true;
                        const message = root.querySelector('#seat-message');
                        if (message) {
                            message.textContent = 'Một đơn chỉ được chọn một loại ghế: ghế thường hoặc ghế VIP.';
                            message.hidden = false;
                        }
                    }
                }

                if (!rejected && input.checked && selectedCount > 10) {
                    input.checked = false;
                    rejected = true;
                    const message = root.querySelector('#seat-message');
                    if (message) {
                        message.textContent = 'Bạn chỉ có thể chọn tối đa 10 ghế trong một đơn.';
                        message.hidden = false;
                    }
                }
                applySeatTypeLock();
                updateSeatSummary();

                const message = root.querySelector('#seat-message');
                if (message && !rejected) {
                    message.hidden = true;
                }
            });
        });

        updateSeatSummary();
    }

    initializeSeatSelection();

    const printButton = document.querySelector('[data-print-ticket]');
    if (printButton) printButton.addEventListener('click', () => window.print());

    document.querySelectorAll('[data-qr-content]').forEach((element) => {
        const showError = () => {
            const message = document.createElement('p');
            message.className = 'text-warning small';
            message.textContent = 'Không tải được thư viện QR. Vui lòng kiểm tra kết nối Internet.';
            element.replaceChildren(message);
        };

        const renderQr = () => {
            if (typeof window.QRCode !== 'function') {
                showError();
                return;
            }

            new window.QRCode(element, {
                text: element.dataset.qrContent,
                width: 190,
                height: 190,
                colorDark: '#111827',
                colorLight: '#ffffff',
                correctLevel: window.QRCode.CorrectLevel.M
            });
        };

        const loadQrScript = (url, fallbackUrl) => {
            const script = document.createElement('script');
            script.src = url;
            script.onload = renderQr;
            script.onerror = () => {
                if (fallbackUrl) loadQrScript(fallbackUrl, null);
                else showError();
            };
            document.head.appendChild(script);
        };

        loadQrScript(
            'https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js',
            'https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js'
        );
    });
});