<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurteamModel extends Model
{
   use HasFactory;
    const TABLE = 'ourteam_models';
    protected $table = self::TABLE;
    protected $fillable = [
       
             'title',
             'subtitle', 
             'category',
             'meet_our_team' ,
             'image',
    ];

    public $timestamps =true;
}