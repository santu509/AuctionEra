/**
 * AuctionEra Interactive User Management JavaScript
 */

// Generic Modal Open / Close Helper




function openModal(button) {

    const modal = document.getElementById('viewUserModal');

    if (!modal || !button) return;

    // Get customer data
    const id = button.dataset.id;
    const name = button.dataset.name || 'Unknown Customer';
    const email = button.dataset.email || 'Not Available';
    const phone = button.dataset.phone || 'Not Available';
    const role = button.dataset.role || 'User';
    const status = button.dataset.status;
    const image = button.dataset.image || '';

    // Basic information
    document.getElementById('viewName').textContent = name;

    document.getElementById('viewEmail').textContent = email;
    document.getElementById('viewPhone').textContent = phone;

    // Role badge
    const roleBadge = document.getElementById('viewRoleBadge');

    roleBadge.textContent =
        role.charAt(0).toUpperCase() + role.slice(1);

    // Status badge
    const statusBadge = document.getElementById('viewStatusBadge');

    if (String(status) === '1' || String(status).toLowerCase() === 'active') {

        statusBadge.textContent = 'Active';
        statusBadge.className = 'pill-glow status-active';

    } else {

        statusBadge.textContent = 'Inactive';
        statusBadge.className = 'pill-glow status-inactive';

    }

    // Profile image
    const avatarImage = document.getElementById('viewAvatarImage');
    const avatarInitial = document.getElementById('viewAvatarInitial');

    // Reset previous image
    avatarImage.style.display = 'none';
    avatarImage.removeAttribute('src');

    avatarInitial.textContent = name.charAt(0).toUpperCase();
    avatarInitial.style.display = 'flex';

    if (image) {

        avatarImage.onload = function () {
            avatarImage.style.display = 'block';
            avatarInitial.style.display = 'none';
        };

        avatarImage.onerror = function () {
            avatarImage.style.display = 'none';
            avatarInitial.style.display = 'flex';
        };

        avatarImage.src = image;
    }

    // Open modal
    modal.style.display = 'flex';

    requestAnimationFrame(() => {
        modal.classList.add('show');
    });
}


// Close modal
function closeModal(modalId) {

    const modal = document.getElementById(modalId);

    if (!modal) return;

    modal.classList.remove('show');
    modal.style.display = 'none';

}


// Copy email / phone
function copyToClipboard(elementId, tile) {

    const text = document.getElementById(elementId)?.textContent.trim();

    if (!text || text === '-' || text === 'Not Available') return;

    navigator.clipboard.writeText(text)
        .then(() => {

            const icon = tile.querySelector('.tile-action-btn i');

            if (icon) {
                icon.className = 'fa-solid fa-check';
                setTimeout(() => {
                    icon.className = 'fa-regular fa-copy';
                }, 1200);
            }

        })
        .catch(error => {
            console.error('Copy failed:', error);
        });

}



// Close Modal
function closeModal(modalId) {

    const modal = document.getElementById(modalId);

    if (modal) {
        modal.classList.remove('show');
        modal.style.display = 'none';
    }
}



// ESC Key to Close
window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.show').forEach(m => m.classList.remove('show'));
    }
});

// 1. ADD USER MODAL
function openAddUserModal() {
    openModal('addUserModal');
}

// 2. RESET TABLE FILTERS
function resetFilters() {
    document.getElementById('filterSearch').value = '';
    document.getElementById('filterRole').value = '';
    document.getElementById('filterStatus').value = '';
}

// 3. VIEW DETAILS MODAL
function openViewModal(name, username, email, phone, role, status, lots, bids, joined, avatar, avatarBg) {
    const avatarEl = document.getElementById('viewAvatar');
    avatarEl.innerText = avatar;
    avatarEl.style.backgroundColor = avatarBg || '#0d9488';

    document.getElementById('viewName').innerText = name;
    document.getElementById('viewUsername').innerText = username;
    document.getElementById('viewEmail').innerText = email;
    document.getElementById('viewPhone').innerText = phone;
    document.getElementById('viewLots').innerText = lots;
    document.getElementById('viewBids').innerText = bids;
    document.getElementById('viewJoined').innerText = joined;

    // Role Tag Chip
    const roleBadge = document.getElementById('viewRoleBadge');
    roleBadge.innerText = role + ' Partner';
    roleBadge.className = 'chip-badge ' + (role.toLowerCase() === 'vendor' ? 'chip-vendor' : 'chip-bidder');

    // Status Pill Glow
    const statusPill = document.getElementById('viewStatusBadge');
    statusPill.innerText = status;
    statusPill.className = 'pill-glow ' + (status.toLowerCase().includes('active') ? 'status-active' : (status.toLowerCase().includes('pending') ? 'status-pending' : 'status-suspended'));

    openModal('viewUserModal');
}


// 5. ROLE CARD SELECTION IN ADD USER MODAL
function handleRoleCardChange(radio) {
    document.querySelectorAll('.role-radio-card').forEach(card => card.classList.remove('active'));
    if (radio.checked) {
        radio.closest('.role-radio-card').classList.add('active');
    }
}

// 6. PASSWORD VISIBILITY TOGGLE
function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fa-regular fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fa-regular fa-eye';
    }
}

// 7. CLICK TO COPY INTERACTION (View Modal)
function copyToClipboard(elementId, tileElement) {
    const text = document.getElementById(elementId).innerText;
    navigator.clipboard.writeText(text).then(() => {
        const btnIcon = tileElement.querySelector('.tile-action-btn i');
        const oldClass = btnIcon.className;
        btnIcon.className = 'fa-solid fa-check text-success';
        setTimeout(() => {
            btnIcon.className = oldClass;
        }, 1500);
    });
}

// Form Submit Handler
function handleFormSubmit(event, modalId) {
    event.preventDefault();
    closeModal(modalId);
    alert('Changes recorded successfully!');
}


// swift alert for enable-disable

    document.addEventListener('DOMContentLoaded', function () {
        let toggleButtons = document.querySelectorAll('.toggle-btn');
        
        toggleButtons.forEach(function(button) {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                
                let form = this.closest('form');
                let status = this.getAttribute('data-status');
                
                
                let alertTitle = status === 'suspend' ? 'Suspend Customer?' : 'Activate Customer?';
                let alertText = status === 'suspend' ? 'This user will instantly lose access to their account.' : 'This user will be able to log in again.';
                let alertIcon = status === 'suspend' ? 'warning' : 'success';
                let confirmBtnText = status === 'suspend' ? '<i class="fa-solid fa-ban me-1"></i> Yes, Suspend' : '<i class="fa-solid fa-check me-1"></i> Yes, Activate';
                
              
                let confirmBtnClass = status === 'suspend' ? 'btn btn-danger rounded-pill px-4 px-md-5 shadow-sm' : 'btn btn-success rounded-pill px-4 px-md-5 shadow-sm';

                Swal.fire({
                    title: `<h3 style="font-weight: 700; color: #2c3e50; margin-bottom: 0;">${alertTitle}</h3>`,
                    html: `<p style="color: #6c757d; font-size: 16px; margin-top: 5px;">${alertText}</p>`,
                    icon: alertIcon,
                    showCancelButton: true,
                    buttonsStyling: false, 
                    reverseButtons: true,  
                    backdrop: `rgba(0, 0, 0, 0.6)`, 
                    customClass: {
                        popup: 'rounded-4 shadow-lg border-0', 
                        confirmButton: confirmBtnClass,
                        cancelButton: 'btn btn-light rounded-pill px-4 px-md-5 me-3 text-secondary shadow-sm border'
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown animate__faster' 
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp animate__faster' 
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });