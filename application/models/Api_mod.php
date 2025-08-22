<?php
    error_reporting(0);
    class Api_mod extends CI_Model {

        function verifyDomainAndGetDetails($domainName) {

            $this->db->WHERE('domainname', $domainName);
            $this->db->WHERE('role !=', 1);
            return $this->db->get('domainmaster')->row();

        }

        function checkIfDomainHaveProducts($domainId) {

            $this->db->WHERE('domainid', $domainId);
            $this->db->WHERE('status', 1);
            return $this->db->get('domaindata')->num_rows();

        }

        function fetchAllShapes() {

            $this->db->WHERE('status', 1);
            $this->db->ORDER_BY('sequence', 'ASC');
            return $this->db->get('diamondshape')->result();

        }

        function fetchDefaultAvailableShapeForUser($domainId) {
            $this->db->SELECT('productmaster.diamondshape');
            $this->db->JOIN('domaindata', 'domaindata.productid = productmaster.id');
            $this->db->WHERE('domaindata.domainid', $domainId);
            $this->db->WHERE('domaindata.status', 1);
            $this->db->WHERE('productmaster.ringtype', 'Wedding Band');
            $this->db->WHERE('productmaster.status', 1);
            return $this->db->get('productmaster')->row();
        }
        
        function fetchAvailableShapesForUser($domainId) {
            $this->db->SELECT('productmaster.diamondshape');
            $this->db->JOIN('domaindata', 'domaindata.productid = productmaster.id');
            $this->db->WHERE('domaindata.domainid', $domainId);
            $this->db->WHERE('domaindata.status', 1);
            $this->db->WHERE('productmaster.ringtype', 'Wedding Band');
            $this->db->WHERE('productmaster.status', 1);
            $this->db->GROUP_BY('productmaster.diamondshape');
            return $this->db->get('productmaster')->result();
        }

        function fetchAllDiamondSpreads() {
            return $this->db->WHERE('status', 1)->ORDER_BY('sequence')->get('diamondspreadmaster')->result();
        }

        function fetchDiamondSpreadsAsPerShape($domainId, $diamondShape) {

            $condition = array('diamondspreadmaster.status' => 1, 'productmaster.diamondshape' => $diamondShape, 'productmaster.ringtype' => 'Wedding Band', 'productmaster.status' => 1, 'domaindata.domainid' => $domainId);
            $this->db->SELECT('diamondspreadmaster.*');
            $this->db->JOIN('productmaster', 'productmaster.diamondspread = diamondspreadmaster.diamondspreadname');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE($condition);
            $this->db->GROUP_BY('diamondspreadmaster.id');
            $this->db->ORDER_BY('diamondspreadmaster.sequence');
            return $this->db->get('diamondspreadmaster')->result();

        }

        function fetchAllCaratWeights() {
            return $this->db->WHERE('status', 1)->ORDER_BY('sequence')->get('fractionstoneweight')->result();
        }

        function fetchCaratWeightsAsPerShape($domainId, $diamondShape) {

            $conditions = array('productmaster.status' => 1, 'domaindata.status' => 1, 'productmaster.ringtype' => 'Wedding Band', 'productmaster.diamondshape' => $diamondShape, 'domaindata.domainid' => $domainId);
            $this->db->SELECT('productmaster.Perstonewtinfraction');
            $this->db->FROM('productmaster');
            $this->db->JOIN('domaindata', 'domaindata.productid = productmaster.id');
            $this->db->WHERE($conditions);
            $this->db->GROUP_BY('productmaster.Perstonewtinfraction');
            return $this->db->get()->result();

        }

        function fetchAllQualities() {

            $this->db->WHERE('status', 1);
            $this->db->ORDER_BY('sequence');
            return $this->db->get('diamondqualitymaster')->result();

        }

        function fetchDefaultQualityAsPerShape($domainId, $diamondShape) {

            $conditions = array('productmaster.status' => 1, 'domaindata.status' => 1, 'domaindata.domainid' => $domainId, 'productmaster.diamondshape' => $diamondShape, 'productmaster.ringtype' => 'Wedding Band');
            $this->db->SELECT('productmaster.diamondtype, productmaster.diamondquality');
            $this->db->FROM('productmaster');
            $this->db->JOIN('domaindata', 'domaindata.productid = productmaster.id');
            $this->db->WHERE($conditions);
            return $this->db->get()->row();

        }
        
        function fetchQualitiesAsPerShape($domainId, $diamondShape) {
            
            $conditions = array('productmaster.status' => 1, 'domaindata.status' => 1, 'domaindata.domainid' => $domainId, 'productmaster.diamondshape' => $diamondShape, 'productmaster.ringtype' => 'Wedding Band');
            $this->db->SELECT('productmaster.diamondquality');
            $this->db->JOIN('domaindata', 'domaindata.productid = productmaster.id');
            $this->db->WHERE($conditions);
            $this->db->GROUP_BY('productmaster.diamondquality');
            return $this->db->get('productmaster')->result();
            
        }

        function fetchAllMetalColors() {

            $this->db->WHERE('status', 1);
            $this->db->ORDER_BY('sequence');
            return $this->db->get('metalcolor')->result();

        }

        function fetchAllMetals() {

            $this->db->WHERE('status', 1);
            $this->db->ORDER_BY('sequence');
            return $this->db->get('metalkarat')->result();

        }

        function fetchAllRingSizes($domainId, $diamondShape) {
            $domainId = intval($domainId);
            return $this->db->query("SELECT productmaster.size FROM productmaster JOIN domaindata ON productmaster.id = domaindata.productid WHERE productmaster.status=1 AND productmaster.diamondshape='{$diamondShape}' AND productmaster.ringtype='Wedding Band' AND domaindata.status=1 AND domaindata.domainid={$domainId} GROUP BY productmaster.size")->result();
            // $this->db->select("pm.size, pm.size_eu");
            // $this->db->join("domaindata dt", "pm.id=dt.domainid");
            // $this->db->where([ 'pm.status' => 1, 'pm.diamondshape' => $diamondShape, 'pm.ringtype' => 'Wedding Band', 'dt.domainid' => $domainId ]);
            // $this->db->group_by('pm.size');
            // return $this->db->get("productmaster pm")->result();
        }
        
        function fetchAllEuRingSizes($diamondId, $diamondShape) {
            $conditions = [ 'productmaster.ringtype' => 'Wedding Band', 'productmaster.status' => 1, 'domaindata.domainid' => $diamondId, 'productmaster.diamondshape' => $diamondShape, 'eu_ringsize_master.status' => 1 ];
            $this->db->select('eu_ringsize_master.ringsize_eu, eu_ringsize_master.ringsize');
            $this->db->JOIN('productmaster', 'productmaster.size = eu_ringsize_master.ringsize');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE($conditions);
            $this->db->ORDER_BY('eu_ringsize_master.id');
            $this->db->GROUP_BY('eu_ringsize_master.id');
            return $this->db->get('eu_ringsize_master')->result();
        }

        function fetchMainProduct($domainId, $conditionsArr, $currency, $ringSize) {
            
            $conditionsArr['productmaster.status'] = 1;
            $conditionsArr['domaindata.status'] = 1;
            $conditionsArr['domaindata.domainid'] = $domainId;
            $conditionsArr['productmaster.ringtype'] = 'Wedding Band';
            $this->db->SELECT('productmaster.*, domaindata.sellingprice as price');
            $this->db->FROM('productmaster');
            $this->db->JOIN('domaindata', 'domaindata.productid = productmaster.id');
            if($currency == 'usd') {
                $this->db->where('productmaster.size', $ringSize);
            } else {
                $this->db->join('eu_ringsize_master erm', 'erm.ringsize=productmaster.size');
                $this->db->where([ 'erm.status' => 1, 'erm.ringsize_eu' => $ringSize ]);
            }
            $this->db->WHERE($conditionsArr);
            $this->db->ORDER_BY('productmaster.id', 'DESC');
            return $this->db->get()->row();

        }

        function fetchWebColor($domainId) {
            $this->db->SELECT('domainmaster.webcolor');
            $this->db->WHERE('isactivated', 1);
            $this->db->WHERE('id', $domainId);
            return $this->db->get('domainmaster')->row();
        }

        function fetchProductGallery($productId, $metalColor) {

            $conditions = array('productgallary.status' => 1, 'productgallary.metalcolor' => $metalColor, 'productgallary.productid' => $productId, 'domaindata.status' => 1);
            $this->db->SELECT('productgallary.*');
            $this->db->FROM('productgallary');
            $this->db->JOIN('domaindata', 'domaindata.productid = productgallary.productid');
            $this->db->WHERE($conditions);
            $this->db->GROUP_BY('productgallary.id');
            $this->db->ORDER_BY('productgallary.sequence');
            return $this->db->get()->result();

        }

        function generateOrderId($domainId, $fname, $lname, $email, $contactNo, $comment, $total) {

            $this->db->INSERT('ordermaster', array('domainid' => $domainId, 'fname' => $fname, 'lname' => $lname, 'email' => $email, 'contactno' => $contactNo, 'comment' => $comment, 'totalprice' => $total));
            return $this->db->insert_id();

        }

        function insertInCart($cartArr) {

            $this->db->INSERT('cartmaster', $cartArr);
            return true;

        }

        function getProvidedLanguages($domainName) {

            $this->db->SELECT('languages');
            $this->db->WHERE('domainname', $domainName);
            $this->db->WHERE('isactivated', 1);
            return $this->db->get('domainmaster')->row();

        }
        
        function getDomainEmailInfo($domainId) {
            
            $this->db->SELECT('sendermail, receivermail, mailfileurl');
            $this->db->WHERE('id', $domainId);
            return $this->db->get('domainmaster')->row();
            
        }
        
        function fetchProductGalleryAsPerStyleNo($styleno, $diamondShape, $diamondSpread, $ringSize, $diamondType, $metal, $metalColor) {
            $conditions = array('productgallary.status' => 1, 'productgallary.metalcolor' => $metalColor, 'domaindata.status' => 1, 'p.stylenumber' => $styleno, 'p.diamondshape' => $diamondShape, 'p.diamondspread' => $diamondSpread, 'p.size' => $ringSize, 'p.diamondtype' => $diamondType, 'p.metal' => $metal);
            $this->db->SELECT('productgallary.id, productgallary.productid, productgallary.sourcetype, productgallary.metalcolor, productgallary.image, p.stylenumber');
            $this->db->FROM('productgallary');
            $this->db->JOIN('domaindata', 'domaindata.productid = productgallary.productid');
            $this->db->JOIN('productmaster p', 'p.id = productgallary.productid');
            $this->db->WHERE($conditions);
            $this->db->GROUP_BY('productgallary.id');
            $this->db->ORDER_BY('productgallary.sequence');
            return $this->db->get()->result();
        }

    }

?>