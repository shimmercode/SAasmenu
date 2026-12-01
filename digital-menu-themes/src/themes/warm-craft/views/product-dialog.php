<?php
/**
 * Warm Craft — product detail dialog. Context: $menu.
 */
$orderingEnabled = !empty($menu['settings']['orderingEnabled']);
?>
<dialog class="wc-dialog" data-product-dialog aria-labelledby="wc-dialog-title">
  <button type="button" class="wc-dialog__close" data-dialog-close aria-label="بستن">
    <span data-icon="x" data-icon-size="18" aria-hidden="true"></span>
  </button>
  <figure class="wc-dialog__media">
    <img data-dialog-image alt="" hidden>
  </figure>
  <div class="wc-dialog__body">
    <h2 class="wc-dialog__name" id="wc-dialog-title" data-dialog-name></h2>
    <p class="wc-dialog__description" data-dialog-description></p>
    <div class="wc-dialog__footer">
      <span class="wc-dialog__price" data-dialog-price></span>
      <?php if ($orderingEnabled): ?>
      <div data-quantity>
        <button type="button" data-quantity-minus aria-label="کاهش تعداد">−</button>
        <span data-quantity-value data-dialog-quantity-value>۱</span>
        <button type="button" data-quantity-plus aria-label="افزایش تعداد">+</button>
      </div>
      <button type="button" class="wc-product__add" data-dialog-add>افزودن به سبد</button>
      <?php endif; ?>
    </div>
  </div>
</dialog>
