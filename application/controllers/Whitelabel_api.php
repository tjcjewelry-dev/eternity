<?php
error_reporting(0);

header('Access-Control-Allow-Origin: *');

class Whitelabel_api extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('Label_mod');
    }

    function fetch_diamond_shapes() {
        $data['shapes'] = $this->Label_mod->getDiamondShapes();
        $data['present'] = $this->Label_mod->getPresentShape();
        echo json_encode($data);
    }

    function fetch_diamond_qualites() {
        $data['qualities'] = $this->Label_mod->getDiamondQualities();
        $data['present'] = $this->Label_mod->getPresentQuality();
        echo json_encode($data);
    }

    function fetch_metal_colors() {
        $data['colors'] = $this->Label_mod->getMetalColors();
        echo json_encode($data);
    }

    function fetch_metal_karats() {
        $data['karats'] = $this->Label_mod->getMetalKarats();
        echo json_encode($data);
    }

    function fetch_shape_qualities() {
        $shape = $this->input->post('shape');
        
        if(!empty($shape)) {
            $data['spreads'] = $this->Label_mod->getAvailableDiamondSpreads($shape);
            $data['weights'] = $this->Label_mod->getAvailableCaratWeights($shape);
            $data['sizes'] = $this->Label_mod->getAvailableRingSizes($shape);
            echo json_encode($data);
        }
    }

    function fetch_preferred_product() {
        $shapeVal = trim($this->input->post('shapeVal'));
        $spreadVal = trim($this->input->post('spreadVal'));
        $weightVal = trim($this->input->post('weightVal'));
        $qualityVal = trim($this->input->post('qualityVal'));
        $colorVal = trim($this->input->post('colorVal'));
        $karatVal = trim($this->input->post('karatVal'));
        $sizeVal = trim($this->input->post('sizeVal'));

        if(!empty($shapeVal) && !empty($spreadVal) && !empty($weightVal) && !empty($qualityVal) && !empty($colorVal) && !empty($karatVal) && !empty($sizeVal)) {
            $productConditions = array('category' => $_SESSION['category'], 'diamondshape' => $shapeVal, 'diamondspread' => $spreadVal, 'perstonewt' => $weightVal, 'diamondquality' => $qualityVal, 'metal' => $karatVal, 'size' => $sizeVal);
            $data['product'] = $this->Label_mod->getPreferredProduct($productConditions);
            $data['gallery'] = $this->Label_mod->getPreferredProductGallery($data['product']->id, $colorVal);
            echo json_encode($data);
        }
    }

}

?>