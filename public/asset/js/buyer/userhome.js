/**
 * AuctionEra Homepage Interactive Scripts
 * Handles:
 * - Synchronized live countdown clocks
 * - Category tab filtering
 * - Like/Wishlist button state toggle
 * - Interactive bidding modal with dynamic incremental updates
 * - Live Toast notifications
 */

document.addEventListener('DOMContentLoaded', () => {

  // 1. Synchronized Countdown Clocks
  const timers = document.querySelectorAll('.countdown-timer');

  const updateTimers = () => {
    timers.forEach(timer => {
      let secondsLeft = parseInt(timer.getAttribute('data-seconds'), 10);

      if (isNaN(secondsLeft) || secondsLeft <= 0) {
        timer.textContent = "Auction Ended";
        return;
      }

      secondsLeft -= 1;
      timer.setAttribute('data-seconds', secondsLeft);

      const days = Math.floor(secondsLeft / 86400);
      const hours = Math.floor((secondsLeft % 86400) / 3600);
      const minutes = Math.floor((secondsLeft % 3600) / 60);
      const seconds = secondsLeft % 60;

      const pad = (n) => String(n).padStart(2, '0');

      if (days > 0) {
        timer.textContent = `${days}d ${pad(hours)}h ${pad(minutes)}m`;
      } else {
        timer.textContent = `${pad(hours)}h ${pad(minutes)}m ${pad(seconds)}s`;
      }
    });
  };

  // Run immediately and every second
  updateTimers();
  setInterval(updateTimers, 1000);

  // 2. Featured Category Filter Tabs
  const filterBtns = document.querySelectorAll('.filter-btn');
  const featuredItems = document.querySelectorAll('.featured-item');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filterValue = btn.getAttribute('data-filter');

      featuredItems.forEach(item => {
        if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
          item.classList.remove('d-none');
        } else {
          item.classList.add('d-none');
        }
      });
    });
  });

  // 3. Heart / Wishlist Toggle
  document.querySelectorAll('.btn-like').forEach(button => {
    button.addEventListener('click', (e) => {
      e.preventDefault();
      button.classList.toggle('active');
      const icon = button.querySelector('i');
      if (button.classList.contains('active')) {
        icon.classList.remove('fa-regular');
        icon.classList.add('fa-solid');
        showToast("Item added to your watchlist!");
      } else {
        icon.classList.remove('fa-solid');
        icon.classList.add('fa-regular');
        showToast("Item removed from your watchlist.");
      }
    });
  });

  // 4. Modal and Quick-Bid Logic
  const bidModalElement = document.getElementById('bidModal');
  const bidModal = new bootstrap.Modal(bidModalElement);
  
  const modalLotNumber = document.getElementById('modalLotNumber');
  const modalItemTitle = document.getElementById('modalItemTitle');
  const modalCurrentBid = document.getElementById('modalCurrentBid');
  const modalMinBid = document.getElementById('modalMinBid');
  const bidAmountInput = document.getElementById('bidAmountInput');
  const bidForm = document.getElementById('bidForm');
  const bidValidationText = document.getElementById('bidValidationText');

  let currentTargetBtn = null;
  let currentBidValue = 0;

  // Formatting utility
  const formatCurrency = (amount) => {
    return '$' + Number(amount).toLocaleString('en-US');
  };

  // Open Bid Modal Trigger
  document.querySelectorAll('.open-bid-modal').forEach(btn => {
    btn.addEventListener('click', () => {
      currentTargetBtn = btn;
      const lot = btn.getAttribute('data-lot') || 'Lot #---';
      const title = btn.getAttribute('data-title') || 'Featured Item';
      currentBidValue = parseFloat(btn.getAttribute('data-current')) || 0;
      const minBidValue = currentBidValue + 500;

      modalLotNumber.textContent = lot;
      modalItemTitle.textContent = title;
      modalCurrentBid.textContent = formatCurrency(currentBidValue);
      modalMinBid.textContent = formatCurrency(minBidValue);

      bidAmountInput.value = minBidValue;
      bidAmountInput.min = minBidValue;
      bidValidationText.textContent = `Must be at least ${formatCurrency(minBidValue)}`;

      bidModal.show();
    });
  });

  // Incremental Quick Bid Buttons
  document.querySelectorAll('.increment-btn').forEach(incBtn => {
    incBtn.addEventListener('click', () => {
      const increment = parseFloat(incBtn.getAttribute('data-inc'));
      const val = parseFloat(bidAmountInput.value) || currentBidValue;
      bidAmountInput.value = val + increment;
    });
  });

  // Bid Form Submit
  bidForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const enteredBid = parseFloat(bidAmountInput.value);

    if (enteredBid <= currentBidValue) {
      alert(`Your bid must be greater than ${formatCurrency(currentBidValue)}`);
      return;
    }

    // Update the card on the page if button exists
    if (currentTargetBtn) {
      currentTargetBtn.setAttribute('data-current', enteredBid);
      const card = currentTargetBtn.closest('.ae-auction-card, .ae-spotlight-card');
      if (card) {
        const bidDisplay = card.querySelector('.card-bid, .text-teal.h4');
        if (bidDisplay) {
          bidDisplay.textContent = formatCurrency(enteredBid);
        }
      }
    }

    bidModal.hide();
    bidForm.reset();
    showToast(`Success! You placed a leading bid of ${formatCurrency(enteredBid)}.`);
  });

  // 5. Hero Search Form Handler
  const heroSearch = document.getElementById('heroSearchForm');
  if (heroSearch) {
    heroSearch.addEventListener('submit', (e) => {
      e.preventDefault();
      const term = document.getElementById('searchInput').value.trim();
      const cat = document.getElementById('searchCategory').value;
      if (term) {
        showToast(`Searching for "${term}" in ${cat}...`);
      } else {
        showToast(`Showing all auctions for category: ${cat}`);
      }
    });
  }

  // 6. Request Valuation Click
  const requestValuationBtn = document.getElementById('requestValuationBtn');
  if (requestValuationBtn) {
    requestValuationBtn.addEventListener('click', () => {
      showToast("Appraisal request modal opened. Specialists will contact you within 24h.");
    });
  }

  // Toast Trigger Helper
  function showToast(message) {
    const toastEl = document.getElementById('aeToast');
    const toastMessage = document.getElementById('toastMessage');
    if (toastEl && toastMessage) {
      toastMessage.textContent = message;
      const toastInstance = new bootstrap.Toast(toastEl, { delay: 4000 });
      toastInstance.show();
    }
  }

});