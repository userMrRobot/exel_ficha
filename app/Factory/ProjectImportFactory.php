<?php

namespace App\Factory;

use App\Models\Type;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ProjectImportFactory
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
    protected $paymentFirstStep;
    protected $paymentSecondStep;
    protected $paymentThirdStep;
    protected $paymentFourthStep;
    protected $comment;
    protected $effectionValue;




    public function __construct($typeId, $title, $createdAtProject, $finishAtProject, $contractSigning, $isChain,
                                $hasOutsource, $hasInvestors, $isFinished, $countWorkers, $countServices, $paymentFirstStep,
                                $paymentSecondStep, $paymentThirdStep, $paymentFourthStep, $comment, $effectionValue,)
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
        $this->paymentFirstStep = $paymentFirstStep;
        $this->paymentSecondStep = $paymentSecondStep;
        $this->paymentThirdStep = $paymentThirdStep;
        $this->paymentFourthStep = $paymentFourthStep;
        $this->comment = $comment;
        $this->effectionValue = $effectionValue;

    }

    //создает обьект этого класса
    public static function make($map, $row)
    {
        return new self(
            self:: getTypeId($map, $row['tip']),
            $row['naimenovanie'],
            Date:: excelToDateTimeObject($row['data_sozdaniia']),
            Date:: excelToDateTimeObject($row['podpisanie_dogovora']),
            isset($row['dedlain']) ? Date:: excelToDateTimeObject($row['dedlain']) : null,
            isset($row['setevik']) ? self::getBool($row['setevik']) : null,
            isset($row['nalicie_autsorsinga']) ? self::getBool($row['nalicie_autsorsinga']) : null,
            isset($row['nalicie_investorov']) ? self::getBool($row['nalicie_investorov']) : null,
            isset($row['sdaca_v_srok']) ? self::getBool($row['sdaca_v_srok']) : null,
            $row['kolicestvo_ucastnikov'] ?? null,
            $row['kolicestvo_uslug'] ?? null,
            $row['vlozenie_v_pervyi_etap'] ?? null,
            $row['vlozenie_vo_vtoroi_etap'] ?? null,
            $row['vlozenie_v_tretii_etap'] ?? null,
            $row['vlozenie_v_cetvertyi_etap'] ?? null,
            $row['kommentarii'] ?? null,
            $row['znacenie_effektivnosti'] ?? null,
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
