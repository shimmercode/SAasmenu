import { test } from "node:test";
import assert from "node:assert/strict";
import { formatPrice, toPersianDigits } from "../../src/core/formatters/currency.js";
import { formatCount } from "../../src/core/formatters/number.js";
import { cleanText, truncate } from "../../src/core/formatters/text.js";
import { isRtl, directionForLocale, escapeHtml } from "../../src/core/formatters/rtl.js";

const TOMAN = { code: "IRR", symbol: "تومان", numeralSystem: "persian" as const };

test("formatPrice uses Persian numerals + symbol", () => {
  assert.equal(formatPrice(185000, TOMAN), "۱۸۵٬۰۰۰ تومان");
  assert.equal(formatPrice(0, TOMAN), "۰ تومان");
});

test("formatPrice latin mode", () => {
  assert.equal(formatPrice(185000, { code: "USD", symbol: "$", numeralSystem: "latin" }), "185,000 $");
});

test("toPersianDigits converts all digits", () => {
  assert.equal(toPersianDigits("0123456789"), "۰۱۲۳۴۵۶۷۸۹");
});

test("formatCount groups and converts", () => {
  assert.equal(formatCount(12), "۱۲");
  assert.equal(formatCount(12, false), "12");
});

test("cleanText collapses whitespace", () => {
  assert.equal(cleanText("  سلام   دنیا  "), "سلام دنیا");
  assert.equal(cleanText(null), "");
});

test("truncate respects max length", () => {
  assert.equal(truncate("سلام دنیا", 20), "سلام دنیا");
  assert.ok(truncate("سلام دنیا خوب", 5).endsWith("…"));
});

test("rtl helpers", () => {
  assert.equal(isRtl("fa-IR"), true);
  assert.equal(isRtl("en-US"), false);
  assert.equal(directionForLocale("fa-IR"), "rtl");
  assert.equal(directionForLocale("en-US"), "ltr");
});

test("escapeHtml escapes markup", () => {
  assert.equal(escapeHtml('<b>"x"</b>'), "&lt;b&gt;&quot;x&quot;&lt;/b&gt;");
});
