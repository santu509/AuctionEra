
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Live Countdown Timer
       function updateCountdowns() {

    const now = Date.now();

    document.querySelectorAll('.live-countdown').forEach(el => {

        const startTime = new Date(el.dataset.start).getTime();

        if (isNaN(startTime)) {
            el.innerHTML = 'Invalid Date';
            return;
        }

        const diff = startTime - now;

        if (diff <= 0) {
            el.className = 'badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2';
            el.innerHTML = '<i class="fa-solid fa-circle-dot me-1"></i> Live Now';
            return;
        }

        const days = Math.floor(diff / 86400000);
        const hours = Math.floor((diff % 86400000) / 3600000);
        const minutes = Math.floor((diff % 3600000) / 60000);
        const seconds = Math.floor((diff % 60000) / 1000);

        let text = '';

        if (days > 0) text += `${days}d `;

        text += `${String(hours).padStart(2, '0')}h `;
        text += `${String(minutes).padStart(2, '0')}m `;
        text += `${String(seconds).padStart(2, '0')}s`;

        el.innerHTML = `<i class="fa-regular fa-clock me-1"></i> ${text}`;

    });
}

updateCountdowns();
setInterval(updateCountdowns, 1000);
        // 2. View Product Modal & Gallery Image Switcher
        document.querySelectorAll('.view-product-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const mainImg = document.getElementById('modalProductImage');
                const mainLink = document.getElementById('modalMainImageLink');
                const galleryContainer = document.getElementById('modalGalleryThumbs');

                mainImg.src = this.dataset.image;
                mainLink.href = this.dataset.image;

                document.getElementById('modalProductTitle').textContent = this.dataset.title;
                document.getElementById('modalProductCategory').innerHTML = `<i class="fa-solid fa-tag me-1 text-teal"></i>${this.dataset.category}`;
                document.getElementById('modalProductPrice').textContent = this.dataset.price;
                document.getElementById('modalProductCondition').textContent = this.dataset.condition;
                document.getElementById('modalSellerName').textContent = this.dataset.sellerName;
                document.getElementById('modalSellerEmail').textContent = this.dataset.sellerEmail;
                document.getElementById('modalStartTime').textContent = this.dataset.start;
                document.getElementById('modalEndTime').textContent = this.dataset.end;
                document.getElementById('modalProductDescription').textContent = this.dataset.description;

                // Render gallery thumbnails
                galleryContainer.innerHTML = '';
                let gallery = [];
                try {
                    gallery = JSON.parse(this.dataset.gallery || '[]');
                } catch (e) {
                    gallery = [this.dataset.image];
                }

                if (gallery.length > 1) {
                    gallery.forEach((imgUrl, idx) => {
                        const thumb = document.createElement('img');
                        thumb.src = imgUrl;
                        thumb.alt = 'Gallery Image';
                        thumb.className = 'gallery-thumb' + (idx === 0 ? ' active' : '');

                        thumb.addEventListener('click', function() {
                            mainImg.src = imgUrl;
                            mainLink.href = imgUrl;

                            galleryContainer.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
                            this.classList.add('active');
                        });

                        galleryContainer.appendChild(thumb);
                    });
                }

                const modalEl = document.getElementById('viewProductModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            });
        });

        // 3. SweetAlert2 Confirmation for Cancel Action
        document.querySelectorAll('.confirm-action').forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('form');
                Swal.fire({
                    title: this.dataset.title,
                    text: this.dataset.text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: this.dataset.color,
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: this.dataset.confirmBtn
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });

        // 4. Live Table Search
        const rows = document.querySelectorAll('#upcomingTable tbody tr');
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const query = this.value.toLowerCase();
            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
            });
        });

        // 5. Initialize Bootstrap 5 Tooltips
        if (typeof bootstrap !== 'undefined') {
            document.querySelectorAll('.action-icon-btn[title]').forEach(el => {
                new bootstrap.Tooltip(el, {
                    placement: 'top',
                    trigger: 'hover'
                });
            });
        }
    });
