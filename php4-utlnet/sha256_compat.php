<?php
/*
 * Pure PHP 4.4.4 SHA-256 (FIPS 180-2) compatibility library.
 * Uses 16-bit split addition so results are identical on 32-bit and 64-bit PHP 4/5/7/8.
 */

function php4_sha256_add($a, $b) {
    $lsw = ($a & 0xFFFF) + ($b & 0xFFFF);
    $msw = (($a >> 16) & 0xFFFF) + (($b >> 16) & 0xFFFF) + (($lsw >> 16) & 0xFFFF);
    return (($msw & 0xFFFF) << 16) | ($lsw & 0xFFFF);
}

function php4_sha256_add3($a, $b, $c) {
    return php4_sha256_add(php4_sha256_add($a, $b), $c);
}

function php4_sha256_add4($a, $b, $c, $d) {
    return php4_sha256_add(php4_sha256_add($a, $b), php4_sha256_add($c, $d));
}

function php4_sha256_add5($a, $b, $c, $d, $e) {
    return php4_sha256_add(php4_sha256_add4($a, $b, $c, $d), $e);
}

function php4_sha256_zfill($a, $b) {
    if ($b == 0) {
        return $a & 0xFFFFFFFF;
    }
    $a = $a & 0xFFFFFFFF;
    return ($a >> $b) & (0x7FFFFFFF >> ($b - 1));
}

function php4_sha256_rotr($x, $n) {
    return (($x << (32 - $n)) | php4_sha256_zfill($x, $n)) & 0xFFFFFFFF;
}

function php4_sha256($str) {
    $str = (string)$str;
    $k = array(
        0x428a2f98, 0x71374491, 0xb5c0fbcf, 0xe9b5dba5, 0x3956c25b, 0x59f111f1, 0x923f82a4, 0xab1c5ed5,
        0xd807aa98, 0x12835b01, 0x243185be, 0x550c7dc3, 0x72be5d74, 0x80deb1fe, 0x9bdc06a7, 0xc19bf174,
        0xe49b69c1, 0xefbe4786, 0x0fc19dc6, 0x240ca1cc, 0x2de92c6f, 0x4a7484aa, 0x5cb0a9dc, 0x76f988da,
        0x983e5152, 0xa831c66d, 0xb00327c8, 0xbf597fc7, 0xc6e00bf3, 0xd5a79147, 0x06ca6351, 0x14292967,
        0x27b70a85, 0x2e1b2138, 0x4d2c6dfc, 0x53380d13, 0x650a7354, 0x766a0abb, 0x81c2c92e, 0x92722c85,
        0xa2bfe8a1, 0xa81a664b, 0xc24b8b70, 0xc76c51a3, 0xd192e819, 0xd6990624, 0xf40e3585, 0x106aa070,
        0x19a4c116, 0x1e376c08, 0x2748774c, 0x34b0bcb5, 0x391c0cb3, 0x4ed8aa4a, 0x5b9cca4f, 0x682e6ff3,
        0x748f82ee, 0x78a5636f, 0x84c87814, 0x8cc70208, 0x90befffa, 0xa4506ceb, 0xbef9a3f7, 0xc67178f2
    );

    $h0 = 0x6a09e667;
    $h1 = 0xbb67ae85;
    $h2 = 0x3c6ef372;
    $h3 = 0xa54ff53a;
    $h4 = 0x510e527f;
    $h5 = 0x9b05688c;
    $h6 = 0x1f83d9ab;
    $h7 = 0x5be0cd19;

    $len = strlen($str);
    $bit_len = $len * 8;
    $str .= chr(0x80);
    while ((strlen($str) % 64) != 56) {
        $str .= chr(0x00);
    }
    $high = 0;
    if ($bit_len > 0xFFFFFFFF) {
        $high = (int)floor($bit_len / 4294967296);
    }
    $low = $bit_len & 0xFFFFFFFF;
    $str .= pack('NN', $high, $low);

    $total = strlen($str);
    $w = array();

    for ($offset = 0; $offset < $total; $offset += 64) {
        $chunk = substr($str, $offset, 64);
        for ($i = 0; $i < 16; $i++) {
            $b = unpack('Nval', substr($chunk, $i * 4, 4));
            $w[$i] = $b['val'];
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

    return sprintf('%08x%08x%08x%08x%08x%08x%08x%08x', $h0, $h1, $h2, $h3, $h4, $h5, $h6, $h7);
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
