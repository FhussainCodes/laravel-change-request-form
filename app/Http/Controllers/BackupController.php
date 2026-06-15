<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Backup;
use Barryvdh\DomPDF\Facade\Pdf;

class BackupController extends Controller
{
    
    public function create()
    {
        return view('backups.create');
    }

    public function store(Request $request)
    { 
        $request->validate([
            'backup_type'     => 'required|string',
            'backup_datetime' => 'required|date',
            'image'           => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);
    
        $file = $request->file('image');
        
        $imageName = time() . '_' . strtolower($request->backup_type) . '.' . $file->getClientOriginalExtension();
        
        $file->move(public_path('uploads/backups'), $imageName);
        
        Backup::create([
            'backup_type'     => $request->backup_type,
            'backup_datetime' => $request->backup_datetime,
            'image'           => $imageName, 
            'created_by'      => auth()->user()->name, 
        ]);

        return redirect()->back()->with('success', 'Backup record logged successfully!');
}

        public function index(Request $request)
{
    // Only query data if the show_all toggle or filters are active
    if ($request->has('show_all') || $request->has('from_date')) {
        $query = Backup::query();

        if ($request->filled('from_date')) {
            $query->whereDate('backup_datetime', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('backup_datetime', '<=', $request->to_date);
        }

        // Fetch filtered results or all results
        $backups = $request->has('show_all') ? $query->get() : $query->paginate($request->get('per_page', 10));
    } else {
        // Return an empty collection if the user hasn't clicked "Show All" or filtered yet
        $backups = collect();
    }

    return view('backups.index', compact('backups'));
}

public function exportPDF(Request $request)
{
    // 1. Initialize the query builder line
    $query = Backup::query();

    // 2. Enforce the date filters directly for the PDF generator
    if ($request->filled('from_date')) {
        $query->whereDate('backup_datetime', '>=', $request->from_date);
    }
    
    if ($request->filled('to_date')) {
        $query->whereDate('backup_datetime', '<=', $request->to_date);
    }

    // 3. Retrieve the matching records matching your selection range
    $backups = $query->get();

    // 4. Pass the $backups data collection straight into your PDF template view matrix
    $pdf = \Pdf::loadView('backups.pdf', compact('backups'));
    
    return $pdf->download('backup_logs_report.pdf');
}

}
