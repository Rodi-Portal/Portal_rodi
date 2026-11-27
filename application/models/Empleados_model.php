<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Empleados_model extends CI_Model
{

    public function getSucursales($permisos)
    {
        $portal     = $this->session->userdata('idPortal');
        $id_usuario = $this->session->userdata('id');

        // Recopilar los ID de clientes a los que tiene acceso el usuario
        $clientes_permitidos = [];

        foreach ($permisos as $cliente) {
            if (isset($cliente['usuarios']) && is_array($cliente['usuarios'])) {
                foreach ($cliente['usuarios'] as $usuario) {
                    if ($usuario['id_usuario'] == $id_usuario) {
                        $clientes_permitidos[] = $cliente['id_cliente'];
                        break; // ya está autorizado para este cliente, no hace falta seguir
                    }
                }
            }
        }

        // Si no tiene acceso a ningún cliente, devolver FALSE
        if (empty($clientes_permitidos)) {
            return false;
        }

        // Consultar la base de datos solo por esos clientes
        $this->db
            ->select('id, nombre')
            ->from('cliente')
            ->where('id_portal', $portal)
            ->where_in('id', $clientes_permitidos)
            ->order_by('id', 'ASC');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();

        } else {
            return false;
        }
    }
    public function getPuestos($sucursales)
    {
        // Extraer solo los IDs de las sucursales
        $ids = array_map(function ($sucursal) {
            return $sucursal->id;
        }, $sucursales);

        // Validar que haya IDs
        if (empty($ids)) {
            return false;
        }

        // Consulta
        $this->db
            ->distinct() // evita duplicados
            ->select('puesto, departamento')
            ->from('empleados')
            ->where_in('id_cliente', $ids)
            ->where('puesto IS NOT NULL')
            ->where('puesto !=', '')
            ->where('departamento IS NOT NULL')
            ->where('departamento !=', '')
            ->order_by('puesto', 'ASC');

        $query = $this->db->get();

        return ($query->num_rows() > 0) ? $query->result() : false;
    }

    public function getPuestosByCliente($id)
    {

        // Extraer solo los IDs de las sucursales

        // Solo para depuración (puedes quitar esto después)

        // Realizar la consulta
        $this->db
           ->distinct() // evita duplicados
            ->select('puesto, departamento')
            ->from('empleados')
            ->where('id_cliente', $id)
            ->where('puesto IS NOT NULL')
            ->where('puesto !=', '')
            ->where('departamento IS NOT NULL')
            ->where('departamento !=', '')
            ->order_by('puesto', 'ASC');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    public function updateEmpleado($id, $data)
    {
        // Asegúrate de que $data sea un array asociativo con las columnas y valores
        if (! empty($data) && is_array($data)) {
            $this->db->where('id', $id);
            return $this->db->update('empleados', $data);
        }

        return false; // Si $data está vacío o no es array
    }

    /**
     * Regresa un arreglo con:
     *  - base:           fila de empleados (por id)
     *  - campos_extra:   array de filas en empleados_campos_extra
     *  - documentos:     array de filas en document_empleado
     *  - examenes:       array de filas en exams_empleado
     */
    public function findFullPre(
        int $id,
        int $idPortal,
        array $clientesPermitidos,
        bool $permitirSinSucursal
    ): ?array {
        if ($id <= 0 || $idPortal <= 0) {
            return null;
        }

        $clientesPermitidos = array_values(array_unique(
            array_filter(
                array_map('intval', $clientesPermitidos),
                static fn ($idCliente) => $idCliente > 0
            )
        ));

        if (empty($clientesPermitidos) && ! $permitirSinSucursal) {
            return null;
        }

        $this->db->select([
            'id',
            'creacion',
            'edicion',
            'id_portal',
            'id_cliente',
            'id_usuario',
            'id_empleado',
            'id_domicilio_empleado',
            'nombre',
            'paterno',
            'materno',
            'telefono',
            'correo',
            'departamento',
            'id_departamento',
            'puesto',
            'id_puesto',
            'rfc',
            'nss',
            'curp',
            'foto',
            'fecha_nacimiento',
            'fecha_ingreso',
            'fecha_salida',
            'id_bolsa',
            'status',
            'eliminado',
        ])
            ->from('empleados')
            ->where('id', $id)
            ->where('id_portal', $idPortal);

        if ($permitirSinSucursal) {
            $this->db->group_start();

            if (! empty($clientesPermitidos)) {
                $this->db->where_in(
                    'id_cliente',
                    $clientesPermitidos
                );

                $this->db->or_where(
                    'id_cliente IS NULL',
                    null,
                    false
                );
            } else {
                $this->db->where(
                    'id_cliente IS NULL',
                    null,
                    false
                );
            }

            $this->db->group_end();
        } else {
            $this->db->where_in(
                'id_cliente',
                $clientesPermitidos
            );
        }

        $base = $this->db
            ->limit(1)
            ->get()
            ->row_array();

        if (! $base) {
            return null;
        }

        $this->load->library('empleado_field_encryption');

        // Descifrar solamente despues de validar el alcance.
        foreach (['rfc', 'curp', 'nss'] as $campo) {
            $base[$campo] = Empleado_field_encryption::decrypt(
                $base[$campo] === null
                    ? null
                    : (string) $base[$campo]
            );
        }

        $campos_extra = $this->db->from('empleado_campos_extra')
            ->where('id_empleado', $id)
            ->order_by('id', 'desc')
            ->get()
            ->result_array();

        foreach ($campos_extra as &$campo_extra) {
            if (isset($campo_extra['valor'])) {
                $campo_extra['valor'] =
                    Empleado_field_encryption::decrypt(
                        (string) $campo_extra['valor']
                    );
            }
        }

        unset($campo_extra);

        $documentos = $this->db->from('documents_empleado')
            ->where('employee_id', $id)
            ->order_by('id', 'desc')
            ->get()
            ->result_array();

        $examenes = $this->db->from('exams_empleados')
            ->where('employee_id', $id)
            ->order_by('id', 'desc')
            ->get()
            ->result_array();

        return [
            'base'         => $base,
            'campos_extra' => $campos_extra,
            'documentos'   => $documentos,
            'examenes'     => $examenes,
        ];
    }
    /*
    echo '<pre>';
        print_r($query->result());
        echo '</pre>';
        die();

    */

}
