<?php
require_once BASE_PATH . 'app/models/DB.php';
class Model
{
    protected static $table; // The name of the table associated with the model
    protected $attributes = []; // The attributes of the model
    public $values = []; // The sanitized values of the model
    private static $initialized = false; // A flag indicating whether the model has been initialized
    protected static $primary_key = 'id'; // The primary key of the model
    protected static $hidden = [];  // An array of attributes that should not be serialized
    /**
     * Sets the table name for the model based on the class name.
     *
     * This method is called when a new instance of the class is created.
     *
     * @return void
     */
    protected function __construct(array $attributes, array $sanitized)
    {
        self::init();
        $this->set_attributes($attributes); // Cambiar `self::` por `$this->`
        $this->values = $sanitized;
    }
    // Método mágico __get()
    public function __get($key)
    {
        return $this->attributes[$key] ?? null; // Devuelve el valor de los atributos o null si no existe
    }
    /**
     * Sanitiza los valores del modelo para evitar ataques de inyección SQL o XSS.
     *
     * @param array $data Los datos a sanitizar.
     * @return array Los datos sanitizados.
     */
    private static function sanitize(array $data)
    {
        $sanitized = [];
        foreach ($data as $key => $value) {
            if ($value === null) {
                $sanitized[$key] = null; // Mantener null si el valor original es null
            } else {
                $sanitized[$key] = htmlspecialchars(strip_tags($value));
            }
        }
        return $sanitized;
    }
    /**
     * Asigna los atributos al modelo.
     *
     * @param array $attributes Los atributos a asignar.
     */
    private function set_attributes(array $attributes)
    {
        $this->attributes = $attributes;
    }
    /**
     * Initializes the model by connecting to the database and setting the model attributes.
     *
     * This method is called when a new instance of the class is created.
     *
     * @return void
     */
    protected static function init()
    {

        DB::connect();
        if (self::$initialized) {
            return;
        }
        if (empty(static::$table)) {
            static::$table = strtolower(static::class) . 's';
        }
        self::$initialized = true;
    }
    /**
     * Verifica si existe al menos un registro en la base de datos
     * que cumpla con las condiciones especificadas. Básicamente una ejecución de un SQL SELECT
     *
     * El proceso: Inicializa DB -> SELECT -> self::sanitize($data); -> return true or false
     *
     * OJO:
     * - Los nombres de columnas deben coincidir exactamente con la estructura
     *   de la tabla.
     *
     * Ejemplo de uso:
     * ```php
     * if (User::existeEnLaDB(['correo' => $email])) {
     *     // Que ocurre si el usuario existe
     * }
     * ```
     *
     * @param array $conditions condiciones para el WHERE.
     *      Ejemplo: ['id' => 10,'estado' => 'Activo']
     *
     * @return bool
     *      return TRUE si existe al menos un registro que cumpla
     *      return FALSE si no se encuentra ningún registro.
     * */
    public static function  existeEnLaDB(array $conditions): bool
    {
        self::init();
        $res = DB::where(static::$table, $conditions);
        return !empty($res);
    }
    /**
     * Almacena una instancia en la base de datos. La tabla es escogida
     * por el hijo de este modelo
     *
     * @param array $data Este arreglo almacena los datos de la instancia.
     *
     * @return void
     */
    public static function insertDB(array $data): bool
    {
        self::init();
        return DB::insertar(static::$table, $data);
    }

    /**
     * Returns all records from the associated table.
     *
     * @return array An array of associative arrays, where each key is the name of a
     *               column, and the value is the value of that column in the
     *               database.
     */
    public static function all(): array
    {
        self::init();

        $model_list = [];
        foreach (DB::select(static::$table, ['*']) as $model) {
            $model_list[] = new static($model, self::sanitize($model));
        }

        return $model_list;
    }

   /**
     * Selecciona un único registro basado en condiciones.
     * 
     * @param array $condiciones Array asociativo con la condición (ej. ['correo' => $email])
     * @return static|null Retorna la instancia del modelo o null si no existe.
     */
    public static function seleccionarUno(array $condiciones) 
    {
        self::init();

        // Usamos DB::where en lugar de DB::select para aplicar condiciones
        $resultados = DB::where(static::$table, $condiciones);

        // Si no hay resultados, retornamos null
        if (empty($resultados)) {
            return null;
        }

        // Tomamos el primer resultado de la base de datos
        $modelData = $resultados[0];

        // Retornamos una única instancia del objeto con sus datos sanitizados
        return new static($modelData, self::sanitize($modelData));
    }

    /**
     * Ejecuta una operación UPDATE del lenguaje SQL buscando la seguridad.
     * Este método crea una consulta SQL y la ejecuta usando la operación UPDATE, evitando errores.
     *
     * El proceso: Inicializa DB -> Existe uno? -> self::sanitize($data); -> Query -> return $stmt->execute($values)
     *
     *  @param array $data Arreglo columna (Nombre de la columna de la tabla SQL) y el nuevo valor.
     *                     Ejemplo: ['estado_tarea' => 'Completada']
     *
     * @param array $conditions Arreglo ['columna' => valor]. Puedes tener una condición o varias condiciones (SQL AND).
     *                          Ejemplo: ['id' => 5, 'id_user' => 2]
     *
     * @return bool
     *      return TRUE si hubo consulta SQL.
     *      return FALSE si no cumple con las condicones o mala escritura de columnas SQL.
     */
    public static function actualizarEnLaDB(array $data, array $conditions): bool
    {
        self::init();

        // Verificar si la fila existe antes de actualizar
        if (!self::existeEnLaDB($conditions)) {
            return false; // No existe, no se puede actualizar
        }

        // Sanitizar los datos
        $data = self::sanitize($data);

        // Construir el SQL dinámicamente
        $setClauses = [];
        $values = [];

        foreach ($data as $columna => $valor) {
            $setClauses[] = "$columna = ?";
            $values[] = $valor;
        }

        $whereClauses = [];
        foreach ($conditions as $columna => $valor) {
            $whereClauses[] = "$columna = ?";
            $values[] = $valor; // se añaden después de los valores del SET
        }

        $sql = "UPDATE " . static::$table .
            " SET " . implode(", ", $setClauses) .
            " WHERE " . implode(" AND ", $whereClauses);

        // Preparar y ejecutar
        $stmt = DB::getConnection()->prepare($sql);
        return $stmt->execute($values);
    }

}
