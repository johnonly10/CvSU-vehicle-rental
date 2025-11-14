<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Encryption_DecryptionController;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'engine',
        'quantity',
        'price_per_day',
        'status',
        'reduce',
        'stars',
        'vehicle_type',
        'image',
        'seater',
        'license_number',
    ];

    private $cipher = "AES-256-CBC";

    /**
     * Accessor to decrypt the license number.
     *
     * @return string
     */

    //  decrpts the license_number
    public function getDecryptedLicenseNumberAttribute()
    {
        $controller = new Encryption_DecryptionController(); // Instantiate the controller
        return $controller->customDecrypt($this->license_number); // Use the controller's decryption logic
    }

   
  
}
