<?php
/*
 * Pure PHP 4.4.4 JSON encoder and decoder.
 * No dependency on json_encode/json_decode (which were added in PHP 5.2).
 */

function php4_json_escape_string($str) {
    $str = (string)$str;
    $out = '';
    $len = strlen($str);
    for ($i = 0; $i < $len; $i++) {
        $ch = $str[$i];
        $ord = ord($ch);
        if ($ch === '"') {
            $out .= '\\"';
        } else if ($ch === '\\') {
            $out .= '\\\\';
        } else if ($ord === 8) {
            $out .= '\\b';
        } else if ($ord === 12) {
            $out .= '\\f';
        } else if ($ord === 10) {
            $out .= '\\n';
        } else if ($ord === 13) {
            $out .= '\\r';
        } else if ($ord === 9) {
            $out .= '\\t';
        } else if ($ord < 0x20) {
            $out .= sprintf('\\u%04x', $ord);
        } else {
            $out .= $ch;
        }
    }
    return '"' . $out . '"';
}

function php4_json_is_list($arr) {
    $i = 0;
    foreach ($arr as $k => $v) {
        if ($k !== $i) {
            return false;
        }
        $i++;
    }
    return true;
}

function php4_json_encode($value) {
    if ($value === null) {
        return 'null';
    }
    if (is_bool($value)) {
        return $value ? 'true' : 'false';
    }
    if (is_int($value)) {
        return (string)$value;
    }
    if (is_float($value)) {
        if ($value != $value) {
            return '0';
        }
        $s = (string)$value;
        if (strpos($s, 'INF') !== false || strpos($s, 'NAN') !== false || strpos($s, 'inf') !== false || strpos($s, 'nan') !== false) {
            return '0';
        }
        if (floor($value) == $value) {
            return sprintf('%.0f', $value);
        }
        return str_replace(',', '.', $s);
    }
    if (is_string($value)) {
        return php4_json_escape_string($value);
    }
    if (is_array($value)) {
        if (count($value) === 0) {
            return '[]';
        }
        if (php4_json_is_list($value)) {
            $parts = array();
            foreach ($value as $item) {
                $parts[] = php4_json_encode($item);
            }
            return '[' . implode(',', $parts) . ']';
        } else {
            $parts = array();
            foreach ($value as $k => $v) {
                $parts[] = php4_json_escape_string((string)$k) . ':' . php4_json_encode($v);
            }
            return '{' . implode(',', $parts) . '}';
        }
    }
    if (is_object($value)) {
        return php4_json_encode(get_object_vars($value));
    }
    return 'null';
}

function php4_json_encode_object($arr) {
    if (!is_array($arr) || count($arr) === 0) {
        return '{}';
    }
    $parts = array();
    foreach ($arr as $k => $v) {
        $parts[] = php4_json_escape_string((string)$k) . ':' . php4_json_encode($v);
    }
    return '{' . implode(',', $parts) . '}';
}

function php4_json_codepoint_to_utf8($cp) {
    if ($cp < 0x80) {
        return chr($cp);
    }
    if ($cp < 0x800) {
        return chr(0xC0 | ($cp >> 6)) . chr(0x80 | ($cp & 0x3F));
    }
    if ($cp < 0x10000) {
        return chr(0xE0 | ($cp >> 12)) . chr(0x80 | (($cp >> 6) & 0x3F)) . chr(0x80 | ($cp & 0x3F));
    }
    if ($cp < 0x110000) {
        return chr(0xF0 | ($cp >> 18)) . chr(0x80 | (($cp >> 12) & 0x3F)) . chr(0x80 | (($cp >> 6) & 0x3F)) . chr(0x80 | ($cp & 0x3F));
    }
    return '';
}

function php4_json_skip_ws($str, &$pos, $len) {
    while ($pos < $len) {
        $c = $str[$pos];
        if ($c === ' ' || $c === "\t" || $c === "\r" || $c === "\n") {
            $pos++;
        } else {
            break;
        }
    }
}

function php4_json_parse_string($str, &$pos, $len) {
    $pos++; /* skip opening quote */
    $out = '';
    while ($pos < $len) {
        $ch = $str[$pos];
        if ($ch === '"') {
            $pos++;
            return $out;
        }
        if ($ch === '\\') {
            $pos++;
            if ($pos >= $len) {
                return null;
            }
            $esc = $str[$pos];
            if ($esc === '"') {
                $out .= '"';
            } else if ($esc === '\\') {
                $out .= '\\';
            } else if ($esc === '/') {
                $out .= '/';
            } else if ($esc === 'b') {
                $out .= chr(8);
            } else if ($esc === 'f') {
                $out .= chr(12);
            } else if ($esc === 'n') {
                $out .= "\n";
            } else if ($esc === 'r') {
                $out .= "\r";
            } else if ($esc === 't') {
                $out .= "\t";
            } else if ($esc === 'u') {
                $hex = substr($str, $pos + 1, 4);
                if (strlen($hex) != 4 || !preg_match('/^[0-9a-fA-F]{4}$/', $hex)) {
                    return null;
                }
                $cp = hexdec($hex);
                $pos += 4;
                if ($cp >= 0xD800 && $cp <= 0xDBFF && $pos + 6 < $len && substr($str, $pos + 1, 2) === '\\u') {
                    $hex2 = substr($str, $pos + 3, 4);
                    if (strlen($hex2) == 4 && preg_match('/^[0-9a-fA-F]{4}$/', $hex2)) {
                        $cp2 = hexdec($hex2);
                        if ($cp2 >= 0xDC00 && $cp2 <= 0xDFFF) {
                            $cp = 0x10000 + (($cp - 0xD800) << 10) + ($cp2 - 0xDC00);
                            $pos += 6;
                        }
                    }
                }
                $out .= php4_json_codepoint_to_utf8($cp);
            } else {
                $out .= $esc;
            }
            $pos++;
        } else {
            $out .= $ch;
            $pos++;
        }
    }
    return null;
}

function php4_json_parse_value($str, &$pos, $len, &$ok) {
    php4_json_skip_ws($str, $pos, $len);
    if ($pos >= $len) {
        $ok = false;
        return null;
    }
    $ch = $str[$pos];
    if ($ch === '"') {
        $s = php4_json_parse_string($str, $pos, $len);
        if ($s === null) {
            $ok = false;
        }
        return $s;
    }
    if ($ch === '{') {
        $pos++;
        $obj = array();
        php4_json_skip_ws($str, $pos, $len);
        if ($pos < $len && $str[$pos] === '}') {
            $pos++;
            return $obj;
        }
        while ($pos < $len) {
            php4_json_skip_ws($str, $pos, $len);
            if ($pos >= $len || $str[$pos] !== '"') {
                $ok = false;
                return null;
            }
            $key = php4_json_parse_string($str, $pos, $len);
            if ($key === null) {
                $ok = false;
                return null;
            }
            php4_json_skip_ws($str, $pos, $len);
            if ($pos >= $len || $str[$pos] !== ':') {
                $ok = false;
                return null;
            }
            $pos++;
            $val = php4_json_parse_value($str, $pos, $len, $ok);
            if (!$ok) {
                return null;
            }
            $obj[$key] = $val;
            php4_json_skip_ws($str, $pos, $len);
            if ($pos < $len && $str[$pos] === ',') {
                $pos++;
                continue;
            }
            if ($pos < $len && $str[$pos] === '}') {
                $pos++;
                return $obj;
            }
            $ok = false;
            return null;
        }
        $ok = false;
        return null;
    }
    if ($ch === '[') {
        $pos++;
        $arr = array();
        php4_json_skip_ws($str, $pos, $len);
        if ($pos < $len && $str[$pos] === ']') {
            $pos++;
            return $arr;
        }
        while ($pos < $len) {
            $val = php4_json_parse_value($str, $pos, $len, $ok);
            if (!$ok) {
                return null;
            }
            $arr[] = $val;
            php4_json_skip_ws($str, $pos, $len);
            if ($pos < $len && $str[$pos] === ',') {
                $pos++;
                continue;
            }
            if ($pos < $len && $str[$pos] === ']') {
                $pos++;
                return $arr;
            }
            $ok = false;
            return null;
        }
        $ok = false;
        return null;
    }
    if (substr($str, $pos, 4) === 'true') {
        $pos += 4;
        return true;
    }
    if (substr($str, $pos, 5) === 'false') {
        $pos += 5;
        return false;
    }
    if (substr($str, $pos, 4) === 'null') {
        $pos += 4;
        return null;
    }
    if ($ch === '-' || ($ch >= '0' && $ch <= '9')) {
        $start = $pos;
        if ($ch === '-') {
            $pos++;
        }
        while ($pos < $len && $str[$pos] >= '0' && $str[$pos] <= '9') {
            $pos++;
        }
        $is_float = false;
        if ($pos < $len && $str[$pos] === '.') {
            $is_float = true;
            $pos++;
            while ($pos < $len && $str[$pos] >= '0' && $str[$pos] <= '9') {
                $pos++;
            }
        }
        if ($pos < $len && ($str[$pos] === 'e' || $str[$pos] === 'E')) {
            $is_float = true;
            $pos++;
            if ($pos < $len && ($str[$pos] === '+' || $str[$pos] === '-')) {
                $pos++;
            }
            while ($pos < $len && $str[$pos] >= '0' && $str[$pos] <= '9') {
                $pos++;
            }
        }
        $num = substr($str, $start, $pos - $start);
        return $is_float ? (float)$num : (float)$num + 0;
    }
    $ok = false;
    return null;
}

function php4_json_decode($str) {
    $str = (string)$str;
    $len = strlen($str);
    $pos = 0;
    $ok = true;
    $result = php4_json_parse_value($str, $pos, $len, $ok);
    if (!$ok) {
        return null;
    }
    return $result;
}
?>
