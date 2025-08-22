<?php

    class Eapi_mod extends CI_Model {

        function __construct() {
            parent::__construct();
        }

        function get_all_shapes() {
            /* return all the diamond shapes available in the diamondshape table */
            $this->db->SELECT('image, shapetype, sequence');
            $this->db->WHERE('status', 1);
            $this->db->ORDER_BY('sequence', 'ASC');
            return $this->db->get('diamondshape')->result();
        }

        function fetch_default_available_shape_for_user($domain_id) {
            /* diamond shape that will be defaultly selected at the user's frontend */
            $this->db->SELECT('productmaster.diamondshape');
            $this->db->JOIN('domaindata', 'domaindata.productid = productmaster.id');
            $this->db->WHERE('domaindata.domainid', $domain_id);
            $this->db->WHERE('domaindata.status', 1);
            $this->db->WHERE('productmaster.ringtype', 'Wedding Band');
            $this->db->WHERE('productmaster.status', 1);
            return $this->db->get('productmaster')->row();
        }

        function fetch_available_shapes_for_user($domain_id) {
            $this->db->SELECT('productmaster.diamondshape');
            $this->db->JOIN('domaindata', 'domaindata.productid = productmaster.id');
            $this->db->WHERE('domaindata.domainid', $domain_id);
            $this->db->WHERE('domaindata.status', 1);
            $this->db->WHERE('productmaster.ringtype', 'Wedding Band');
            $this->db->WHERE('productmaster.status', 1);
            $this->db->GROUP_BY('productmaster.diamondshape');
            return $this->db->get('productmaster')->result();
        }

        function check_if_domain_have_products($domain_id) {

            $this->db->WHERE('domainid', $domain_id);
            $this->db->WHERE('status', 1);
            return $this->db->get('domaindata')->num_rows();

        }

        function fetch_all_diamond_spreads() {
            return $this->db->SELECT('diamondspreadmaster.diamondspreadname, diamondspreadmaster.image, diamondspreadmaster.group, diamondspreadmaster.sequence')->WHERE('status', 1)->ORDER_BY('sequence')->get('diamondspreadmaster')->result();
        }

        function fetch_all_diamond_spread_groups() {
            $this->db->select('group');
            $this->db->where([ 'status' => 1 ]);
            $this->db->group_by('group');
            return $this->db->get('diamondspreadmaster')->result();
        }

        function fetch_diamond_spreads_as_per_shape($domain_id, $diamond_shape) {

            $conditions = array('diamondspreadmaster.status' => 1, 'productmaster.diamondshape' => $diamond_shape, 'productmaster.ringtype' => 'Wedding Band', 'productmaster.status' => 1, 'domaindata.domainid' => $domain_id);
            $this->db->SELECT('diamondspreadmaster.diamondspreadname, diamondspreadmaster.image, diamondspreadmaster.group, diamondspreadmaster.sequence');
            $this->db->JOIN('productmaster', 'productmaster.diamondspread = diamondspreadmaster.diamondspreadname');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE($conditions);
            $this->db->WHERE("(productmaster.metal='14KW' OR productmaster.metal='14KY' OR productmaster.metal='14KR' OR productmaster.metal='18KW' OR productmaster.metal='18KY' OR productmaster.metal='18KR' OR productmaster.metal='Platinum')");
            $this->db->GROUP_BY('diamondspreadmaster.id');
            $this->db->ORDER_BY('diamondspreadmaster.sequence');
            return $this->db->get('diamondspreadmaster')->result();

        }

        function fetch_available_diamond_spreads($domain_id) {

            $conditions = array('diamondspreadmaster.status' => 1, 'productmaster.ringtype' => 'Wedding Band', 'productmaster.status' => 1, 'domaindata.domainid' => $domain_id);
            $this->db->SELECT('diamondspreadmaster.diamondspreadname, diamondspreadmaster.image, diamondspreadmaster.group, diamondspreadmaster.sequence');
            $this->db->JOIN('productmaster', 'productmaster.diamondspread = diamondspreadmaster.diamondspreadname');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE($conditions);
            $this->db->GROUP_BY('diamondspreadmaster.id');
            $this->db->ORDER_BY('diamondspreadmaster.sequence');
            return $this->db->get('diamondspreadmaster')->result();

        }

        function fetch_all_carat_weights() {
            $this->db->select('id, weight');
            $this->db->where([ 'status' => 1 ]);
            $this->db->order_by('sequence');
            return $this->db->get('fractionstoneweight')->result();
        }

        function fetch_metal_karat_as_per_shape($domain_id, $diamond_shape) {
            $conditions = array('metalkarat.status' => 1, 'productmaster.diamondshape' => $diamond_shape, 'productmaster.ringtype' => 'Wedding Band', 'productmaster.status' => 1, 'domaindata.domainid' => $domain_id);
            $this->db->select('metalkarat.karat');
            $this->db->JOIN('productmaster', 'productmaster.metal = metalkarat.karat');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE($conditions);
            $this->db->GROUP_BY('metalkarat.id');
            $this->db->ORDER_BY('metalkarat.sequence');
            return $this->db->get('metalkarat')->result();
        }

        function fetch_carat_weights_as_per_shape($domain_id, $diamond_shape, $diamond_spread=null) {
            $conditions = array('fractionstoneweight.status' => 1, 'productmaster.diamondshape' => $diamond_shape, 'productmaster.ringtype' => 'Wedding Band', 'productmaster.status' => 1, 'domaindata.domainid' => $domain_id);
            $this->db->select('fractionstoneweight.id, fractionstoneweight.weight');
            $this->db->JOIN('productmaster', 'productmaster.Perstonewtinfraction = fractionstoneweight.weight');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE($conditions);
            $this->db->WHERE("(productmaster.metal='14KW' OR productmaster.metal='14KY' OR productmaster.metal='14KR' OR productmaster.metal='18KW' OR productmaster.metal='18KY' OR productmaster.metal='18KR' OR productmaster.metal='Platinum')");
            if(!empty($diamond_spread)) $this->db->where('productmaster.diamondspread', $diamond_spread);
            $this->db->GROUP_BY('fractionstoneweight.id');
            $this->db->ORDER_BY('fractionstoneweight.sequence');
            return $this->db->get('fractionstoneweight')->result();
        }

        function fetch_available_carat_weights($domain_id) {
            $conditions = array('fractionstoneweight.status' => 1, 'productmaster.ringtype' => 'Wedding Band', 'productmaster.status' => 1, 'domaindata.domainid' => $domain_id);
            $this->db->select('fractionstoneweight.id, fractionstoneweight.weight');
            $this->db->JOIN('productmaster', 'productmaster.Perstonewtinfraction = fractionstoneweight.weight');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE($conditions);
            $this->db->GROUP_BY('fractionstoneweight.id');
            $this->db->ORDER_BY('fractionstoneweight.sequence');
            return $this->db->get('fractionstoneweight')->result();
        }

        function fetch_diamond_types() {
            $this->db->select('diamondtype');
            $this->db->where([ 'status' => 1 ]);
            $this->db->group_by('diamondtype');
            return $this->db->get('productmaster')->result();
        }

        function fetch_all_diamond_qualities() {
            $this->db->select('diamondquality');
            $this->db->where([ 'status' => 1 ]);
            $this->db->group_by('diamondquality');
            return $this->db->get('productmaster')->result();
        }

        function fetch_available_diamond_qualities($domain_id, $ext_conditions=null) {
            $conditions = array('diamondqualitymaster.status' => 1, 'pd.ringtype' => 'Wedding Band', 'pd.status' => 1, 'dt.status' => 1, 'dt.domainid' => $domain_id);
            $this->db->select('diamondqualitymaster.diamondqt');
            $this->db->JOIN('productmaster pd', 'pd.diamondquality = diamondqualitymaster.diamondqt');
            $this->db->JOIN('domaindata dt', 'pd.id = dt.productid');
            $this->db->WHERE($conditions);
            $this->db->WHERE("(pd.metal='14KW' OR pd.metal='14KY' OR pd.metal='14KR' OR pd.metal='18KW' OR pd.metal='18KY' OR pd.metal='18KR' OR pd.metal='Platinum')");
            if(!empty($ext_conditions)) $this->db->WHERE($ext_conditions);
            $this->db->GROUP_BY('diamondqualitymaster.id');
            $this->db->ORDER_BY('diamondqualitymaster.sequence');
            return $this->db->get('diamondqualitymaster')->result();
        }

        function fetch_metal_karats() {
            $this->db->select('karat');
            $this->db->where([ 'status' => 1 ]);
            $this->db->order_by('sequence');
            return $this->db->get('metalkarat')->result();
        }

        function fetch_available_metal_karats($domain_id, $ext_conditions=null) {
            $conditions = array('metalkarat.status' => 1, 'pd.ringtype' => 'Wedding Band', 'pd.status' => 1, 'dt.status' => 1, 'dt.domainid' => $domain_id);
            $this->db->select('metalkarat.karat');
            $this->db->JOIN('productmaster pd', 'pd.metal = metalkarat.karat');
            $this->db->JOIN('domaindata dt', 'pd.id = dt.productid');
            $this->db->WHERE("(pd.metal='14KW' OR pd.metal='14KY' OR pd.metal='14KR' OR pd.metal='18KW' OR pd.metal='18KY' OR pd.metal='18KR' OR pd.metal='Platinum')");
            $this->db->WHERE($conditions);
            if(!empty($ext_conditions)) $this->db->WHERE($ext_conditions);
            $this->db->GROUP_BY('metalkarat.id');
            $this->db->ORDER_BY('metalkarat.sequence');
            return $this->db->get('metalkarat')->result();
            // return $this->db->last_query();
        }

        function fetch_ring_sizes() {
            $this->db->select('ringsize, ringsize_eu');
            $this->db->where([ 'status' => 1 ]);
            return $this->db->get('ringsizeymaster')->result();
        }

        function fetch_available_ring_sizes($domain_id) {
            $conditions = array('ringsizeymaster.status' => 1, 'productmaster.ringtype' => 'Wedding Band', 'productmaster.status' => 1, 'domaindata.domainid' => $domain_id);
            $this->db->select('ringsizeymaster.ringsize, ringsizeymaster.ringsize_eu');
            $this->db->JOIN('productmaster', 'productmaster.size = ringsizeymaster.ringsize');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE($conditions);
            $this->db->GROUP_BY('ringsizeymaster.id');
            return $this->db->get('ringsizeymaster')->result();
        }

        function fetch_ring_sizes_as_per_shape($domain_id, $diamond_shape, $ext_conditions=null) {
            $conditions = array('ringsizeymaster.status' => 1, 'pd.ringtype' => 'Wedding Band', 'pd.status' => 1, 'dt.status' => 1, 'dt.domainid' => $domain_id, 'pd.diamondshape' => $diamond_shape);
            $this->db->select('ringsizeymaster.ringsize, ringsizeymaster.ringsize_eu');
            $this->db->JOIN('productmaster pd', 'pd.size = ringsizeymaster.ringsize');
            $this->db->JOIN('domaindata dt', 'pd.id = dt.productid');
            $this->db->WHERE($conditions);
            if(!empty($ext_conditions)) $this->db->WHERE($ext_conditions);
            $this->db->GROUP_BY('ringsizeymaster.id');
            return $this->db->get('ringsizeymaster')->result();
        }

        function fetch_eu_ring_sizes_as_per_shape($domain_id, $diamond_shape, $ext_conditions=null) {
            $conditions = [ 'pd.ringtype' => 'Wedding Band', 'pd.status' => 1, 'dt.domainid' => $domain_id, 'dt.status' => 1, 'pd.diamondshape' => $diamond_shape, 'eu_ringsize_master.status' => 1 ];
            $this->db->select('eu_ringsize_master.ringsize_eu, eu_ringsize_master.ringsize');
            $this->db->JOIN('productmaster pd', 'pd.size = eu_ringsize_master.ringsize');
            $this->db->JOIN('domaindata dt', 'pd.id = dt.productid');
            $this->db->WHERE($conditions);
            if(!empty($ext_conditions)) $this->db->WHERE($ext_conditions);
            $this->db->GROUP_BY('eu_ringsize_master.id');
            $this->db->ORDER_BY('eu_ringsize_master.id');
            return $this->db->get('eu_ringsize_master')->result();
        }

        function fetch_available_products($domain_id, $limit, $offset, $order_by, $filters=[]) {
            $conditions = array('pdm.status' => 1, 'pdm.ringtype' => 'Wedding Band', 'pdm.status' => 1, 'dmd.domainid' => $domain_id, 'dmd.status' => 1);
            $this->db->select('pdm.id, pdm.ringtype, pdm.diamondshape, pdm.diamondspread, pdm.diamondtype, pdm.diamondquality, pdm.stylenumber, pdm.customerSKU, pdm.Perstonewtinfraction, pdm.size, pdm.LeadTime, pdm.metal, pdm.metalwt, pdm.noofstones, pdm.perstonewt, pdm.caratwt, pdm.totalmetal, dmd.price as netprice, dmd.sellingprice as consumerprice');
            $this->db->JOIN('domaindata dmd', 'pdm.id=dmd.productid');
            $this->db->WHERE($conditions);
            if(!empty($filters)) {
                foreach($filters as $filter_key => $filter_value) {
                    $this->db->WHERE("pdm.{$filter_key}", $filter_value);
                }
            }
            $this->db->GROUP_BY('pdm.id, pdm.ringtype, pdm.diamondshape, pdm.diamondspread, pdm.diamondtype, pdm.diamondquality, pdm.stylenumber, pdm.customerSKU, pdm.Perstonewtinfraction, pdm.size, pdm.LeadTime, pdm.metal, pdm.metalwt, pdm.noofstones, pdm.perstonewt, pdm.caratwt, pdm.totalmetal, dmd.price, dmd.sellingprice');
            $this->db->ORDER_BY('pdm.id', $order_by);
            $this->db->limit($limit, $offset);
            return $this->db->get('productmaster pdm')->result();
        }

        function fetch_total_products_count($domain_id) {
            $conditions = array('domainid' => $domain_id, 'status' => 1);
            $this->db->select('COUNT(dataid) as count');
            $this->db->where($conditions);
            return $this->db->get('domaindata')->row();
        }

        function fetch_metal_colors() {
            $this->db->select('colorname, circlecolor, group, sequence');
            $this->db->where([ 'status' => 1 ]);
            return $this->db->get('metalcolor')->result();
        }

        function fetch_available_product_gallery($stylenumber, $diamond_shape, $diamond_spread, $carat_weight) {
            $this->db->select('id, media_type as sourcetype, metal_color as metalcolor, file as image, sequence');
            $this->db->where([ 'style_number' =>$stylenumber, 'diamond_shape' => $diamond_shape, 'diamond_spread' => $diamond_spread, 'carat_weight' => $carat_weight, 'status' => 1 ]);
            $this->db->order_by('sequence');
            return $this->db->get('product_gallery')->result();
        }
        
        function add_user_token($insertion_data) {
            $this->db->insert('usertokenmaster', $insertion_data);
            return [ 'id' => $this->db->insert_id() ];
        }

        function validate_domain_credentials($domain_name, $domain_key) {
            $this->db->select('id, username, currency, webcolor, isactivated');
            $this->db->where([ 'domainname' => $domain_name, 'domainkey' => $domain_key ]);
            return $this->db->get('domainmaster')->row();
        }

        function validate_user_token($token, $domain_id) {
            $this->db->select('id');
            $this->db->where([ 'domain_id' => $domain_id, 'token' => $token, 'status' => 1 ]);
            return $this->db->get('usertokenmaster')->row();
        }

        function fetch_main_product($diamond_shape, $diamond_type, $diamond_quality, $metal, $ring_size, $diamond_spread, $carat_weight, $ring_size_type, $domain_id) {
            $this->db->select('pm.id, pm.ringtype, pm.diamondshape, pm.diamondspread, pm.diamondtype, pm.diamondquality, pm.stylenumber, pm.customerSKU, pm.Perstonewtinfraction, pm.size, pm.LeadTime, pm.metal, pm.metalwt, pm.noofstones, pm.perstonewt, pm.caratwt, pm.totalmetal, dt.price as netprice, dt.sellingprice as unitcost');
            $this->db->join('domaindata dt', 'dt.productid=pm.id');
            if($ring_size_type == 'eu') {
                $this->db->join('eu_ringsize_master erm', 'erm.ringsize=pm.size');
                $this->db->where([ 'erm.status' => 1, 'erm.ringsize_eu' => $ring_size ]);
            } else {
                $this->db->where('pm.size', $ring_size);
            }
            $this->db->where([ 'dt.status' => 1, 'dt.domainid' => $domain_id, 'pm.diamondshape' => $diamond_shape, 'pm.diamondspread' => $diamond_spread, 'pm.diamondtype' => $diamond_type, 'pm.diamondquality' => $diamond_quality, 'pm.Perstonewtinfraction' => $carat_weight, 'pm.metal' => $metal, 'pm.status' => 1 ]);
            $this->db->order_by('pm.id', 'DESC');
            return $this->db->get('productmaster pm')->row();
        }
        
        function fetch_api_main_product($diamond_shape, $diamond_type, $diamond_quality, $metal, $ring_size, $diamond_spread, $carat_weight, $ring_size_type, $domain_id) {
            $this->db->select('pm.id, pm.ringtype, pm.diamondshape, pm.diamondspread, pm.diamondtype, pm.diamondquality, pm.stylenumber, pm.customerSKU, pm.Perstonewtinfraction, pm.size, pm.LeadTime, pm.metal, pm.metalwt, pm.noofstones, pm.perstonewt, pm.caratwt, pm.totalmetal, dt.price as netprice, dt.sellingprice as consumerprice');
            $this->db->join('domaindata dt', 'dt.productid=pm.id');
            if($ring_size_type == 'eu') {
                $this->db->join('eu_ringsize_master erm', 'erm.ringsize=pm.size');
                $this->db->where([ 'erm.status' => 1, 'erm.ringsize_eu' => $ring_size ]);
            } else {
                $this->db->where('pm.size', $ring_size);
            }
            $this->db->where([ 'dt.status' => 1, 'dt.domainid' => $domain_id, 'pm.diamondshape' => $diamond_shape, 'pm.diamondspread' => $diamond_spread, 'pm.diamondtype' => $diamond_type, 'pm.diamondquality' => $diamond_quality, 'pm.Perstonewtinfraction' => $carat_weight, 'pm.metal' => $metal, 'pm.status' => 1 ]);
            $this->db->order_by('pm.id', 'DESC');
            return $this->db->get('productmaster pm')->row();
        }

        function fetch_product_gallery($stylenumber, $diamond_shape, $diamond_spread, $carat_weight, $metal_color='') {
            
            if(preg_match('/LG$/i', $stylenumber)) $stylenumber = substr($stylenumber, 0, -2);
            
            $this->db->select('id, media_type as sourcetype, metal_color as metalcolor, file as image, sequence');
            $this->db->where([ 'style_number' =>$stylenumber, 'diamond_shape' => $diamond_shape, 'diamond_spread' => $diamond_spread, 'carat_weight' => $carat_weight, 'status' => 1 ]);
            if(!empty($metal_color)) $this->db->where('metal_color', $metal_color);
            $this->db->order_by('sequence');
            return $this->db->get('product_gallery')->result();
        }

        function validate_token_order($token_id, $domain_id) {
            $this->db->select('id');
            $this->db->where([ 'domainid' => $domain_id, 'token_id' => $token_id, 'isplaced' => 0 ]);
            return $this->db->get('token_order_master')->row();
        }

        function generate_order_id($ins_order_data) {
            $this->db->insert('token_order_master', $ins_order_data);
            return $this->db->insert_id();
        }

        function check_product_availability($avl_conditions) {
            $this->db->SELECT('id');
            $this->db->where($avl_conditions);
            return $this->db->get('cartmaster')->row();
        }

        function add_to_cart($cart_ins_data) {
            $this->db->insert('cartmaster', $cart_ins_data);
            return $this->db->insert_id();
        }

        function fetch_user_orders($order_id, $domain_id) {
            $this->db->select('pm.id, pm.ringtype, pm.diamondshape, pm.diamondspread, pm.diamondtype, pm.diamondquality, pm.stylenumber, pm.customerSKU, pm.Perstonewtinfraction, pm.size, pm.LeadTime, pm.metal, pm.metalwt, pm.noofstones, pm.perstonewt, pm.caratwt, pm.totalmetal, cmt.metalcolor, cmt.ringsize, dt.sellingprice as unitcost');
            $this->db->join('token_order_master tkm', 'tkm.id=cmt.orderid');
            $this->db->join('productmaster pm', 'pm.id=cmt.productid');
            $this->db->join('domaindata dt', 'dt.productid=pm.id');
            $this->db->where([ 'cmt.status' => 1, 'tkm.domainid' => $domain_id, 'dt.domainid' => $domain_id, 'cmt.orderid' => $order_id ]);
            // $this->db->group_by('cmt.id');
            $this->db->order_by('cmt.id', 'DESC');
            return $this->db->get('cartmaster cmt')->result();
        }

        function fetch_user_orders_count($order_id, $domain_id) {
            $this->db->select('pm.id');
            $this->db->join('token_order_master tkm', 'tkm.id=cmt.orderid');
            $this->db->join('productmaster pm', 'pm.id=cmt.productid');
            $this->db->join('domaindata dt', 'dt.productid=pm.id');
            $this->db->where([ 'cmt.status' => 1, 'tkm.domainid' => $domain_id, 'dt.domainid' => $domain_id, 'cmt.orderid' => $order_id ]);
            $this->db->group_by('cmt.id');
            $this->db->order_by('cmt.id', 'DESC');
            return $this->db->get('cartmaster cmt')->num_rows();
        }

        function validate_order_product($domain_id, $product_id, $ring_size, $ring_size_type) {
            $ring_size_col_name = ($ring_size_type == 'eu') ? 'erm.ringsize_eu' : 'erm.ringsize';
            $this->db->select('pm.id');
            $this->db->join('eu_ringsize_master erm', 'erm.ringsize=pm.size');
            $this->db->join('domaindata dt', 'dt.productid=pm.id');
            $this->db->where([ 'dt.status' => 1, 'dt.domainid' => $domain_id, 'pm.id' => $product_id, $ring_size_col_name => $ring_size ]);
            $res = $this->db->get('productmaster pm')->row();
            return empty($res) ? false : true;
        }

        function remove_from_cart($conditions) {
            return $this->db->where($conditions)->update('cartmaster', [ 'status' => 0 ]) ? true : false;
        }

        function validate_order_id($order_id, $domain_id) {
            $this->db->select('id');
            $this->db->where([ 'id' => $order_id, 'domainid' => $domain_id, 'isplaced' => 0 ]);
            return $this->db->get('token_order_master')->row();
        }

        function place_order($order_id, $upd_order_data) {
            return $this->db->where('id', $order_id)->update('token_order_master', $upd_order_data) ? true : false;
        }

        function insert_order_cart_products($ins_data) {
            return $this->db->insert_batch('cartmaster', $ins_data) ? true : false;
        }
        
        function get_domain_details($conditions) {
            return $this->db->select('sendermail, receivermail')->where($conditions)->get('domainmaster')->row();
        }
        
        function fetch_diamond_types_con($domain_id, $diamond_shape, $diamond_spread_name, $ct_weight) {
            $this->db->select('pd.diamondtype');
            $this->db->join('domaindata dt', 'dt.productid=pd.id');
            $this->db->where([ 'pd.status' => 1, 'dt.status' => 1, 'dt.domainid' => $domain_id, 'pd.diamondshape' => $diamond_shape, 'pd.diamondspread' => $diamond_spread_name, 'pd.Perstonewtinfraction' => $ct_weight ]);
            $this->db->WHERE("(pd.metal='14KW' OR pd.metal='14KY' OR pd.metal='14KR' OR pd.metal='18KW' OR pd.metal='18KY' OR pd.metal='18KR' OR pd.metal='Platinum')");
            $this->db->group_by('pd.diamondtype');
            return $this->db->get('productmaster pd')->result();
        }
        
        function add_selection_log($diamond_shape, $diamond_type, $diamond_quality, $metal, $ring_size, $diamond_spread, $carat_weight, $ring_size_type, $domain_id, $token_id, $ip_address) {
            $this->db->insert('user_selections_reports', [ 'token_id' => $token_id, 'domain_id' => $domain_id, 'diamond_shape' => $diamond_shape, 'diamond_spread' => $diamond_spread, 'diamond_type' => $diamond_type, 'diamond_quality' => $diamond_quality, 'metal' => $metal, 'carat_weight' => $carat_weight, 'ring_size' => $ring_size, 'ring_size_type' => $ring_size_type, 'ip' => $ip_address ]);
            return $this->db->insert_id();
        }
    }

?>