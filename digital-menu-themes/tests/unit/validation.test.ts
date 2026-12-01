import { test } from "node:test";
import assert from "node:assert/strict";
import { isRecord, isSafeThemeId, isSafeImageUrl } from "../../src/core/utils/validation.js";
import { debounce } from "../../src/core/utils/debounce.js";
import { throttle } from "../../src/core/utils/throttle.js";

test("isRecord", () => {
  assert.equal(isRecord({}), true);
  assert.equal(isRecord([]), false);
  assert.equal(isRecord(null), false);
});

test("isSafeThemeId allows kebab-case only", () => {
  assert.equal(isSafeThemeId("dark-luxury"), true);
  assert.equal(isSafeThemeId("../etc/passwd"), false);
  assert.equal(isSafeThemeId("Dark_Luxury"), false);
  assert.equal(isSafeThemeId(""), false);
});

test("isSafeImageUrl blocks javascript/data", () => {
  assert.equal(isSafeImageUrl("/assets/x.jpg"), true);
  assert.equal(isSafeImageUrl("https://cdn.example.com/x.jpg"), true);
  assert.equal(isSafeImageUrl("javascript:alert(1)"), false);
  assert.equal(isSafeImageUrl("data:text/html,<script>"), false);
  assert.equal(isSafeImageUrl(""), false);
});

test("debounce delays execution", async () => {
  let calls = 0;
  const fn = debounce(() => calls++, 20);
  fn();
  fn();
  fn();
  await new Promise((r) => setTimeout(r, 40));
  assert.equal(calls, 1);
});

test("throttle limits execution", async () => {
  let calls = 0;
  const fn = throttle(() => calls++, 30);
  fn();
  fn();
  fn();
  assert.equal(calls, 1);
  await new Promise((r) => setTimeout(r, 50));
  fn();
  assert.equal(calls, 2);
});
