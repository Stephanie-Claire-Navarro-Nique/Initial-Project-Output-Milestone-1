<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model {
    protected $fillable = [
        'queue_no', 'name', 'mobile', 'dept_id',
        'status_id', 'notes', 'registered_by',
    ];

    public function department() {
        return $this->belongsTo(Department::class, 'dept_id');
    }

    public function status() {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function registeredBy() {
        return $this->belongsTo(User::class, 'registered_by');
    }
}