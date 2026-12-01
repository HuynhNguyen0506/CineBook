document.addEventListener('DOMContentLoaded', () => {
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
        const cinemaSelect = picker.querySelector('[data-cinema-select]');
        const showtimeSelect = picker.querySelector('[data-showtime-select]');
        const bookingLink = picker.querySelector('[data-update-showtime]');
        if (!cinemaSelect || !showtimeSelect) return;

        const updateShowtimes = () => {
            const options = Array.from(showtimeSelect.options);
            let firstAvailable = null;

            options.forEach((option) => {
                const available = option.dataset.cinemaId === cinemaSelect.value;
                option.hidden = !available;
                option.disabled = !available;
                if (available && !firstAvailable) firstAvailable = option;
            });

            const selected = options.find((option) => (
                !option.disabled && option.value === showtimeSelect.value
            )) || firstAvailable;

            if (!selected) {
                if (bookingLink) {
                    bookingLink.removeAttribute('href');
                    bookingLink.setAttribute('aria-disabled', 'true');
                }
                return;
            }

            showtimeSelect.value = selected.value;
            if (bookingLink) {
                bookingLink.href = selected.value;
                bookingLink.removeAttribute('aria-disabled');
            }
        };

        cinemaSelect.addEventListener('change', updateShowtimes);
        showtimeSelect.addEventListener('change', updateShowtimes);
        updateShowtimes();
    });

    document.querySelectorAll('[data-movie-filter]').forEach((filter) => {
        const layout = filter.closest('[data-movies-layout]');
        const actionLabel = filter.querySelector('.movie-filter-action-label');
        if (!layout || !actionLabel) return;

        const updateFilterLayout = () => {
            layout.classList.toggle('movie-filter-open', filter.open);
            actionLabel.textContent = filter.open ? 'Thu gọn' : 'Mở bộ lọc';
        };

        filter.addEventListener('toggle', updateFilterLayout);
        updateFilterLayout();
    });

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

    const seatInputs = Array.from(document.querySelectorAll('.seat input:not(:disabled)'));
    const selectedOutput = document.getElementById('selected-seats');
    const totalOutput = document.getElementById('seat-total');
    const formatPrice = new Intl.NumberFormat('vi-VN');

    function updateSeatSummary() {
        const selected = seatInputs.filter((input) => input.checked);
        const labels = selected.map((input) => {
            const seat = input.closest('.seat');
            const row = seat.parentElement.querySelector('.row-label').textContent.trim();
            return row + seat.querySelector('span').textContent.trim();
        });
        const total = selected.reduce((sum, input) => sum + Number(input.dataset.price || 0), 0);

        if (selectedOutput) selectedOutput.textContent = labels.length ? labels.join(', ') : 'Chưa chọn ghế';
        if (totalOutput) totalOutput.textContent = `${formatPrice.format(total)}đ`;
    }

    seatInputs.forEach((input) => {
        input.addEventListener('change', () => {
            const selectedCount = seatInputs.filter((seat) => seat.checked).length;
            if (selectedCount > 10) {
                input.checked = false;
                const message = document.getElementById('seat-message');
                if (message) {
                    message.textContent = 'Bạn chỉ có thể chọn tối đa 10 ghế trong một đơn.';
                    message.hidden = false;
                }
            }
            updateSeatSummary();
        });
    });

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

    updateSeatSummary();
});