<?php
/**
 * Safe SQL Statement Splitter
 *
 * Replaces unsafe explode(';', $sql) with a stateful SQL lexer supporting:
 * - Single-quoted strings ('...') with \' (when NO_BACKSLASH_ESCAPES is off) and '' escapes
 * - Double-quoted strings ("...") with \" / "" escapes (or identifier mode when ANSI_QUOTES is on)
 * - Backtick-quoted identifiers (`...`) with `` escapes
 * - Line comments (-- ... and # ...)
 * - Block comments (/* ... *\/) and MySQL executable comments (/*! ... *\/)
 * - Optional DELIMITER directives
 */

namespace App\Services\Migration;

class SqlStatementSplitter {
    /**
     * Split a SQL script into ordered executable statements.
     *
     * @param string $sql Raw SQL content
     * @param bool $noBackslashEscapes Whether MySQL NO_BACKSLASH_ESCAPES SQL mode is active
     * @param bool $ansiQuotes Whether MySQL ANSI_QUOTES SQL mode is active
     * @return string[]
     */
    public static function split(string $sql, bool $noBackslashEscapes = false, bool $ansiQuotes = false): array {
        // Strip UTF-8 BOM if present
        if (str_starts_with($sql, "\xEF\xBB\xBF")) {
            $sql = substr($sql, 3);
        }

        $len = strlen($sql);
        $delimiter = ';';
        $statements = [];
        $buffer = '';
        $hasCode = false;

        $inSingle = false;
        $inDouble = false;
        $inBacktick = false;
        $inLineComment = false;
        $inBlockComment = false;

        $i = 0;
        while ($i < $len) {
            $ch = $sql[$i];
            $next = ($i + 1 < $len) ? $sql[$i + 1] : '';

            if ($inLineComment) {
                $buffer .= $ch;
                if ($ch === "\n") {
                    $inLineComment = false;
                }
                $i++;
                continue;
            }

            if ($inBlockComment) {
                $buffer .= $ch;
                if ($ch === '*' && $next === '/') {
                    $buffer .= $next;
                    $inBlockComment = false;
                    $i += 2;
                    continue;
                }
                $i++;
                continue;
            }

            if ($inSingle) {
                $buffer .= $ch;
                if (!$noBackslashEscapes && $ch === '\\') {
                    if ($i + 1 < $len) {
                        $buffer .= $sql[$i + 1];
                        $i += 2;
                        continue;
                    }
                } elseif ($ch === "'") {
                    if ($next === "'") {
                        $buffer .= $next;
                        $i += 2;
                        continue;
                    }
                    $inSingle = false;
                }
                $i++;
                continue;
            }

            if ($inDouble) {
                $buffer .= $ch;
                if (!$ansiQuotes && !$noBackslashEscapes && $ch === '\\') {
                    if ($i + 1 < $len) {
                        $buffer .= $sql[$i + 1];
                        $i += 2;
                        continue;
                    }
                } elseif ($ch === '"') {
                    if ($next === '"') {
                        $buffer .= $next;
                        $i += 2;
                        continue;
                    }
                    $inDouble = false;
                }
                $i++;
                continue;
            }

            if ($inBacktick) {
                $buffer .= $ch;
                if ($ch === '`') {
                    if ($next === '`') {
                        $buffer .= $next;
                        $i += 2;
                        continue;
                    }
                    $inBacktick = false;
                }
                $i++;
                continue;
            }

            // Detect DELIMITER directive at start of a statement/line
            if (!$hasCode && ($ch === 'D' || $ch === 'd')) {
                $lineEnd = strpos($sql, "\n", $i);
                $line = ($lineEnd === false) ? substr($sql, $i) : substr($sql, $i, $lineEnd - $i);
                if (preg_match('/^DELIMITER\s+(\S+)\s*$/i', trim($line), $m)) {
                    $delimiter = $m[1];
                    $i = ($lineEnd === false) ? $len : ($lineEnd + 1);
                    $buffer = '';
                    continue;
                }
            }

            // Comments
            if ($ch === '-' && $next === '-') {
                $third = ($i + 2 < $len) ? $sql[$i + 2] : '';
                if ($third === ' ' || $third === "\t" || $third === "\r" || $third === "\n" || $third === '') {
                    $inLineComment = true;
                    $buffer .= '--';
                    $i += 2;
                    continue;
                }
            }

            if ($ch === '#') {
                $inLineComment = true;
                $buffer .= $ch;
                $i++;
                continue;
            }

            if ($ch === '/' && $next === '*') {
                $third = ($i + 2 < $len) ? $sql[$i + 2] : '';
                $inBlockComment = true;
                if ($third === '!') {
                    // MySQL conditional executable comment (/*! ... */) must not be discarded
                    $hasCode = true;
                }
                $buffer .= '/*';
                $i += 2;
                continue;
            }

            // Quotes / identifiers
            if ($ch === "'") {
                $inSingle = true;
                $hasCode = true;
                $buffer .= $ch;
                $i++;
                continue;
            }
            if ($ch === '"') {
                $inDouble = true;
                $hasCode = true;
                $buffer .= $ch;
                $i++;
                continue;
            }
            if ($ch === '`') {
                $inBacktick = true;
                $hasCode = true;
                $buffer .= $ch;
                $i++;
                continue;
            }

            $delimLen = strlen($delimiter);
            if ($delimLen > 0 && substr($sql, $i, $delimLen) === $delimiter) {
                $trimmed = self::stripLeadingComments($buffer);
                if ($trimmed !== '') {
                    $statements[] = $trimmed;
                }
                $buffer = '';
                $hasCode = false;
                $i += $delimLen;
                continue;
            }

            if (!ctype_space($ch)) {
                $hasCode = true;
            }
            $buffer .= $ch;
            $i++;
        }

        if ($inSingle || $inDouble || $inBacktick || $inBlockComment) {
            throw new \RuntimeException('Malformed SQL: unterminated string, identifier, or block comment');
        }

        $tail = self::stripLeadingComments($buffer);
        if ($tail !== '') {
            $statements[] = $tail;
        }

        return $statements;
    }

    /**
     * Remove leading whitespace and pure non-executable comments before a statement.
     * Preserves MySQL executable conditional comments (/*! ... *\/).
     */
    private static function stripLeadingComments(string $stmt): string {
        $len = strlen($stmt);
        $i = 0;
        while ($i < $len) {
            if (ctype_space($stmt[$i])) {
                $i++;
                continue;
            }
            if ($stmt[$i] === '#' || ($stmt[$i] === '-' && $i + 1 < $len && $stmt[$i + 1] === '-' && ($i + 2 >= $len || ctype_space($stmt[$i + 2])))) {
                $nl = strpos($stmt, "\n", $i);
                if ($nl === false) {
                    return '';
                }
                $i = $nl + 1;
                continue;
            }
            if ($stmt[$i] === '/' && $i + 1 < $len && $stmt[$i + 1] === '*' && ($i + 2 >= $len || $stmt[$i + 2] !== '!')) {
                $end = strpos($stmt, '*/', $i + 2);
                if ($end === false) {
                    return '';
                }
                $i = $end + 2;
                continue;
            }
            break;
        }
        return trim(substr($stmt, $i));
    }

    /**
     * Classify statements for DDL (causes implicit commit in MySQL/MariaDB) vs DML.
     *
     * @param string[] $statements
     * @return array{has_ddl: bool, has_dml: bool, ddl_indices: int[], dml_indices: int[]}
     */
    public static function classifyStatements(array $statements): array {
        $ddlIndices = [];
        $dmlIndices = [];
        foreach ($statements as $idx => $stmt) {
            $head = strtoupper(ltrim(self::stripLeadingComments($stmt)));
            if (preg_match('/^(CREATE|ALTER|DROP|TRUNCATE|RENAME|PREPARE|EXECUTE|DEALLOCATE)\b/', $head)) {
                $ddlIndices[] = $idx + 1;
            } elseif (preg_match('/^(INSERT|UPDATE|DELETE|REPLACE)\b/', $head)) {
                $dmlIndices[] = $idx + 1;
            }
        }
        return [
            'has_ddl' => !empty($ddlIndices),
            'has_dml' => !empty($dmlIndices),
            'ddl_indices' => $ddlIndices,
            'dml_indices' => $dmlIndices,
        ];
    }
}
