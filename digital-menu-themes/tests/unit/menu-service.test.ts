import { test } from "node:test";
import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import { join, dirname } from "node:path";
import { fileURLToPath } from "node:url";
import { MenuService } from "../../src/core/services/menu-service.js";
import { CategoryService } from "../../src/core/services/category-service.js";
import { ProductService } from "../../src/core/services/product-service.js";
import { AvailabilityService } from "../../src/core/services/availability-service.js";
import type { Menu } from "../../src/core/contracts/menu.js";

const root = join(dirname(fileURLToPath(import.meta.url)), "..", "..");
const fixture = JSON.parse(readFileSync(join(root, "tests", "fixtures", "sample-menu.json"), "utf8")) as Menu;
const menuService = new MenuService(fixture);

test("menu service exposes restaurant + categories", () => {
  assert.equal(menuService.getRestaurant().name, "کافه نور");
  assert.equal(menuService.getCategories().length, 3);
});

test("getProduct finds products across categories", () => {
  const product = menuService.getProduct("classic-latte");
  assert.equal(product?.name, "لته کلاسیک");
  assert.equal(menuService.getProduct("missing"), undefined);
});

test("category + product services work", () => {
  const categories = new CategoryService(menuService);
  assert.equal(categories.listVisible().length, 3);
  assert.equal(categories.getById("coffee")?.name, "قهوه و نوشیدنی");
  const products = new ProductService(menuService);
  assert.equal(products.getById("avocado-toast")?.price, 185000);
  assert.equal(products.isPurchasable(products.getById("iced-latte") as never), false);
});

test("availability service reports unavailable products", () => {
  const availability = new AvailabilityService(menuService);
  assert.equal(availability.isAvailable("iced-latte"), false);
  assert.equal(availability.isAvailable("classic-latte"), true);
  assert.ok(availability.unavailableProducts().some((p) => p.id === "iced-latte"));
});

test("fixture has at least 9 products and 3 categories", () => {
  const total = fixture.categories.reduce((n, c) => n + c.products.length, 0);
  assert.ok(total >= 9, `expected >= 9 products, got ${total}`);
  assert.ok(fixture.categories.length >= 3);
});
