<?php

namespace Model;

class Cita extends ActiveRecord {
    // Base de datos
    protected static $tabla = 'citas';
    protected static $columnasDB = ['id', 'fecha', 'hora', 'usuarioId'];
    
    public $id;
    public $fecha;
    public $hora;
    public $usuarioId;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->fecha = $args['fecha'] ?? '';
        $this->hora = $args['hora'] ?? '';
        $this->usuarioId = $args['usuarioId'] ?? '';
    }

    public static function whereFechaHora($fecha, $inicio, $fin) {
        $query = "SELECT * FROM " . static::$tabla . " WHERE fecha = '{$fecha}' AND hora BETWEEN '{$inicio}' AND '{$fin}'";
        $resultado = self::consultarSQL($query);
        return $resultado;
    }
    
}