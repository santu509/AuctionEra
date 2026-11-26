/**
 * AuctionEra Categories Management Script
 */

// Generic Modal Helpers
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.add('show');
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('show');
}

// Backdrop Click Close
window.addEventListener('click', function (e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('show');
    }
});

// ESC Close
window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.show').forEach(m => m.classList.remove('show'));
    }
});

// 1. ADD CATEGORY MODAL
function openAddCategoryModal() {
    document.getElementById('addCategoryModal').style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// 2. RESET FILTERS
function resetCategoryFilters() {
    document.getElementById('filterCategorySearch').value = '';
    document.getElementById('filterParent').value = '';
    document.getElementById('filterCatStatus').value = '';
}

// 3. AUTO SLUG GENERATOR
function generateSlug(text, targetId) {
    const slug = text.toString().toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^\w\-]+/g, '')
        .replace(/\-\-+/g, '-')
        .replace(/^-+/, '')
        .replace(/-+$/, '');
    document.getElementById(targetId).value = slug;
}



// 3. OPEN EDIT CATEGORY MODAL
function openEditCategoryModal(id, name, desc, type, status, iconClass) {
    // 1. Set the Category ID in the hidden input
    const idInput = document.getElementById('editCatId');
    if (idInput) {
        idInput.value = id; 
    }

    // 2. Populate the text fields
    document.getElementById('editCatTitle').value = name || '';
    document.getElementById('editCatDesc').value = desc || '';
    
    const typeSelect = document.getElementById('editCatType');
    if (typeSelect) {
        typeSelect.value = type || 'parent';
    }

    const iconInput = document.getElementById('editCatIcon');
    if (iconInput) {
        iconInput.value = iconClass || '';
    }

    // 3. Set the status radio buttons
    const activeStatusStr = status ? status.toString().toLowerCase() : '0';
    if (activeStatusStr === 'active' || activeStatusStr === '1') {
        document.getElementById('catStatusActiveRadio').checked = true;
    } else {
        document.getElementById('catStatusInactiveRadio').checked = true;
    }

    // 4. Show the modal
    const modal = document.getElementById('editCategoryModal');
    if (modal) modal.style.display = 'flex';


 


}
// 6. CATEGORY LEVEL CHIP SELECTION
function handleCatTypeChange(radio) {
    document.querySelectorAll('.role-radio-card').forEach(card => card.classList.remove('active'));
    if (radio.checked) {
        radio.closest('.role-radio-card').classList.add('active');
    }
}

// Form Submit Handler
function handleCategoryFormSubmit(event, modalId) {
    event.preventDefault();
    closeModal(modalId);
    alert('Category changes saved successfully!');
}







//    view model
    function openViewCategoryModal(title, status, date, description) {
       
        document.getElementById('viewCatName').innerText = title;
        document.getElementById('viewCatCreated').innerText = date;
        
   
        document.getElementById('viewCatDesc').innerText = description ? description : 'No description available.';

       
        let statusBadge = document.getElementById('viewCatStatusBadge');
        statusBadge.innerText = status;
        if(status === 'Active') {
            statusBadge.className = 'pill-glow status-active';
            statusBadge.style.backgroundColor = '#10b981'; 
        } else {
            statusBadge.className = 'pill-glow status-inactive';
            statusBadge.style.backgroundColor = '#fee2e2'; 
        }

 
        document.getElementById('viewCategoryModal').style.display = 'flex';
    }

    
    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }
