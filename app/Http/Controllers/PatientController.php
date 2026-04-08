<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PatientController extends Controller {
    
    public function dashboard() {
        $today = Carbon::today();
        $todaysCount = Patient::whereDate('visit_date', $today)->count();
        $todaysPatients = Patient::whereDate('visit_date', $today)->latest()->get();
        return view('dashboard', compact('todaysCount', 'todaysPatients'));
    }

    public function create() {
        return view('patients.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|min:3|regex:/^[a-zA-Z\s]+$/',
            'ic_number' => [
                'required',
                'string',
                'max:20', 
                function ($attribute, $value, $fail) use ($request) {
                    $exists = Patient::where('ic_number', $value)
                                    ->whereDate('visit_date', $request->visit_date)
                                    ->exists();
                    if ($exists) {
                        $fail('This patient is already registered for this date.');
                    }
                },
            ],
            'employee_no' => 'nullable|string', 
            'phone_number' => 'nullable|string|digits_between:10,11', 
            'visit_date' => 'required|date',
            'payment_method' => 'nullable|array',
            'panel_name' => 'nullable|string',
        ], [
            'name.regex' => 'The full name must only contain letters.',
            'ic_number.max' => 'The IC/Passport Number cannot exceed 20 characters.',
        ]);

        $patient = new Patient();
        $patient->name = $request->name;
        $patient->ic_number = $request->ic_number;
        $patient->employee_id = $request->employee_no; 
        $patient->phone_number = $request->phone_number; 
        $patient->visit_date = $request->visit_date;
        
        if ($request->has('payment_method')) {
            $patient->payment_method = implode(',', $request->payment_method);
            if (in_array('Panel', $request->payment_method)) {
                $patient->panel_name = $request->panel_name;
            }
        }

        $patient->save();
        return redirect()->route('patient.index')->with('success', 'Patient registered successfully!');
    }

    public function index(Request $request) {
        $query = Patient::query();
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('ic_number', 'like', '%' . $searchTerm . '%');
            });
        }
        if ($request->filled('month')) $query->whereMonth('visit_date', $request->month);
        if ($request->filled('year')) $query->whereYear('visit_date', $request->year);

        $patients = $query->latest('visit_date')->paginate(10);
        return view('patients.index', compact('patients'));
    }

    public function prescriptionIndex() {
        $pendingPatients = Patient::doesntHave('prescriptions')->latest()->paginate(10);
        return view('patients.prescription_index', compact('pendingPatients'));
    }

    public function consultation($id) {
        $patient = Patient::findOrFail($id);
        $registeredMethods = $patient->payment_method ? explode(',', $patient->payment_method) : [];
        return view('patients.consultation', compact('patient', 'registeredMethods'));
    }

    public function storeConsultation(Request $request, $id) {
        $request->validate([
            'diagnosis_notes' => 'required|string', 
            'drug_name' => 'nullable|array', 
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'mc_start_date' => 'nullable|date',
            'mc_end_date' => 'nullable|date',
        ]);

        $mc_no = $request->has('generate_mc') ? 'MC-' . now()->format('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT) : null;
        $receipt_no = $request->has('generate_receipt') ? 'REC-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT) : null;

        $data = [
            'patient_id' => $id,
            'diagnosis_notes' => $request->diagnosis_notes,
            'mc_disease' => $request->mc_disease,
            'payment_for' => $request->payment_for ?? 'RAWATAN + PERUBATAN', 
            'drug_name' => $request->drug_name ? implode(', ', array_filter($request->drug_name)) : null,
            'procedure' => $request->procedure,
            'investigation' => $request->investigation,
            'referral' => $request->referral,
            'mc_number' => $mc_no, 
            'mc_start_date' => $request->mc_start_date,
            'mc_end_date' => $request->mc_end_date,
            'receipt_number' => $receipt_no, 
            'total_price' => ($request->amount_1 ?? 0) + ($request->amount_2 ?? 0), 
            'payment_type_1' => $request->payment_type_1,
            'amount_1' => $request->amount_1 ?? 0,
            'payment_type_2' => $request->payment_type_2,
            'amount_2' => $request->amount_2 ?? 0,
        ];

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('clinical_records', 'public');
        }

        Prescription::create($data);
        return redirect()->route('patient.details', $id)->with('success', 'Consultation Saved! Print Receipt/MC below.');
    }

    public function financialReport(Request $request) {
        $monthlyRevenue = Prescription::whereMonth('created_at', Carbon::now()->month)
                                      ->whereYear('created_at', Carbon::now()->year)
                                      ->sum('total_price');
        $yearlyRevenue = Prescription::whereYear('created_at', Carbon::now()->year)->sum('total_price');
        $totalPatients = Patient::count();

        $query = Prescription::query();
        if ($request->filled('filter')) {
            if ($request->filter == 'today') $query->whereDate('created_at', Carbon::today());
            elseif ($request->filter == 'this_month') $query->whereMonth('created_at', Carbon::now()->month);
        }

        $recentTransactions = Prescription::with('patient')->latest()->take(10)->get();
        $prescriptions = $query->get();
        $totals = ['Cash' => 0, 'Online Banking' => 0, 'Panel' => 0];
        
        foreach ($prescriptions as $p) {
            foreach (['1', '2'] as $i) {
                $type = $p->{"payment_type_$i"};
                $amount = $p->{"amount_$i"};
                if ($type && $amount > 0) {
                    if (array_key_exists($type, $totals)) $totals[$type] += $amount;
                    else $totals['Panel'] += $amount; 
                }
            }
        }

        return view('admin.profit', compact('totals', 'monthlyRevenue', 'yearlyRevenue', 'totalPatients', 'recentTransactions'));
    }

    public function showDetails($id) {
        $patient = Patient::with(['prescriptions' => function($query) {
            $query->latest();
        }])->findOrFail($id);
        
        return view('patients.details', compact('patient'));
    }

    public function edit($id) {
        if (auth()->user()->role && auth()->user()->role->name === 'Nurse') {
            return redirect()->route('patient.details', $id)->with('error', 'Unauthorized access.');
        }
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, $id) {
        $patient = Patient::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|min:3|regex:/^[a-zA-Z\s]+$/',
            'ic_number' => 'required|string|max:20', 
            'employee_id' => 'nullable|string',
            'phone_number' => 'nullable|string|digits_between:10,11',
        ]);

        $patient->update($validated);
        return redirect()->route('patient.edit', $id)->with('success', 'Patient profile updated!');
    }

    public function destroy($id) {
        if (auth()->user()->role && auth()->user()->role->name === 'Nurse') {
            return redirect()->back()->with('error', 'Only Admins and Doctors can delete records.');
        }
        $patient = Patient::findOrFail($id);
        $patient->delete();
        return redirect()->route('patient.index')->with('success', 'Patient deleted successfully.');
    }

    public function editPrescription($id) {
        $prescription = Prescription::with('patient')->findOrFail($id);
        return view('patients.edit_prescription', compact('prescription'));
    }

    public function updatePrescription(Request $request, $id) {
        $prescription = Prescription::findOrFail($id);
        
        $request->validate([
            'diagnosis_notes' => 'required|string',
            'drug_name' => 'nullable|array',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Logic for MC Generation
        $mc_number = $prescription->mc_number;
        if (($request->has('generate_mc_now') || $request->has('generate_mc')) && !$mc_number) {
            $mc_number = 'MC-' . now()->format('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        } elseif ($request->filled('mc_number')) {
            $mc_number = $request->mc_number;
        }

        // Logic for Receipt Generation
        $receipt_number = $prescription->receipt_number;
        if (($request->has('generate_receipt_now') || $request->has('generate_receipt')) && !$receipt_number) {
            $receipt_number = 'REC-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        } elseif ($request->filled('receipt_number')) {
            $receipt_number = $request->receipt_number;
        }

        $updateData = [
            'diagnosis_notes' => $request->diagnosis_notes,
            'mc_disease' => $request->mc_disease,
            // CHANGED LINE: Prioritize request input over database value
            'payment_for' => $request->payment_for ?: ($prescription->payment_for ?? 'RAWATAN + PERUBATAN'), 
            'drug_name' => $request->drug_name ? implode(', ', array_filter($request->drug_name)) : null,
            'procedure' => $request->procedure,
            'investigation' => $request->investigation,
            'referral' => $request->referral,
            'mc_number' => $mc_number,
            'receipt_number' => $receipt_number,
            'mc_start_date' => $request->mc_start_date,
            'mc_end_date' => $request->mc_end_date,
            'payment_type_1' => $request->payment_type_1,
            'amount_1' => $request->amount_1 ?? 0,
            'payment_type_2' => $request->payment_type_2,
            'amount_2' => $request->amount_2 ?? 0,
            'total_price' => ($request->amount_1 ?? 0) + ($request->amount_2 ?? 0),
        ];

        if ($request->hasFile('attachment')) {
            $updateData['attachment_path'] = $request->file('attachment')->store('clinical_records', 'public');
        }

        $prescription->update($updateData);

        // --- NEW LOGIC: Sync back to Patient Profile ---
        $patient = $prescription->patient;
        if ($patient) {
            $methods = [$request->payment_type_1];
            if ($request->filled('payment_type_2') && $request->payment_type_2 !== 'None') {
                $methods[] = $request->payment_type_2;
            }
            $patient->payment_method = implode(',', array_filter($methods));
            $patient->save();
        }
        // ----------------------------------------------

        return redirect()->route('patient.details', $prescription->patient_id)->with('success', 'Medical Record successfully updated!');
    }

    public function printReceipt($id) {
        $prescription = Prescription::with('patient')->findOrFail($id);
        return view('patients.print_receipt', compact('prescription'));
    }

    public function printMC($id) {
        $prescription = Prescription::with('patient')->findOrFail($id);
        return view('patients.print_mc', compact('prescription'));
    }
}