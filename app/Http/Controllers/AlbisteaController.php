<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAlbisteaRequest;
use App\Http\Requests\StoreAlbisteaRequest;
use App\Models\Albistea;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AlbisteaController extends Controller
{
    public function index(Request $request){
        //para ver cuantos registros quieres por pagina (10)
        $perPage = $request->query("per_page",10);
        //para ver si quieres los primeros 10 registros o los siguientes diez o lo que sea
        $page = $request->query("page",0);
        //Calcula cuantos registros hay que saltar para llegar a la pagina que queremos
        $offset = $page * $perPage;

        $albisteas = Albistea::skip($offset)->take($perPage)->get(); //skip dice salta 
        return response()->json($albisteas);
    }

    public function store(StoreAlbisteaRequest $request){ //store se usa para hacer un post
        try{
            $albistea = Albistea::create($request->validated());

            return response()->json(["message" => "Albistea creado", "albistea" => $albistea]);
        }catch(Exception $e){
            return response()->json(["error" => $e], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    public function update(UpdateAlbisteaRequest $request, Albistea $albistea){ //update
        try{
            $validatedData = $request->validated();
            $albistea->update( $validatedData );

            return response()->json(["meeage" => "Albistea actualizado", "albistea" => $albistea]);
    }catch(Exception $e){
            return response()->json(["error" => $e], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy($id){ //destroy
        $albistea = Albistea::find($id);
        if(!$albistea){ //si el id no existe
            return response()->json(["message" => "ID no existente"], Response::HTTP_NOT_FOUND);
        }
        try{
            $albistea->delete();
            return response()->json(["message" => "Albistea eliminado"]);
        }catch(Exception $e){
            return response()->json(["error" => $e], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
 