<?php

namespace App;
use Eloquent;


class SkillCategory extends Eloquent
{    
	protected $fillable = [
        'skill_cat_name'
    ];
    protected $primaryKey = 'skill_cat_id';
    protected $table = 'skill_category';
}
