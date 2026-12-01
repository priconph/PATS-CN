<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CnPptsUser extends Model
{
    protected $table = 'users';
    protected $connection = 'mysql_cn_ppts';
}
