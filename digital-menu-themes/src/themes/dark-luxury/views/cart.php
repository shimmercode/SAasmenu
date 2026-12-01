<?php
/**
 * Dark Luxury — cart panel. Context: $menu.
 */
if (empty($menu['settings']['orderingEnabled'])) {
    return;
}
?>
<aside class="dl-cart" id="dl-cart" data-cart-panel aria-hidden="true" aria-label="سبد خرید">
  <div class="dl-cart__header">
    <h2 class="dl-cart__title">سبد خرید</h2>
    <button type="button" class="dl-dialog__close" data-cart-toggle aria-label="بستن سبد">
      <span data-icon="x" data-icon-size="18" aria-hidden="true"></span>
    </button>
  </div>
  <div class="dl-cart__items" data-cart-items></div>
  <p class="dl-cart__empty" data-cart-empty>سبد خرید شما خالی است.</p>
  <div class="dl-cart__footer">
    <span>جمع کل</span>
    <span class="dl-cart__total" data-cart-total>۰</span>
  </div>
</aside>
