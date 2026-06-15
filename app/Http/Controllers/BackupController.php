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
    $perPage = $request->get('per_page', 10);

    if ($request->has('show_all') || $request->has('from_date')) {
        $query = Backup::query();

        if ($request->filled('from_date')) {
            $query->whereDate('backup_datetime', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('backup_datetime', '<=', $request->to_date);
        }

        $backups = $query->paginate($perPage);
        
        $backups->appends($request->all());
    } else {
        $backups = collect();
    }

    return view('backups.index', compact('backups'));
}

public function exportPDF(Request $request)
{
    $query = Backup::query();

    if ($request->filled('from_date')) {
        $query->whereDate('backup_datetime', '>=', $request->from_date);
    }
    
    if ($request->filled('to_date')) {
        $query->whereDate('backup_datetime', '<=', $request->to_date);
    }

    $backups = $query->get();

    $pdf = \Pdf::loadView('backups.pdf', compact('backups'));
    
    return $pdf->download('backup_logs_report.pdf');
}

}
