<?php
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

route::get("/", function () {  
    return view("welcome");
});

route::get("/Hello", function (Request $request) {
    log::info("Meu dado");
    return "Hello World";
});

Route::get("/ola", function () {
$logado = true;
$nome = "Amanda";
return view('ola', [
   'logado' => $logado,
   'nome' => $nome
]);
   return view('ola', compact('logado', 'nome'));
});

