// =============================================================
// Sohail GFX - Streamlined Dual-Mode Checkout & Verification
// =============================================================

function copyDirectText(text, btn) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(text).then(function() {
      var orig = btn.textContent;
      btn.textContent = '✓ Copied!';
      btn.style.background = '#15803d';
      btn.style.color = '#fff';
      setTimeout(function() {
        btn.textContent = orig;
        btn.style.background = '';
        btn.style.color = '';
      }, 1800);
    });
  } else {
    var ta = document.createElement('textarea');
    ta.value = text;
    document.body.appendChild(ta);
    ta.select();
    document.execCommand('copy');
    document.body.removeChild(ta);
    var orig = btn.textContent;
    btn.textContent = '✓ Copied!';
    setTimeout(function() { btn.textContent = orig; }, 1800);
  }
}

function switchPaymentMode(mode) {
  var modeInput = document.getElementById('selectedPaymentMode');
  var tabMobile = document.getElementById('tabMobileBtn');
  var tabCard = document.getElementById('tabCardBtn');
  var paneMobile = document.getElementById('paneMobile');
  var paneCard = document.getElementById('paneCard');
  var sumMethod = document.getElementById('sumMethod');

  if (modeInput) modeInput.value = mode;

  if (mode === 'card') {
    if (tabMobile) tabMobile.classList.remove('active');
    if (tabCard) tabCard.classList.add('active');
    if (paneMobile) paneMobile.classList.remove('active');
    if (paneCard) paneCard.classList.add('active');
    if (sumMethod) sumMethod.textContent = 'Credit / Debit Card';
  } else {
    if (tabCard) tabCard.classList.remove('active');
    if (tabMobile) tabMobile.classList.add('active');
    if (paneCard) paneCard.classList.remove('active');
    if (paneMobile) paneMobile.classList.add('active');
    if (sumMethod) sumMethod.textContent = 'JazzCash / Easypaisa';
  }
}

function formatCardNumber(input) {
  var v = input.value.replace(/\D/g, '').slice(0, 16);
  var matches = v.match(/\d{4,16}/g);
  var match = matches && matches[0] || '';
  var parts = [];
  for (var i = 0, len = match.length; i < len; i += 4) {
    parts.push(match.substring(i, i + 4));
  }
  if (parts.length) {
    input.value = parts.join(' ');
  } else {
    input.value = v;
  }
}

function formatExpiry(input) {
  var v = input.value.replace(/\D/g, '').slice(0, 4);
  if (v.length >= 2) {
    input.value = v.slice(0, 2) + '/' + v.slice(2);
  } else {
    input.value = v;
  }
}

function syncServiceSelection(selectElem) {
  var opt = selectElem.options[selectElem.selectedIndex];
  var serviceName = selectElem.value;
  var price = opt.getAttribute('data-price') || 'Rs. 3,500';
  var duration = opt.getAttribute('data-duration') || '2 – 3 Days';

  var sumServiceName = document.getElementById('sumServiceName');
  var sumPrice = document.getElementById('sumPrice');
  var sumDuration = document.getElementById('sumDuration');
  var sumTotal = document.getElementById('sumTotal');
  var amountInput = document.getElementById('ord_amount');

  if (sumServiceName) sumServiceName.textContent = serviceName;
  if (sumPrice) sumPrice.textContent = price;
  if (sumDuration) sumDuration.textContent = duration;
  if (amountInput) amountInput.value = price;
  if (sumTotal) sumTotal.textContent = price;
}

function syncCustomAmount(val) {
  var sumTotal = document.getElementById('sumTotal');
  var sumPrice = document.getElementById('sumPrice');
  var displayVal = val.trim() ? val.trim() : 'Rs. 0';
  if (sumTotal) sumTotal.textContent = displayVal;
  if (sumPrice) sumPrice.textContent = displayVal;
}

document.addEventListener('DOMContentLoaded', function() {
  var form = document.getElementById('orderBookingForm') || document.getElementById('cleanOrderForm') || document.getElementById('customerOrderForm');
  var submitBtn = document.getElementById('orderSubmitBtn') || document.getElementById('cleanSubmitBtn');
  var statusDiv = document.getElementById('orderStatusMsg') || document.getElementById('cleanOrderStatus');
  var successModal = document.getElementById('orderSuccessModal');
  var successOrderNum = document.getElementById('successOrderNum');
  var waConfirmBtn = document.getElementById('waConfirmBtn');
  var closeSuccessBtn = document.getElementById('closeSuccessModalBtn');

  if (closeSuccessBtn && successModal) {
    closeSuccessBtn.addEventListener('click', function() {
      successModal.classList.remove('active');
    });
  }

  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();

      var name = document.getElementById('ord_name') ? document.getElementById('ord_name').value.trim() : '';
      var email = document.getElementById('ord_email') ? document.getElementById('ord_email').value.trim() : '';
      var whatsapp = document.getElementById('ord_whatsapp') ? document.getElementById('ord_whatsapp').value.trim() : '';
      var service = document.getElementById('ord_service') ? document.getElementById('ord_service').value : '';
      var amount = document.getElementById('ord_amount') ? document.getElementById('ord_amount').value.trim() : '';
      var desc = document.getElementById('ord_desc') ? document.getElementById('ord_desc').value.trim() : '';

      if (!name || !email || !whatsapp || !service || !amount || !desc) {
        if (statusDiv) {
          statusDiv.innerHTML = '<div style="background:#fee2e2;border:1px solid #f87171;color:#991b1b;padding:12px 16px;border-radius:12px;font-size:13px;font-weight:600;">⚠️ Please fill in all required customer details (Name, Email, WhatsApp, Service, Budget, and Description).</div>';
        }
        return;
      }

      var formData = new FormData(form);

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '⏳ Submitting Order Details...';
      }
      if (statusDiv) statusDiv.innerHTML = '';

      fetch('api/order.php', {
        method: 'POST',
        body: formData
      })
      .then(function(res) { return res.json(); })
      .then(function(res) {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = 'Place Order &amp; Submit Request →';
        }

        if (res.success) {
          if (successOrderNum) successOrderNum.textContent = res.order_number;
          var waUrl = res.whatsapp_url || res.whatsapp_link;
          if (waConfirmBtn && waUrl) waConfirmBtn.href = waUrl;
          if (successModal) successModal.classList.add('active');

          if (statusDiv) {
            statusDiv.innerHTML = '<div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:14px 18px;border-radius:12px;font-size:14px;font-weight:600;">🎉 Order placed successfully! Tracking Number: <strong>' + res.order_number + '</strong>. Status: <em>' + (res.status || 'Submitted') + '</em>.</div>';
          }
          form.reset();
        } else {
          if (statusDiv) {
            statusDiv.innerHTML = '<div style="background:#fee2e2;border:1px solid #f87171;color:#991b1b;padding:12px 16px;border-radius:12px;font-size:13px;">❌ ' + (res.error || 'Failed to submit order. Please check all fields.') + '</div>';
          }
        }
      })
      .catch(function(err) {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = 'Place Order &amp; Submit Request →';
        }
        if (statusDiv) {
          statusDiv.innerHTML = '<div style="background:#fee2e2;border:1px solid #f87171;color:#991b1b;padding:12px 16px;border-radius:12px;font-size:13px;">❌ An unexpected network error occurred. Please contact via WhatsApp.</div>';
        }
      });
    });
  }
});
