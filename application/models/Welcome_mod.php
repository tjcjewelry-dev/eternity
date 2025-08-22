<?php

class Welcome_mod extends CI_Model
{

    function get_main_types() {
        return $this->db->get('ringtypemaster')->result();
    }

    function get_diamond_shapes() {
        $this->db->ORDER_BY('sequence', 'ASC');
        return $this->db->get('diamondshape')->result();
    }

    function get_diamond_quality() {
        $this->db->ORDER_BY('id', 'ASC');
        return $this->db->get('diamondqualitymaster')->result();
    }

    function get_metal_color() {
        $this->db->ORDER_BY('id', 'ASC');
        return $this->db->get('metalcolor')->result();
    }

    function get_metal_karat() {
        $this->db->ORDER_BY('sequence', 'ASC');
        return $this->db->get('metalkarat')->result();
    }

    function get_ring_size() {
        $this->db->ORDER_BY('id', 'ASC');
        return $this->db->get('ringsizeymaster')->result();
    }

}
?>