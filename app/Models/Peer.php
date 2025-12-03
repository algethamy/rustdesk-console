<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peer extends Model
{
    protected $connection = 'sqlite_external';
    
    protected $table = 'peer';
    
    protected $fillable = [
        'guid',
        'id',
        'uuid',
        'pk',
        'created_at',
        'user',
        'status',
        'note',
        'info',
    ];
    
    public $timestamps = false; // assuming the table doesn't use Laravel's default timestamps
    
    protected $casts = [
        'created_at' => 'datetime',
    ];
    
    /**
     * Get the GUID attribute, converting from binary if necessary
     */
    public function getGuidAttribute($value)
    {
        return $this->convertBinaryValue($value);
    }
    
    /**
     * Get the UUID attribute, converting from binary if necessary
     */
    public function getUuidAttribute($value)
    {
        return $this->convertBinaryValue($value);
    }
    
    /**
     * Get the PK attribute, converting from binary if necessary
     */
    public function getPkAttribute($value)
    {
        return $this->convertBinaryValue($value);
    }
    
    /**
     * Get the user attribute, converting from binary if necessary
     */
    public function getUserAttribute($value)
    {
        return $this->convertBinaryValue($value);
    }
    
    /**
     * Get the info attribute, converting from binary if necessary
     */
    public function getInfoAttribute($value)
    {
        return $this->convertBinaryValue($value);
    }
    
    private function convertBinaryValue($value)
    {
        if (is_string($value) && $this->isBinary($value)) {
            try {
                return mb_convert_encoding($value, 'UTF-8', 'auto');
            } catch (\Exception $e) {
                return bin2hex($value);
            }
        }
        return $value;
    }
    
    private function isBinary($string)
    {
        return preg_match('~[^\x20-\x7E\t\r\n]~', $string) > 0;
    }
}