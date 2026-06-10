<?php namespace App;

use Eloquent;

class Testing extends Eloquent
{
    public $table='testing';
	protected $fillable = ['name','description'];
}