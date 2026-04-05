<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Department;
use App\Models\Status;
use App\Models\QueueCounter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller {
    public function index(Request $request) {
        $search = $request->q;
        $patients = Patient::with(['department', 'status', 'registeredBy'])
            ->when($search, fn($q) => $q->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('queue_no', 'like', "%$search%")
                  ->orWhere('mobile', 'like', "%$search%")
                  ->orWhereHas('department', fn($q) => $q->where('code', 'like', "%$search%"));
            }))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $counters = auth()->user()->isAdmin()
            ? Department::with('queueCounter')->get()
            : collect();

        return view('patients.index', compact('patients', 'search', 'counters'));
    }

    public function create() {
        $depts    = Department::orderBy('label')->get();
        $statuses = Status::all();
        return view('patients.create', compact('depts', 'statuses'));
    }

    public function store(Request $request) {
        $request->validate([
            'name'    => ['required', 'regex:/^[A-Za-z\s]{3,}$/'],
            'mobile'  => ['required', 'regex:/^09\d{9}$/'],
            'dept_id' => ['required', 'exists:departments,id'],
            'notes'   => ['nullable', 'string'],
        ]);

        $dept  = Department::findOrFail($request->dept_id);
        $qno   = $this->generateQueueNo($dept);

        Patient::create([
            'queue_no'      => $qno,
            'name'          => $request->name,
            'mobile'        => $request->mobile,
            'dept_id'       => $request->dept_id,
            'status_id'     => 1,
            'notes'         => $request->notes,
            'registered_by' => auth()->id(),
        ]);

        return redirect()->route('patients.index')
            ->with('success', "Patient registered! Queue No: <strong>$qno</strong>");
    }

    public function edit(Patient $patient) {
        $depts    = Department::orderBy('label')->get();
        $statuses = Status::all();
        return view('patients.edit', compact('patient', 'depts', 'statuses'));
    }

    public function update(Request $request, Patient $patient) {
        $request->validate([
            'name'      => ['required', 'regex:/^[A-Za-z\s]{3,}$/'],
            'mobile'    => ['required', 'regex:/^09\d{9}$/'],
            'status_id' => ['required', 'exists:statuses,id'],
            'notes'     => ['nullable', 'string'],
        ]);

        $patient->update([
            'name'      => $request->name,
            'mobile'    => $request->mobile,
            'status_id' => $request->status_id,
            'notes'     => $request->notes,
        ]);

        return redirect()->route('patients.index')->with('success', 'Patient record updated.');
    }

    public function destroy(Patient $patient) {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Access denied. Admins only.');
        }
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient record deleted.');
    }

    public function updateStatus(Request $request, Patient $patient) {
        $request->validate(['status_id' => ['required', 'exists:statuses,id']]);
        $patient->update(['status_id' => $request->status_id]);
        return redirect()->route('patients.index');
    }

    public function resetQueue(Request $request) {
        $deptId = $request->dept_id;
        if ($deptId) {
            QueueCounter::where('dept_id', $deptId)->update(['counter' => 0, 'last_reset' => now()]);
        } else {
            QueueCounter::query()->update(['counter' => 0, 'last_reset' => now()]);
        }
        return redirect()->route('patients.index')->with('success', 'Queue counter(s) reset.');
    }

    private function generateQueueNo(Department $dept): string {
        DB::statement("
            UPDATE queue_counters SET counter = 0, last_reset = CURDATE()
            WHERE dept_id = ? AND last_reset < CURDATE()
        ", [$dept->id]);

        DB::statement("
            INSERT INTO queue_counters (dept_id, counter, last_reset)
            VALUES (?, 1, CURDATE())
            ON DUPLICATE KEY UPDATE counter = counter + 1
        ", [$dept->id]);

        $counter = QueueCounter::where('dept_id', $dept->id)->value('counter');
        return strtoupper($dept->code) . '-' . str_pad($counter, 3, '0', STR_PAD_LEFT);
    }
}