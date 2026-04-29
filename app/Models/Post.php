<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable =['title','body','user_id'];
    public function user (){
        return $this->belongsto(user::class, 'user_id');

    }
}
