<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = [
            ['customer_name' => 'Abdul Rahman', 'service' => 'Visa attestation', 'task_date' => '2025-04-01', 'due_date' => '2025-04-10', 'status' => 'Processing'],
            ['customer_name' => 'Noura Ali', 'service' => 'Degree apostille', 'task_date' => '2025-04-03', 'due_date' => '2025-04-12', 'status' => 'Pending'],
            ['customer_name' => 'Rashid Khan', 'service' => 'Commercial license', 'task_date' => '2025-04-05', 'due_date' => '2025-04-15', 'status' => 'Not Started'],
            ['customer_name' => 'Lina Ahmed', 'service' => 'HRD verification', 'task_date' => '2025-03-28', 'due_date' => '2025-04-05', 'status' => 'Completed'],
            ['customer_name' => 'Omar Yusuf', 'service' => 'Police clearance', 'task_date' => '2025-04-02', 'due_date' => '2025-04-09', 'status' => 'Pending'],
            ['customer_name' => 'Hessa Hamdan', 'service' => 'Birth certificate', 'task_date' => '2025-04-04', 'due_date' => '2025-04-14', 'status' => 'Processing'],
            ['customer_name' => 'Khalid Nasser', 'service' => 'Embassy legalisation', 'task_date' => '2025-03-30', 'due_date' => '2025-04-07', 'status' => 'Cancelled'],
            ['customer_name' => 'Mariam Faraj', 'service' => 'Power of attorney', 'task_date' => '2025-04-06', 'due_date' => '2025-04-16', 'status' => 'Pending'],
            ['customer_name' => 'Fatima Hassan', 'service' => 'Marriage certificate', 'task_date' => '2025-04-07', 'due_date' => '2025-04-17', 'status' => 'Not Started'],
            ['customer_name' => 'Zayed Sultan', 'service' => 'Company registration', 'task_date' => '2025-04-01', 'due_date' => '2025-04-11', 'status' => 'Processing'],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
