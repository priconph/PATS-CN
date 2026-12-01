<?php

namespace App\Model;

use App\Model\CnPptsDLabel;
use App\Model\CnPptsUser;

use Illuminate\Database\Eloquent\Model;


class CnPptsDLabelHistories extends Model
{
    protected $table = 'd_label_histories';
    protected $connection = 'mysql_cn_ppts';

    public function cn_ppts_d_label_info(){
        return $this->hasOne(CnPptsDLabel::class, 'id', 'd_label_id');
    }

    public function cn_ppts_user_info(){
        return $this->hasOne(CnPptsUser::class, 'id', 'created_by');
    }
}
