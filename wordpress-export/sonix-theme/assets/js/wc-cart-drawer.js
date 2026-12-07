(function () {
  'use strict';

  var cfg = window.SONIX_WP || {};
  var _hintTimer = null;

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  window.showStoreToast = function (msg, isError) {
    var toast = document.getElementById('storeToastContainer');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'storeToastContainer';
      toast.className = 'store-toast-container';
      document.body.appendChild(toast);
    }
    var iconColor = isError ? '#EF4444' : '#10B981';
    var iconClass = isError ? 'fa-exclamation-circle' : 'fa-check-circle';
    toast.innerHTML =
      '<i class="fas ' + iconClass + '" style="color:' + iconColor + '; font-size:18px;"></i> <span>' +
      escapeHtml(msg) +
      '</span>';
    toast.classList.add('show');
    clearTimeout(window.storeToastTimer);
    window.storeToastTimer = setTimeout(function () {
      toast.classList.remove('show');
    }, 3400);
  };

  window.toggleNavSearch = function (forceState) {
    var dropdown = document.getElementById('navSearchDropdown');
    var btn = document.getElementById('navSearchToggleBtn');
    var input = document.getElementById('dropdownNavSearchInput');
    if (!dropdown) return;
    var isOpen = dropdown.classList.contains('open');
    var shouldOpen = typeof forceState === 'boolean' ? forceState : !isOpen;
    if (shouldOpen) {
      dropdown.classList.add('open');
      if (btn) btn.classList.add('active');
      setTimeout(function () {
        if (input) input.focus();
      }, 150);
    } else {
      dropdown.classList.remove('open');
      if (btn) btn.classList.remove('active');
    }
  };

  window.openCartDrawer = function () {
    if (typeof window.toggleNavSearch === 'function') {
      window.toggleNavSearch(false);
    }
    var drawer = document.getElementById('cartDrawer');
    var overlay = document.getElementById('cartDrawerOverlay');
    if (drawer && overlay) {
      drawer.classList.add('active');
      overlay.classList.add('active');
      document.body.style.overflow = 'hidden';
      window.refreshCartDrawer();
    }
  };

  window.closeCartDrawer = function () {
    var drawer = document.getElementById('cartDrawer');
    var overlay = document.getElementById('cartDrawerOverlay');
    if (drawer && overlay) {
      drawer.classList.remove('active');
      overlay.classList.remove('active');
      document.body.style.overflow = '';
    }
  };

  window.showCartHint = function () {
    var cartBtn = document.getElementById('navCartBtn');
    var hint = document.getElementById('cartHintTooltip');
    var arrowEl = document.getElementById('cartHintArrow');
    if (!cartBtn || !hint) return;
    hint.style.transition = 'none';
    hint.style.opacity = '0';
    hint.style.display = 'flex';
    hint.style.left = '-9999px';
    hint.style.top = '-9999px';
    hint.classList.remove('show', 'hide');

    requestAnimationFrame(function () {
      var hintW = hint.offsetWidth || 230;
      var hintH = hint.offsetHeight || 46;
      var cartRect = cartBtn.getBoundingClientRect();
      var cartCX = cartRect.left + cartRect.width / 2;
      var cartCY = cartRect.top + cartRect.height / 2;
      var gap = 12;
      var margin = 8;
      var left = cartRect.right + gap;
      var top = cartCY - hintH / 2;
      if (left + hintW + margin > window.innerWidth) {
        left = cartCX - hintW / 2;
        top = cartRect.bottom + gap;
      }
      left = Math.max(margin, Math.min(left, window.innerWidth - hintW - margin));
      top = Math.max(margin, Math.min(top, window.innerHeight - hintH - margin));
      hint.style.left = left + 'px';
      hint.style.top = top + 'px';
      if (arrowEl) {
        var bubbleCX = left + hintW / 2;
        var bubbleCY = top + hintH / 2;
        var angle = (Math.atan2(cartCY - bubbleCY, cartCX - bubbleCX) * 180) / Math.PI;
        arrowEl.style.transform = 'rotate(' + angle + 'deg)';
      }
      requestAnimationFrame(function () {
        hint.style.transition = 'opacity 0.4s ease';
        hint.style.opacity = '1';
      });
      if (_hintTimer) clearTimeout(_hintTimer);
      _hintTimer = setTimeout(window.hideCartHint, 5000);
    });
  };

  window.hideCartHint = function () {
    var hint = document.getElementById('cartHintTooltip');
    if (!hint) return;
    hint.style.transition = 'opacity 0.35s ease';
    hint.style.opacity = '0';
    hint.classList.remove('show', 'hide');
    if (_hintTimer) {
      clearTimeout(_hintTimer);
      _hintTimer = null;
    }
    setTimeout(function () {
      if (hint.style.opacity === '0') hint.style.display = 'none';
    }, 400);
  };

  window.updateCartBadges = function (count) {
    var badge = document.getElementById('navCartCount');
    var drawerBadge = document.getElementById('drawerCartBadge');
    if (typeof count === 'number') {
      if (badge) {
        badge.textContent = String(count);
        badge.style.display = count > 0 ? 'flex' : 'none';
      }
      if (drawerBadge) {
        drawerBadge.textContent = '(' + count + ')';
      }
    }
  };

  function postWpAjax(action, payload) {
    if (!cfg.ajax_url) {
      return Promise.reject(new Error('SONIX AJAX endpoint unavailable'));
    }
    var formData = new FormData();
    formData.append('action', action);
    formData.append('nonce', cfg.nonce || '');
    Object.keys(payload || {}).forEach(function (k) {
      if (payload[k] !== undefined && payload[k] !== null) {
        formData.append(k, payload[k]);
      }
    });
    return fetch(cfg.ajax_url, {
      method: 'POST',
      credentials: 'same-origin',
      body: formData
    }).then(function (res) {
      return res.json();
    });
  }

  function applyDrawerPayload(data) {
    if (!data) return;
    var content = document.getElementById('cartDrawerContent');
    if (content && typeof data.html === 'string') {
      content.innerHTML = data.html;
    }
    if (typeof data.count === 'number') {
      window.updateCartBadges(data.count);
    }
    if (window.jQuery) {
      window.jQuery(document.body).trigger('wc_fragment_refresh');
    }
  }

  window.refreshCartDrawer = function () {
    if (!cfg.ajax_url || !cfg.wc_active) return;
    postWpAjax('sonix_wc_get_drawer', {})
      .then(function (res) {
        if (res && res.success && res.data) {
          applyDrawerPayload(res.data);
        }
      })
      .catch(function () {});
  };

  function animateBtnSuccess(btn) {
    if (!btn) return;
    var origHTML = btn.getAttribute('data-orig-html') || btn.innerHTML;
    btn.setAttribute('data-orig-html', origHTML);
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-check"></i> <span>تمت الإضافة!</span>';
    btn.style.setProperty('background', 'linear-gradient(135deg,#22c55e,#16a34a)', 'important');
    clearTimeout(btn._addedTimer);
    btn._addedTimer = setTimeout(function () {
      btn.innerHTML = origHTML;
      btn.style.removeProperty('background');
      btn.disabled = false;
    }, 2000);
  }

  function addWcProduct(productId, qty, btn, fallbackTitle) {
    if (!cfg.wc_active) {
      window.showStoreToast('يرجى تفعيل إضافة WooCommerce لتشغيل السلة.', true);
      return;
    }
    if (btn) btn.disabled = true;
    postWpAjax('sonix_wc_add_to_cart', {
      product_id: productId,
      quantity: qty || 1
    })
      .then(function (res) {
        if (res && res.success && res.data) {
          applyDrawerPayload(res.data);
          window.showCartHint();
          var title = res.data.added_title || fallbackTitle || 'الباقة';
          window.showStoreToast('تمت إضافة "' + title + '" إلى السلة');
          animateBtnSuccess(btn);
        } else {
          if (btn) btn.disabled = false;
          var errMsg = res && res.data && res.data.message ? res.data.message : 'تعذر إضافة المنتج للسلة';
          window.showStoreToast(errMsg, true);
        }
      })
      .catch(function () {
        if (btn) btn.disabled = false;
        window.showStoreToast('حدث خطأ أثناء الاتصال بالخادم', true);
      });
  }

  window.ajaxAddToCart = function (formEl, btn) {
    if (!formEl) return;
    var productId = formEl.getAttribute('data-product-id');
    if (!productId) {
      var input = formEl.querySelector('input[name="add-to-cart"], input[name="product_id"]');
      if (input) productId = input.value;
    }
    var card = formEl.closest('.creative-prod-card');
    var titleEl = card ? card.querySelector('.creative-prod-title') : null;
    var title = titleEl ? titleEl.textContent.trim() : '';
    addWcProduct(productId, 1, btn, title);
  };

  window.addProductToCartFromEl = function (el, event) {
    if (event) {
      event.preventDefault();
      event.stopPropagation();
    }
    if (!el) return;
    var productId = el.getAttribute('data-product-id') || '';
    var title = el.getAttribute('data-title') || '';
    var qtyInput = document.querySelector('form.cart input[name="quantity"]');
    var qty = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;
    addWcProduct(productId, qty, el, title);
  };

  window.updateCartDrawerQty = function (cartItemKey, qty) {
    postWpAjax('sonix_wc_update_qty', {
      cart_item_key: cartItemKey,
      quantity: qty
    }).then(function (res) {
      if (res && res.success && res.data) {
        applyDrawerPayload(res.data);
      }
    });
  };

  window.removeCartDrawerItem = function (cartItemKey) {
    postWpAjax('sonix_wc_remove_item', {
      cart_item_key: cartItemKey
    }).then(function (res) {
      if (res && res.success && res.data) {
        applyDrawerPayload(res.data);
        window.showStoreToast('تم حذف الباقة من السلة');
      }
    });
  };

  window.applyCartDrawerCoupon = function (e) {
    if (e) e.preventDefault();
    var input = document.getElementById('drawerCouponInput');
    var code = input ? input.value.trim() : '';
    if (!code) return;
    postWpAjax('sonix_wc_apply_coupon', { coupon_code: code }).then(function (res) {
      if (res && res.success && res.data) {
        applyDrawerPayload(res.data);
        window.showStoreToast('🎉 تم تطبيق كوبون الخصم (' + code.toUpperCase() + ') بنجاح!');
      } else {
        var msg = res && res.data && res.data.message ? res.data.message : 'كود الخصم غير صالح أو منتهي الصلاحية';
        window.showStoreToast(msg, true);
      }
    });
  };

  window.quickApplyDrawerCoupon = function (code) {
    if (!code) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(String(code).toUpperCase()).catch(function () {});
    }
    postWpAjax('sonix_wc_apply_coupon', { coupon_code: code }).then(function (res) {
      if (res && res.success && res.data) {
        applyDrawerPayload(res.data);
        window.showStoreToast('🎉 تم نسخ وتطبيق كوبون الخصم (' + String(code).toUpperCase() + ') بنجاح!');
      } else {
        var msg = res && res.data && res.data.message ? res.data.message : 'تعذر تطبيق الكوبون';
        window.showStoreToast(msg, true);
      }
    });
  };

  window.removeCartDrawerCoupon = function (code) {
    postWpAjax('sonix_wc_remove_coupon', { coupon_code: code || '' }).then(function (res) {
      if (res && res.success && res.data) {
        applyDrawerPayload(res.data);
        window.showStoreToast('تمت إزالة الكوبون');
      }
    });
  };

  function setContactInlineFeedback(form, msg, isError) {
    var fb = form ? form.querySelector('.sonix-contact-feedback') : null;
    if (fb) {
      fb.style.display = 'block';
      fb.style.background = isError ? '#fef2f2' : '#ecfdf5';
      fb.style.color = isError ? '#b91c1c' : '#047857';
      fb.style.border = isError ? '1px solid #fecaca' : '1px solid #a7f3d0';
      fb.textContent = msg;
    }
  }

  window.handleContactFormSubmit = function (form, event) {
    if (event) event.preventDefault();
    if (!form) return false;
    var submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) submitBtn.disabled = true;

    var nameEl = form.querySelector('[name="contact_name"]');
    var emailEl = form.querySelector('[name="contact_email"]');
    var phoneEl = form.querySelector('[name="contact_whatsapp"]');
    var typeEl = form.querySelector('[name="contact_type"]');
    var msgEl = form.querySelector('[name="contact_message"]');

    postWpAjax('sonix_contact_submit', {
      contact_name: nameEl ? nameEl.value : '',
      contact_email: emailEl ? emailEl.value : '',
      contact_whatsapp: phoneEl ? phoneEl.value : '',
      contact_type: typeEl ? typeEl.value : '',
      contact_message: msgEl ? msgEl.value : ''
    })
      .then(function (res) {
        if (submitBtn) submitBtn.disabled = false;
        if (res && res.success) {
          var okMsg = res.data && res.data.message ? res.data.message : 'تم إرسال رسالتك بنجاح! سيتواصل معك فريق SONIX قريبًا.';
          window.showStoreToast(okMsg);
          setContactInlineFeedback(form, okMsg, false);
          if (typeof form.reset === 'function') form.reset();
        } else {
          var errMsg = res && res.data && res.data.message ? res.data.message : 'يرجى التحقق من الحقول المطلوبة.';
          window.showStoreToast(errMsg, true);
          setContactInlineFeedback(form, errMsg, true);
        }
      })
      .catch(function () {
        if (submitBtn) submitBtn.disabled = false;
        var netMsg = 'حدث خطأ أثناء إرسال الرسالة، يرجى المحاولة عبر واتساب.';
        window.showStoreToast(netMsg, true);
        setContactInlineFeedback(form, netMsg, true);
      });

    return false;
  };

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      window.closeCartDrawer();
      window.toggleNavSearch(false);
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    if (cfg.wc_active) {
      window.refreshCartDrawer();
    }
    if (window.jQuery) {
      window.jQuery(document.body).on('added_to_cart removed_from_cart updated_wc_div', function () {
        window.refreshCartDrawer();
      });
    }
  });
})();
