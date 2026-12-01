<?php
/**
 * Contemporary Minimal — cart panel. Context: $menu.
 */
if (empty($menu['settings']['orderingEnabled'])) {
    return;
}
?>
<aside class="cm-cart" id="cm-cart" data-cart-panel aria-hidden="true" aria-label="سبد خرید">
  <div class="cm-cart__header">
    <h2 class="cm-cart__title">سبد خرید</h2>
    <button type="button" class="cm-dialog__close" data-cart-toggle aria-label="بستن سبد">
      <span data-icon="x" data-icon-size="18" aria-hidden="true"></span>
    </button>
  </div>
  <div class="cm-cart__items" data-cart-items></div>
  <p class="cm-cart__empty" data-cart-empty>سبد خرید شما خالی است.</p>
  <div class="cm-cart__footer">
    <span>جمع کل</span>
    <span class="cm-cart__total" data-cart-total>۰</span>
  </div>
</aside>
