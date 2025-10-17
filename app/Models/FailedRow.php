<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FailedRow extends Model
{
    use HasFactory;
    protected $table = 'failed_rows';
    protected $guarded = false;




    public static function addFailedRow($map, $task)
    {
        foreach ($map as $row) {
            FailedRow::query()->create($row);
        }

        $task->update(['status' => Tasks::STATUS_ERROR]);

    }
}
