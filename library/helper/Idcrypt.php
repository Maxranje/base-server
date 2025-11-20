<?PHP
/**
 * ID 加密
 */

class Zy_Helper_Idcrypt {

    const KEY = "MAXRANJE123456";

    public static function aesDecode($str, $key = self::KEY) {
        $keyMd5 = md5($key);
        $key = substr($keyMd5, 0, 16);
        $iv = substr($keyMd5,16,16);

        $method = "AES-128-CBC";
        $cipherText = base64_decode($str);
        $ret = openssl_decrypt($cipherText, $method, $key, $options=OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);
        return $ret;
    }
    
    public static function aesEncode($str, $key = self::KEY) {
        $keyMd5 = md5($key);
        $key = substr($keyMd5, 0, 16);
        $iv = substr($keyMd5,16,16);

        $method = "AES-128-CBC";
        $ciphertext = openssl_encrypt($str, $method, $key, $options=1 , $iv);
        return base64_encode($ciphertext);
    }

}