<?php

namespace App;
use Eloquent;
use App\User;
class SkillEmployee extends Eloquent
{
    protected $fillable = [
        'emp_id',
        'emp_code',
        'skill_id',
        'designation_id',
        'approved',
        'approved_by',
        'approved_date'
    ];
    protected $primaryKey = 'emp_skill_id';
    protected $table = 'skill_employee';

}
