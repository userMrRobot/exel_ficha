<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class File extends Model
{
    use HasFactory;

    protected $table = 'files';
    protected $guarded = false;



    //метод для работы с файлом его сохранение и добавление в БД
    public static function SaveFileOnFileModel($file)
    {
        $path = Storage::disk('public')->put('/project', $file);
        return  File::query()->create([
            'path' => $path,
            'mime_type' => $file->getClientOriginalExtension(),
            'title' => $file->getClientOriginalName(),
        ]);




    }
}
