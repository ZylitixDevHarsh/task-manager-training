<?php

namespace App;
use Eloquent;

class SkillDesignation extends Eloquent
{    
	protected $fillable = [
        'skii_des_name'
    ];
    protected $primaryKey = 'skill_des_id';
    protected $table = 'skill_designation';
}
