import { test } from "node:test";
import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { join, dirname } from "node:path";
import { fileURLToPath } from "node:url";
import { MenuService } from "../../src/core/services/menu-service.js";
import { CartService } from "../../src/core/services/cart-service.js";
import type { Menu } from "../../src/core/contracts/menu.js";

const root = join(dirname(fileURLToPath(import.meta.url)), "..", "..");
const fixture = JSON.parse(readFileSync(join(root, "tests", "fixtures", "sample-menu.json"), "utf8")) as Menu;

test("cart add/update/remove + totals", () => {
  const cart = new CartService(new MenuService(fixture));
  cart.clear();
  cart.add("classic-latte", 2);
  cart.add("butter-croissant", 1);
  assert.equal(cart.quantityOf("classic-latte"), 2);
  const totals = cart.totals();
  assert.equal(totals.itemCount, 3);
  assert.equal(totals.subtotal, 85000 * 2 + 95000);
  cart.update("classic-latte", 1);
  assert.equal(cart.quantityOf("classic-latte"), 1);
  cart.update("classic-latte", 0);
  assert.equal(cart.quantityOf("classic-latte"), 0);
  cart.remove("butter-croissant");
  assert.equal(cart.totals().itemCount, 0);
  cart.clear();
});

test("cart ignores unavailable and unknown products", () => {
  const cart = new CartService(new MenuService(fixture));
  cart.clear();
  cart.add("iced-latte", 1); // unavailable in fixture
  cart.add("does-not-exist", 1);
  assert.equal(cart.totals().itemCount, 0);
  cart.clear();
});

test("cart notifies subscribers", () => {
  const cart = new CartService(new MenuService(fixture));
  cart.clear();
  let calls = 0;
  const unsubscribe = cart.subscribe(() => calls++);
  cart.add("classic-latte", 1);
  assert.equal(calls, 1);
  unsubscribe();
  cart.clear();
});
