// Contact Modal Logic & Project Inquiry Submission (Sohail GFX)
(function(){
  var modal = document.getElementById('contactModal');
  var closeBtn = document.getElementById('closeContactModal');
  var form = document.getElementById('projectContactForm');
  var statusDiv = document.getElementById('cStatus');
  var submitBtn = document.getElementById('cSubmitBtn');
  var isSubmitting = false;

  if (!modal || !form) return;

  function openModal(e){
    if(e) e.preventDefault();
    modal.classList.add('active');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    var firstInput = document.getElementById('c_name');
    if(firstInput) setTimeout(function(){ firstInput.focus(); }, 150);
  }

  function closeModal(){
    if(isSubmitting) return;
    modal.classList.remove('active');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  // Bind all trigger buttons for hire me / contact
  document.querySelectorAll('a, button').forEach(function(btn){
    var href = btn.getAttribute('href') || '';
    var txt = (btn.textContent || '').trim().toLowerCase();
    if(btn.classList.contains('btn-open-project') || href === '#contactModal' || href === '#contact' || txt.includes('hire me') || txt.includes('start a project')){
      if(!href.includes('fiverr.com') && !href.includes('order')){
        btn.addEventListener('click', openModal);
      }
    }
  });

  if(closeBtn) closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', function(e){
    if(e.target === modal) closeModal();
  });
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape' && modal.classList.contains('active')) closeModal();
  });

  // Clear field highlight & error state on typing
  ['c_name', 'c_email', 'c_phone', 'c_requirements', 'c_message'].forEach(function(id){
    var el = document.getElementById(id);
    if(el){
      el.addEventListener('input', function(){
        this.style.borderColor = '';
        if(statusDiv && statusDiv.classList.contains('error')){
          statusDiv.innerHTML = '';
          statusDiv.className = 'c-status';
        }
      });
    }
  });

  // AJAX Submission collecting all fields and verifying genuine email delivery
  form.addEventListener('submit', function(e){
    e.preventDefault();
    if(isSubmitting) return;

    var nameInput         = document.getElementById('c_name');
    var emailInput        = document.getElementById('c_email');
    var phoneInput        = document.getElementById('c_phone');
    var serviceInput      = document.getElementById('c_service');
    var budgetInput       = document.getElementById('c_budget');
    var requirementsInput = document.getElementById('c_requirements');
    var messageInput      = document.getElementById('c_message');

    var name                    = nameInput ? nameInput.value.trim() : '';
    var email                   = emailInput ? emailInput.value.trim() : '';
    var phone                   = phoneInput ? phoneInput.value.trim() : '';
    var service                 = serviceInput ? serviceInput.value : 'Logo Design';
    var budget                  = budgetInput ? budgetInput.value : '$150 – $350';
    var additional_requirements = requirementsInput ? requirementsInput.value.trim() : '';
    var message                 = messageInput ? messageInput.value.trim() : '';

    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    if(!name || name.length < 2){
      showError(nameInput, 'Please enter your full name (at least 2 characters).');
      return;
    }
    if(!email || !emailRegex.test(email)){
      showError(emailInput, 'Please enter a valid email address format (e.g. name@example.com).');
      return;
    }
    if(!service){
      showError(serviceInput, 'Please select a design service.');
      return;
    }
    if(!message || message.length < 5){
      showError(messageInput, 'Please describe your project requirements (at least 5 characters).');
      return;
    }

    function showError(inputEl, msg){
      if(inputEl){
        inputEl.style.borderColor = '#dc2626';
        inputEl.focus();
      }
      statusDiv.className = 'c-status error';
      statusDiv.innerHTML = '<span style="display:inline-flex;align-items:center;gap:6px;background:#fef2f2;color:#b91c1c;padding:8px 14px;border-radius:10px;border:1px solid #fecaca;font-size:13px;font-weight:600;">⚠️ ' + escapeHtml(msg) + '</span>';
    }

    // Lock UI to prevent duplicate submissions
    isSubmitting = true;
    submitBtn.disabled = true;
    var originalBtnText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span>⏳ Sending Project Inquiry...</span>';
    statusDiv.className = 'c-status';
    statusDiv.innerHTML = '<span style="color:#666;font-size:12.5px;">Submitting your project inquiry...</span>';

    var payload = {
      name: name,
      email: email,
      phone: phone,
      service: service,
      budget: budget,
      additional_requirements: additional_requirements,
      message: message
    };

    fetch('api/contact.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    })
    .then(function(res){
      return res.json().then(function(json){
        return { ok: res.ok, status: res.status, data: json };
      }).catch(function(){
        return { ok: res.ok, status: res.status, data: null };
      });
    })
    .then(function(result){
      isSubmitting = false;
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalBtnText;

      var resData = result.data || {};

      if(result.ok && resData.success && resData.email_delivered){
        // Confirmed email service delivery
        statusDiv.className = 'c-status success';
        statusDiv.innerHTML =
          '<div style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:14px;padding:16px;text-align:left;margin-top:12px;box-shadow:0 4px 14px rgba(22,101,52,0.06);">' +
            '<div style="display:flex;align-items:center;gap:8px;font-weight:700;color:#166534;font-size:14.5px;">' +
              '<span style="background:#22c55e;color:#fff;width:22px;height:22px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:12px;">✓</span>' +
              'Project Inquiry Sent Successfully!' +
            '</div>' +
            '<p style="margin:8px 0 0;font-size:13px;color:#15803d;line-height:1.5;">' +
              'Thank you, <strong>' + escapeHtml(name) + '</strong>! Your inquiry for <strong>' + escapeHtml(service) + '</strong> has been delivered to <strong>msohailgfx@gmail.com</strong>. We will reply to <strong>' + escapeHtml(email) + '</strong> shortly.' +
            '</p>' +
          '</div>';

        form.reset();

        setTimeout(function(){
          closeModal();
          setTimeout(function(){ statusDiv.innerHTML = ''; }, 400);
        }, 5000);

      } else if(resData.needs_activation){
        // Honest warning when FormSubmit still needs one-time owner activation
        statusDiv.className = 'c-status error';
        statusDiv.innerHTML =
          '<div style="background:#fefce8;border:1.5px solid #fde047;border-radius:14px;padding:16px;text-align:left;margin-top:12px;box-shadow:0 4px 14px rgba(161,98,7,0.08);">' +
            '<div style="display:flex;align-items:center;gap:8px;font-weight:700;color:#854d0e;font-size:14.5px;">' +
              '<span>⚠️</span>' +
              'FormSubmit Activation Required' +
            '</div>' +
            '<p style="margin:8px 0 0;font-size:13px;color:#713f12;line-height:1.5;">' +
              escapeHtml(resData.error || 'FormSubmit requires clicking "Activate Form" in msohailgfx@gmail.com before project details can be delivered.') +
            '</p>' +
          '</div>';

      } else {
        // Genuine delivery failure
        var errMsg = resData.error || 'Email delivery failed. Please check your connection and try again.';
        statusDiv.className = 'c-status error';
        statusDiv.innerHTML = '<span style="display:inline-flex;align-items:center;gap:6px;background:#fef2f2;color:#b91c1c;padding:10px 14px;border-radius:10px;border:1px solid #fecaca;font-size:13px;font-weight:600;text-align:left;line-height:1.4;">⚠️ ' + escapeHtml(errMsg) + '</span>';
      }
    })
    .catch(function(){
      isSubmitting = false;
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalBtnText;
      statusDiv.className = 'c-status error';
      statusDiv.innerHTML = '<span style="display:inline-flex;align-items:center;gap:6px;background:#fef2f2;color:#b91c1c;padding:8px 14px;border-radius:10px;border:1px solid #fecaca;font-size:13px;font-weight:600;">⚠️ Network error: Could not reach the server. Please check your connection.</span>';
    });
  });

  function escapeHtml(str){
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
  }
})();
