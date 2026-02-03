<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;   //cojemos los 404 bad request por ejemplo
use Illuminate\Http\Request;  //create
class BackendController extends Controller
{
    private $names = [
        1=> ['name' => 'juan', 'age'=> '15'],
        2=> ['name'=> 'hector', 'age'=> '20'],
        3=> ['name'=> 'alba', 'age'=> '25'],
    ];

    public function getAll(){
        return response()->json($this->names);
    }


    public function get(int $id = 0){
        if(isset($this->names[$id])){
            return response()->json($this->names[$id]);
        }   
        return response() ->json(["error"=> "ID no existente"], Response::HTTP_NOT_FOUND);
    }

    public function create(Request $request){
        $person = [
            "id" => count($this->names) + 1,
            "name" => $request->input('name'),
            "age" => $request->input('age'),
        ];

        $this->names[$person['id']] = $person;

        return response()->json(["message" => "persona creada", "person" => $person],
        Response::HTTP_CREATED);
    }

    public function update(Request $request,int $id){
        if(isset($this->names[$id])){
            $this->names[$id]['name'] = $request->input('name', $this->names[$id]['name']);
            $this->names[$id]['age'] = $request->input('age', $this->names[$id]['age']);

            return response()->json(["message" => "Persona actualizada", 
                                    "person" => $this->names[$id]]);
        } 
        return response() ->json(["error"=> "Persona no existente"], Response::HTTP_NOT_FOUND);
    }


    public function delete(int $id){
        if(isset($this->names[$id])){
            unset($this->names[$id]);

            return response()->json(["message" => "Persona eliminada"]);
        }
        return response() ->json(["error"=> "Persona no existente"], Response::HTTP_NOT_FOUND);
    }

}
