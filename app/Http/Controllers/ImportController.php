<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessTaskImport;
use App\Models\TaskImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240', // 10MB limit
        ]);

        $file = $request->file('file');
        
        // Count rows for progress tracking
        $lineCount = count(file($file->getRealPath())) - 1; // -1 for header

        $import = TaskImport::create([
            'status' => 'queued',
            'total_rows' => $lineCount,
            'user_id' => $request->user()->id,
        ]);

        $path = $file->store('imports');

        ProcessTaskImport::dispatch($import, $path);

        return response()->json($import, 201);
    }

    public function index(Request $request)
    {
        return $request->user()->imports()->latest()->paginate(10);
    }

    public function show(Request $request, TaskImport $import)
    {
        $this->authorize('view', $import);
        return $import;
    }
}
