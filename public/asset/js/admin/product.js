document.addEventListener('DOMContentLoaded', function() {
    // 1. SweetAlert2 Confirmation for Approve / Reject
    document.querySelectorAll('.confirm-action').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            Swal.fire({
                title: this.dataset.title,
                text: this.dataset.text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: this.dataset.color,
                cancelButtonColor: '#6c757d',
                confirmButtonText: this.dataset.confirmBtn
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // 2. Status Tab Filter
    const filterButtons = document.querySelectorAll('#statusFilter button');
    const rows = document.querySelectorAll('#approvalsTable tbody tr[data-status]');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;
            rows.forEach(row => {
                row.style.display = (filter === 'all' || row.dataset.status === filter) ? '' : 'none';
            });
        });
    });

    // 3. Live Table Search
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const query = this.value.toLowerCase();
            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
            });
        });
    }

    // 4. View Product Modal & Gallery Image Switcher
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

            // Render status badge
            const status = this.dataset.status;
            const statusEl = document.getElementById('modalProductStatus');
            if (status === 'DRAFT') {
                statusEl.innerHTML = `<span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-2"><i class="fa-solid fa-hourglass-half me-1"></i> Pending</span>`;
            } else if (status === 'ACTIVE') {
                statusEl.innerHTML = `<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2"><i class="fa-solid fa-circle-check me-1"></i> Active</span>`;
            } else if (status === 'CANCELLED') {
                statusEl.innerHTML = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2"><i class="fa-solid fa-circle-xmark me-1"></i> Rejected</span>`;
            } else if (status === 'SOLD') {
                statusEl.innerHTML = `<span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2"><i class="fa-solid fa-trophy me-1"></i> Sold</span>`;
            } else {
                statusEl.innerHTML = `<span class="badge bg-secondary-subtle text-secondary border rounded-pill px-3 py-2">${status}</span>`;
            }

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

    // 5. Initialize Bootstrap 5 Tooltips
    if (typeof bootstrap !== 'undefined') {
        document.querySelectorAll('.action-icon-btn[title]').forEach(el => {
            new bootstrap.Tooltip(el, { placement: 'top', trigger: 'hover' });
        });
    }
});