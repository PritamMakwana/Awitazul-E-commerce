<?php

namespace Modules\Configurations\Entities;

use Illuminate\Database\Eloquent\Model;

class Configurations extends Model
{
    protected $guarded = [];


    //create or update config
    static function createORUpdateConfig(array $arr)
    {

        foreach ($arr as $configName => $val) {
            $configModel = self::firstOrCreate(
                ['config' => $configName],
                ['value' => $val]
            );

            if ($configModel->exists) {
                $configModel->update(['value' => $val]);
            }
        }

        return true;
    }
}
