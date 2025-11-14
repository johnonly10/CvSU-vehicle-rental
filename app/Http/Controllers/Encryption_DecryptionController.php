<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Encryption_DecryptionController extends Controller
{
    private $cipher = "AES-256-CBC";

    public function customEncrypt($value)
    {
        $key = env('ENCRYPTION_KEY'); 
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->cipher));
        $encrypted = openssl_encrypt($value, $this->cipher, $key, 0, $iv);
        return base64_encode($iv . "::" . $encrypted);
    }

    /**
     * Decrypt a value using custom logic.
     *
     * @param string $value - The encrypted string to decrypt
     * @return string - The decrypted value
     */
    public function customDecrypt($value)
    {
        try {
            $key = env('ENCRYPTION_KEY'); 
            list($iv, $encryptedData) = explode("::", base64_decode($value), 2);
            return openssl_decrypt($encryptedData, $this->cipher, $key, 0, $iv);
        } catch (\Exception $e) {
            \Log::error('Decryption failed', ['error' => $e->getMessage()]);
            return 'N/A';
        }
    }

    /**
     * Compare an encrypted password with a plaintext password.
     *
     * @param string $encryptedPassword
     * @param string $plainPassword
     * @return bool
     */
    public function comparePasswords($encryptedPassword, $plainPassword)
    {
        $decryptedPassword = $this->customDecrypt($encryptedPassword);
        return $decryptedPassword === $plainPassword;
    }
}
