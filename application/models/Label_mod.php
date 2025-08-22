<?php

class Label_mod extends CI_Model {

    function getDiamondShapes() {
        $this->db->WHERE('status', 1);
        $this->db->ORDER_BY('sequence', 'ASC');
        return $this->db->get('diamondshape')->result();
    }

    function getPresentShape() {
        $this->db->SELECT('diamondshape.id');
        $this->db->FROM('diamondshape');
        $this->db->JOIN('productmaster', 'productmaster.diamondshape = diamondshape.shapetype');
        $this->db->WHERE('productmaster.category', $_SESSION['category']);
        $this->db->ORDER_BY('diamondshape.sequence', 'ASC');
        return $this->db->get()->row();
    }

    function getDiamondQualities() {
        $this->db->WHERE('status', 1);
        $this->db->ORDER_BY('sequence', 'ASC');
        return $this->db->get('diamondqualitymaster')->result();
    }

    function getPresentQuality() {
        $this->db->SELECT('diamondqualitymaster.id');
        $this->db->FROM('diamondqualitymaster');
        $this->db->JOIN('productmaster', 'productmaster.diamondquality = diamondqualitymaster.diamondqt');
        $this->db->WHERE('productmaster.category', $_SESSION['category']);
        $this->db->ORDER_BY('diamondqualitymaster.sequence', 'ASC');
        return $this->db->get()->row();
    }

    function getMetalColors() {
        $this->db->WHERE('status', 1);
        $this->db->ORDER_BY('sequence', 'ASC');
        return $this->db->get('metalcolor')->result();
    }

    function getMetalKarats() {
        $this->db->WHERE('status', 1);
        $this->db->ORDER_BY('sequence', 'ASC');
        return $this->db->get('metalkarat')->result();
    }

    function getAvailableDiamondSpreads($shape) {
        $this->db->SELECT('diamondspread');
        $this->db->DISTINCT('diamondspread');
        $this->db->WHERE('diamondshape', $shape);
        $this->db->WHERE('category', $_SESSION['category']);
        return $this->db->get('productmaster')->result();
    }

    function getAvailableCaratWeights($shape) {
        $this->db->SELECT('perstonewt');
        $this->db->DISTINCT('perstonewt');
        $this->db->WHERE('diamondshape', $shape);
        $this->db->WHERE('category', $_SESSION['category']);
        $this->db->ORDER_BY('perstonewt', 'ASC');
        return $this->db->get('productmaster')->result();
    }

    function getAvailableRingSizes($shape) {
        $this->db->SELECT('size');
        $this->db->DISTINCT('size');
        $this->db->WHERE('diamondshape', $shape);
        $this->db->WHERE('category', $_SESSION['category']);
        $this->db->ORDER_BY('size', 'ASC');
        return $this->db->get('productmaster')->result();
    }

    function getPreferredProduct($productConditions) {
        $this->db->WHERE($productConditions);
        return $this->db->get('productmaster')->row();
    }

    function getPreferredProductGallery($productId, $colorVal) {
        $this->db->WHERE('productid', $productId);
        $this->db->WHERE('metalcolor', $colorVal);
        $this->db->WHERE('status', 1);
        return $this->db->get('productgallary')->result();
    }

}

?>