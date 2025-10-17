<?php

namespace App\Imports;

use App\Factory\ProjectImportDynamikFactory;
use App\Models\FailedRow;
use App\Models\Paymant;
use App\Models\Project;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\RegistersEventListeners;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\BeforeSheet;
use Maatwebsite\Excel\Validators\Failure;
use Throwable;

class ProjectDinamikImport implements ToCollection, WithValidation, SkipsOnError, SkipsOnFailure, WithStartRow, WithEvents
{
    use RegistersEventListeners;

    /**
     * @var
     */
    protected $task;
    const STATIK_ROW = 12 ;
    public static array $mapHeadingsRow;

    public function __construct($task)
    {
        $this->task = $task;
    }


    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {

        foreach ($collection as $row) {

//            dd(self::$mapHeadingsRow);



            if (!isset($row[1])) continue;
            $mapTypes = $this->getRowsMap($row);


           $obj = ProjectImportDynamikFactory::make($mapTypes, $mapTypes['static']);
           $newObj = $obj->getProps();


           $project =  Project::query()->firstOrCreate(
                ['type_id' => $newObj['type_id'],
                    'title' => $newObj['title'],
                    'created_at_project' => $newObj['created_at_project'],
                    'finish_at_project' => $newObj['finish_at_project'],

                ]
                , $newObj);


            if(!isset($mapTypes['dynamic'])) continue;
            $dinamycHeadigsMap = $this->getRowsMap(self::$mapHeadingsRow)['dynamic'];

//            dd($dinamycHeadigsMap);
            foreach ($mapTypes['dynamic'] as $key =>  $value) {

                Paymant::query()->create([
                    'project_id' => $project->id,
                    'title' => $dinamycHeadigsMap[$key],
                    'value' => $value,

                ]);


            }
        };
    }

    /**
     * @param $type
     * @return array
     */

    // собирает массив категории и его id
    private function typeMaps($type): array
    {
        $map = [];
        foreach ($type as $row) {
            $map[$row->title] = $row->id;
        }
        return $map;
    }

    //метод разбивает строки динамич таблицы на статические и динамические массивы
    public function getRowsMap($row) :array
    {
        $static = [];
        $dynamic = [];

        foreach ($row as $key => $value){
            if($value){
                $key > 12 ? $dynamic[$key] = $value : $static[$key] = $value;
            }
        }

        return [
            'static' => $static,
            'dynamic' => $dynamic,
        ];

    }


    public function onError(Throwable $e)
    {
        // TODO: Implement onError() method.
    }

    // правила валидации каждого поля импорт таблицы
    public function rules(): array
    {
        return array_replace( [
            0 => 'required|string',
            1 => 'required|string',
            2 => 'required|integer',
            9 => 'required|integer',
            7 => 'nullable|integer',
            3 => 'nullable|string',
            5 => 'nullable|string',
            6 => 'nullable|string',
            8 => 'nullable|string',
            4 => 'nullable|integer',
            10 => 'nullable|integer',
            11 => 'nullable|string',
            12 => 'nullable|numeric',
        ], $this->getDynamicRowForValidations());
    }

    //получает заголовки 1 строка таблицы ,берет заголовки динам таблицы и дает им правила валидации
    public function getDynamicRowForValidations()
    {
        $headings = $this->getRowsMap(self::$mapHeadingsRow)['dynamic'];
        foreach ($headings as $key =>  $value) {
            $headings[$key] = 'required|integer';
        }
        return $headings;
    }

    // метод срабатывает когда валидация не проходит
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
        return array_replace( [
            0 => 'Тип',
            1 => 'Наименование',
            2 => 'Дата создания',
            9 => 'Подписание договора',
            7 => 'Дедлайн',
            3 => 'Сетевик',
            5 => 'Наличие аутсорсинга',
            6 => 'Наличие инвесторов',
            8 => 'Сдача в срок',
            4 => 'Количество участников',
            10 => 'Количество услуг',
            11 => 'Комментарий',
            12 => 'Значение эффективности',
        ], $this->getRowsMap(self::$mapHeadingsRow)['dynamic']);
    }

    public function startRow(): int
    {
        return 2;
    }

    //метод вызывается перед валидацией таблицы,вытягиваем 1 строку
    public static function beforeSheet(BeforeSheet $event)
    {

      self::$mapHeadingsRow =  $event->getSheet()->getDelegate()->toArray()[0];


    }


}
