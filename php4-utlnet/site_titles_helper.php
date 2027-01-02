<?php
/*
 * Shared PHP 4.4.4 helper for loading & sanitizing custom site titles
 * across index.php (Login + Dashboard), exam.php, and attempt_cleaner/index.php.
 */

function cs2_default_site_titles() {
    return array(
        'mainTitle' => 'Certification v3.0 Ultra',
        'mainSubtitle' => 'UTL Recertification · ระบบบริหารจัดการใบรับรองพนักงาน',
        'examTitle' => 'UTL e-Learning · ระบบตรวจสอบสถานะและการสอบพนักงาน',
        'cleanerTitle' => 'UTL e-Learning · ลบประวัติการสอบ'
    );
}

function cs2_clean_site_title_str($val, $fallback) {
    if (!is_string($val) && !is_int($val) && !is_float($val)) {
        return $fallback;
    }
    $s = trim(str_replace(array("\r", "\n", "\t"), ' ', (string)$val));
    $s = preg_replace('/\s{2,}/', ' ', $s);
    if ($s === '') {
        return $fallback;
    }
    if (strlen($s) > 220) {
        $s = substr($s, 0, 220);
    }
    return $s;
}

function cs2_sanitize_site_titles($raw) {
    $defaults = cs2_default_site_titles();
    if (!is_array($raw)) {
        return $defaults;
    }
    return array(
        'mainTitle' => cs2_clean_site_title_str(isset($raw['mainTitle']) ? $raw['mainTitle'] : '', $defaults['mainTitle']),
        'mainSubtitle' => cs2_clean_site_title_str(isset($raw['mainSubtitle']) ? $raw['mainSubtitle'] : '', $defaults['mainSubtitle']),
        'examTitle' => cs2_clean_site_title_str(isset($raw['examTitle']) ? $raw['examTitle'] : '', $defaults['examTitle']),
        'cleanerTitle' => cs2_clean_site_title_str(isset($raw['cleanerTitle']) ? $raw['cleanerTitle'] : '', $defaults['cleanerTitle'])
    );
}

function cs2_render_brand_top_row_html($raw_title, $cls_prefix) {
    $clean = trim((string)$raw_title);
    if ($clean === '') {
        $clean = 'Certification v3.0 Ultra';
    }
    $name = $clean;
    $ver = '';
    $badge = '';
    $m = array();
    if (preg_match('/^(.+?)\s+(v?\d+(?:\.\d+)*)(?:\s+(ULTRA|PRO|PLUS|MAX|BETA))?$/i', $clean, $m)) {
        $name = trim($m[1]);
        $ver = trim($m[2]);
        $badge = isset($m[3]) ? strtoupper(trim($m[3])) : '';
    }
    $p = (string)$cls_prefix;
    $out = '<span class="' . $p . 'main-name">' . htmlspecialchars($name, ENT_QUOTES) . '</span>';
    if ($ver !== '') {
        $out .= '<span class="' . $p . 'main-ver">' . htmlspecialchars($ver, ENT_QUOTES) . '</span>';
    }
    if ($badge !== '') {
        $out .= '<span class="' . $p . 'ultra-badge">' . htmlspecialchars($badge, ENT_QUOTES) . '</span>';
    }
    return $out;
}

function cs2_load_site_titles($base_dir) {
    $defaults = cs2_default_site_titles();
    $file_path = rtrim((string)$base_dir, '/\\') . '/data/site_titles.php';
    if (!file_exists($file_path)) {
        return $defaults;
    }
    $raw = @file_get_contents($file_path);
    if ($raw === false || $raw === '') {
        return $defaults;
    }
    $pos = strpos($raw, "\n");
    if ($pos === false) {
        return $defaults;
    }
    $payload = substr($raw, $pos + 1);
    if ($payload === '' || $payload === false) {
        return $defaults;
    }
    $data = @unserialize($payload);
    if (!is_array($data)) {
        return $defaults;
    }
    return cs2_sanitize_site_titles($data);
}
?>
