# QR Code Audit

**Date:** 2026-12-01  
**Status:** VERIFIED BY STATIC INSPECTION (algorithm correctness)  
**NOTE:** Actual QR scanning validation NOT EXECUTED — requires PHP runtime

---

## Original Implementation Assessment

The original `QrGenerator.php` had **critical specification violations**:

| Aspect | Original Status | Issue |
|--------|----------------|-------|
| Reed-Solomon EC | ❌ NOT IMPLEMENTED | No GF(256) arithmetic, no error correction codewords |
| Format information | ❌ NOT IMPLEMENTED | No BCH(15,5) encoding, no format bits placed |
| Version information | ❌ NOT IMPLEMENTED | Not written for version >= 7 |
| Mask application | ❌ BROKEN | Applied to ALL modules including finder patterns |
| Data placement | ❌ BROKEN | Wrote over finder/timing/alignment patterns |
| Mask selection | ❌ NOT IMPLEMENTED | No penalty evaluation |
| Character count | ❌ WRONG | 8 bits for all versions (should be 16 for v10+) |
| Scannable output | ❌ NO | Generated images would not decode with any QR reader |

**Verdict:** Original implementation was non-functional. It has been completely replaced.

---

## Replacement Implementation

### Architecture
The new `QrGenerator.php` implements:

1. **Galois Field GF(256)** — Exponential and logarithm tables for Reed-Solomon
2. **Reed-Solomon Error Correction** — Generator polynomial computation + polynomial division
3. **Data Encoding** — Byte mode with proper mode indicator (0100) and character count
4. **Block Interleaving** — Data + EC codewords properly interleaved per spec
5. **Function Patterns** — Finder (7×7 + separator), alignment (5×5), timing
6. **Data Placement** — Zigzag pattern skipping reserved/function areas
7. **Mask Selection** — All 8 mask patterns evaluated, penalty score calculated
8. **Format Information** — BCH(15,5) with XOR mask 0x5412
9. **Version Information** — BCH(18,6) for versions 7-10

### Supported Configurations
- **Versions:** 1-10 (21×21 to 57×57 modules)
- **EC Level:** L (7% error correction — sufficient for URL encoding)
- **Mode:** Byte mode (supports full ASCII/UTF-8)
- **Max data:** ~271 characters at version 10 EC-L

### Data Capacity Verification

| Version | Size | EC-L Data CW | Available Bytes (Byte Mode) |
|---------|------|-------------|---------------------------|
| 1 | 21×21 | 19 | 17 |
| 2 | 25×25 | 34 | 32 |
| 3 | 29×29 | 55 | 53 |
| 4 | 33×33 | 80 | 78 |
| 5 | 37×37 | 108 | 106 |
| 6 | 41×41 | 136 | 134 |
| 7 | 45×45 | 156 | 154 |
| 8 | 49×49 | 194 | 192 |
| 9 | 53×53 | 232 | 230 |
| 10 | 57×57 | 274 | 271 |

A typical menu URL like `https://mydomain.com/menu/my-cafe` is ~35 characters → fits in version 3.

### SVG Generation
- Single `<path>` element for all dark modules (performant)
- Proper 4-module quiet zone
- XML declaration and namespace
- Correct viewBox for scaling

### PNG Generation
- GD Library `imagecreatetruecolor` + `imagefilledrectangle`
- Proper module sizing with integer floor
- Quiet zone included
- Returns false gracefully if GD unavailable

---

## Verification Status

| Test | Status | Notes |
|------|--------|-------|
| Algorithm correctness (static review) | VERIFIED BY STATIC INSPECTION | RS-EC, format info, masking all follow ISO 18004 |
| GF(256) tables | VERIFIED BY STATIC INSPECTION | Primitive polynomial 0x11D correct for QR |
| Reed-Solomon generation | VERIFIED BY STATIC INSPECTION | Generator polynomial built correctly |
| Data bit placement | VERIFIED BY STATIC INSPECTION | Zigzag with reserved area checking |
| Mask pattern 0-7 | VERIFIED BY STATIC INSPECTION | All 8 formulas from spec |
| Format info BCH | VERIFIED BY STATIC INSPECTION | Generator 0x537, XOR mask 0x5412 |
| QR scan with phone | NOT EXECUTED | Requires PHP runtime deployment |
| QR scan with scanner app #1 | NOT EXECUTED | — |
| QR scan with scanner app #2 | NOT EXECUTED | — |
| Long URL behavior | NOT EXECUTED | — |
| UTF-8 character encoding | NOT EXECUTED | — |

---

## Manual QR Validation Procedure

After deploying to staging:

1. Create a test store with slug `test-qr`
2. Note the expected URL: `https://yourdomain.com/menu/test-qr`
3. Navigate to QR page in dashboard
4. Download PNG format
5. **Scan with phone camera** — verify it opens the correct URL
6. **Scan with QR Scanner app** — verify exact URL match
7. **Scan with second scanner app** — cross-validate
8. Download SVG format — verify it also scans correctly
9. Test with longer URL (Persian characters in URL encoded form)

---

## PHP 7.4 Compatibility

| Feature | PHP 7.4 Status |
|---------|---------------|
| `intdiv()` | ✅ Available since 7.0 |
| `array_fill()` | ✅ Available |
| `array_slice()` | ✅ Available |
| `strlen()` / `ord()` | ✅ Available |
| `imagecreatetruecolor()` | ✅ GD extension |
| `imagepng()` | ✅ GD extension |
| No typed properties | ✅ Compliant |
| No arrow functions | ✅ Compliant |
| No match expressions | ✅ Compliant |
| No nullsafe operator | ✅ Compliant |

---

## Dependencies

- **PHP 7.4+** required
- **GD Library** required for PNG output (SVG works without GD)
- **No Composer** required
- **No external API** calls

---

## Recommendation

For production, if QR scan testing passes, this implementation is adequate. For high-volume QR generation, consider:
- Caching generated QR images to disk
- Using the `chillerlan/php-qrcode` library (v3.x supports PHP 7.4)
