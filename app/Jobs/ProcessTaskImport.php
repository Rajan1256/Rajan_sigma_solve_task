<?php

namespace App\Jobs;

use App\Events\TaskImportProgress;
use App\Models\Task;
use App\Models\TaskImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ProcessTaskImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $import;
    protected $filePath;

    public function __construct(TaskImport $import, string $filePath)
    {
        $this->import = $import;
        $this->filePath = $filePath;
    }

    public function handle(): void
    {
        $this->import->update(['status' => 'processing']);
        broadcast(new TaskImportProgress($this->import));

        $fileContents = Storage::disk('local')->get($this->filePath);
        $rows = array_map('str_getcsv', explode("\n", trim($fileContents)));
        $header = array_shift($rows);

        $demoMode = env('IMPORT_DEMO_MODE', false);
        $totalRows = count($rows);
        $processedInBatch = 0;

        foreach ($rows as $index => $row) {
            if (count($row) < count($header)) continue;
            
            $data = array_combine($header, $row);

            try {
                Task::create([
                    'title' => $data['title'],
                    'description' => $data['description'] ?? null,
                    'status' => $data['status'] ?? 'pending',
                    'priority' => $data['priority'] ?? 'medium',
                    'due_date' => isset($data['due_date']) ? $data['due_date'] : null,
                    'user_id' => $this->import->user_id,
                ]);
                $this->import->increment('processed_rows');
            } catch (\Exception $e) {
                $this->import->increment('failed_rows');
            }

            $processedInBatch++;

            // Throttled broadcasting: every 10 rows or if it's the last row
            if ($processedInBatch >= 10 || ($index + 1) === $totalRows) {
                broadcast(new TaskImportProgress($this->import->fresh()));
                $processedInBatch = 0;
            }

            if ($demoMode) {
                usleep(500000); // 0.5s pause for demo visibility
            }
        }

        $this->import->update(['status' => 'completed']);
        broadcast(new TaskImportProgress($this->import->fresh()));
        
        Storage::disk('local')->delete($this->filePath);
    }

    public function failed(\Throwable $exception): void
    {
        $this->import->update(['status' => 'failed']);
        broadcast(new TaskImportProgress($this->import));
    }
}
