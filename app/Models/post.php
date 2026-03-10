<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class post extends Model
{
    //Mass assignment ka matlab hai: ek saath multiple fields ko database me insert/update karna.
    //$fillable ek array hai jo batata hai kaunse fields mass assignment ke through insert/update ho sakte hain.
    protected $fillable = ["title","body"];
}
