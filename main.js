// --- Component 1 ---
(function(){
 var lb=document.getElementById('lb'),img=document.getElementById('lbImg'),T=document.getElementById('lbT'),N=document.getElementById('lbN'),C=document.getElementById('lbC'),list=[],cur=0,opener=null;
 function show(i){cur=(i+list.length)%list.length;var c=list[cur];img.src=c.querySelector('img').src;img.alt=c.dataset.title;T.textContent=c.dataset.title;N.textContent=c.dataset.note;C.textContent=c.dataset.kind+' by Sohail GFX · '+c.dataset.tag+' · '+(cur+1)+' / '+list.length;}
 function open(l,i,from){list=l;opener=from;show(i);lb.hidden=false;document.body.style.overflow='hidden';lb.querySelector('.x').focus();}
 function close(){lb.hidden=true;document.body.style.overflow='';if(opener)opener.focus();}
 var work=[].slice.call(document.querySelectorAll('.card'));
 work.forEach(function(c,i){c.addEventListener('click',function(){open(work,i,c);});});
 var logos=[].slice.call(document.querySelectorAll('.lg'));
 logos.forEach(function(c){c.addEventListener('click',function(){var v=logos.filter(function(x){return !x.hidden;});open(v,v.indexOf(c),c);});});
 var tabs=[].slice.call(document.querySelectorAll('.lt button')),rail=document.getElementById('rail');
 tabs.forEach(function(b){b.addEventListener('click',function(){tabs.forEach(function(x){x.setAttribute('aria-selected',x===b);});logos.forEach(function(x){x.hidden=!(b.dataset.f==='all'||x.dataset.cat===b.dataset.f);});rail.scrollLeft=0;});});
 document.getElementById('rp').onclick=function(){rail.scrollBy({left:-rail.clientWidth*.8,behavior:'smooth'});};
 document.getElementById('rn').onclick=function(){rail.scrollBy({left:rail.clientWidth*.8,behavior:'smooth'});};
 lb.querySelector('.x').addEventListener('click',close);
 lb.querySelector('.prev').addEventListener('click',function(){show(cur-1);});
 lb.querySelector('.next').addEventListener('click',function(){show(cur+1);});
 lb.addEventListener('click',function(e){if(e.target===lb)close();});
 document.addEventListener('keydown',function(e){if(lb.hidden)return;if(e.key==='Escape')close();else if(e.key==='ArrowLeft')show(cur-1);else if(e.key==='ArrowRight')show(cur+1);});
})();

// --- Component 2 ---
(function(){
 var links=[].slice.call(document.querySelectorAll('.tabs a'));
 function set(id){links.forEach(function(a){var on=a.dataset.s===id;a.classList.toggle('on',on);if(on)a.setAttribute('aria-current','page');else a.removeAttribute('aria-current');});}
 links.forEach(function(a){a.addEventListener('click',function(){set(a.dataset.s);});});
 if('IntersectionObserver' in window){
  var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting)set(e.target.id);});},{rootMargin:'-45% 0px -50% 0px'});
  links.forEach(function(a){var s=document.getElementById(a.dataset.s);if(s)io.observe(s);});
 }
})();

// --- Component 3 ---
(function(){
 var ns=[].slice.call(document.querySelectorAll('.n'));
 if(window.matchMedia('(prefers-reduced-motion:reduce)').matches||!('IntersectionObserver' in window))return;
 ns.forEach(function(n){n.textContent='0';});
 function run(n){var to=+n.dataset.to,s=null,d=1800;function f(t){if(s===null)s=t;var p=Math.min((t-s)/d,1),e=1-Math.pow(1-p,3);n.textContent=Math.round(to*e);if(p<1)requestAnimationFrame(f);}requestAnimationFrame(f);}
 var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){ns.forEach(run);io.disconnect();}});},{threshold:.6});
 io.observe(document.querySelector('.strip .row'));
})();

// --- Component 4 ---
(function(){
 var r=document.getElementById('rr');
 document.getElementById('rrp').onclick=function(){r.scrollBy({left:-r.clientWidth*.8,behavior:'smooth'});};
 document.getElementById('rrn').onclick=function(){r.scrollBy({left:r.clientWidth*.8,behavior:'smooth'});};
 var f=document.getElementById('sf'),em=document.getElementById('em'),m=document.getElementById('sm');
 f.addEventListener('submit',function(e){
  e.preventDefault();
  if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(em.value)){m.style.color='#b3382c';m.textContent='Please enter a valid email.';return;}
  var u=f.dataset.endpoint;
  if(u){fetch(u,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({email:em.value})}).catch(function(){});}
  m.style.color='#2f7a5b';m.textContent='Thanks! You’re on the list.';f.reset();
 });
})();

// --- Component 5 ---
document.querySelectorAll('.rv .more').forEach(function(b){b.addEventListener('click',function(){var p=b.previousElementSibling,o=p.classList.toggle('open');b.textContent=o?'Show less':'Read more';b.setAttribute('aria-expanded',o);});});

// --- Component 6 ---
(function(){
 var b=document.getElementById('va'),g=document.getElementById('sg');
 b.addEventListener('click',function(){
  var o=g.classList.toggle('all');
  b.textContent=o?'Show less':'View all 10 services';
  b.setAttribute('aria-expanded',o);
  if(!o)document.getElementById('services').scrollIntoView({behavior:'smooth'});
 });
})();
// --- Component 6: Mobile Quick Hub Popup (Center Logos Tab) ---
(function(){
  var logosTab = document.querySelector('.tabs a[data-s="logos"]');
  var hubPopup = document.getElementById('mobHubPopup');
  var hubBackdrop = document.getElementById('mobHubBackdrop');
  var closeBtn = document.getElementById('closeMobHubBtn');

  if (!logosTab || !hubPopup) return;

  function isMobile() {
    return window.innerWidth <= 980;
  }

  function openHub() {
    hubPopup.classList.add('active');
    hubPopup.setAttribute('aria-hidden', 'false');
    if (hubBackdrop) {
      hubBackdrop.classList.add('active');
      hubBackdrop.setAttribute('aria-hidden', 'false');
    }
    logosTab.classList.add('on');
    logosTab.setAttribute('aria-current', 'page');
  }

  function closeHub() {
    hubPopup.classList.remove('active');
    hubPopup.setAttribute('aria-hidden', 'true');
    if (hubBackdrop) {
      hubBackdrop.classList.remove('active');
      hubBackdrop.setAttribute('aria-hidden', 'true');
    }
  }

  function toggleHub(e) {
    if (!isMobile()) return;
    if (e) e.preventDefault();
    if (hubPopup.classList.contains('active')) {
      closeHub();
    } else {
      openHub();
    }
  }

  logosTab.addEventListener('click', toggleHub);

  if (closeBtn) {
    closeBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      closeHub();
    });
  }

  if (hubBackdrop) {
    hubBackdrop.addEventListener('click', closeHub);
  }

  // Intercept links inside the hub
  document.querySelectorAll('.mob-hub-link').forEach(function(link) {
    link.addEventListener('click', function(e) {
      var href = this.getAttribute('href');
      closeHub();
      if (href && href.startsWith('#')) {
        var targetSection = document.querySelector(href);
        if (targetSection) {
          e.preventDefault();
          targetSection.scrollIntoView({ behavior: 'smooth' });
          if (history.pushState) {
            history.pushState(null, null, href);
          }
        }
      }
    });
  });

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && hubPopup.classList.contains('active')) {
      closeHub();
    }
  });
})();

// --- Component 7: Client Review Submission & Live Carousel Insertion ---
(function(){
  var openBtn = document.getElementById('openReviewFormBtn');
  var closeBtn = document.getElementById('closeReviewFormBtn');
  var formBox = document.getElementById('reviewFormBox');
  var form = document.getElementById('clientReviewForm');
  var starPicker = document.getElementById('reviewStarPicker');
  var ratingInput = document.getElementById('rev_rating');
  var submitBtn = document.getElementById('reviewSubmitBtn');
  var statusMsg = document.getElementById('reviewStatusMsg');
  var rail = document.getElementById('rr');
  var isSubmitting = false;

  if (!formBox || !form) return;

  function setStars(val) {
    var v = Math.max(1, Math.min(5, parseInt(val, 10) || 5));
    if (ratingInput) ratingInput.value = String(v);
    if (starPicker) {
      starPicker.querySelectorAll('.star-btn').forEach(function(btn) {
        var bVal = parseInt(btn.getAttribute('data-val'), 10);
        btn.classList.toggle('active', bVal <= v);
      });
    }
  }

  if (openBtn) {
    openBtn.addEventListener('click', function() {
      var isOpen = formBox.classList.toggle('active');
      openBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      if (isOpen) {
        formBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        var nameField = document.getElementById('rev_name');
        if (nameField) setTimeout(function() { nameField.focus(); }, 200);
      }
    });
  }

  if (closeBtn) {
    closeBtn.addEventListener('click', function() {
      formBox.classList.remove('active');
      if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
    });
  }

  if (starPicker) {
    starPicker.querySelectorAll('.star-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        setStars(this.getAttribute('data-val'));
      });
    });
  }

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    if (isSubmitting) return;

    var nameEl = document.getElementById('rev_name');
    var locEl = document.getElementById('rev_location');
    var commentEl = document.getElementById('rev_comment');

    var name = nameEl ? nameEl.value.trim() : '';
    var location = locEl ? locEl.value.trim() : '';
    var rating = ratingInput ? parseInt(ratingInput.value, 10) || 5 : 5;
    var comment = commentEl ? commentEl.value.trim() : '';

    if (!name || name.length < 2) {
      if (statusMsg) statusMsg.innerHTML = '<div style="color:#b91c1c;font-size:13px;font-weight:600;">⚠️ Please enter your name (at least 2 characters).</div>';
      if (nameEl) nameEl.focus();
      return;
    }
    if (!comment || comment.length < 5) {
      if (statusMsg) statusMsg.innerHTML = '<div style="color:#b91c1c;font-size:13px;font-weight:600;">⚠️ Please write a brief review (at least 5 characters).</div>';
      if (commentEl) commentEl.focus();
      return;
    }

    isSubmitting = true;
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = '⏳ Publishing Review...';
    }
    if (statusMsg) statusMsg.innerHTML = '';

    fetch('api/review.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify({ name: name, location: location, rating: rating, comment: comment })
    })
    .then(function(res) { return res.json().then(function(d) { return { ok: res.ok, data: d }; }); })
    .then(function(result) {
      isSubmitting = false;
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Publish Review ★';
      }

      if (result.ok && result.data && result.data.success && result.data.review) {
        var r = result.data.review;
        if (rail) {
          var card = document.createElement('article');
          card.className = 'rv';
          card.style.border = '1.5px solid #e2e0d8';

          var starsSpan = document.createElement('span');
          starsSpan.className = 'stars';
          starsSpan.setAttribute('aria-label', r.rating + ' out of 5 stars');
          starsSpan.textContent = r.stars;
          card.appendChild(starsSpan);

          var p = document.createElement('p');
          p.textContent = r.comment;
          if (r.comment.length > 190) {
            p.className = 'clamp';
          }
          card.appendChild(p);

          if (r.comment.length > 190) {
            var moreBtn = document.createElement('button');
            moreBtn.type = 'button';
            moreBtn.className = 'more';
            moreBtn.setAttribute('aria-expanded', 'false');
            moreBtn.textContent = 'Read more';
            moreBtn.addEventListener('click', function() {
              var o = p.classList.toggle('open');
              moreBtn.textContent = o ? 'Show less' : 'Read more';
              moreBtn.setAttribute('aria-expanded', o);
            });
            card.appendChild(moreBtn);
          }

          var who = document.createElement('div');
          who.className = 'who';
          var u = document.createElement('u');
          u.style.background = r.badge_color || '#111111';
          u.textContent = r.initial || 'C';
          var span = document.createElement('span');
          var b = document.createElement('b');
          b.textContent = r.name;
          var small = document.createElement('small');
          small.textContent = r.location || 'Verified Client · Just now';
          span.appendChild(b);
          span.appendChild(small);
          who.appendChild(u);
          who.appendChild(span);
          card.appendChild(who);

          rail.insertBefore(card, rail.firstChild);
          rail.scrollTo({ left: 0, behavior: 'smooth' });
        }

        if (statusMsg) {
          statusMsg.innerHTML = '<div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:10px 14px;border-radius:10px;font-size:13px;font-weight:600;">✓ ' + (result.data.message || 'Review published!') + '</div>';
        }
        form.reset();
        setStars(5);
      } else {
        var err = (result.data && result.data.error) ? result.data.error : 'Could not publish review. Please try again.';
        if (statusMsg) statusMsg.innerHTML = '<div style="color:#b91c1c;font-size:13px;font-weight:600;">⚠️ ' + err + '</div>';
      }
    })
    .catch(function() {
      isSubmitting = false;
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Publish Review ★';
      }
      if (statusMsg) statusMsg.innerHTML = '<div style="color:#b91c1c;font-size:13px;font-weight:600;">⚠️ Network error. Please try again.</div>';
    });
  });
})();
