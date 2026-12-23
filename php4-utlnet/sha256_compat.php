<?php
/*
 * Pure PHP 4.4.4 SHA-256 (FIPS 180-2) compatibility library.
 * Uses strictly signed 32-bit integer literals and arithmetic so it never
 * overflows to float or clamps to 0x7FFFFFFF on 32-bit Unix PHP 4.4.4.
 */

function php4_sha256_add($a, $b) {
    $lsw = ($a & 65535) + ($b & 65535);
    $msw = (($a >> 16) & 65535) + (($b >> 16) & 65535) + (($lsw >> 16) & 65535);
    return (($msw & 65535) << 16) | ($lsw & 65535);
}

function php4_sha256_add4($a, $b, $c, $d) {
    return php4_sha256_add(php4_sha256_add($a, $b), php4_sha256_add($c, $d));
}

function php4_sha256_add5($a, $b, $c, $d, $e) {
    return php4_sha256_add(php4_sha256_add4($a, $b, $c, $d), $e);
}

function php4_sha256_zfill($a, $b) {
    if ($b == 0) {
        return $a;
    }
    return ($a >> $b) & (2147483647 >> ($b - 1));
}

function php4_sha256_rotr($x, $n) {
    return ($x << (32 - $n)) | php4_sha256_zfill($x, $n);
}

function php4_sha256_hex32($v) {
    $digits = '0123456789abcdef';
    $out = '';
    for ($i = 28; $i >= 0; $i -= 4) {
        $nibble = php4_sha256_zfill($v, $i) & 15;
        $out .= $digits[$nibble];
    }
    return $out;
}

function php4_sha256_pure($str) {
    $str = (string)$str;
    $k = array(
        1116352408, 1899447441, -1245643825, -373957723, 961987163, 1508970993, -1841331548, -1424204075,
        -670586216, 310598401, 607225278, 1426881987, 1925078388, -2132889090, -1680079193, -1046744716,
        -459576895, -272742522, 264347078, 604807628, 770255983, 1249150122, 1555081692, 1996064986,
        -1740746414, -1473132947, -1341970488, -1084653625, -958395405, -710438585, 113926993, 338241895,
        666307205, 773529912, 1294757372, 1396182291, 1695183700, 1986661051, -2117940946, -1838011259,
        -1564481375, -1474664885, -1035236496, -949202525, -778901479, -694614492, -200395387, 275423344,
        430227734, 506948616, 659060556, 883997877, 958139571, 1322822218, 1537002063, 1747873779,
        1955562222, 2024104815, -2067236844, -1933114872, -1866530822, -1538233109, -1090935817, -965641998
    );

    $h0 = 1779033703;
    $h1 = -1150833019;
    $h2 = 1013904242;
    $h3 = -1521486534;
    $h4 = 1359893119;
    $h5 = -1694144372;
    $h6 = 528734635;
    $h7 = 1541459225;

    $len = strlen($str);
    $bit_low = ($len << 3);
    $bit_high = php4_sha256_zfill($len, 29);

    $str .= chr(128);
    while ((strlen($str) % 64) != 56) {
        $str .= chr(0);
    }
    /* Append 64-bit big-endian bit length using pure byte operations */
    $str .= chr(php4_sha256_zfill($bit_high, 24) & 255);
    $str .= chr(php4_sha256_zfill($bit_high, 16) & 255);
    $str .= chr(php4_sha256_zfill($bit_high, 8) & 255);
    $str .= chr($bit_high & 255);
    $str .= chr(php4_sha256_zfill($bit_low, 24) & 255);
    $str .= chr(php4_sha256_zfill($bit_low, 16) & 255);
    $str .= chr(php4_sha256_zfill($bit_low, 8) & 255);
    $str .= chr($bit_low & 255);

    $total = strlen($str);
    $w = array();

    for ($offset = 0; $offset < $total; $offset += 64) {
        for ($i = 0; $i < 16; $i++) {
            $j = $offset + ($i * 4);
            $w[$i] = (ord($str[$j]) << 24) | (ord($str[$j + 1]) << 16) | (ord($str[$j + 2]) << 8) | ord($str[$j + 3]);
        }
        for ($i = 16; $i < 64; $i++) {
            $s0 = php4_sha256_rotr($w[$i - 15], 7) ^ php4_sha256_rotr($w[$i - 15], 18) ^ php4_sha256_zfill($w[$i - 15], 3);
            $s1 = php4_sha256_rotr($w[$i - 2], 17) ^ php4_sha256_rotr($w[$i - 2], 19) ^ php4_sha256_zfill($w[$i - 2], 10);
            $w[$i] = php4_sha256_add4($w[$i - 16], $s0, $w[$i - 7], $s1);
        }

        $a = $h0;
        $b = $h1;
        $c = $h2;
        $d = $h3;
        $e = $h4;
        $f = $h5;
        $g = $h6;
        $h = $h7;

        for ($i = 0; $i < 64; $i++) {
            $S1 = php4_sha256_rotr($e, 6) ^ php4_sha256_rotr($e, 11) ^ php4_sha256_rotr($e, 25);
            $ch = ($e & $f) ^ ((~$e) & $g);
            $temp1 = php4_sha256_add5($h, $S1, $ch, $k[$i], $w[$i]);
            $S0 = php4_sha256_rotr($a, 2) ^ php4_sha256_rotr($a, 13) ^ php4_sha256_rotr($a, 22);
            $maj = ($a & $b) ^ ($a & $c) ^ ($b & $c);
            $temp2 = php4_sha256_add($S0, $maj);

            $h = $g;
            $g = $f;
            $f = $e;
            $e = php4_sha256_add($d, $temp1);
            $d = $c;
            $c = $b;
            $b = $a;
            $a = php4_sha256_add($temp1, $temp2);
        }

        $h0 = php4_sha256_add($h0, $a);
        $h1 = php4_sha256_add($h1, $b);
        $h2 = php4_sha256_add($h2, $c);
        $h3 = php4_sha256_add($h3, $d);
        $h4 = php4_sha256_add($h4, $e);
        $h5 = php4_sha256_add($h5, $f);
        $h6 = php4_sha256_add($h6, $g);
        $h7 = php4_sha256_add($h7, $h);
    }

    return php4_sha256_hex32($h0) . php4_sha256_hex32($h1) . php4_sha256_hex32($h2) . php4_sha256_hex32($h3)
         . php4_sha256_hex32($h4) . php4_sha256_hex32($h5) . php4_sha256_hex32($h6) . php4_sha256_hex32($h7);
}

function php4_sha256($str) {
    if (function_exists('hash')) {
        $algos = @hash_algos();
        if (is_array($algos) && in_array('sha256', $algos)) {
            return hash('sha256', (string)$str);
        }
    }
    if (function_exists('mhash') && defined('MHASH_SHA256')) {
        return bin2hex(mhash(MHASH_SHA256, (string)$str));
    }
    return php4_sha256_pure($str);
}

function php4_str_equals($a, $b) {
    $a = (string)$a;
    $b = (string)$b;
    $len_a = strlen($a);
    $len_b = strlen($b);
    if ($len_a != $len_b) {
        return false;
    }
    $diff = 0;
    for ($i = 0; $i < $len_a; $i++) {
        $diff |= (ord($a[$i]) ^ ord($b[$i]));
    }
    return ($diff === 0);
}

function php4_random_hex($rounds) {
    $entropy = uniqid(mt_rand(), true) . microtime() . mt_rand() . getmypid();
    if (file_exists('/dev/urandom') && is_readable('/dev/urandom')) {
        $fp = @fopen('/dev/urandom', 'rb');
        if ($fp) {
            $bytes = @fread($fp, 32);
            @fclose($fp);
            if ($bytes !== false) {
                $entropy .= $bytes;
            }
        }
    }
    $out = '';
    for ($i = 0; $i < $rounds; $i++) {
        $out .= php4_sha256($entropy . ':' . $i . ':' . mt_rand());
    }
    return $out;
}

function php4_hash_salted($password, $salt, $rounds) {
    $val = $salt . ':' . $password;
    for ($i = 0; $i < $rounds; $i++) {
        $val = php4_sha256($val . ':' . $salt . ':' . $i);
    }
    return $val;
}
?>
