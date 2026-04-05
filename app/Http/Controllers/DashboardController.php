<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Department;
use App\Models\Status;

class DashboardController extends Controller {
    public function index() {
        $total   = Patient::count();
        $waiting = Patient::whereHas('status', fn($q) => $q->where('name', 'Waiting'))->count();
        $served  = Patient::whereHas('status', fn($q) => $q->where('name', 'Served'))->count();
        $depts   = Department::withCount('patients')->having('patients_count', '>', 0)->orderByDesc('patients_count')->get();

        return view('dashboard', compact('total', 'waiting', 'served', 'depts'));
    }
}