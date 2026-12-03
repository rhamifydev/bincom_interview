<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollingUnit extends Model
{
    use HasFactory;

    protected $table = 'polling_unit';
    protected $primaryKey = 'uniqueid';
    public $timestamps = false; // The table has date_entered but it's often null or managed manually

    // Relationship to LGA
    public function lga()
    {
        // 'lga_id' is the foreign key on polling_unit table
        // 'lga_id' is the owner key on lga table (Note: lga table has uniqueid as PK, but lga_id as the identifier)
        return $this->belongsTo(Lga::class, 'lga_id', 'lga_id');
    }

    // Relationship to Results
    public function results()
    {
        return $this->hasMany(AnnouncedPuResult::class, 'polling_unit_uniqueid', 'uniqueid');
    }
}
