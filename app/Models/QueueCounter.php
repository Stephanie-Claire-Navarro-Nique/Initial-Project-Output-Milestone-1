<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueCounter extends Model {
    public $timestamps = false;
    protected $primaryKey = 'dept_id';
    protected $fillable = ['dept_id', 'counter', 'last_reset'];
}