<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function index(Request $request)
    {
        $query = Record::where('user_id', $request->user()->id);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                    ->orWhere('record_id', 'like', '%'.$request->search.'%')
                    ->orWhere('id', 'like', '%'.$request->search.'%')
                    ->orWhere('description', 'like', '%'.$request->search.'%')
                    ->orWhere('facility', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $records = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('records.index', [
            'records' => $records,
        ]);
    }

    public function upload(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'date' => 'nullable|date',
            'description' => 'nullable|string|max:1000',
            'facility' => 'nullable|string|max:255',
            'priority' => 'required|in:Normal,Urgent',
            'file' => 'nullable|file|max:10240',
        ]);

        $filePath = null;
        $fileName = null;
        if ($request->hasFile('file')) {
            $fileName = $request->file('file')->getClientOriginalName();
            $filePath = $request->file('file')->store('records', 'public');
        }

        Record::create([
            'user_id' => $request->user()->id,
            'record_id' => 'REC-'.strtoupper(substr(uniqid(), -6)),
            'title' => $data['title'],
            'type' => $data['type'],
            'description' => $data['description'] ?? null,
            'date' => $data['date'] ?? now()->format('Y-m-d'),
            'doctor' => 'Pending Admin Review',
            'facility' => $data['facility'] ?? null,
            'status' => 'Pending',
            'priority' => $data['priority'],
            'file_name' => $fileName,
            'file_path' => $filePath,
            'uploaded_by' => $request->user()->name,
            'admin_note' => 'Uploaded by patient. Awaiting admin review.',
        ]);

        // Regenerate CSRF token to prevent expiration issues
        $request->session()->regenerateToken();

        return redirect()->route('records.index')->with('status', 'Record uploaded successfully and sent for admin review.');
    }
}
