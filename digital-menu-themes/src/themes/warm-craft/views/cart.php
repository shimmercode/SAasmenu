<?php
/**
 * Warm Craft — cart panel. Context: $menu.
 */
if (empty($menu['settings']['orderingEnabled'])) {
    return;
}
?>
<aside class="wc-cart" id="wc-cart" data-cart-panel aria-hidden="true" aria-label="سبد خرید">
  <div class="wc-cart__header">
    <h2 class="wc-cart__title">سبد خرید</h2>
    <button type="button" class="wc-dialog__close" data-cart-toggle aria-label="بستن سبد">
      <span data-icon="x" data-icon-size="18" aria-hidden="true"></span>
    </button>
  </div>
  <div class="wc-cart__items" data-cart-items></div>
  <p class="wc-cart__empty" data-cart-empty>سبد خرید شما خالی است.</p>
  <div class="wc-cart__footer">
    <span>جمع کل</span>
    <span class="wc-cart__total" data-cart-total>۰</span>
  </div>
</aside>
