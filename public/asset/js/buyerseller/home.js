/**
 * AuctionEra - Global Script
 * Features: 4-Slot Image Uploads, Real-time Live Catalog Sync, Dual Date/Time Timeline Validation,
 * Live Auction Countdowns, and Interactive Bidding Modal.
 */

// Image file state stores
const uploadedImages = {
  main: null,
  gal1: null,
  gal2: null,
  gal3: null
};

document.addEventListener('DOMContentLoaded', function () {
  // Initialize Studio default datetime (+7 days)
  initializeDefaultSchedule();

  // Setup input live-listeners
  setupStudioLiveSync();

  // Initial Review Calculations
  updateReviewSummary();

  // Initialize Live Countdown Timers
  initCountdowns();

  // Favorite Heart Buttons
  initFavoriteButtons();
});

// ================= 1. IMAGE UPLOAD & PREVIEW SYSTEM =================
function triggerFileInput(inputId) {
  document.getElementById(inputId).click();
}

function handleImageSelect(event, slot) {
  const file = event.target.files ? event.target.files[0] : null;
  if (!file) return;

  if (file.size > 5 * 1024 * 1024) {
    alert('File size exceeds the 5MB limit. Please upload a smaller image.');
    return;
  }

  const reader = new FileReader();
  reader.onload = function (e) {
    const dataUrl = e.target.result;
    uploadedImages[slot] = { file: file, dataUrl: dataUrl };

    // Swap empty dropzone with preview thumbnail
    document.getElementById(`dropzone-${slot}`).classList.add('d-none');
    const previewWrap = document.getElementById(`previewWrap-${slot}`);
    previewWrap.classList.remove('d-none');
    document.getElementById(`img-${slot}`).src = dataUrl;

    // Display formatted file size
    const sizeInMb = (file.size / (1024 * 1024)).toFixed(2);
    document.getElementById(`filesize-${slot}`).textContent = `${sizeInMb} MB`;
    document.getElementById(`status-${slot}`).textContent = 'Attached';
    document.getElementById(`status-${slot}`).classList.add('text-success', 'fw-semibold');

    // If main image, update live catalog cover
    if (slot === 'main') {
      document.getElementById('livePreviewThumb').src = dataUrl;
    }

    updateImageCounters();
    updateReviewSummary();
  };

  reader.readAsDataURL(file);
}

function removeImage(slot) {
  uploadedImages[slot] = null;
  const inputEl = document.getElementById(`input-${slot}`);
  if (inputEl) inputEl.value = '';

  document.getElementById(`previewWrap-${slot}`).classList.add('d-none');
  document.getElementById(`dropzone-${slot}`).classList.remove('d-none');
  document.getElementById(`img-${slot}`).src = '';

  const statusEl = document.getElementById(`status-${slot}`);
  statusEl.textContent = slot === 'main' ? 'Required' : 'Optional';
  statusEl.classList.remove('text-success', 'fw-semibold');

  if (slot === 'main') {
    document.getElementById('livePreviewThumb').src = 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?q=80&w=988&auto=format&fit=crop';
  }

  updateImageCounters();
  updateReviewSummary();
}

function updateImageCounters() {
  let count = 0;
  if (uploadedImages.main) count++;
  if (uploadedImages.gal1) count++;
  if (uploadedImages.gal2) count++;
  if (uploadedImages.gal3) count++;

  document.getElementById('uploadedCountText').textContent = `${count} of 4`;
  document.getElementById('revImages').textContent = `${uploadedImages.main ? '1 Cover' : '0 Cover'} / ${count - (uploadedImages.main ? 1 : 0)} Gallery`;
}

// Drag & Drop event bindings
['main', 'gal1', 'gal2', 'gal3'].forEach(slot => {
  const card = document.getElementById(`slotCard-${slot}`);
  if (!card) return;

  ['dragenter', 'dragover'].forEach(eventName => {
    card.addEventListener(eventName, (e) => {
      e.preventDefault();
      e.stopPropagation();
      card.style.borderColor = 'var(--primary-teal)';
      card.style.backgroundColor = 'var(--teal-light)';
    });
  });

  ['dragleave', 'drop'].forEach(eventName => {
    card.addEventListener(eventName, (e) => {
      e.preventDefault();
      e.stopPropagation();
      card.style.borderColor = '';
      card.style.backgroundColor = '';
    });
  });

  card.addEventListener('drop', (e) => {
    const files = e.dataTransfer.files;
    if (files.length > 0) {
      handleImageSelect({ target: { files: files } }, slot);
    }
  });
});

// ================= 2. LIVE STUDIO SYNC & TIMELINE VALIDATION =================
function setupStudioLiveSync() {
  const prodName = document.getElementById('prodName');
  const prodCategory = document.getElementById('prodCategory');
  const prodCondition = document.getElementById('prodCondition');
  const prodStartPrice = document.getElementById('prodStartPrice');
  const prodLocation = document.getElementById('prodLocation');

  prodName.addEventListener('input', (e) => {
    const val = e.target.value.trim();
    document.getElementById('livePreviewTitle').textContent = val || '1958 Rolex Submariner Ref. 5510';
    document.getElementById('revTitle').textContent = val || 'Untitled Product';
    document.getElementById('titleCharCount').textContent = e.target.value.length;
  });

  prodCategory.addEventListener('change', (e) => {
    document.getElementById('livePreviewCategory').textContent = e.target.value;
    document.getElementById('revCategory').textContent = e.target.value;
  });

  prodCondition.addEventListener('change', (e) => {
    const condition = e.target.value.split('(')[0].trim();
    document.getElementById('livePreviewCondition').textContent = condition;
  });

  prodStartPrice.addEventListener('input', (e) => {
    const val = Number(e.target.value);
    const formatted = val > 0 ? '$' + val.toLocaleString() : '$0';
    document.getElementById('livePreviewPrice').textContent = formatted;
    document.getElementById('revPrice').textContent = formatted;
  });

  prodLocation.addEventListener('input', (e) => {
    document.getElementById('livePreviewLocation').textContent = e.target.value.trim() || 'Geneva, Switzerland';
  });

  // Schedule pickers
  document.getElementById('startDate').addEventListener('change', validateAndUpdateSchedule);
  document.getElementById('startTime').addEventListener('change', validateAndUpdateSchedule);
  document.getElementById('endDate').addEventListener('change', validateAndUpdateSchedule);
  document.getElementById('endTime').addEventListener('change', validateAndUpdateSchedule);
}

function initializeDefaultSchedule() {
  const now = new Date();
  const nextHour = new Date(now.getTime() + 60 * 60 * 1000);
  const endDefault = new Date(nextHour.getTime() + 7 * 24 * 60 * 60 * 1000);

  document.getElementById('startDate').value = formatDateForInput(nextHour);
  document.getElementById('startTime').value = formatTimeForInput(nextHour);

  document.getElementById('endDate').value = formatDateForInput(endDefault);
  document.getElementById('endTime').value = formatTimeForInput(endDefault);

  validateAndUpdateSchedule();
}

function setStartToNow() {
  const now = new Date();
  document.getElementById('startDate').value = formatDateForInput(now);
  document.getElementById('startTime').value = formatTimeForInput(now);
  applyPresetDuration(7);
}

function applyPresetDuration(days) {
  document.querySelectorAll('.duration-presets button').forEach(b => b.classList.remove('active-preset', 'btn-teal-subtle'));
  if (event && event.target) {
    event.target.classList.add('active-preset', 'btn-teal-subtle');
  }

  const startDateVal = document.getElementById('startDate').value;
  const startTimeVal = document.getElementById('startTime').value;

  if (!startDateVal || !startTimeVal) return;

  const startDt = new Date(`${startDateVal}T${startTimeVal}`);
  const endDt = new Date(startDt.getTime() + days * 24 * 60 * 60 * 1000);

  document.getElementById('endDate').value = formatDateForInput(endDt);
  document.getElementById('endTime').value = formatTimeForInput(endDt);

  validateAndUpdateSchedule();
}

function validateAndUpdateSchedule() {
  const sDate = document.getElementById('startDate').value;
  const sTime = document.getElementById('startTime').value;
  const eDate = document.getElementById('endDate').value;
  const eTime = document.getElementById('endTime').value;

  const alertBox = document.getElementById('scheduleAlert');
  const alertMsg = document.getElementById('scheduleAlertMsg');
  const submitBtn = document.getElementById('btnSubmitAuction');
  const endCard = document.getElementById('cardEndSchedule');

  if (!sDate || !sTime || !eDate || !eTime) return;

  const start = new Date(`${sDate}T${sTime}`);
  const end = new Date(`${eDate}T${eTime}`);

  if (end <= start) {
    alertBox.classList.remove('d-none');
    alertMsg.textContent = 'Invalid Schedule: The Auction End date & time must occur after the Start date & time.';
    endCard.classList.add('input-error');
    submitBtn.disabled = true;
    document.getElementById('revEnd').textContent = 'Invalid End Date';
    document.getElementById('revEnd').classList.add('text-danger');
    return;
  }

  alertBox.classList.add('d-none');
  endCard.classList.remove('input-error');
  submitBtn.disabled = false;
  document.getElementById('revEnd').classList.remove('text-danger');

  const optDate = { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' };
  const formattedStart = start.toLocaleDateString('en-US', optDate);
  const formattedEnd = end.toLocaleDateString('en-US', optDate);

  document.getElementById('displayStartFormatted').textContent = formattedStart;
  document.getElementById('displayEndFormatted').textContent = formattedEnd;
  document.getElementById('revStart').textContent = formattedStart;
  document.getElementById('revEnd').textContent = formattedEnd;

  const diffMs = end - start;
  const totalHours = Math.round(diffMs / (1000 * 60 * 60));
  const days = Math.floor(totalHours / 24);
  const remHours = totalHours % 24;

  const durationStr = `${totalHours} Hours (${days}d ${remHours}h)`;
  document.getElementById('revDuration').textContent = durationStr;
  document.getElementById('durationBadgeText').textContent = `Duration: ${days}d ${remHours}h`;
  document.getElementById('previewCountdownText').textContent = `${days}d : ${String(remHours).padStart(2, '0')}h : 00m`;
}

function updateReviewSummary() {
  const title = document.getElementById('prodName').value.trim();
  const category = document.getElementById('prodCategory').value;
  const price = Number(document.getElementById('prodStartPrice').value);

  if (title) document.getElementById('revTitle').textContent = title;
  if (category) document.getElementById('revCategory').textContent = category;
  if (price > 0) document.getElementById('revPrice').textContent = '$' + price.toLocaleString();
}

function formatDateForInput(date) {
  const y = date.getFullYear();
  const m = String(date.getMonth() + 1).padStart(2, '0');
  const d = String(date.getDate()).padStart(2, '0');
  return `${y}-${m}-${d}`;
}

function formatTimeForInput(date) {
  const h = String(date.getHours()).padStart(2, '0');
  const min = String(date.getMinutes()).padStart(2, '0');
  return `${h}:${min}`;
}

function submitAuction() {
  if (!uploadedImages.main) {
    alert('Please upload the "Main Image" cover before launching the auction.');
    document.getElementById('slotCard-main').scrollIntoView({ behavior: 'smooth' });
    return;
  }

  const title = document.getElementById('prodName').value.trim();
  const price = document.getElementById('prodStartPrice').value;

  alert(`🎉 Auction Successfully Created!\n\nLot: "${title}"\nStarting Bid: $${Number(price).toLocaleString()}\nStatus: Verified and queued for launch.`);
}

function saveDraft() {
  alert('💾 Draft saved successfully to your local browser storage.');
}

function resetFormWithConfirmation() {
  if (confirm('Are you sure you want to reset all product details and images?')) {
    document.getElementById('auctionForm').reset();
    ['main', 'gal1', 'gal2', 'gal3'].forEach(slot => removeImage(slot));
    initializeDefaultSchedule();
    updateReviewSummary();
  }
}

// ================= 3. COUNTDOWNS & BID MODAL =================
function initCountdowns() {
  const countdownElements = document.querySelectorAll('.countdown');

  setInterval(() => {
    countdownElements.forEach((el) => {
      let totalSeconds = parseInt(el.getAttribute('data-time'), 10);
      if (totalSeconds > 0) {
        totalSeconds -= 1;
        el.setAttribute('data-time', totalSeconds);

        const hrs = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
        const mins = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
        const secs = String(totalSeconds % 60).padStart(2, '0');

        el.textContent = `${hrs}h : ${mins}m : ${secs}s`;
      } else {
        el.textContent = 'LOT CLOSED';
        el.classList.add('text-danger');
      }
    });
  }, 1000);
}

function initFavoriteButtons() {
  document.querySelectorAll('.fav-btn').forEach((btn) => {
    btn.addEventListener('click', function () {
      const icon = this.querySelector('i');
      if (icon.classList.contains('bi-heart')) {
        icon.classList.remove('bi-heart');
        icon.classList.add('bi-heart-fill', 'text-danger');
      } else {
        icon.classList.remove('bi-heart-fill', 'text-danger');
        icon.classList.add('bi-heart');
      }
    });
  });
}

let activeBidItem = '';
let activeCurrentPrice = 0;

function openBidModal(lotName, currentBidText) {
  activeBidItem = lotName;
  activeCurrentPrice = parseInt(currentBidText.replace(/[^0-9]/g, ''), 10) || 0;

  document.getElementById('bidModalItem').textContent = lotName;
  document.getElementById('bidModalCurrent').textContent = currentBidText;

  const minBid = activeCurrentPrice + 5000;
  const userBidInput = document.getElementById('userBidAmount');
  userBidInput.value = minBid;
  userBidInput.min = minBid;

  const modal = new bootstrap.Modal(document.getElementById('bidModal'));
  modal.show();
}

function confirmBid() {
  const userBidInput = document.getElementById('userBidAmount');
  const bidVal = parseInt(userBidInput.value, 10);

  if (!bidVal || bidVal <= activeCurrentPrice) {
    alert(`Your bid must be higher than current bid ($${activeCurrentPrice.toLocaleString()}).`);
    return;
  }

  alert(`🎉 Success! Your bid of $${bidVal.toLocaleString()} has been placed via escrow for "${activeBidItem}".`);

  const modalEl = document.getElementById('bidModal');
  const modalInstance = bootstrap.Modal.getInstance(modalEl);
  if (modalInstance) modalInstance.hide();
}