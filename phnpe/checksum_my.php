<?php
/**
 * phnpe/checksum_my.php — PhonePe Checksum Calculator
 */

if (!function_exists('phnpe_random_string')) {
    function phnpe_random_string($length) {
        $key = '';
        $keys = array_merge(range('0', '9'), range('a', 'f'));
        for ($i = 0; $i < $length; $i++) {
            $key .= $keys[array_rand($keys)];
        }
        return $key;
    }
}

if (!function_exists('phnpe_keygen')) {
    function phnpe_keygen($advid) {
        $ket = "1lgVNAAtWyq06UfYjM/UBnJ5ZSA=";
        $aa1 = substr($ket, 0, 1);
        $a1  = substr($ket, 1, 1);
        $a2  = substr($ket, 2, 1);
        $a3  = substr($ket, 3, 1);
        $a4  = substr($ket, 4, 1);
        $a5  = substr($ket, 5, 1);
        $a6  = substr($ket, 6, 1);
        $a7  = substr($ket, 7, 1);
        $a8  = substr($ket, 8, 1);
        $a9  = substr($ket, 9, 1);
        $a10 = substr($ket, 10, 1);
        $a11 = substr($ket, 11, 1);
        $a12 = substr($ket, 12, 1);
        $a13 = substr($ket, 13, 1);
        $a14 = substr($ket, 14, 1);
        $a15 = substr($ket, 15, 1);

        $adv = $advid;
        $aa = substr($adv, 0, 1);
        $ab = substr($adv, 1, 1);
        $ac = substr($adv, 2, 1);
        $ad = substr($adv, 3, 1);
        $ae = substr($adv, 4, 1);
        $af = substr($adv, 5, 1);
        $ag = substr($adv, 6, 1);
        $ah = substr($adv, 7, 1);
        $ai = substr($adv, 8, 1);
        $aj = substr($adv, 9, 1);
        $ak = substr($adv, 10, 1);
        $al = substr($adv, 11, 1);
        $am = substr($adv, 12, 1);
        $an = substr($adv, 13, 1);
        $ao = substr($adv, 14, 1);
        $ap = substr($adv, 15, 1);
        
        return "$aa1$aa$a1$ab$a2$ac$a3$ad$a4$ae$a5$af$a6$ag$a7$ah$a8$ai$a9$aj$a10$ak$a11$al$a12$am$a13$an$a14$ao$a15$ap";
    }
}

if (!function_exists('phnpe_encryptt')) {
    function phnpe_encryptt($data, $hkey) {
        $bytes = array(-105, 119, -106, -10, 5, 69, -40, 84, 43, -49, 61, -70, 59, -57, -8, -125, 41, 111, -106, -15);
        $key = "";
        for ($i = 0; $i < count($bytes); $i++) {
            $key .= chr($bytes[$i]);
        }
        $encryptedd = openssl_encrypt($data, "AES-128-ECB", $hkey, OPENSSL_RAW_DATA);
        return base64_encode($encryptedd);
    }
}

if (!function_exists('phnpe_fnalsing')) {
    function phnpe_fnalsing($advid, $enc) {
        $ket = $enc;
        $aa1 = substr($ket, 0, 4);
        $a1  = substr($ket, 4, 4);
        $a2  = substr($ket, 8, 4);
        $a3  = substr($ket, 12);

        $adv = $advid;
        $aa = substr($adv, 0, 4);
        $ab = substr($adv, 4, 4);
        $ac = substr($adv, 8, 4);
        $ad = substr($adv, 12, 4);
        
        return base64_encode("$aa$aa1$ab$a1$ac$a2$ad$a3");
    }
}

if (!function_exists('checksum')) {
    function checksum($data) {
        $data = (string) $data;
        $mom = phnpe_random_string(16);
        $mon = phnpe_random_string(15);
        $mo  = phnpe_random_string(4);
        $ma  = phnpe_random_string(12);
        $mb  = phnpe_random_string(8);
        $mc  = phnpe_random_string(4);
        $md  = phnpe_random_string(4);
        $me  = phnpe_random_string(4);
        $mf  = phnpe_random_string(12);
        $mg  = phnpe_random_string(8);
        $mh  = phnpe_random_string(4);
        $mi  = phnpe_random_string(4);
        $mj  = phnpe_random_string(22);
        $mk  = phnpe_random_string(35);

        $advikey = "$mb-$md-$mc-$mh-$mf";
        $keytry  = phnpe_keygen($advikey);
        $aeskey  = hash('sha1', $keytry, true);
        $datahash = base64_encode(hash('sha256', $data, true));

        date_default_timezone_set("Asia/Kolkata");
        $milliseconds = floor(microtime(true) * 1000);

        $encc = phnpe_encryptt("$milliseconds###$datahash", $aeskey);
        $fainalsungeture = phnpe_fnalsing($advikey, $encc);

        return $fainalsungeture;
    }
}

if (!function_exists('checksum_2')) {
    function checksum_2($data) {
        return checksum($data);
    }
}

if (!function_exists('checksumopp')) {
    function checksumopp($data) {
        return checksum($data);
    }
}

// Standalone direct HTTP request handling if accessed directly
if (isset($_REQUEST['trd'])) {
    echo checksum($_REQUEST['trd']);
}
