<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rol_model extends CI_Model{

  function getMenu($id_rol){
    $this->db
    ->select('*')
    ->from('rol_menu')
    ->where('id_rol', $id_rol)
    ->order_by('id','ASC');

    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return FALSE;
    }
  }

    public function getIdsClientesAutorizados(
        int $idUsuario,
        int $idPortal
    ): array {
        if ($idUsuario <= 0 || $idPortal <= 0) {
            return [];
        }

        $rows = $this->db
            ->distinct()
            ->select('C.id')
            ->from('cliente AS C')
            ->join('usuario_permiso AS UP', 'UP.id_cliente = C.id')
            ->where('UP.id_usuario', $idUsuario)
            ->where('C.id_portal', $idPortal)
            ->get()
            ->result_array();

        return array_map('intval', array_column($rows, 'id'));
    }

   public function getClientesByUsuario($id_usuario)
    {
        return $this->db
            ->select('id_cliente')
            ->from('usuario_permiso')
            ->where('id_usuario', $id_usuario)
            ->group_by('id_cliente')
            ->get()
            ->result_array();
    }

}