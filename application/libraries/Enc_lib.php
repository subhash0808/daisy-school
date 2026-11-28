<?php

class Enc_lib {

    public $pub_key = 'ss@pubkey';
    public $pvt_key = 'ss@pvtkey';

    function encrypt($string) {
        $output = false;
        $encrypt_method = "AES-256-CBC";
        $key = hash('sha256', $this->pvt_key);
        $iv = substr(hash('sha256', $this->pub_key), 0, 16);
        $output = base64_encode(openssl_encrypt($string, $encrypt_method, $key, 0, $iv));
        return $output;
    }

    function dycrypt($string) {
        $output = false;
        $encrypt_method = "AES-256-CBC";
        $key = hash('sha256', $this->pvt_key);
        $iv = substr(hash('sha256', $this->pub_key), 0, 16);
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        return $output;
    }

    function passHashEnc($password) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        return $hashed_password;
    }

    function passHashDyc($password, $encrypt_password) {
        $isPasswordCorrect = password_verify($password, $encrypt_password);
        return $isPasswordCorrect;
    }

    public function createPasswordResetToken() {
        return time() . '.' . bin2hex(random_bytes(32));
    }

    public function passwordResetTokenHash($token) {
        return hash('sha256', (string) $token);
    }

    public function isPasswordResetTokenValid($token, $ttl = 3600) {
        if (!is_string($token) || !preg_match('/^(\d{10})\.([a-f0-9]{64})$/', $token, $matches)) {
            return false;
        }

        $issued_at = (int) $matches[1];
        $age       = time() - $issued_at;

        return $age >= 0 && $age <= (int) $ttl;
    }

}
