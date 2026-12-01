/** Quantity stepper controller for [data-quantity] groups. */
export class QuantityController {
  init(): void {
    document.addEventListener("click", (event) => {
      const target = event.target as HTMLElement;
      const group = target.closest<HTMLElement>("[data-quantity]");
      if (!group) return;
      const valueEl = group.querySelector("[data-quantity-value]");
      if (!valueEl) return;
      let value = Number(valueEl.textContent ?? "1");
      if (target.closest("[data-quantity-minus]")) value = Math.max(1, value - 1);
      else if (target.closest("[data-quantity-plus]")) value = Math.min(99, value + 1);
      else return;
      valueEl.textContent = String(value);
      group.setAttribute("data-value", String(value));
    });
  }
}
