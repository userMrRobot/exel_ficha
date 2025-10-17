<?php

namespace App\Factory;

use App\Models\Type;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ProjectImportDynamikFactory
{

    protected $typeId;
    protected $title;
    protected $createdAtProject;
    protected $finishAtProject;
    protected $contractSigning;
    protected $isChain;
    protected $hasOutsource;
    protected $hasInvestors;
    protected $isFinished;
    protected $countWorkers;
    protected $countServices;
    protected $comment;
    protected $effectionValue;




    public function __construct($typeId, $title, $createdAtProject, $finishAtProject, $contractSigning, $isChain,
                                $hasOutsource, $hasInvestors, $isFinished, $countWorkers, $countServices, $comment, $effectionValue,)
    {

        $this->typeId = $typeId;
        $this->title = $title;
        $this->createdAtProject = $createdAtProject;
        $this->finishAtProject = $finishAtProject;
        $this->contractSigning = $contractSigning;
        $this->isChain = $isChain;
        $this->hasOutsource = $hasOutsource;
        $this->hasInvestors = $hasInvestors;
        $this->isFinished = $isFinished;
        $this->countWorkers = $countWorkers;
        $this->countServices = $countServices;
        $this->comment = $comment;
        $this->effectionValue = $effectionValue;

    }

    //создает обьект этого класса
    public static function make($map, $row)
    {
        return new self(
            self:: getTypeId($map, $row[0]),
            $row[1],
            Date:: excelToDateTimeObject($row[2]),
            Date:: excelToDateTimeObject($row[9]),
            isset($row[7]) ? Date:: excelToDateTimeObject($row[7]) : null,
            isset($row[3]) ? self::getBool($row[3]) : null,
            isset($row[5]) ? self::getBool($row[5]) : null,
            isset($row[6]) ? self::getBool($row[6]) : null,
            isset($row[8]) ? self::getBool($row[8]) : null,
            $row[4] ?? null,
            $row[10] ?? null,
            $row[11] ?? null,
            $row[12] ?? null,
    );
    }

    //преобразует св-ва в змеиную раскладку и записывает как нужно,для удобной ставки в таблицу
    // getValues
    public function getProps()
    {

        $props = [];
        foreach (get_object_vars($this) as $key => $value) {
            $props[Str::snake($key)] = $value;
        }
        return $props;
    }




    private static function getTypeId($map, $type)
    {

        if (!isset($map[$type])) {
            return Type::query()->create(['title' => $type])->id;
        }
        return $map[$type];

    }

    private static function getBool($item)
    {
        return $item == 'Да';
    }


}
