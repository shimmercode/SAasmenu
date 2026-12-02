/**
 * DetailRenderer — shared detail sheet renderer
 * Renders: name, price, description, ingredients, allergens, status, variants, gallery
 *
 * Usage:
 *   DetailRenderer.render(product, container, { showGallery: true })
 *
 * Requires:
 *   - shared/components/allergen-icons.svg (loaded in page)
 *   - shared/components/format.js (formatPrice)
 *   - Lightbox component (for gallery)
 */
var DetailRenderer = (function() {
  var ALLERGEN_LABELS = {
    gluten: 'گلوتن', milk: 'لبنیات', egg: 'تخم‌مرغ', nuts: 'آجیل',
    peanut: 'بادام‌زمینی', soy: 'سویا', fish: 'ماهی',
    shellfish: 'سخت‌پوستان', sesame: 'کنجد'
  };

  function allergenIcon(key) {
    return '<svg class="allergen-icon"><use href="#allergen-' + key + '"/></svg>';
  }

  function renderStatus(product) {
    var cls = product.available ? 'status-available' : 'status-unavailable';
    var label = product.available ? 'موجود' : 'ناموجود';
    return '<span class="status-pill ' + cls + '">' + label + '</span>';
  }

  function renderIngredients(product) {
    if (!product.ingredients || !product.ingredients.length) return '';
    return '<div class="detail-block">' +
      '<h4 class="detail-block-title">مواد تشکیل‌دهنده</h4>' +
      '<div class="ingredient-chips">' +
      product.ingredients.map(function(i) {
        return '<span class="ingredient-chip">' + i + '</span>';
      }).join('') +
      '</div></div>';
  }

  function renderAllergens(product) {
    if (!product.allergens || !product.allergens.length) return '';
    return '<div class="detail-block">' +
      '<h4 class="detail-block-title">مواد حساسیت‌زا</h4>' +
      '<div class="allergen-chips">' +
      product.allergens.map(function(a) {
        return '<span class="allergen-chip">' + allergenIcon(a) + ' ' + (ALLERGEN_LABELS[a] || a) + '</span>';
      }).join('') +
      '</div></div>';
  }

  function renderVariants(product) {
    if (!product.variants || !product.variants.length) return '';
    return '<div class="detail-block">' +
      '<h4 class="detail-block-title">اندازه‌ها</h4>' +
      '<div class="variant-chips">' +
      '<span class="variant-chip">سایز عادی</span>' +
      product.variants.map(function(v) {
        var delta = v.price_delta ? ' <span class="delta">+' + formatPrice(v.price_delta) + '</span>' : '';
        return '<span class="variant-chip">' + v.label + delta + '</span>';
      }).join('') +
      '</div></div>';
  }

  function renderGallery(product, opts) {
    if (!opts.showGallery) return '';
    if (!product.images || !product.images.gallery || !product.images.gallery.length) return '';
    return '<div class="detail-gallery">' +
      product.images.gallery.map(function(src) {
        return '<div class="gallery-thumb" onclick="Lightbox.open(\'' + src + '\')">' +
          '<img src="' + src + '" alt="" loading="lazy"></div>';
      }).join('') +
      '</div>';
  }

  function render(product, container, opts) {
    opts = opts || {};
    var html = '';

    // Photo (main)
    if (product.images && product.images.photo) {
      html += '<div class="detail-photo" onclick="Lightbox.open(\'' + product.images.photo + '\')">' +
        '<img src="' + product.images.photo + '" alt="' + product.name + '" loading="lazy">' +
        '</div>';
    } else if (opts.showMissingImageBadge) {
      html += '<div class="detail-photo detail-photo-missing">' +
        '<span class="missing-badge">عکس در انتظار تأمین</span></div>';
    }

    // Header
    html += '<div class="detail-header">';
    html += '<h2 class="detail-name">' + product.name + '</h2>';
    html += '<div class="detail-price">' + formatPrice(product.price) + '</div>';
    html += '<p class="detail-desc">' + (product.description || '') + '</p>';
    html += renderStatus(product);
    html += '</div>';

    // Body
    html += '<div class="detail-body">';
    html += renderIngredients(product);
    html += renderAllergens(product);
    html += renderVariants(product);
    html += '</div>';

    // Gallery
    html += renderGallery(product, opts);

    container.innerHTML = html;

    // Set deep link
    if (history && history.replaceState && product.id) {
      history.replaceState(null, '', '#p-' + product.id);
    }
  }

  return { render: render };
})();
