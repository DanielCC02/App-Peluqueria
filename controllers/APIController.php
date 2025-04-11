<?php

namespace Controllers;

use Model\Cita;
use Model\CitaServicio;
use Model\Servicio;

class APIController {
    public static function index() {
        //header('Content-Type: application/json);
       $servicios = Servicio::all();
       echo json_encode($servicios);
    }

    public static function guardar() {
        // INICIO VALIDAR HORA
        $fecha = $_POST['fecha'];
        $hora = $_POST['hora'];
        
        // Convertimos hora a formato DateTime para comparar fácilmente
        $horaInicio = date('H:i:s', strtotime("-15 minutes", strtotime($hora)));
        $horaFin = date('H:i:s', strtotime("+15 minutes", strtotime($hora)));

        // Verificamos si ya hay una cita en ese rango de 15 minutos
        $citasExistentes = Cita::whereFechaHora($fecha, $horaInicio, $horaFin);

        if (!empty($citasExistentes)) {
            echo json_encode(['error' => 'Ya hay una cita muy cerca de esa hora. Intente otra hora.']);
            return;
        }
        // FIN VALIDAR HORA

        // Almacena la cita y devuelve el ID
        $cita = new Cita($_POST);
        $resultado = $cita->guardar();

        $id = $resultado['id'];

        // Almacena la Cita y el Servicio
        // Convertirlo a un arreglo
        $idServicios = explode(",", $_POST['servicios']);
        // Almacena los Servicios con el ID de la Cita
        foreach($idServicios as $idServicio) {
            $args = [
                'citaId' => $id,
                'servicioId' => $idServicio
            ];
            $citaServicio = new CitaServicio($args);
            $citaServicio->guardar();

            // Actualizar contador de veces solicitado
            $servicio = Servicio::find($idServicio);
            $servicio->vecessolicitado += 1;
            $servicio->guardar();
        }
        // Retornamos una respuesta
        echo json_encode(['resultado' => $resultado]);
    }

    // Eliminar Citas
    public static function eliminar() {   
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $cita = Cita::find($id);
            $cita->eliminar();
            header('Location:' . $_SERVER['HTTP_REFERER']);
        }
    }
}