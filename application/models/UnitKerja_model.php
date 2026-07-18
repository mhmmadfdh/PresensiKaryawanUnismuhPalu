<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UnitKerja_model extends CI_Model {

    private $table = 'unit_kerja';

    public function get_all()
    {
        $this->db->order_by('nama_unit', 'ASC');
        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function create($nama_unit)
    {
        return $this->db->insert($this->table, [
            'nama_unit'  => $nama_unit,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function update($id, $nama_unit)
    {
        return $this->db->where('id', $id)->update($this->table, [
            'nama_unit' => $nama_unit
        ]);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
