<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecalculateData extends Model
{
    use HasFactory;

    public $table = 'recalculate_datas';

    protected $guarded = [];
}
