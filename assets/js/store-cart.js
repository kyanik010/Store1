(function () {
  'use strict';

  var CART_KEY = 'sonix_cart_v1';
  var COUPON_KEY = 'sonix_cart_coupon_v1';
  var WA_NUMBER = '966548295936';

  var VALID_COUPONS = {
    IPTV10: { code: 'IPTV10', rate: 0.10, label: 'خصم 10% فوري' }
  };

  function getPrefix() {
    var path = window.location.pathname || '';
    if (path.indexOf('/product/') !== -1) return '../../';
    if (document.querySelector('link[href*="../../assets/"]')) return '../../';
    return '';
  }

  function normalizeRootPath(url) {
    if (!url) return '';
    if (/^https?:\/\//i.test(url)) return url;
    return url.replace(/^(\.\.\/)+/, '').replace(/^\/+/, '');
  }

  function resolveAsset(url) {
    if (!url) return getPrefix() + 'assets/images/brands/sonix-logo.png';
    if (/^https?:\/\//i.test(url)) return url;
    return getPrefix() + normalizeRootPath(url);
  }

  function normalizeArabic(str) {
    return String(str || '')
      .toLowerCase()
      .replace(/[\u064B-\u065F\u0670]/g, '')
      .replace(/[أإآ]/g, 'ا')
      .replace(/ة/g, 'ه')
      .replace(/ى/g, 'ي');
  }

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function parseNumber(text) {
    if (typeof text === 'number') return isFinite(text) ? text : 0;
    var match = String(text || '').replace(/,/g, '').match(/(\d+(?:\.\d+)?)/);
    return match ? parseFloat(match[1]) : 0;
  }

  function formatMoney(n) {
    return (Number(n) || 0).toFixed(2);
  }

  function getCatalogItem(id) {
    if (window.SONIX_CATALOG && typeof window.SONIX_CATALOG.getById === 'function') {
      return window.SONIX_CATALOG.getById(id);
    }
    return null;
  }

  function loadCart() {
    try {
      var raw = localStorage.getItem(CART_KEY);
      var parsed = raw ? JSON.parse(raw) : [];
      if (!Array.isArray(parsed)) return [];
      return parsed.filter(function (item) {
        return item && item.id && item.title && Number(item.qty) > 0;
      });
    } catch (e) {
      return [];
    }
  }

  function saveCart(items) {
    try {
      localStorage.setItem(CART_KEY, JSON.stringify(items));
    } catch (e) {}
  }

  function loadCoupon() {
    try {
      var code = (localStorage.getItem(COUPON_KEY) || '').trim().toUpperCase();
      return VALID_COUPONS[code] || null;
    } catch (e) {
      return null;
    }
  }

  function saveCoupon(code) {
    try {
      if (code) {
        localStorage.setItem(COUPON_KEY, code.toUpperCase());
      } else {
        localStorage.removeItem(COUPON_KEY);
      }
    } catch (e) {}
  }

  function getTotalCount(items) {
    return items.reduce(function (sum, it) {
      return sum + (parseInt(it.qty, 10) || 1);
    }, 0);
  }

  window.updateCartBadges = function (count) {
    var total = typeof count === 'number' ? count : getTotalCount(loadCart());
    var badge = document.getElementById('navCartCount');
    var drawerBadge = document.getElementById('drawerCartBadge');
    if (badge) {
      badge.textContent = String(total);
      badge.style.display = total > 0 ? 'flex' : 'none';
    }
    if (drawerBadge) {
      drawerBadge.textContent = '(' + total + ')';
    }
  };

  function buildWhatsAppOrderUrl(items, coupon, subtotal, discount, grandTotal) {
    var lines = ['السلام عليكم، أرغب بإتمام الطلب التالي من متجر SONIX:'];
    items.forEach(function (it, idx) {
      var lineTotal = formatMoney(it.price * it.qty);
      var meta = [it.server, it.duration].filter(Boolean).join(' • ');
      var label = meta ? (it.title + ' (' + meta + ')') : it.title;
      lines.push((idx + 1) + '. ' + label + ' × ' + it.qty + ' = ' + lineTotal + ' ر.س');
    });
    lines.push('المجموع الفرعي: ' + formatMoney(subtotal) + ' ر.س');
    if (coupon && discount > 0) {
      lines.push('كود الخصم (' + coupon.code + '): -' + formatMoney(discount) + ' ر.س');
    }
    lines.push('الإجمالي النهائي: ' + formatMoney(grandTotal) + ' ر.س');
    return 'https://wa.me/' + WA_NUMBER + '?text=' + encodeURIComponent(lines.join('\n'));
  }

  function renderDrawerHtml() {
    var items = loadCart();
    var prefix = getPrefix();
    var productsHref = prefix + 'products.html';

    if (items.length === 0) {
      return (
        '<div class="cart-drawer-empty">' +
          '<div class="cart-drawer-empty-icon"><i class="fas fa-shopping-basket"></i></div>' +
          '<div class="cart-drawer-empty-title">سلة المشتريات فارغة</div>' +
          '<div class="cart-drawer-empty-desc">تصفح اشتراكات السيرفرات وأضف الباقة المناسبة لك</div>' +
        '</div>'
      );
    }

    var coupon = loadCoupon();
    var subtotal = 0;
    var itemsHtml = items.map(function (it) {
      var unit = Number(it.price) || 0;
      var qty = parseInt(it.qty, 10) || 1;
      subtotal += unit * qty;
      var imgSrc = resolveAsset(it.image);
      var origHtml = it.oldPrice && Number(it.oldPrice) > unit
        ? '<span class="cart-drawer-item-orig-price">' + formatMoney(it.oldPrice) + ' ر.س</span>'
        : '';
      var itemUrl = it.url ? resolveAsset(it.url) : productsHref;
      var idAttr = escapeHtml(it.id);
      var metaParts = [it.server, it.duration].filter(Boolean);
      var metaHtml = metaParts.length
        ? '<div class="cart-drawer-item-meta" style="font-size:11.5px; color:var(--text-muted); margin-bottom:4px;">' + escapeHtml(metaParts.join(' • ')) + '</div>'
        : '';

      return (
        '<div class="cart-drawer-item-row">' +
          '<a href="' + escapeHtml(itemUrl) + '" class="cart-drawer-item-img">' +
            '<img src="' + escapeHtml(imgSrc) + '" alt="' + escapeHtml(it.title) + '">' +
          '</a>' +
          '<div class="cart-drawer-item-details">' +
            '<div class="cart-drawer-item-title">' + escapeHtml(it.title) + '</div>' +
            metaHtml +
            '<div class="cart-drawer-item-price-row">' +
              '<span class="cart-drawer-item-price">' + formatMoney(unit * qty) + ' ر.س</span>' +
              origHtml +
            '</div>' +
            '<div class="cart-drawer-item-actions">' +
              '<div class="cart-drawer-stepper">' +
                '<button type="button" class="drawer-stepper-btn" onclick="updateCartDrawerQty(\'' + idAttr + '\', ' + (qty - 1) + ')" aria-label="إنقاص الكمية">−</button>' +
                '<span class="drawer-stepper-qty">' + qty + '</span>' +
                '<button type="button" class="drawer-stepper-btn" onclick="updateCartDrawerQty(\'' + idAttr + '\', ' + (qty + 1) + ')" aria-label="زيادة الكمية">+</button>' +
              '</div>' +
              '<button type="button" class="cart-drawer-trash-btn" onclick="removeCartDrawerItem(\'' + idAttr + '\')" title="حذف من السلة">' +
                '<i class="fas fa-trash-alt"></i>' +
              '</button>' +
            '</div>' +
          '</div>' +
        '</div>'
      );
    }).join('');

    var discount = coupon ? Number((subtotal * coupon.rate).toFixed(2)) : 0;
    var grandTotal = Math.max(0, subtotal - discount);

    var couponSection = coupon
      ? (
        '<div class="cart-drawer-coupon-applied">' +
          '<span class="coupon-tag-applied"><i class="fas fa-check-circle"></i> تم تطبيق كود: <strong>' + escapeHtml(coupon.code) + '</strong> (' + escapeHtml(coupon.label) + ')</span>' +
          '<button type="button" class="btn-remove-coupon" onclick="removeCartDrawerCoupon()">إزالة</button>' +
        '</div>'
      )
      : (
        '<form class="cart-drawer-coupon-form" onsubmit="applyCartDrawerCoupon(event)">' +
          '<input type="text" id="drawerCouponInput" class="drawer-coupon-input" placeholder="أدخل كود الخصم (مثال: IPTV10)" autocomplete="off">' +
          '<button type="submit" id="drawerCouponSubmitBtn" class="drawer-coupon-btn">تطبيق</button>' +
        '</form>' +
        '<div class="available-coupons-drawer-wrap">' +
          '<div class="available-coupons-hdr"><i class="fas fa-tags"></i><span>كوبونات متاحة للاستخدام الفوري:</span></div>' +
          '<div class="available-coupons-pills">' +
            '<button type="button" class="av-coupon-chip" onclick="quickApplyDrawerCoupon(\'IPTV10\')">' +
              '<span class="av-coupon-info"><span class="av-coupon-code">IPTV10</span><span class="av-coupon-discount">خصم 10%</span></span>' +
              '<span class="av-coupon-btn-badge">تطبيق</span>' +
            '</button>' +
          '</div>' +
        '</div>'
      );

    var waUrl = buildWhatsAppOrderUrl(items, coupon, subtotal, discount, grandTotal);

    return (
      '<div class="cart-drawer-items-list">' + itemsHtml + '</div>' +
      '<div class="cart-drawer-coupon-box">' + couponSection + '</div>' +
      '<div class="cart-drawer-summary-box">' +
        '<div class="cart-drawer-summary-row"><span>المجموع الفرعي</span><span>' + formatMoney(subtotal) + ' ر.س</span></div>' +
        (discount > 0
          ? '<div class="cart-drawer-summary-row discount"><span>خصم الكوبون (' + escapeHtml(coupon.code) + ')</span><span>− ' + formatMoney(discount) + ' ر.س</span></div>'
          : '') +
        '<div class="cart-drawer-summary-row grand-total"><span>الإجمالي</span><span class="highlight">' + formatMoney(grandTotal) + ' ر.س</span></div>' +
      '</div>' +
      '<div class="cart-drawer-footer">' +
        '<a href="' + escapeHtml(waUrl) + '" target="_blank" rel="noopener" class="cart-drawer-checkout-btn">' +
          '<i class="fab fa-whatsapp"></i> <span>إتمام الطلب عبر الواتساب</span>' +
        '</a>' +
        '<a href="' + escapeHtml(productsHref) + '" onclick="closeCartDrawer()" class="cart-drawer-whatsapp-btn">' +
          '<i class="fas fa-plus-circle"></i> <span>إضافة باقات أخرى</span>' +
        '</a>' +
      '</div>'
    );
  }

  window.refreshCartDrawer = function () {
    var content = document.getElementById('cartDrawerContent');
    if (content) {
      content.innerHTML = renderDrawerHtml();
    }
    window.updateCartBadges();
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
      setTimeout(function () { if (input) input.focus(); }, 150);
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

  var _hintTimer = null;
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
        var angle = Math.atan2(cartCY - bubbleCY, cartCX - bubbleCX) * 180 / Math.PI;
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
    if (_hintTimer) { clearTimeout(_hintTimer); _hintTimer = null; }
    setTimeout(function () {
      if (hint.style.opacity === '0') hint.style.display = 'none';
    }, 400);
  };

  window.showStoreToast = function (msg) {
    var toast = document.getElementById('storeToastContainer');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'storeToastContainer';
      toast.className = 'store-toast-container';
      document.body.appendChild(toast);
    }
    toast.innerHTML = '<i class="fas fa-check-circle" style="color:#10B981; font-size:18px;"></i> <span>' + escapeHtml(msg) + '</span>';
    toast.classList.add('show');
    clearTimeout(window.storeToastTimer);
    window.storeToastTimer = setTimeout(function () {
      toast.classList.remove('show');
    }, 3200);
  };

  window.updateCartDrawerQty = function (id, qty) {
    var items = loadCart();
    var targetId = String(id);
    if (qty <= 0) {
      items = items.filter(function (it) { return String(it.id) !== targetId; });
    } else {
      items.forEach(function (it) {
        if (String(it.id) === targetId) it.qty = qty;
      });
    }
    saveCart(items);
    window.refreshCartDrawer();
  };

  window.removeCartDrawerItem = function (id) {
    var targetId = String(id);
    var items = loadCart().filter(function (it) { return String(it.id) !== targetId; });
    saveCart(items);
    window.refreshCartDrawer();
  };

  window.applyCartDrawerCoupon = function (e) {
    if (e) e.preventDefault();
    var input = document.getElementById('drawerCouponInput');
    var code = input ? input.value.trim().toUpperCase() : '';
    if (!code) return;
    if (VALID_COUPONS[code]) {
      saveCoupon(code);
      window.refreshCartDrawer();
      window.showStoreToast('🎉 تم تطبيق كوبون الخصم (' + code + ') بنجاح!');
    } else {
      window.showStoreToast('كود الخصم غير صحيح، الكود المتاح حالياً: IPTV10');
    }
  };

  window.quickApplyDrawerCoupon = function (code) {
    if (!code) return;
    var norm = String(code).trim().toUpperCase();
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(norm).catch(function () {});
    }
    if (VALID_COUPONS[norm]) {
      saveCoupon(norm);
      window.refreshCartDrawer();
      window.showStoreToast('🎉 تم نسخ وتطبيق كوبون الخصم (' + norm + ') بنجاح!');
    }
  };

  window.removeCartDrawerCoupon = function () {
    saveCoupon('');
    window.refreshCartDrawer();
  };

  function commitCartAdd(product, btn) {
    var items = loadCart();
    var targetId = String(product.id);
    var existing = null;
    for (var i = 0; i < items.length; i++) {
      if (String(items[i].id) === targetId) {
        existing = items[i];
        break;
      }
    }
    if (existing) {
      existing.qty += 1;
      existing.price = product.price || existing.price;
      existing.oldPrice = product.oldPrice || existing.oldPrice || null;
      existing.title = product.title || existing.title;
      existing.duration = product.duration || existing.duration || '';
      existing.server = product.server || existing.server || '';
      existing.category = product.category || existing.category || '';
      existing.image = product.image || existing.image;
      existing.url = product.url || existing.url;
    } else {
      items.push({
        id: targetId,
        title: product.title,
        duration: product.duration || '',
        server: product.server || '',
        category: product.category || '',
        price: Number(product.price) || 0,
        oldPrice: product.oldPrice ? Number(product.oldPrice) : null,
        image: product.image || 'assets/images/brands/sonix-logo.png',
        url: product.url || '',
        qty: 1
      });
    }

    saveCart(items);
    window.refreshCartDrawer();
    window.showCartHint();
    window.showStoreToast('تمت إضافة "' + product.title + '" إلى السلة');

    if (btn) {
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
  }

  window.addProductToCartFromEl = function (el, event) {
    if (event) {
      event.preventDefault();
      event.stopPropagation();
    }
    if (!el) return;
    var id = el.getAttribute('data-product-id') || '';
    var catItem = getCatalogItem(id);
    var priceAttr = el.getAttribute('data-price');
    var oldPriceAttr = el.getAttribute('data-old-price');
    var product = {
      id: id || (catItem ? catItem.id : ''),
      title: el.getAttribute('data-title') || (catItem ? catItem.title : 'اشتراك IPTV'),
      duration: el.getAttribute('data-duration') || (catItem ? catItem.duration : ''),
      server: el.getAttribute('data-server') || (catItem ? catItem.serverName : ''),
      category: el.getAttribute('data-category') || (catItem ? catItem.categoryLabel : ''),
      price: priceAttr ? parseNumber(priceAttr) : (catItem ? catItem.price : 0),
      oldPrice: oldPriceAttr ? parseNumber(oldPriceAttr) : (catItem ? catItem.oldPrice : null),
      image: normalizeRootPath(el.getAttribute('data-image') || (catItem ? catItem.image : 'assets/images/brands/sonix-logo.png')),
      url: normalizeRootPath(el.getAttribute('data-url') || (catItem ? catItem.url : ''))
    };
    if (!product.id) product.id = product.title;
    commitCartAdd(product, el);
  };

  window.ajaxAddToCart = function (formEl, btn) {
    if (!formEl) return;
    var card = formEl.closest('.creative-prod-card');
    var dataId = formEl.getAttribute('data-product-id');
    var action = formEl.getAttribute('action') || '';
    var idMatch = action.match(/(?:\/cart\/add\/|#cart-add-)([^/?#]+)/);
    var id = dataId || (idMatch ? idMatch[1] : '');
    var catItem = getCatalogItem(id);

    var titleEl = card ? card.querySelector('.creative-prod-title') : null;
    var priceEl = card ? card.querySelector('.prod-current-price') : null;
    var oldPriceEl = card ? card.querySelector('.prod-old-price') : null;
    var imgEl = card ? card.querySelector('.creative-prod-thumb img') : null;

    var title = titleEl ? titleEl.textContent.trim() : (catItem ? catItem.title : 'اشتراك IPTV');
    if (!id) id = title;
    var price = priceEl ? parseNumber(priceEl.textContent) : (catItem ? catItem.price : 0);
    var oldPrice = oldPriceEl ? parseNumber(oldPriceEl.textContent) : (catItem ? catItem.oldPrice : 0);
    var image = imgEl ? normalizeRootPath(imgEl.getAttribute('src') || '') : (catItem ? catItem.image : 'assets/images/brands/sonix-logo.png');
    var url = titleEl ? (titleEl.getAttribute('href') || '') : (catItem ? catItem.url : '');
    if (url && !/^https?:\/\//i.test(url)) url = normalizeRootPath(url);

    commitCartAdd({
      id: id,
      title: title,
      duration: formEl.getAttribute('data-duration') || (catItem ? catItem.duration : ''),
      server: formEl.getAttribute('data-server') || (catItem ? catItem.serverName : ''),
      category: formEl.getAttribute('data-category') || (catItem ? catItem.categoryLabel : ''),
      price: price,
      oldPrice: oldPrice || null,
      image: image,
      url: url
    }, btn);
  };

  function setupProductsFiltering() {
    var grid = document.querySelector('.sonix-products-grid');
    if (!grid) return;

    var params = new URLSearchParams(window.location.search);
    var q = (params.get('q') || '').trim();
    var server = (params.get('server') || '').trim().toLowerCase();
    var category = (params.get('category') || '').trim().toLowerCase();

    var searchInput = document.getElementById('dropdownNavSearchInput');
    if (searchInput && q) {
      searchInput.value = q;
    }

    if (!q && !server && !category) return;

    var serverAliases = {
      neo: ['نيو', 'neo'],
      vulture: ['فولتشر', 'vulture'],
      '4klike': ['4klike', 'فور كي', '4k'],
      falcon: ['فالكون', 'falcon', 'ashtrak-falcon'],
      xline: ['xline', 'اكس لاين']
    };

    var categoryNames = {
      android: 'أجهزة الأندرويد',
      apple: 'أجهزة آبل (الآيفون والآيباد)',
      'smart-tv': 'الشاشات الذكية والكمبيوتر'
    };

    var cards = Array.from(grid.querySelectorAll('.sonix-product-card'));
    var visibleCount = 0;

    cards.forEach(function (card) {
      var cardServer = (card.getAttribute('data-server') || '').toLowerCase();
      var cardCats = (card.getAttribute('data-categories') || 'android,apple,smart-tv').toLowerCase().split(',');
      var text = normalizeArabic(card.textContent || '');
      var link = card.querySelector('a');
      var href = normalizeArabic(link ? link.getAttribute('href') || '' : '');
      var haystack = text + ' ' + href;
      var match = true;

      if (server) {
        if (cardServer) {
          match = cardServer === server;
        } else if (serverAliases[server]) {
          match = serverAliases[server].some(function (alias) {
            return haystack.indexOf(normalizeArabic(alias)) !== -1;
          });
        }
      }

      if (match && category) {
        match = cardCats.indexOf(category) !== -1;
      }

      if (match && q) {
        var normQ = normalizeArabic(q);
        var terms = normQ.split(/\s+/).filter(Boolean);
        match = terms.every(function (term) {
          if (haystack.indexOf(term) !== -1) return true;
          for (var key in serverAliases) {
            var normAliases = serverAliases[key].map(normalizeArabic);
            if (normAliases.indexOf(term) !== -1) {
              return normAliases.some(function (al) { return haystack.indexOf(al) !== -1; });
            }
          }
          return false;
        });
      }

      card.style.display = match ? '' : 'none';
      if (match) visibleCount++;
    });

    var filterParts = [];
    if (q) filterParts.push('نتائج البحث عن: "' + q + '"');
    if (server) filterParts.push('السيرفر: ' + server.toUpperCase());
    if (category && categoryNames[category]) filterParts.push('متوافق مع: ' + categoryNames[category]);

    var notice = document.createElement('div');
    notice.className = 'sonix-notice';
    notice.style.marginBottom = '18px';
    notice.style.display = 'flex';
    notice.style.flexWrap = 'wrap';
    notice.style.alignItems = 'center';
    notice.style.justifyContent = 'space-between';
    notice.style.gap = '10px';
    notice.innerHTML =
      '<span><i class="fas fa-filter"></i> ' + escapeHtml(filterParts.join(' • ')) + ' — عدد الباقات المطابقة: <strong>' + visibleCount + '</strong></span>' +
      '<a href="products.html" class="sonix-button sonix-button-outline" style="padding:7px 14px; font-size:13px;">عرض جميع الباقات</a>';
    grid.parentNode.insertBefore(notice, grid);

    if (visibleCount === 0) {
      var emptyMsg = document.createElement('div');
      emptyMsg.className = 'sonix-info-card';
      emptyMsg.style.gridColumn = '1 / -1';
      emptyMsg.style.textAlign = 'center';
      emptyMsg.innerHTML =
        '<h3>لا توجد اشتراكات مطابقة للبحث</h3>' +
        '<p>جرّب البحث باسم السيرفر (SONIX، فولتشر، 4KLike، فالكون، Xline) أو استعرض جميع الاشتراكات المتاحة.</p>' +
        '<a href="products.html" class="sonix-button" style="margin-top:8px;">عرض كل الاشتراكات</a>';
      grid.appendChild(emptyMsg);
    }
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      window.closeCartDrawer();
      window.toggleNavSearch(false);
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    window.refreshCartDrawer();
    setupProductsFiltering();
  });
})();
