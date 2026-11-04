<?php

namespace App\Controllers;

use Core\Controller;

require_once BASE_PATH . 'app/controllers/Controller.php';
require  BASE_PATH . 'app/models/ProductoModel.php';

/**
 * Esta clase representa el controlador de la página de "home"
 *
 * @author Joseph Figueroa
 * @version 1.0
 *
 */
class ProductoController extends Controller
{
   /**
     * Este método espera un método POST para recibir los datos de un usuario con los siguientes datos: 
     * nombre, apellidos, username, email y password. Usa los métodos de los modelos para la comunicación 
     * con la base de datos. 
     */
    public function allProducto() {
        $datos = \ProductoModel::all(); //metodo modelos
        // $this->dd($datos);
	    $this->view('productoViews/allproductos', ['productos' => $datos]);
    }
}
