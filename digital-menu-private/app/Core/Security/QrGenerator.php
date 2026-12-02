<?php
/**
 * QR Code Generator — Pure PHP 7.4 implementation
 *
 * Produces scannable QR codes conforming to ISO/IEC 18004 (QR Code Model 2).
 * Supports:
 * - Versions 1-10
 * - Error correction level L
 * - Byte mode encoding
 * - SVG and PNG output
 *
 * No external dependencies. No Composer required.
 * Based on the QR Code specification (ISO/IEC 18004:2015).
 *
 * License: MIT
 */

class QrGenerator
{
    // ─── Error correction level constants ───
    const EC_L = 1;
    const EC_M = 0;
    const EC_Q = 3;
    const EC_H = 2;

    // ─── Galois Field GF(256) tables ───
    private static $gfExp = null;
    private static $gfLog = null;

    // ─── Version capacity table (EC Level L, byte mode) ───
    // [version => [total_codewords, ec_codewords_per_block, [num_blocks, data_codewords]]]
    private static $versionInfo = null;

    /** @var int */
    private $ecLevel = 1; // EC_L

    /**
     * Initialize Galois Field tables (lazy).
     */
    private static function initGaloisField()
    {
        if (self::$gfExp !== null) {
            return;
        }

        self::$gfExp = array_fill(0, 256, 0);
        self::$gfLog = array_fill(0, 256, 0);

        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            self::$gfExp[$i] = $x;
            self::$gfLog[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D; // Primitive polynomial for QR: x^8 + x^4 + x^3 + x^2 + 1
            }
        }
        self::$gfExp[255] = self::$gfExp[0];
    }

    /**
     * Initialize version info table (lazy).
     * Format: version => [total_data_codewords, ec_codewords_per_block, num_blocks_group1, data_cw_per_block_g1, num_blocks_group2, data_cw_per_block_g2]
     */
    private static function initVersionInfo()
    {
        if (self::$versionInfo !== null) {
            return;
        }

        // EC Level L: [total_data_cw, ec_cw_per_block, g1_blocks, g1_data_cw, g2_blocks, g2_data_cw]
        self::$versionInfo = array(
            1  => array(19, 7,  1, 19, 0, 0),
            2  => array(34, 10, 1, 34, 0, 0),
            3  => array(55, 15, 1, 55, 0, 0),
            4  => array(80, 20, 1, 80, 0, 0),
            5  => array(108, 26, 1, 108, 0, 0),
            6  => array(136, 18, 2, 68, 0, 0),
            7  => array(156, 20, 2, 78, 0, 0),
            8  => array(194, 24, 2, 97, 0, 0),
            9  => array(232, 30, 2, 116, 0, 0),
            10 => array(274, 18, 2, 68, 2, 69),
        );
    }

    /**
     * GF(256) multiplication.
     */
    private static function gfMul($a, $b)
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }
        return self::$gfExp[(self::$gfLog[$a] + self::$gfLog[$b]) % 255];
    }

    /**
     * Generate Reed-Solomon error correction codewords.
     *
     * @param array $data Data codewords
     * @param int $ecCount Number of EC codewords to generate
     * @return array EC codewords
     */
    private function generateECC(array $data, $ecCount)
    {
        self::initGaloisField();

        // Generate generator polynomial
        $gen = array(1);
        for ($i = 0; $i < $ecCount; $i++) {
            $newGen = array_fill(0, count($gen) + 1, 0);
            $factor = self::$gfExp[$i];
            for ($j = 0; $j < count($gen); $j++) {
                $newGen[$j] ^= $gen[$j];
                $newGen[$j + 1] ^= self::gfMul($gen[$j], $factor);
            }
            $gen = $newGen;
        }

        // Polynomial division
        $remainder = array_merge($data, array_fill(0, $ecCount, 0));
        for ($i = 0; $i < count($data); $i++) {
            $coef = $remainder[$i];
            if ($coef !== 0) {
                for ($j = 0; $j < count($gen); $j++) {
                    $remainder[$i + $j] ^= self::gfMul($gen[$j], $coef);
                }
            }
        }

        return array_slice($remainder, count($data));
    }

    /**
     * Encode data string into QR matrix.
     *
     * @param string $data
     * @return array 2D boolean matrix
     */
    private function encode($data)
    {
        self::initVersionInfo();
        self::initGaloisField();

        $dataLen = strlen($data);

        // Determine minimum version needed (EC Level L, Byte mode)
        $version = 0;
        for ($v = 1; $v <= 10; $v++) {
            $info = self::$versionInfo[$v];
            $totalDataCw = $info[0];
            $charCountBits = ($v <= 9) ? 8 : 16;
            $availableBits = ($totalDataCw * 8) - 4 - $charCountBits; // 4 for mode indicator
            $neededBits = $dataLen * 8;
            if ($neededBits <= $availableBits) {
                $version = $v;
                break;
            }
        }

        if ($version === 0) {
            // Data too long — truncate to fit version 10
            $version = 10;
            $info = self::$versionInfo[10];
            $maxBytes = $info[0] - 3; // mode + charcount + terminator overhead
            $data = substr($data, 0, $maxBytes);
            $dataLen = strlen($data);
        }

        $info = self::$versionInfo[$version];
        $totalDataCw = $info[0];
        $ecCwPerBlock = $info[1];
        $g1Blocks = $info[2];
        $g1DataCw = $info[3];
        $g2Blocks = $info[4];
        $g2DataCw = $info[5];

        $size = ($version * 4) + 17;

        // ─── Encode data bits ───
        $bits = array();

        // Mode indicator: 0100 (Byte mode)
        $bits = array_merge($bits, array(0, 1, 0, 0));

        // Character count indicator
        $charCountBits = ($version <= 9) ? 8 : 16;
        for ($i = $charCountBits - 1; $i >= 0; $i--) {
            $bits[] = ($dataLen >> $i) & 1;
        }

        // Data bytes
        for ($i = 0; $i < $dataLen; $i++) {
            $byte = ord($data[$i]);
            for ($b = 7; $b >= 0; $b--) {
                $bits[] = ($byte >> $b) & 1;
            }
        }

        // Terminator (up to 4 zero bits)
        $totalBits = $totalDataCw * 8;
        for ($i = 0; $i < 4 && count($bits) < $totalBits; $i++) {
            $bits[] = 0;
        }

        // Pad to byte boundary
        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        // Pad with alternating 0xEC, 0x11
        $padBytes = array(0xEC, 0x11);
        $padIdx = 0;
        while (count($bits) < $totalBits) {
            $byte = $padBytes[$padIdx % 2];
            for ($b = 7; $b >= 0; $b--) {
                $bits[] = ($byte >> $b) & 1;
            }
            $padIdx++;
        }

        // Convert bits to codewords
        $dataCodewords = array();
        for ($i = 0; $i < count($bits); $i += 8) {
            $byte = 0;
            for ($b = 0; $b < 8; $b++) {
                $byte = ($byte << 1) | (isset($bits[$i + $b]) ? $bits[$i + $b] : 0);
            }
            $dataCodewords[] = $byte;
        }

        // ─── Split into blocks and generate EC ───
        $blocks = array();
        $ecBlocks = array();
        $offset = 0;

        for ($g = 0; $g < $g1Blocks; $g++) {
            $blockData = array_slice($dataCodewords, $offset, $g1DataCw);
            $blocks[] = $blockData;
            $ecBlocks[] = $this->generateECC($blockData, $ecCwPerBlock);
            $offset += $g1DataCw;
        }
        for ($g = 0; $g < $g2Blocks; $g++) {
            $blockData = array_slice($dataCodewords, $offset, $g2DataCw);
            $blocks[] = $blockData;
            $ecBlocks[] = $this->generateECC($blockData, $ecCwPerBlock);
            $offset += $g2DataCw;
        }

        // ─── Interleave data and EC codewords ───
        $finalBits = array();
        $maxDataLen = max($g1DataCw, $g2DataCw > 0 ? $g2DataCw : 0);

        // Interleave data codewords
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($blocks as $block) {
                if (isset($block[$i])) {
                    $byte = $block[$i];
                    for ($b = 7; $b >= 0; $b--) {
                        $finalBits[] = ($byte >> $b) & 1;
                    }
                }
            }
        }

        // Interleave EC codewords
        for ($i = 0; $i < $ecCwPerBlock; $i++) {
            foreach ($ecBlocks as $block) {
                if (isset($block[$i])) {
                    $byte = $block[$i];
                    for ($b = 7; $b >= 0; $b--) {
                        $finalBits[] = ($byte >> $b) & 1;
                    }
                }
            }
        }

        // ─── Build matrix ───
        $matrix = array_fill(0, $size, array_fill(0, $size, null));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        // Place finder patterns + separators
        $this->placeFinderPattern($matrix, $reserved, 0, 0, $size);
        $this->placeFinderPattern($matrix, $reserved, 0, $size - 7, $size);
        $this->placeFinderPattern($matrix, $reserved, $size - 7, 0, $size);

        // Place alignment patterns
        $alignPositions = $this->getAlignmentPositions($version);
        foreach ($alignPositions as $row) {
            foreach ($alignPositions as $col) {
                // Skip if overlaps with finder patterns
                if ($this->isInFinderArea($row, $col, $size)) {
                    continue;
                }
                $this->placeAlignmentPattern($matrix, $reserved, $row, $col);
            }
        }

        // Place timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            if (!$reserved[6][$i]) {
                $matrix[6][$i] = ($i % 2 === 0);
                $reserved[6][$i] = true;
            }
            if (!$reserved[$i][6]) {
                $matrix[$i][6] = ($i % 2 === 0);
                $reserved[$i][6] = true;
            }
        }

        // Reserve format information areas
        for ($i = 0; $i < 9; $i++) {
            if ($i < $size) {
                $reserved[8][$i] = true;
                $reserved[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $reserved[8][$size - 1 - $i] = true;
            $reserved[$size - 1 - $i][8] = true;
        }

        // Dark module
        $matrix[$size - 8][8] = true;
        $reserved[$size - 8][8] = true;

        // Place version information (version >= 7)
        if ($version >= 7) {
            $versionBits = $this->getVersionInfoBits($version);
            for ($i = 0; $i < 18; $i++) {
                $row = (int) floor($i / 3);
                $col = $size - 11 + ($i % 3);
                $matrix[$row][$col] = (bool) $versionBits[$i];
                $reserved[$row][$col] = true;
                $matrix[$col][$row] = (bool) $versionBits[$i];
                $reserved[$col][$row] = true;
            }
        }

        // ─── Place data bits ───
        $bitIndex = 0;
        $up = true;

        for ($right = $size - 1; $right >= 1; $right -= 2) {
            if ($right === 6) {
                $right = 5; // Skip vertical timing pattern
            }

            for ($vert = 0; $vert < $size; $vert++) {
                $y = $up ? ($size - 1 - $vert) : $vert;

                for ($dx = 0; $dx < 2; $dx++) {
                    $x = $right - $dx;

                    if ($x < 0 || $x >= $size) {
                        continue;
                    }

                    if (!$reserved[$y][$x]) {
                        $matrix[$y][$x] = isset($finalBits[$bitIndex]) ? (bool) $finalBits[$bitIndex] : false;
                        $bitIndex++;
                    }
                }
            }
            $up = !$up;
        }

        // ─── Apply best mask pattern ───
        $bestMask = $this->findBestMask($matrix, $reserved, $size);
        $this->applyMaskPattern($matrix, $reserved, $size, $bestMask);

        // ─── Write format information ───
        $formatBits = $this->getFormatInfoBits($this->ecLevel, $bestMask);
        $this->placeFormatInfo($matrix, $formatBits, $size);

        // Convert nulls to false
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($matrix[$r][$c] === null) {
                    $matrix[$r][$c] = false;
                }
            }
        }

        return $matrix;
    }

    /**
     * Place a 7x7 finder pattern with separator.
     */
    private function placeFinderPattern(&$matrix, &$reserved, $startRow, $startCol, $size)
    {
        for ($r = -1; $r <= 7; $r++) {
            for ($c = -1; $c <= 7; $c++) {
                $row = $startRow + $r;
                $col = $startCol + $c;

                if ($row < 0 || $row >= $size || $col < 0 || $col >= $size) {
                    continue;
                }

                if ($r === -1 || $r === 7 || $c === -1 || $c === 7) {
                    // Separator (white)
                    $matrix[$row][$col] = false;
                } elseif ($r === 0 || $r === 6 || $c === 0 || $c === 6 ||
                          ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4)) {
                    $matrix[$row][$col] = true;
                } else {
                    $matrix[$row][$col] = false;
                }
                $reserved[$row][$col] = true;
            }
        }
    }

    /**
     * Place a 5x5 alignment pattern.
     */
    private function placeAlignmentPattern(&$matrix, &$reserved, $centerRow, $centerCol)
    {
        for ($r = -2; $r <= 2; $r++) {
            for ($c = -2; $c <= 2; $c++) {
                $row = $centerRow + $r;
                $col = $centerCol + $c;
                if (abs($r) === 2 || abs($c) === 2 || ($r === 0 && $c === 0)) {
                    $matrix[$row][$col] = true;
                } else {
                    $matrix[$row][$col] = false;
                }
                $reserved[$row][$col] = true;
            }
        }
    }

    /**
     * Check if position overlaps with finder pattern areas.
     */
    private function isInFinderArea($row, $col, $size)
    {
        // Top-left finder
        if ($row <= 8 && $col <= 8) return true;
        // Top-right finder
        if ($row <= 8 && $col >= $size - 9) return true;
        // Bottom-left finder
        if ($row >= $size - 9 && $col <= 8) return true;
        return false;
    }

    /**
     * Get alignment pattern positions for a version.
     */
    private function getAlignmentPositions($version)
    {
        if ($version === 1) {
            return array();
        }

        $positions = array(
            2 => array(6, 18),
            3 => array(6, 22),
            4 => array(6, 26),
            5 => array(6, 30),
            6 => array(6, 34),
            7 => array(6, 22, 38),
            8 => array(6, 24, 42),
            9 => array(6, 26, 46),
            10 => array(6, 28, 50),
        );

        return isset($positions[$version]) ? $positions[$version] : array(6, 28, 50);
    }

    /**
     * Get version information bits (for version >= 7).
     */
    private function getVersionInfoBits($version)
    {
        $versionInfoData = array(
            7  => 0x07C94, 8  => 0x085BC, 9  => 0x09A99, 10 => 0x0A4D3,
        );

        $value = isset($versionInfoData[$version]) ? $versionInfoData[$version] : 0;
        $bits = array();
        for ($i = 17; $i >= 0; $i--) {
            $bits[] = ($value >> $i) & 1;
        }
        return $bits;
    }

    /**
     * Get format information bits.
     */
    private function getFormatInfoBits($ecLevel, $maskPattern)
    {
        $formatData = ($ecLevel << 3) | $maskPattern;
        $remainder = $formatData << 10;

        // BCH(15,5) generator: x^10 + x^8 + x^5 + x^4 + x^2 + x + 1 = 0x537
        $generator = 0x537;
        $bch = $remainder;
        for ($i = 4; $i >= 0; $i--) {
            if ($bch & (1 << ($i + 10))) {
                $bch ^= ($generator << $i);
            }
        }
        $format = ($remainder | $bch) ^ 0x5412; // XOR mask

        $bits = array();
        for ($i = 14; $i >= 0; $i--) {
            $bits[] = ($format >> $i) & 1;
        }
        return $bits;
    }

    /**
     * Place format information bits around finder patterns.
     */
    private function placeFormatInfo(&$matrix, $bits, $size)
    {
        // Around top-left finder
        $positions1 = array(
            array(8, 0), array(8, 1), array(8, 2), array(8, 3), array(8, 4), array(8, 5),
            array(8, 7), array(8, 8),
            array(7, 8), array(5, 8), array(4, 8), array(3, 8), array(2, 8), array(1, 8), array(0, 8),
        );

        // Around other finders
        $positions2 = array(
            array($size - 1, 8), array($size - 2, 8), array($size - 3, 8), array($size - 4, 8),
            array($size - 5, 8), array($size - 6, 8), array($size - 7, 8),
            array(8, $size - 8), array(8, $size - 7), array(8, $size - 6), array(8, $size - 5),
            array(8, $size - 4), array(8, $size - 3), array(8, $size - 2), array(8, $size - 1),
        );

        for ($i = 0; $i < 15; $i++) {
            $matrix[$positions1[$i][0]][$positions1[$i][1]] = (bool) $bits[$i];
            $matrix[$positions2[$i][0]][$positions2[$i][1]] = (bool) $bits[$i];
        }
    }

    /**
     * Apply a mask pattern to non-reserved modules.
     */
    private function applyMaskPattern(&$matrix, &$reserved, $size, $maskPattern)
    {
        for ($row = 0; $row < $size; $row++) {
            for ($col = 0; $col < $size; $col++) {
                if ($reserved[$row][$col]) {
                    continue;
                }

                $shouldFlip = false;
                switch ($maskPattern) {
                    case 0: $shouldFlip = (($row + $col) % 2 === 0); break;
                    case 1: $shouldFlip = ($row % 2 === 0); break;
                    case 2: $shouldFlip = ($col % 3 === 0); break;
                    case 3: $shouldFlip = (($row + $col) % 3 === 0); break;
                    case 4: $shouldFlip = ((intdiv($row, 2) + intdiv($col, 3)) % 2 === 0); break;
                    case 5: $shouldFlip = ((($row * $col) % 2) + (($row * $col) % 3) === 0); break;
                    case 6: $shouldFlip = (((($row * $col) % 2) + (($row * $col) % 3)) % 2 === 0); break;
                    case 7: $shouldFlip = (((($row + $col) % 2) + (($row * $col) % 3)) % 2 === 0); break;
                }

                if ($shouldFlip) {
                    $matrix[$row][$col] = !$matrix[$row][$col];
                }
            }
        }
    }

    /**
     * Find the best mask pattern by evaluating penalty scores.
     */
    private function findBestMask($matrix, $reserved, $size)
    {
        $bestMask = 0;
        $bestScore = PHP_INT_MAX;

        for ($mask = 0; $mask < 8; $mask++) {
            // Clone matrix
            $testMatrix = $matrix;
            $this->applyMaskPattern($testMatrix, $reserved, $size, $mask);
            $score = $this->evaluatePenalty($testMatrix, $size);

            if ($score < $bestScore) {
                $bestScore = $score;
                $bestMask = $mask;
            }
        }

        return $bestMask;
    }

    /**
     * Evaluate QR code penalty score.
     */
    private function evaluatePenalty($matrix, $size)
    {
        $penalty = 0;

        // Rule 1: Five or more same-colored modules in row/column
        for ($dir = 0; $dir < 2; $dir++) {
            for ($i = 0; $i < $size; $i++) {
                $count = 1;
                for ($j = 1; $j < $size; $j++) {
                    $r = $dir === 0 ? $i : $j;
                    $c = $dir === 0 ? $j : $i;
                    $pr = $dir === 0 ? $i : $j - 1;
                    $pc = $dir === 0 ? $j - 1 : $i;
                    if ($matrix[$r][$c] === $matrix[$pr][$pc]) {
                        $count++;
                    } else {
                        if ($count >= 5) {
                            $penalty += 3 + ($count - 5);
                        }
                        $count = 1;
                    }
                }
                if ($count >= 5) {
                    $penalty += 3 + ($count - 5);
                }
            }
        }

        // Rule 2: 2x2 blocks of same color
        for ($r = 0; $r < $size - 1; $r++) {
            for ($c = 0; $c < $size - 1; $c++) {
                $val = $matrix[$r][$c];
                if ($val === $matrix[$r][$c + 1] && $val === $matrix[$r + 1][$c] && $val === $matrix[$r + 1][$c + 1]) {
                    $penalty += 3;
                }
            }
        }

        return $penalty;
    }

    // ─── Public API ───

    /**
     * Generate QR code as SVG string.
     *
     * @param string $data Text to encode
     * @param int $size Pixel size of output
     * @return string SVG markup
     */
    public function generateSvg($data, $size = 300)
    {
        $matrix = $this->encode($data);
        $moduleCount = count($matrix);
        $margin = 4;
        $totalModules = $moduleCount + ($margin * 2);
        $moduleSize = $size / $totalModules;

        $svg = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $svg .= '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $size . ' ' . $size . '" width="' . $size . '" height="' . $size . '">' . "\n";
        $svg .= '<rect width="100%" height="100%" fill="#ffffff"/>' . "\n";

        // Use a single path for better performance
        $path = '';
        for ($row = 0; $row < $moduleCount; $row++) {
            for ($col = 0; $col < $moduleCount; $col++) {
                if ($matrix[$row][$col]) {
                    $x = round(($col + $margin) * $moduleSize, 2);
                    $y = round(($row + $margin) * $moduleSize, 2);
                    $w = round($moduleSize, 2);
                    $h = round($moduleSize, 2);
                    $path .= "M{$x},{$y}h{$w}v{$h}h-{$w}z";
                }
            }
        }

        $svg .= '<path d="' . $path . '" fill="#000000"/>' . "\n";
        $svg .= '</svg>';

        return $svg;
    }

    /**
     * Generate QR code as PNG data.
     *
     * @param string $data
     * @param int $size
     * @return string|false PNG binary data or false if GD unavailable
     */
    public function generatePng($data, $size = 300)
    {
        if (!function_exists('imagecreatetruecolor')) {
            return false;
        }

        $matrix = $this->encode($data);
        $moduleCount = count($matrix);
        $margin = 4;
        $totalModules = $moduleCount + ($margin * 2);
        $moduleSize = max(1, (int) floor($size / $totalModules));
        $actualSize = $totalModules * $moduleSize;

        $image = imagecreatetruecolor($actualSize, $actualSize);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);

        imagefill($image, 0, 0, $white);

        for ($row = 0; $row < $moduleCount; $row++) {
            for ($col = 0; $col < $moduleCount; $col++) {
                if ($matrix[$row][$col]) {
                    $x = ($col + $margin) * $moduleSize;
                    $y = ($row + $margin) * $moduleSize;
                    imagefilledrectangle($image, $x, $y, $x + $moduleSize - 1, $y + $moduleSize - 1, $black);
                }
            }
        }

        ob_start();
        imagepng($image);
        $pngData = ob_get_clean();
        imagedestroy($image);

        return $pngData;
    }

    /**
     * Save QR code to file.
     *
     * @param string $data
     * @param string $filePath
     * @param string $format 'svg' or 'png'
     * @param int $size
     * @return bool
     */
    public function save($data, $filePath, $format = 'svg', $size = 300)
    {
        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if ($format === 'svg') {
            $content = $this->generateSvg($data, $size);
            return file_put_contents($filePath, $content) !== false;
        }

        if ($format === 'png') {
            $content = $this->generatePng($data, $size);
            if ($content === false) {
                return false;
            }
            return file_put_contents($filePath, $content) !== false;
        }

        return false;
    }
}
