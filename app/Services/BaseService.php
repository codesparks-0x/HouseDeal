<?php

namespace App\Services;

abstract class BaseService
{
    /**
     * 把数组中的 null 值过滤掉，避免 Model::create() 写入 null 覆盖默认值。
     *
     * @param array $data
     * @return array
     */
    protected function filterNulls(array $data)
    {
        return array_filter($data, function ($value) {
            return !is_null($value);
        });
    }
}
