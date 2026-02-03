<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Albistea;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class QueriesController extends Controller
{
    public function get(){
        $albisteas = Albistea::all();
        return response ()->json($albisteas);
    } 

    public function getById(int $id){
        $albistea = Albistea::find($id);
        if (!$albistea) {
            return response ()->json(["message"=> "Albistea no encontrado"], Response::HTTP_NOT_FOUND);
            }
        return response()->json($albistea);
    }

    public function getNames(){
        $albisteas = Albistea::select("name")
        ->orderBy("name","desc")   //ordenar por (z arriba a abajo) si quito (,“desc”) se invierte
        ->get();
        return response()->json($albisteas);
    }

    public function searchName(string $name, float $price){
        $albisteas = Albistea::where("name",$name)     //para buscar el nombre que queremos en nuestro caso "corporis" que lo tenemos en la base de datos
            ->where("price", ">", $price)     // al meterle > le decimos que tenga que superar el precio que le metemos en la ruta
            ->orderBy("name")  //ordenamos por nombre de forma ascendente
            ->select("name", "price") //y solo mostramos nombre y precio
            ->get();
        return response()->json($albisteas);
    }

    public function searchString(string $value){
        $albisteas = Albistea::where("name", "like", "%{$value}%") //buscamos lo que queramos que encadene el nombre
            ->select("name", "price") //y solo mostramos nombre y precio
            ->get();
        return response()->json($albisteas);
    }

    public function searchStringOr(string $value){
        $albisteas = Albistea::where("name", "like", "%{$value}%") //buscamos lo que queramos que encadene el nombre
        ->orWHERE("description", "like", "%{$value}%") //y en desripcion tambien or
        ->select("name", "description") //y solo mostramos nombre y precio
        ->get();
        return response()->json($albisteas);
    }

    public function advancedSearch(Request $request){
        $albisteas = Albistea::where(function($query)  use($request) {
            if($request->input("name")){ //busqueda en name
                $query->where("name", "like", "%{$request->input("name")}%");
            }
            
        })
        ->where(function($query)  use($request) {
            if($request->input("description")){ //busqueda en description
                    $query->where("description", "like", "%{$request->input("description")}%");
            }
        })
        ->where(function($query)  use($request) {
            if($request->input("price")){ //precio mayor ha..
                    $query->where("price", ">", $request->input("price"));
            }
        })
        ->select("name", "description", "price")
        ->get();
    return response()->json($albisteas);
    }

    public function join(){
        $albisteas = Albistea::join("category", "albistea.category_id", "=", "category.id")
        ->select("albistea.*", "category.name as category")
        ->get();
    return response()->json($albisteas);
    }

    public function groupBy(){ //Para saber cuantos albisteaos hay por categoria
        $result = Albistea::join("category", "albistea.category_id", "=", "category.id")
        ->select("category.id", "category.name", DB::raw("COUNT(albistea.id) as total")) //ojo al use
        ->groupBy("category.id", "category.name")
        ->get();
    return response()->json($result);
    }


}
