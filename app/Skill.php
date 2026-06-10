<?php
namespace App;
use Eloquent;


class Skill extends Eloquent
{    
	protected $fillable = [
        'skill_name',
        'designation_id',
        'skill_cat_id'
    ];
    protected $primaryKey = 'skill_id';
    protected $table = 'skill';
}
