<?php

namespace App\Controllers;

use Core\Controller;

require_once BASE_PATH . 'app/controllers/Controller.php';
require  BASE_PATH . 'app/models/UserModel.php';

/**
 * Esta clase representa el controlador de la página de "user"
 *
 * @author Joseph Figueroa
 * @version 1.0
 *
 */
class UserController extends Controller
{
   /**
    * La función antes de arrancar la página principal ('/user')
    *
    */
	public function crearUserForm(): void
	{
		$datos = [
			'titulo' => "Bienvenido a Doctor Werbsite Cotizacion",
			'descripcion' => "Un formulario básico para probar el método POST."
        ];

        $test = htmlspecialchars($_GET['email'] ?? 'NOEMAIL');
        if ($test === 'NOEMAIL') 
        {
            $datos = ['email' => ''];
		    $this->view('userViews/formUserCrear');
        } 
        else 
        { 
            $datos = ['email' => $test];
		    $this->view('userViews/formUserCrear', $datos); 
        }

    }
    
    /**
     * Este método espera un método POST para recibir los datos de un usuario con los siguientes datos: 
     * nombre, apellidos, username, email y password. Usa los métodos de los modelos para la comunicación 
     * con la base de datos. 
     *
     */
    public function crearUserPost(): void
    {
        if( $_SERVER['REQUEST_METHOD'] === "POST" ) { 
            $errores = [];
            
            $obtenerTexto = static function (string $campo) : string {
                $valor = $_POST[$campo];
                return is_string($valor) ? trim($valor) : '';
            };
            $nombreUser = $obtenerTexto('nombre');
            $apellidoPaternoUser = $obtenerTexto('apellidoPaterno');
            $apellidoMaternoUser = $obtenerTexto('apellidoMaterno');
            $usernameUser = $obtenerTexto('username');
            $emailUser = $obtenerTexto('email');

            $passwordUser = $_POST['password'] ?? '';
            if (!is_string($passwordUser)) {
                 $passwordUser = '';
            }

            if ($nombreUser === '' || mb_strlen($nombreUser) > 100) {
                $errores[] = 'El nombre es obligatorio y no debe superar 100 caracteres.';
            }

            if ($apellidoPaternoUser === '' || mb_strlen($apellidoPaternoUser) > 100) {
                $errores[] = 'El apellido paterno es obligatorio y no debe superar 100 caracteres.';
            }

            if (mb_strlen($apellidoMaternoUser) > 100) {
                $errores[] = 'El apellido materno no debe superar 100 caracteres.';
            }

            if ( mb_strlen($usernameUser) < 3 || mb_strlen($usernameUser) > 50 || !preg_match('/\A[a-zA-Z0-9_.-]+\z/', $usernameUser) ) {
                $errores[] = 'El username debe tener entre 3 y 50 caracteres y usar letras, números, punto, guion o guion bajo.';
            }

            if ( mb_strlen($emailUser) > 254 || filter_var($emailUser, FILTER_VALIDATE_EMAIL) === false) {
                $errores[] = 'Ingresa un correo válido de hasta 254 caracteres.';
            }

            if (strlen($passwordUser) < 12) {
                $errores[] = 'La contraseña debe tener al menos 12 caracteres.';
            }

            if ($errores) {
            // Muestra errores
            } else {
                $passwordHash = password_hash($passwordUser, PASSWORD_DEFAULT);
                
                $data = [
                    'nombre' => $nombreUser,
                    'apellido_paterno' => $apellidoPaternoUser,
                    'apellido_materno' => $apellidoMaternoUser,
                    'correo' => $emailUser,
                    'username' => $usernameUser,
                    'password_hash' => $passwordHash,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'role' => 'user',
                    'estado_cuenta' => 'active'
                ];
                
                \UserModel::insertDB($data);
                header('location: /');
            }
       }
    }


    /**
     * Este método espera un método POST para recibir los datos de un usuario con los siguientes datos: 
     * nombre, apellidos, username, email y password. Usa los métodos de los modelos para la comunicación 
     * con la base de datos. 
     */
    public function allUser() {
        $datos = \UserModel::all(); //metodo modelos
        //$this->dd($datos);
	    $this->view('userViews/alluser', ['usuarios' => $datos]);
    }

    /**
    * La función antes de arrancar la página principal ('/user')
    *
    */
	public function iniciarUserForm(): void
	{
		$datos = [
			'titulo' => "Bienvenido a Doctor Werbsite Cotizacion",
			'descripcion' => "Un formulario básico para probar el método POST."
		];

		$this->view('userViews/formUserIniciar', $datos);
    }

    public function iniciarUserPost() {
       
         if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if( $_SERVER['REQUEST_METHOD'] === "POST" ) { 
            $errores = [];
            
            $obtenerTexto = static function (string $campo) : string {
                $valor = $_POST[$campo];
                return is_string($valor) ? trim($valor) : '';
            };
            $usernameUser = $obtenerTexto('username');
            $emailUser = $obtenerTexto('email');

            $passwordUser = $_POST['password'] ?? '';
            if (!is_string($passwordUser)) {
                 $passwordUser = '';
            }

            if ( mb_strlen($usernameUser) < 3 || mb_strlen($usernameUser) > 50 || !preg_match('/\A[a-zA-Z0-9_.-]+\z/', $usernameUser) ) {
                $errores[] = 'El username debe tener entre 3 y 50 caracteres y usar letras, números, punto, guion o guion bajo.';
            }

            if ( mb_strlen($emailUser) > 254 || filter_var($emailUser, FILTER_VALIDATE_EMAIL) === false) {
                $errores[] = 'Ingresa un correo válido de hasta 254 caracteres.';
            }

            if (strlen($passwordUser) < 12) {
                $errores[] = 'La contraseña debe tener al menos 12 caracteres.';
            }

            if ($errores) {
            // Muestra errores
            $this->dd($passwordUser);
            } else {
                if(\UserModel::existeEnLaDB(['correo'=> $emailUser]) ) {
                        $user = \UserModel::seleccionarUno(['correo' => $emailUser]);
                        if (password_verify($passwordUser, $user->password_hash)) {
                            // Contraseña correcta
                            $_SESSION['user_id'] = $user->id;

                            $_SESSION['nombre'] = $user->nombre;
                            $_SESSION['apellido_paterno'] = $user->apellido_paterno;
                            $_SESSION['apellido_materno'] = $user->apellido_materno;
                            $_SESSION['username'] = $user->username;
                            $_SESSION['email'] = $user->correo;
                            $_SESSION['role'] = $user->role;
                            $_SESSION['estado_cuenta'] = $user->estado_cuenta;
                            $_SESSION['created_at'] = $user->created_at;
                            header('location: /user/perfiluser');
                        } else {
                         // Contraseña incorrecta
                         $errores[] = 'La contraseña es incorrecta.';
                         header('location: /user/formuseriniciar?email=' . urlencode($emailUser));
                        }
                } else { 
                    header('location: /');
                }
            }
       }
    }
    /**
    * La función antes de arrancar la página principal ('/user')
    *
    */
	public function verificarUserForm(): void
	{
		$datos = [
			'titulo' => "Bienvenido a Doctor Werbsite Cotizacion",
			'descripcion' => "Un formulario básico para probar el método POST."
		];

		$this->view('userViews/formUserVerificar', $datos);
    }
    public function verificarUserPost() {
        if( $_SERVER['REQUEST_METHOD'] === "POST" ) { 
            $errores = [];
            
            $obtenerTexto = static function (string $campo) : string {
                $valor = $_POST[$campo];
                return is_string($valor) ? trim($valor) : '';
            };
            $emailUser = $obtenerTexto('email'); 

            if ( mb_strlen($emailUser) > 254 || filter_var($emailUser, FILTER_VALIDATE_EMAIL) === false) {
                $errores[] = 'Ingresa un correo válido de hasta 254 caracteres.';
            }

            if ($errores) {
            // Muestra errores
            } else {
                if (\UserModel::existeEnLaDB(['correo' => $emailUser])) { 
                    //$this->dd($siExiste); 
                    // ¿Que ocurre cuando existe el email en la tablaSQL usuarios?
                    $url = "/user/formuseriniciar?email=" . $emailUser;
                    header("Location: " . $url);
                    exit(); 
                } else { 
                    //$this->dd($noExiste);
                    // ¿Que ocurre cuando no existe el email en la tablaSQL usuarios?
                    $url = "/user/formusercrear?email=" . $emailUser;
                    header("Location: " . $url);
                    exit(); 
                }
                header('location: /');
            }
       }
    }

    public function perfilUser() {
        //$this->dd($datos);
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
            $this->view('userViews/perfiluser', [
                'username' => $_SESSION['username'] ?? 'Invitado',
                'email' => $_SESSION['email'] ?? 'No proporcionado',
                
            ]);
        }
    }

     public function cerrarSesion() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy(); 
        // quizas un mensaje informando que la sesión se ha cerrado correctamente
        // $_SESSION['mensaje'] = "Sesión cerrada correctamente.";
        header("Location: /");
        exit; 
    }
    
    public function perfilUserPost() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if( $_SERVER['REQUEST_METHOD'] === "POST" ) { 
            $errores = [];
            
            $obtenerTexto = static function (string $campo) : string {
                $valor = $_POST[$campo];
                return is_string($valor) ? trim($valor) : '';
            };
            $nombreUser = $obtenerTexto('name');
            $apellidoPaternoUser = $obtenerTexto('apellidoPaterno');
            $apellidoMaternoUser = $obtenerTexto('apellidoMaterno');

            if ($errores) {
                // Muestra errores
            } else {
                // Actualiza la información del usuario en la base de datos
                $data = [
                    'nombre' => $nombreUser,
                    'apellido_paterno' => $apellidoPaternoUser,
                    'apellido_materno' => $apellidoMaternoUser,
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                \UserModel::actualizarEnLaDB($data, ['id' => $_SESSION['user_id']]);
                
                // Actualiza la información en la sesión
                $_SESSION['nombre'] = $nombreUser;
                $_SESSION['apellido_paterno'] = $apellidoPaternoUser;
                $_SESSION['apellido_materno'] = $apellidoMaternoUser;

                header('location: /user/perfiluser');
            }
       }
    }
} 
