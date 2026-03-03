<?php

$fileName = 'storage/app/tasks_import_10k.csv';
$header = ['title', 'description', 'status', 'priority', 'due_date'];
$statuses = ['pending', 'in_progress', 'done'];
$priorities = ['low', 'medium', 'high'];

$fp = fopen($fileName, 'w');
fputcsv($fp, $header);

for ($i = 1; $i <= 10000; $i++) {
    fputcsv($fp, [
        "Task Title $i",
        "Description for task $i. This is a sample description for testing 10,000+ rows.",
        $statuses[array_rand($statuses)],
        $priorities[array_rand($priorities)],
        date('Y-m-d', strtotime('+' . rand(1, 30) . ' days'))
    ]);
}

fclose($fp);
echo "CSV file generated successfully: $fileName\n";
