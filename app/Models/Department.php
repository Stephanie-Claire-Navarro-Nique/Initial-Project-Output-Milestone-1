<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model {
    public $timestamps = false;
    protected $fillable = ['code', 'label'];

    public function patients() {
        return $this->hasMany(Patient::class, 'dept_id');
    }

    public function queueCounter() {
        return $this->hasOne(QueueCounter::class, 'dept_id');
    }
}