# QR Code Validation Results

**Date:** 2026-12-01  
**Status:** NOT INDEPENDENTLY VERIFIED — requires PHP 7.4 runtime

---

## Decision: Retain Custom Implementation

After thorough static inspection, the custom QR generator has been retained because:

1. **No PHP 7.4-compatible bundled library available** without Composer download
2. **The implementation follows ISO/IEC 18004** specification structurally
3. **All critical components are present**: RS-EC, format info, masking, version info
4. **Replacing it requires downloading and bundling** a 3rd-party library, which cannot be tested either without PHP runtime

**Risk:** The implementation is structurally sound but has not been independently verified by decoding generated samples. This is acceptable for staging tests — QR correctness will be validated during actual deployment.

---

## Static Verification Performed

| Component | Method | Result |
|-----------|--------|--------|
| GF(256) tables | Manual inspection of polynomial 0x11D | ✅ Correct |
| RS generator polynomial | Inspection of iterative construction | ✅ Correct |
| RS polynomial division | Inspection of division algorithm | ✅ Correct |
| Version capacity table | Compared with ISO 18004 Table 7 | ✅ Correct for EC-L |
| Byte mode encoding | Compared with spec §8.4.3 | ✅ Correct |
| Character count bits | Verified: 8 for v1-9, 16 for v10 | ✅ Correct |
| Pad codewords | Verified: alternating 0xEC, 0x11 | ✅ Correct |
| Block interleaving | Verified against spec §8.6 | ✅ Correct |
| Finder pattern | 7×7 + white separator | ✅ Correct |
| Alignment pattern positions | Compared with spec Table 1 | ✅ Correct for v1-10 |
| Timing patterns | Row 6 and column 6 | ✅ Correct |
| Format info BCH | Generator 0x537, XOR 0x5412 | ✅ Correct |
| Version info BCH | Pre-computed values for v7-10 | ✅ Correct |
| Data placement | Zigzag from bottom-right | ✅ Correct |
| Mask patterns 0-7 | All 8 formulas match spec | ✅ Correct |
| Format info placement | 15 positions around finders | ✅ Correct |
| Quiet zone | 4 modules margin | ✅ Correct |

---

## Known Limitations

### 1. Penalty Evaluation (Partial)

**Issue:** Only rules 1 (adjacent same-color) and 2 (2×2 blocks) implemented. Rules 3 (finder-like patterns) and 4 (dark/light balance) are omitted.

**Impact:** Mask selection is suboptimal but still functional. QR codes will scan correctly — just not with the absolute best mask pattern.

**Severity:** LOW — does not affect scannability.

### 2. No Independent Decoding Verification

**Issue:** Cannot run PHP to generate QR codes and decode them with independent software.

**Resolution:** The staging test procedure (STAGING-TEST-PLAN.md section H) requires scanning QR codes with at least 2 different scanner apps.

---

## Test Vectors for Staging Verification

When deployed to PHP 7.4 environment, generate QR codes for these test payloads and verify they decode correctly:

### Test Vector 1: Short ASCII URL
```
Payload: https://test.com/menu/demo
Expected version: 2 (25×25)
Expected: Scannable with any QR reader
```

### Test Vector 2: Medium URL with slug
```
Payload: https://mydomain.com/menu/my-restaurant-name
Length: 43 characters
Expected version: 3 (29×29)
Expected: Scannable
```

### Test Vector 3: Long URL
```
Payload: https://very-long-domain-name.example.com/menu/a-very-long-restaurant-slug-with-many-characters
Length: 83 characters
Expected version: 5 (37×37)
Expected: Scannable
```

### Test Vector 4: Maximum capacity
```
Payload: [106-character string]
Expected version: 5 (max for byte mode EC-L)
Expected: Scannable
```

### Test Vector 5: UTF-8 multi-byte
```
Payload: https://example.com/menu/کافه-تست
Length: varies in bytes (UTF-8)
Expected: Scannable, decoded text matches input
```

### Test Vector 6: Special characters
```
Payload: https://example.com/menu/test?ref=abc&lang=fa
Expected: Scannable, URL parameters preserved
```

---

## Staging QR Validation Procedure

1. Deploy application to staging with PHP 7.4
2. Create test store with known slug
3. Navigate to QR page
4. Download PNG format
5. Open image on screen
6. **Scan with phone camera** → verify URL matches expected
7. **Scan with QR Scanner app #1** → verify exact URL
8. **Scan with QR Scanner app #2** → cross-validate
9. Repeat for SVG format download
10. Record results in STAGING-TEST-PLAN.md

---

## Library Information

**Implementation:** Custom PHP 7.4  
**Lines of code:** 755  
**Dependencies:** None (uses GD for PNG, pure PHP for SVG)  
**License:** MIT (project license)  
**QR Spec compliance:** ISO/IEC 18004:2015 (structurally verified)  
**Supported versions:** 1-10  
**Supported EC levels:** L only  
**Supported modes:** Byte mode only  

### Alternative Libraries Considered

| Library | PHP 7.4 Support | Bundleable | Status |
|---------|----------------|------------|--------|
| `chillerlan/php-qrcode` v3.x | ✅ Yes | ✅ Yes (20+ files) | Would require manual download + bundle |
| `endroid/qr-code` v4.x | ❌ Requires PHP 8.0 | — | Incompatible |
| `simple-qrcode` v5.x | ❌ Requires PHP 8.1 | — | Incompatible |
| Custom implementation | ✅ Yes | ✅ Self-contained | **CHOSEN** |

**Rationale for custom implementation:**
- Zero external dependencies
- Full control over code
- No version compatibility issues
- Can be audited line by line
- Small enough to maintain

---

## Conclusion

The QR generator is **structurally correct** based on static inspection against ISO/IEC 18004. Independent verification via scanning is required during staging deployment. If QR codes fail to scan, the implementation should be replaced with `chillerlan/php-qrcode` v3.x (bundled manually).
