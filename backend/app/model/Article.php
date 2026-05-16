<?php
namespace app\model;

use think\Model;

class Article extends Model
{
    // 设置表名
    protected $table = 'articles';

    // 设置时间戳字段名
    protected $createTime = 'created_at';
    protected $updateTime = 'updated_at';

    // 自动时间戳
    protected $autoWriteTimestamp = true;
}
