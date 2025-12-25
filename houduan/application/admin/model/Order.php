<?php

namespace app\admin\model;

use think\Model;


class Order extends Model
{

    

    

    // 表名
    protected $name = 'order';
    
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'integer';

    // 定义时间戳字段名
    protected $createTime = 'createtime';
    protected $updateTime = 'updatetime';
    protected $deleteTime = false;

    // 追加属性
    protected $append = [
        'type_text',
        'status_text',
        'open_result_text',
        'open_time_text',
        'close_time_text'
    ];

    // 隐藏属性
    protected $hidden = [
        // 'is_loss'
    ];
    

    
    public function getTypeList()
    {
        return ['1' => __('Type 1'), '2' => __('Type 2')];
    }

    public function getStatusList()
    {
        return ['-1' => __('Status -1'), '0' => __('Status 0'), '1' => __('Status 1'), '2' => __('Status 2')];
    }

    public function getOpenResultList()
    {
        return ['0' => __('Open_result 0'), '1' => __('Open_result 1'), '2' => __('Open_result 2')];
    }


    public function getTypeTextAttr($value, $data)
    {
        $value = $value ? $value : (isset($data['type']) ? $data['type'] : '');
        $list = $this->getTypeList();
        return isset($list[$value]) ? $list[$value] : '';
    }


    public function getStatusTextAttr($value, $data)
    {
        $value = $value ? $value : (isset($data['status']) ? $data['status'] : '');
        $list = $this->getStatusList();
        return isset($list[$value]) ? $list[$value] : '';
    }


    public function getOpenResultTextAttr($value, $data)
    {
        $value = $value ? $value : (isset($data['open_result']) ? $data['open_result'] : '');
        $list = $this->getOpenResultList();
        return isset($list[$value]) ? $list[$value] : '';
    }


    public function getOpenTimeTextAttr($value, $data)
    {
        $value = $value ? $value : (isset($data['open_time']) ? $data['open_time'] : '');
        return is_numeric($value) ? date("Y-m-d H:i:s", $value) : $value;
    }


    public function getCloseTimeTextAttr($value, $data)
    {
        $value = $value ? $value : (isset($data['close_time']) ? $data['close_time'] : '');
        return is_numeric($value) ? date("Y-m-d H:i:s", $value) : $value;
    }

    protected function setOpenTimeAttr($value)
    {
        return $value === '' ? null : ($value && !is_numeric($value) ? strtotime($value) : $value);
    }

    protected function setCloseTimeAttr($value)
    {
        return $value === '' ? null : ($value && !is_numeric($value) ? strtotime($value) : $value);
    }

    // 定单号
    public static function getOrderSn($prefix='O'): string
    {
        $prefix = $prefix ? $prefix : '';
        $order_id_main = date('YmdHis') . rand(1000,9999);
        return $prefix . $order_id_main;
    }

    public function user()
    {
        return $this->belongsTo('User', 'user_id', 'id', [], 'LEFT')->setEagerlyType(0);
    }


    public function product()
    {
        return $this->belongsTo('Product', 'product_id', 'id', [], 'LEFT')->setEagerlyType(0);
    }


    public function cycle()
    {
        return $this->belongsTo('app\admin\model\product\Cycle', 'cycle_id', 'id', [], 'LEFT')->setEagerlyType(0);
    }
}
