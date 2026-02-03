<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Albistea extends Model
{
    use HasFactory, SoftDeletes;
   protected $table = 'albistea'; //PARA QUE LARABEL BUSQUE LA TABLA

   protected $fillable = [         //CON ESTO MANDAMOS QUE SE PUEDE RELLENAR Y ASI PROTEGER LA APP
    "izena",
    "albistea",
    "data",
    "prezioa"
   ];  

   protected $hidden = [  //lo que no queremos que se muestre en las solicitudes
     "created_at",   
     "updated_at",
     "deleted_at"      
     ];

}
