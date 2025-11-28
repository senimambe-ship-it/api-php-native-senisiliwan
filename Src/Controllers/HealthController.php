<?php
namespace Src\Controllers;class HealthController extends BaseController {
public function show() 
{ $this->ok([
    'version' => '1.0.0', 
    'status' => 'ok', 
    'time' => date('c') 
 ]);
}
public function contract(){
include "api-contract.php";
  }
}
