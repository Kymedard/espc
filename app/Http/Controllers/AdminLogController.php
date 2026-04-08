<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;

class AdminLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')->latest();
        
        // Filtrer par utilisateur
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }
        
        // Filtrer par action
        if ($request->action) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }
        
        // Filtrer par modèle
        if ($request->model) {
            $query->where('model', 'like', '%' . $request->model . '%');
        }
        
        // Filtrer par date
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $logs = $query->paginate(50);
        
        return view('admin.logs.index', compact('logs'));
    }
    
    public function show($id)
    {
        $log = AuditLog::with('user')->findOrFail($id);
        return view('admin.logs.show', compact('log'));
    }
    
    public function export(Request $request)
    {
        $query = AuditLog::with('user');
        
        // Appliquer les mêmes filtres que index()
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->action) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }
        if ($request->model) {
            $query->where('model', 'like', '%' . $request->model . '%');
        }
        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $logs = $query->get();
        
        $csv = [];
        $csv[] = 'Date,Utilisateur,Action,Modèle,ID Objet,Ancienne valeur,Nouvelle valeur,Adresse IP';
        
        foreach ($logs as $log) {
            $csv[] = [
                $log->created_at->format('Y-m-d H:i:s'),
                $log->user->name ?? 'N/A',
                $log->action,
                $log->model,
                $log->subject_id ?? 'N/A',
                $log->old_values ? json_encode($log->old_values) : 'N/A',
                $log->new_values ? json_encode($log->new_values) : 'N/A',
                $log->ip_address
            ];
        }
        
        $filename = 'logs-admin-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($csv) {
            $file = fopen('php://output', 'w');
            foreach ($csv as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
