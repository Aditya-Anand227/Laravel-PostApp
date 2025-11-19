<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class posts extends Model
{
    protected $table='posts';
    public $primaryKey='id';
    public $timestamps=true;

    public function user()
{
    return $this->belongsTo(User::class);
}
}
