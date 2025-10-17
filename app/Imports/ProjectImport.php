<?php

namespace App\Imports;

use App\Factory\ProjectImportFactory;
use App\Models\FailedRow;
use App\Models\Project;
use App\Models\Tasks;
use App\Models\Type;
use Illuminate\Console\View\Components\Task;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Throwable;

class ProjectImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnError, SkipsOnFailure
{
    /**
     * @param Collection $collection
     */
    protected $task;

    public function __construct($task)
    {
        $this->task = $task;
    }

    public function collection(Collection $collection)
    {

        foreach ($collection as $row) {


            if (!isset($row['naimenovanie'])) continue;
            $mapTypes = $this->typeMaps(Type::all());

            $obj = ProjectImportFactory::make($mapTypes, $row);
            $newObj = $obj->getProps();
            dump($obj->getProps()['type_id']);

            Project::query()->firstOrCreate(
                ['type_id' => $newObj['type_id'],
                    'title' => $newObj['title'],
                    'created_at_project' => $newObj['created_at_project'],
                    'finish_at_project' => $newObj['finish_at_project'],

                ]
                , $newObj);


        };
    }

    private function typeMaps($type): array
    {
        $map = [];
        foreach ($type as $row) {
            $map[$row->title] = $row->id;
        }
        return $map;
    }


    public function onError(Throwable $e)
    {
        // TODO: Implement onError() method.
    }

    public function rules(): array
    {
        return [
            'tip' => 'required|string',
            'naimenovanie' => 'required|string',
            'data_sozdaniia' => 'required|integer',
            'podpisanie_dogovora' => 'required|integer',
            'dedlain' => 'nullable|integer',
            'setevik' => 'nullable|string',
            'nalicie_autsorsinga' => 'nullable|string',
            'nalicie_investorov' => 'nullable|string',
            'sdaca_v_srok' => 'nullable|string',
            'kolicestvo_ucastnikov' => 'nullable|integer',
            'kolicestvo_uslug' => 'nullable|integer',
            'vlozenie_v_pervyi_etap' => 'nullable|integer',
            'vlozenie_vo_vtoroi_etap' => 'nullable|integer',
            'vlozenie_v_tretii_etap' => 'nullable|integer',
            'vlozenie_v_cetvertyi_etap' => 'nullable|integer',
            'kommentarii' => 'nullable|string',
            'znacenie_effektivnosti' => 'nullable|numeric',
        ];
    }

    public function onFailure(Failure ...$failures)
    {

        $map = [];
        foreach ($failures as $failure) {
            foreach ($failure->errors() as $error) {
                $map[] = ['key' => $this->getRows()[$failure->attribute()],
                    'message' => $error,
                    'task_id' => $this->task->id,
                    'row' => $failure->row(),
                ];
            }
        }

        if (count($map) > 0) {

            FailedRow::addFailedRow($map, $this->task);
        }
    }

//    public function customValidationMessages(): array
//    {
//        return [
//            'data_sozdaniia.string' => 'должен быть числом'
//        ];
//    }

    public function getRows(): array
    {
        return [
            'tip' => 'Тип',
            'naimenovanie' => 'Наименование',
            'data_sozdaniia' => 'Дата создания',
            'podpisanie_dogovora' => 'Подписание договора',
            'dedlain' => 'Дедлайн',
            'setevik' => 'Сетевик',
            'nalicie_autsorsinga' => 'Наличие аутсорсинга',
            'nalicie_investorov' => 'Наличие инвесторов',
            'sdaca_v_srok' => 'Сдача в срок',
            'kolicestvo_ucastnikov' => 'Количество участников',
            'kolicestvo_uslug' => 'Количество услуг',
            'vlozenie_v_pervyi_etap' => 'Вложение в первый этап',
            'vlozenie_vo_vtoroi_etap' => 'Вложение во второй этап',
            'vlozenie_v_tretii_etap' => 'Вложение в третий этап',
            'vlozenie_v_cetvertyi_etap' => 'Вложение в четвертый этап',
            'kommentarii' => 'Комментарий',
            'znacenie_effektivnosti' => 'Значение эффективности',
        ];
    }
}
