<?php

namespace App\Console\Commands;

use App\Imports\ProjectDinamikImport;
use App\Imports\ProjectImport;
use App\Models\Tasks;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class TestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Тестовая команда для быстрого импортирования файлов';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Excel::import(new ProjectDinamikImport(Tasks::find(2)), '/project/projects2.xlsx', 'public');
    }
}
