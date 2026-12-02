<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChildMidrash extends Model
{
    protected $table = 'child_midrashim';

    protected $fillable = ['story_title', 'belongs_to', 'age_band', 'told_on', 'told', 'teller', 'script'];

    protected $casts = ['told_on' => 'date', 'told' => 'boolean'];
}
