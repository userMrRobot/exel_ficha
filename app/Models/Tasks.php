<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tasks extends Model
{
    use HasFactory;
    protected $table = 'tasks';
    protected $guarded = false;

    const STATUS_PROCESS = 1;
    const STATUS_SUCCESS = 2;
    const STATUS_ERROR = 3;

    public static function getStatusAttributes() : array
    {
        return [
            self::STATUS_PROCESS => 'Импорт в процессе обработки',
            self::STATUS_SUCCESS => 'Импорт прошел успешно',
            self::STATUS_ERROR => 'В процессе импорта возникли ошибки',

        ];
    }

    public function user() :belongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function file()  :belongsTo
    {
        return $this->belongsTo(File::class);
    }

    public function failedRows() :hasMany
    {
        return $this->hasMany(FailedRow::class, 'task_id', 'id');
    }

}
