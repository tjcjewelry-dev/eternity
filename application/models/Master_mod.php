<?php

class Master_mod extends CI_Model
{

    function login($username)
    {
        $this->db->WHERE('username', $username);
        return $this->db->get('domainmaster')->row();
    }

    function domain_data($vendorId, $currency, $status, $limit, $offset)
    {
        if (!empty($vendorId)) {
            $vendorId = ($vendorId == '1') ? 0 : $vendorId;
            $this->db->WHERE('vendorid', $vendorId);
        }
        if (!empty($status)) {
            $status = ($status == 'activated') ? 1 : 0;
            $this->db->WHERE('isactivated', $status);
        }
        if (!empty($currency)) {
            $this->db->WHERE('currency', $currency);
        }
        $this->db->WHERE('role', 0);
        $this->db->LIMIT($limit, $offset);
        return $this->db->get('domainmaster')->result();
    }

    function fetch_searched_domainmaster_data($searchedVal, $limit, $offset)
    {
        $limitClause = !empty($offset) ? "LIMIT {$limit}, {$offset}" : "LIMIT {$limit}";

        if (!empty($searchedVal)) {
            $searchedQuery = "
                AND (username LIKE '%{$searchedVal}%' OR domainname LIKE '%{$searchedVal}%' OR domainkey LIKE '%{$searchedVal}%' OR password LIKE '%{$searchedVal}%' OR currency LIKE '%{$searchedVal}%')
            ";
        }

        $query = "
            SELECT * FROM domainmaster
            WHERE (role=0)
            {$searchedQuery}
            {$limitClause}
        ";

        return $this->db->query($query)->result();
    }

    function fetch_admin_products($limit, $offset, $ringType, $shape, $spread, $type, $quality, $fractionWeight,  $size, $metal)
    {
        $this->db->SELECT('productmaster.*');
        if (!empty($ringType)) $this->db->WHERE('ringtype', $ringType);
        if (!empty($shape)) $this->db->WHERE('diamondshape', $shape);
        if (!empty($spread)) $this->db->WHERE('diamondspread', $spread);
        if (!empty($type)) $this->db->WHERE('diamondtype', $type);
        if (!empty($quality)) $this->db->WHERE('diamondquality', $quality);
        if (!empty($fractionWeight)) $this->db->WHERE('Perstonewtinfraction', $fractionWeight);
        if (!empty($size)) $this->db->WHERE('size', $size);
        if (!empty($metal)) $this->db->WHERE('metal', $metal);
        $this->db->ORDER_BY('id', 'ASC');
        $this->db->limit($limit, $offset);
        return $this->db->get('productmaster')->result();
    }

    function fetch_searched_admin_products($limit, $offset, $searchedVal)
    {
        if (!empty($searchedVal)) {
            $searchedQuery = "
                    (productmaster.ringtype LIKE '%{$searchedVal}%' OR productmaster.diamondshape LIKE '%{$searchedVal}%' OR productmaster.diamondspread LIKE '%{$searchedVal}%' OR productmaster.diamondtype LIKE '%{$searchedVal}%' OR productmaster.diamondquality LIKE '%{$searchedVal}%' OR productmaster.stylenumber LIKE '%{$searchedVal}%' OR productmaster.customerSKU LIKE '%{$searchedVal}%' OR productmaster.Perstonewtinfraction LIKE '%{$searchedVal}%' OR productmaster.size LIKE '%{$searchedVal}%' OR productmaster.LeadTime LIKE '%{$searchedVal}%' OR productmaster.metal LIKE '%{$searchedVal}%' OR productmaster.metalwt LIKE '%{$searchedVal}%' OR productmaster.noofstones LIKE '%{$searchedVal}%' OR productmaster.perstonewt LIKE '%{$searchedVal}%' OR productmaster.caratwt LIKE '%{$searchedVal}%' OR productmaster.metalrate LIKE '%{$searchedVal}%' OR productmaster.metalcost LIKE '%{$searchedVal}%' OR productmaster.alloy LIKE '%{$searchedVal}%' OR productmaster.totalmetal LIKE '%{$searchedVal}%' OR productmaster.diamondrate LIKE '%{$searchedVal}%' OR productmaster.diamondcost LIKE '%{$searchedVal}%' OR productmaster.CFP LIKE '%{$searchedVal}%' OR productmaster.setting LIKE '%{$searchedVal}%' OR productmaster.rhodium LIKE '%{$searchedVal}%' OR productmaster.MODcharges LIKE '%{$searchedVal}%' OR productmaster.totallabour LIKE '%{$searchedVal}%' OR productmaster.cost LIKE '%{$searchedVal}%' OR productmaster.duty LIKE '%{$searchedVal}%' OR productmaster.unitcost LIKE '%{$searchedVal}%')
                ";
        }

        $limitClause = !empty($offset) ? "LIMIT {$limit}, {$offset}" : "LIMIT {$limit}";

        $query = "
                SELECT productmaster.* 
                FROM productmaster 
                WHERE {$searchedQuery}
                ORDER BY productmaster.id
                {$limitClause};
            ";

        return $this->db->query($query)->result();
    }



    function adminProductsCount()
    {
        return $this->db->get('productmaster')->num_rows();
    }

    function fetch_vendor_products($limit, $offset, $domainId, $ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal)
    {
        $this->db->WHERE('id', $domainId);
        if ($this->db->get('domainmaster')->num_rows() > 0) {
            $this->db->SELECT('productmaster.id, productmaster.ringtype, productmaster.diamondshape, productmaster.diamondspread, productmaster.diamondtype, productmaster.diamondquality, productmaster.stylenumber, productmaster.customerSKU, productmaster.Perstonewtinfraction, productmaster.size, productmaster.LeadTime, productmaster.metal, productmaster.perstonewt, domaindata.dataid, domaindata.productid, domaindata.metalwt, domaindata.noofstones, domaindata.caratwt, domaindata.metalrate, domaindata.metalcost, domaindata.alloy, domaindata.totalmetal, domaindata.diamondrate, domaindata.diamondcost, domaindata.CFP, domaindata.setting, domaindata.rhodium, domaindata.MODcharges, domaindata.totallabour, domaindata.cost, domaindata.duty, domaindata.unitcost, domaindata.forex, domaindata.price, domaindata.markup, domaindata.margin, domaindata.opr_str AS operation, domaindata.sellingprice, domaindata.status');
            $this->db->FROM('productmaster');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE('domaindata.domainid', $domainId);
            if (!empty($ringType)) $this->db->WHERE('productmaster.ringtype', $ringType);
            if (!empty($shape)) $this->db->WHERE('productmaster.diamondshape', $shape);
            if (!empty($spread)) $this->db->WHERE('productmaster.diamondspread', $spread);
            if (!empty($type)) $this->db->WHERE('productmaster.diamondtype', $type);
            if (!empty($quality)) $this->db->WHERE('productmaster.diamondquality', $quality);
            if (!empty($fractionWeight)) $this->db->WHERE('productmaster.Perstonewtinfraction', $fractionWeight);
            if (!empty($size)) $this->db->WHERE('productmaster.size', $size);
            if (!empty($metal)) $this->db->WHERE('productmaster.metal', $metal);
            $this->db->ORDER_BY('id', 'ASC');
            $this->db->limit($limit, $offset);
            return $this->db->get()->result();
        }
        return null;
    }

    function fetch_searched_vendor_products($domainId, $limit, $offset, $searchedVal)
    {
        $this->db->WHERE('id', $domainId);
        if ($this->db->get('domainmaster')->num_rows() > 0) {
            if (!empty($searchedVal)) {
                $searchedQuery = "
                    AND (productmaster.ringtype LIKE '%{$searchedVal}%' OR productmaster.diamondshape LIKE '%{$searchedVal}%' OR productmaster.diamondspread LIKE '%{$searchedVal}%' OR productmaster.diamondtype LIKE '%{$searchedVal}%' OR productmaster.diamondquality LIKE '%{$searchedVal}%' OR productmaster.stylenumber LIKE '%{$searchedVal}%' OR productmaster.customerSKU LIKE '%{$searchedVal}%' OR productmaster.Perstonewtinfraction LIKE '%{$searchedVal}%' OR productmaster.size LIKE '%{$searchedVal}%' OR productmaster.LeadTime LIKE '%{$searchedVal}%' OR productmaster.metal LIKE '%{$searchedVal}%' OR productmaster.metalwt LIKE '%{$searchedVal}%' OR productmaster.noofstones LIKE '%{$searchedVal}%' OR productmaster.perstonewt LIKE '%{$searchedVal}%' OR productmaster.caratwt LIKE '%{$searchedVal}%' OR productmaster.metalrate LIKE '%{$searchedVal}%' OR productmaster.metalcost LIKE '%{$searchedVal}%' OR productmaster.alloy LIKE '%{$searchedVal}%' OR productmaster.totalmetal LIKE '%{$searchedVal}%' OR productmaster.diamondrate LIKE '%{$searchedVal}%' OR productmaster.diamondcost LIKE '%{$searchedVal}%' OR productmaster.CFP LIKE '%{$searchedVal}%' OR productmaster.setting LIKE '%{$searchedVal}%' OR productmaster.rhodium LIKE '%{$searchedVal}%' OR productmaster.MODcharges LIKE '%{$searchedVal}%' OR productmaster.totallabour LIKE '%{$searchedVal}%' OR productmaster.cost LIKE '%{$searchedVal}%' OR productmaster.duty LIKE '%{$searchedVal}%' OR domaindata.price LIKE '%{$searchedVal}%')
                ";
            }

            $limitClause = !empty($offset) ? "LIMIT {$limit}, {$offset}" : "LIMIT {$limit}";

            $query = "
                SELECT productmaster.id, productmaster.ringtype, productmaster.diamondshape, productmaster.diamondspread, productmaster.diamondtype, productmaster.diamondquality, productmaster.stylenumber, productmaster.customerSKU, productmaster.Perstonewtinfraction, productmaster.size, productmaster.LeadTime, productmaster.metal, productmaster.perstonewt, domaindata.dataid, domaindata.productid, domaindata.metalwt, domaindata.noofstones, domaindata.caratwt, domaindata.metalrate, domaindata.metalcost, domaindata.alloy, domaindata.totalmetal, domaindata.diamondrate, domaindata.diamondcost, domaindata.CFP, domaindata.setting, domaindata.rhodium, domaindata.MODcharges, domaindata.totallabour, domaindata.cost, domaindata.duty, domaindata.unitcost, domaindata.forex, domaindata.price, domaindata.markup, domaindata.margin, domaindata.opr_str AS operation, domaindata.sellingprice, domaindata.status
                FROM productmaster 
                JOIN domaindata ON productmaster.id = domaindata.productid
                WHERE (domaindata.domainid={$domainId})
                {$searchedQuery}
                ORDER BY productmaster.id
                {$limitClause};
            ";

            return $this->db->query($query)->result();
        }
        return null;
    }

    function vendorProductsCount($domainId)
    {
        $this->db->WHERE('id', $domainId);
        if ($this->db->get('domainmaster')->num_rows() > 0) {
            $this->db->SELECT('*');
            $this->db->FROM('productmaster');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE('domaindata.domainid', $domainId);
            return $this->db->get()->num_rows();
        }
        return 0;
    }

    /*
    function master_product_gallery($id)
    {
        $this->db->SELECT('*');
        $this->db->FROM('productgallary');
        if ($_SESSION['log_role'] == '0') {
            $this->db->JOIN('domaindata', 'productgallary.productid = domaindata.productid');
            $this->db->WHERE('domaindata.domainid', $_SESSION['log_userid']);
        }
        $this->db->WHERE('productgallary.productid', $id);
        return $this->db->get()->result();
    } */

    function master_product_gallery($id, $searchedVal)
    {
        $searchedQuery = "
            AND (productgallary.metalcolor LIKE '%{$searchedVal}%' OR productgallary.sourcetype LIKE '%{$searchedVal}%' OR productgallary.sequence LIKE '%{$searchedVal}%')
        ";

        $sqQuery = "SELECT productgallary.* FROM productgallary WHERE (productgallary.productid={$id}) {$searchedQuery}";
        if ($_SESSION['log_role'] == '0') {
            $sqQuery = "SELECT productgallary.* FROM productgallary, domaindata WHERE (domaindata.domainid={$_SESSION['log_userid']} AND productgallary.productid={$id}) {$searchedQuery} GROUP BY productgallary.id";
        }
        return $this->db->query($sqQuery)->result();
    }

    function fetch_domains()
    {
        $this->db->SELECT('id, username, domainname');

        if ($_SESSION['log_role'] == '0') {
            $this->db->WHERE('vendorid', $_SESSION['log_userid']);
        }

        $this->db->WHERE('role', 0);
        // $this->db->WHERE('isactivated', 1);
        return $this->db->get('domainmaster')->result();
    }
    
    function get_product_info($product_id, $domain_id) {
        if($_SESSION['log_role'] == 1) {
            return $this->db->select('metalwt,noofstones,caratwt,metalrate,metalcost,alloy,totalmetal,diamondrate,diamondcost,CFP,setting,rhodium,MODcharges,totallabour,cost,duty,unitcost')->where('id', $product_id)->get('productmaster')->row();
        } else {
            return $this->db->select('metalwt,noofstones,caratwt,metalrate,metalcost,alloy,totalmetal,diamondrate,diamondcost,CFP,setting,rhodium,MODcharges,totallabour,cost,duty,unitcost')->where([ 'productid' => $product_id, 'domainid' => $domain_id ])->get('domaindata')->row();
        }
    }

    function add_products_to_domain($domain, $products) {
        $allProducts_arr = array();
        foreach ($products as $product) {
            $this->db->SELECT('*');
            if ($_SESSION['log_role'] == '0') {
                $this->db->JOIN('domainmaster', 'domaindata.domainid = domainmaster.id');
                $this->db->WHERE('domainmaster.vendorid', $_SESSION['log_userid']);
            }
            $this->db->WHERE('domaindata.domainid', $domain);
            $this->db->WHERE('domaindata.productid', $product->productid ?: $product->id);
            $query = $this->db->get('domaindata');
            if (!$query->num_rows() > 0) {
                $product_details = $product->details;
                array_push($allProducts_arr, array('domainid' => $domain, 'productid' => $product->productid ?: $product->id, 'price' => $product->price, 'sellingprice' => $product->price, 'metalwt' => $product_details->metalwt, 'noofstones' => $product_details->noofstones, 'caratwt' => $product_details->caratwt, 'metalrate' => $product_details->metalrate, 'metalcost' => $product_details->metalcost, 'alloy' => $product_details->alloy, 'totalmetal' => $product_details->totalmetal, 'diamondrate' => $product_details->diamondrate, 'diamondcost' => $product_details->diamondcost, 'CFP' => $product_details->CFP, 'setting' => $product_details->setting, 'rhodium' => $product_details->rhodium, 'MODcharges' => $product_details->MODcharges, 'totallabour' => $product_details->totallabour, 'cost' => $product_details->cost, 'duty' => $product_details->duty, 'unitcost' => $product_details->unitcost, 'forex' => $product->forex));
            }
        }

        if (!empty($allProducts_arr)) {
            // if($_SESSION['log_role'] == '1') {
            if ($this->db->insert_batch('domaindata', $allProducts_arr)) {
                return 'success';
            }
            return 'Something went wrong';
            // }
        } else {
            return 'Products already present for this domain!';
        }
    }

    function checkDomainCurrency($domainId)
    {
        $this->db->SELECT('currency, isfixed_conversion, usd_to_euro, euro_to_usd, gold_base, platinum_base');
        $this->db->WHERE('id', $domainId);
        $this->db->WHERE('isactivated', 1);
        return $this->db->get('domainmaster')->row();
    }

    function fetch_domain_data($domain_id, $ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal, $limit, $offset)
    {
        $this->db->WHERE('id', $domain_id);
        if ($_SESSION['log_role'] == '0') {
            $this->db->WHERE('vendorid', $_SESSION['log_userid']);
        }
        if ($this->db->get('domainmaster')->num_rows() > 0) {
            $this->db->SELECT('productmaster.id, productmaster.ringtype, productmaster.diamondshape, productmaster.diamondspread, productmaster.diamondtype, productmaster.diamondquality, productmaster.stylenumber, productmaster.customerSKU, productmaster.Perstonewtinfraction, productmaster.size, productmaster.LeadTime, productmaster.metal, productmaster.perstonewt, domaindata.dataid, domaindata.productid, domaindata.metalwt, domaindata.noofstones, domaindata.caratwt, domaindata.metalrate, domaindata.metalcost, domaindata.alloy, domaindata.diamondrate, domaindata.diamondcost, domaindata.CFP, domaindata.setting, domaindata.rhodium, domaindata.MODcharges, domaindata.totallabour, domaindata.cost, domaindata.duty, domaindata.unitcost, domaindata.forex, domaindata.price, domaindata.markup, domaindata.margin, domaindata.opr_str AS operation, domaindata.sellingprice, domaindata.status');
            $this->db->FROM('domaindata');
            $this->db->JOIN('productmaster', 'domaindata.productid = productmaster.id');
            $this->db->WHERE('domaindata.domainid', $domain_id);

            if (!empty($ringType)) $this->db->WHERE('productmaster.ringtype', $ringType);
            if (!empty($shape)) $this->db->WHERE('productmaster.diamondshape', $shape);
            if (!empty($spread)) $this->db->WHERE('productmaster.diamondspread', $spread);
            if (!empty($type)) $this->db->WHERE('productmaster.diamondtype', $type);
            if (!empty($quality)) $this->db->WHERE('productmaster.diamondquality', $quality);
            if (!empty($fractionWeight)) $this->db->WHERE('productmaster.Perstonewtinfraction', $fractionWeight);
            if (!empty($size)) $this->db->WHERE('productmaster.size', $size);
            if (!empty($metal)) $this->db->WHERE('productmaster.metal', $metal);

            $this->db->ORDER_BY('domaindata.dataid', 'ASC');
            $this->db->LIMIT($limit, $offset);
            return $this->db->get()->result();
        }
        return null;
    }
    
    function fetch_domain_data_count($domain_id, $ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal)
    {
        $this->db->WHERE('id', $domain_id);
        if ($_SESSION['log_role'] == '0') {
            $this->db->WHERE('vendorid', $_SESSION['log_userid']);
        }
        if ($this->db->get('domainmaster')->num_rows() > 0) {
            $this->db->SELECT('productmaster.id, productmaster.ringtype, productmaster.diamondshape, productmaster.diamondspread, productmaster.diamondtype, productmaster.diamondquality, productmaster.stylenumber, productmaster.customerSKU, productmaster.Perstonewtinfraction, productmaster.size, productmaster.LeadTime, productmaster.metal, productmaster.perstonewt, domaindata.dataid, domaindata.productid, domaindata.metalwt, domaindata.noofstones, domaindata.caratwt, domaindata.metalrate, domaindata.metalcost, domaindata.alloy, domaindata.diamondrate, domaindata.diamondcost, domaindata.CFP, domaindata.setting, domaindata.rhodium, domaindata.MODcharges, domaindata.totallabour, domaindata.cost, domaindata.duty, domaindata.unitcost, domaindata.forex, domaindata.price, domaindata.markup, domaindata.margin, domaindata.opr_str AS operation, domaindata.sellingprice, domaindata.status');
            $this->db->FROM('domaindata');
            $this->db->JOIN('productmaster', 'domaindata.productid = productmaster.id');
            $this->db->WHERE('domaindata.domainid', $domain_id);

            if (!empty($ringType)) $this->db->WHERE('productmaster.ringtype', $ringType);
            if (!empty($shape)) $this->db->WHERE('productmaster.diamondshape', $shape);
            if (!empty($spread)) $this->db->WHERE('productmaster.diamondspread', $spread);
            if (!empty($type)) $this->db->WHERE('productmaster.diamondtype', $type);
            if (!empty($quality)) $this->db->WHERE('productmaster.diamondquality', $quality);
            if (!empty($fractionWeight)) $this->db->WHERE('productmaster.Perstonewtinfraction', $fractionWeight);
            if (!empty($size)) $this->db->WHERE('productmaster.size', $size);
            if (!empty($metal)) $this->db->WHERE('productmaster.metal', $metal);

            $this->db->ORDER_BY('domaindata.dataid', 'ASC');
            return $this->db->get()->num_rows();
        }
        return null;
    }

    function fetch_searched_domain_data($domain_id, $limit, $offset, $searchedVal)
    {
        $this->db->WHERE('id', $domain_id);
        if ($_SESSION['log_role'] == '0') {
            $this->db->WHERE('vendorid', $_SESSION['log_userid']);
        }
        if ($this->db->get('domainmaster')->num_rows() > 0) {
            if (!empty($searchedVal)) {
                $searchedQuery = "
                    AND (productmaster.id LIKE '%{$searchedVal}%' OR productmaster.ringtype LIKE '%{$searchedVal}%' OR productmaster.diamondshape LIKE '%{$searchedVal}%' OR productmaster.diamondspread LIKE '%{$searchedVal}%' OR productmaster.diamondtype LIKE '%{$searchedVal}%' OR productmaster.diamondquality LIKE '%{$searchedVal}%' OR productmaster.stylenumber LIKE '%{$searchedVal}%' OR productmaster.Perstonewtinfraction LIKE '%{$searchedVal}%' OR productmaster.size LIKE '%{$searchedVal}%' OR productmaster.metal LIKE '%{$searchedVal}%' OR domaindata.price LIKE '%{$searchedVal}%')
                ";
            }

            $limitClause = !empty($offset) ? "LIMIT {$limit}, {$offset}" : "LIMIT {$limit}";

            $query = "
                SELECT productmaster.id, productmaster.ringtype, productmaster.diamondshape, productmaster.diamondspread, productmaster.diamondtype, productmaster.diamondquality, productmaster.stylenumber, productmaster.customerSKU, productmaster.Perstonewtinfraction, productmaster.size, productmaster.LeadTime, productmaster.metal, productmaster.perstonewt, domaindata.dataid, domaindata.productid, domaindata.metalwt, domaindata.noofstones, domaindata.caratwt, domaindata.metalrate, domaindata.metalcost, domaindata.alloy, domaindata.diamondrate, domaindata.diamondcost, domaindata.CFP, domaindata.setting, domaindata.rhodium, domaindata.MODcharges, domaindata.totallabour, domaindata.cost, domaindata.duty, domaindata.unitcost, domaindata.forex, domaindata.price, domaindata.markup, domaindata.margin, domaindata.opr_str AS operation, domaindata.sellingprice, domaindata.status
                FROM domaindata 
                JOIN productmaster ON domaindata.productid=productmaster.id
                WHERE (domaindata.domainid={$domain_id})
                {$searchedQuery}
                ORDER BY domaindata.dataid ASC
                {$limitClause};
            ";

            return $this->db->query($query)->result();
        }
        return null;
    }
    
    function fetch_searched_domain_data_count($domain_id, $searchedVal)
    {
        $this->db->WHERE('id', $domain_id);
        if ($_SESSION['log_role'] == '0') {
            $this->db->WHERE('vendorid', $_SESSION['log_userid']);
        }
        if ($this->db->get('domainmaster')->num_rows() > 0) {
            if (!empty($searchedVal)) {
                $searchedQuery = "
                    AND (productmaster.id LIKE '%{$searchedVal}%' OR productmaster.ringtype LIKE '%{$searchedVal}%' OR productmaster.diamondshape LIKE '%{$searchedVal}%' OR productmaster.diamondspread LIKE '%{$searchedVal}%' OR productmaster.diamondtype LIKE '%{$searchedVal}%' OR productmaster.diamondquality LIKE '%{$searchedVal}%' OR productmaster.stylenumber LIKE '%{$searchedVal}%' OR productmaster.Perstonewtinfraction LIKE '%{$searchedVal}%' OR productmaster.size LIKE '%{$searchedVal}%' OR productmaster.metal LIKE '%{$searchedVal}%' OR domaindata.price LIKE '%{$searchedVal}%')
                ";
            }

            $query = "
                SELECT productmaster.id, productmaster.ringtype, productmaster.diamondshape, productmaster.diamondspread, productmaster.diamondtype, productmaster.diamondquality, productmaster.stylenumber, productmaster.customerSKU, productmaster.Perstonewtinfraction, productmaster.size, productmaster.LeadTime, productmaster.metal, productmaster.perstonewt, domaindata.dataid, domaindata.productid, domaindata.metalwt, domaindata.noofstones, domaindata.caratwt, domaindata.metalrate, domaindata.metalcost, domaindata.alloy, domaindata.diamondrate, domaindata.diamondcost, domaindata.CFP, domaindata.setting, domaindata.rhodium, domaindata.MODcharges, domaindata.totallabour, domaindata.cost, domaindata.duty, domaindata.unitcost, domaindata.forex, domaindata.price, domaindata.markup, domaindata.margin, domaindata.opr_str AS operation, domaindata.sellingprice, domaindata.status
                FROM domaindata 
                JOIN productmaster ON domaindata.productid=productmaster.id
                WHERE (domaindata.domainid={$domain_id})
                {$searchedQuery}
                ORDER BY domaindata.dataid ASC
            ";

            return $this->db->query($query)->num_rows();
        }
        return null;
    }

    function validateDomainDataAccess($domainId, $userId)
    {
        return $this->db->WHERE('id', $domainId)->WHERE('vendorid', $userId)->get('domainmaster')->num_rows();
    }

    function get_product_details($products, $domainid)
    {
        $products_details_arr = array();
        foreach ($products as $product) {
            $this->db->SELECT('*');
            $this->db->FROM('domaindata');
            if ($_SESSION['log_role'] == '0') {
                $this->db->JOIN('domainmaster', 'domaindata.domainid = domainmaster.id');
                $this->db->WHERE('domainmaster.vendorid', $_SESSION['log_userid']);
            }
            $this->db->WHERE('domaindata.productid', $product);
            $this->db->WHERE('domaindata.domainid', $domainid);
            $val = $this->db->get()->row();
            if (!empty($val)) $products_details_arr[$product] = $val->price;
        }
        return $products_details_arr;
    }

    function update_price($product_details, $domainid)
    {
        $error = true;
        foreach ($product_details as $key => $val) {
            $this->db->WHERE('domaindata.productid', $key);
            $this->db->WHERE('domaindata.domainid', $domainid);
            if ($this->db->UPDATE('domaindata', array('price' => $val))) $error = false;
        }

        return ($error) ? 'Something went wrong!' : 'success';
    }

    function get_searched_media($searchedVal, $perPageCount, $offset)
    {
        if (!empty($searchedVal)) {
            $this->db->LIKE('productid', $searchedVal);
            $this->db->OR_LIKE('sourcetype', $searchedVal);
            $this->db->OR_LIKE('metalcolor', $searchedVal);
            $this->db->OR_LIKE('sequence', $searchedVal);
        }

        $this->db->ORDER_BY('id', 'DESC');
        $this->db->limit($perPageCount, $offset);
        return $this->db->get('productgallary')->result();
    }

    function get_media($metalColor, $mediaType, $status, $perPageCount, $offset)
    {
        if (!empty($metalColor)) $this->db->WHERE('metalcolor', $metalColor);

        if (!empty($mediaType)) $this->db->WHERE('sourcetype', $mediaType);

        if (!empty($status)) {
            $status = ($status == 'active') ? 1 : 0;
            $this->db->WHERE('status', $status);
        }

        $this->db->ORDER_BY('id', 'DESC');
        $this->db->limit($perPageCount, $offset);
        return $this->db->get('productgallary')->result();
    }

    function mediaCount()
    {
        return $this->db->get('productgallary')->num_rows();
    }

    /*
    function insert_media($new_name, $folderName) {
        $this->db->INSERT('mediamaster', array('type' => $folderName, 'media' => $new_name));
        return;
    } */

    function insertInGallery($fileName, $mediaType, $public_id)
    {
        return $this->db->INSERT('productgallary', array('image' => $fileName, 'sourcetype' => $mediaType, 'public_id' => $public_id)) ? 'success' : 'Something went wrong!';
    }

    function getOrdersForAdmin($domainId, $orderStatus, $completionstatus, $completionStatusArr, $limit, $offset)
    {
        $this->db->SELECT('token_order_master.*, domainmaster.domainname');
        $this->db->JOIN('domainmaster', 'token_order_master.domainid = domainmaster.id');

        if (!empty($domainId)) {
            $this->db->WHERE('token_order_master.domainid', $domainId);
        }

        if (!empty($orderStatus)) {
            $orderStatus = $orderStatus == 'open' ? 0 : 1;
            $this->db->WHERE('token_order_master.status', $orderStatus);
        }

        if (!empty($completionstatus)) {
            $pos = array_search($completionstatus, $completionStatusArr);
            if ($pos && $pos >= 0) {
                $this->db->WHERE('token_order_master.iscompleted', $pos);
            }
        }

        $this->db->where('token_order_master.isplaced', 1);
        $this->db->ORDER_BY('token_order_master.id', 'DESC');
        $this->db->LIMIT($limit, $offset);
        return $this->db->get('token_order_master')->result();
    }

    function getSearchedOrdersForAdmin($searchedVal, $limit, $offset)
    {
        $this->db->SELECT('om.*, domainmaster.domainname');
        $this->db->JOIN('domainmaster', 'om.domainid = domainmaster.id');


        if (isset($searchedVal)) {

            $this->db->LIKE('om.id', $searchedVal);
            $this->db->OR_LIKE('domainmaster.domainname', $searchedVal);
            $this->db->OR_LIKE('om.fname', $searchedVal);
            $this->db->OR_LIKE('om.lname', $searchedVal);
            $this->db->OR_LIKE('om.email', $searchedVal);
            $this->db->OR_LIKE('om.contactno', $searchedVal);
            $this->db->OR_LIKE('om.comment', $searchedVal);
            $this->db->OR_LIKE('om.totalprice', $searchedVal);
            $this->db->OR_LIKE('om.created_at', $searchedVal);
            $this->db->OR_LIKE('om.placed_at', $searchedVal);
        }

        $this->db->where('om.isplaced', 1);
        $this->db->ORDER_BY('om.id', 'DESC');
        $this->db->LIMIT($limit, $offset);
        return $this->db->get('token_order_master om')->result();
    }

    function getOrderForVendors($domainId, $orderStatus, $completionstatus, $completionStatusArr, $limit, $offset)
    {
        $this->db->SELECT('token_order_master.*, domainmaster.domainname');
        $this->db->JOIN('domainmaster', 'token_order_master.domainid = domainmaster.id');
        $this->db->where('token_order_master.isplaced', 1);
        if (empty($domainId)) {
            $this->db->where("(token_order_master.domainid='{$_SESSION['log_userid']}' OR domainmaster.vendorid='{$_SESSION['log_userid']}')");
        }

        if (!empty($domainId)) {
            $this->db->WHERE('token_order_master.domainid', $domainId);
        }

        if (!empty($orderStatus)) {
            $orderStatus = $orderStatus == 'open' ? 0 : 1;
            $this->db->WHERE('token_order_master.status', $orderStatus);
        }

        if (!empty($completionstatus)) {
            $pos = array_search($completionstatus, $completionStatusArr);
            if ($pos >= 0) {
                $this->db->WHERE('token_order_master.iscompleted', $pos);
            }
        }

        $this->db->ORDER_BY('token_order_master.id', 'DESC');
        $this->db->LIMIT($limit, $offset);
        return $this->db->get('token_order_master')->result();
    }

    function getSearchedOrdersForVendors($searchedVal, $limit, $offset)
    {
        $this->db->SELECT('om.*, domainmaster.domainname');
        $this->db->JOIN('domainmaster', 'om.domainid = domainmaster.id');
        $this->db->where('om.isplaced', 1);
        $this->db->where("(om.domainid='{$_SESSION['log_userid']}' OR domainmaster.vendorid='{$_SESSION['log_userid']}')");
        if (!empty($searchedVal)) {
            $this->db->WHERE("(om.id LIKE '%{$searchedVal}%' OR domainmaster.domainname LIKE '%{$searchedVal}%' OR om.fname LIKE '%{$searchedVal}%' OR om.lname LIKE '%{$searchedVal}%' OR om.comment LIKE '%{$searchedVal}%' OR om.totalprice LIKE '%{$searchedVal}%' OR om.created_at LIKE '%{$searchedVal}%' OR om.placed_at LIKE '%{$searchedVal}%')");
        }
        $this->db->ORDER_BY('om.id', 'DESC');
        $this->db->LIMIT($limit, $offset);
        return $this->db->get('token_order_master om')->result();
    }

    function getVendorOrdersCount()
    {
        $this->db->SELECT('token_order_master.*, domainmaster.domainname');
        $this->db->JOIN('domainmaster', 'token_order_master.domainid = domainmaster.id');
        $this->db->WHERE('token_order_master.domainid', $_SESSION['log_userid']);
        $this->db->WHERE('token_order_master.isplaced', 1);
        $this->db->OR_WHERE('domainmaster.vendorid', $_SESSION['log_userid']);
        $this->db->ORDER_BY('token_order_master.id', 'DESC');
        return $this->db->get('token_order_master')->num_rows();
    }

    function fetchOrderDetails($orderId, $domainId, $searchedVal, $limit, $offset)
    {
        $searchedQuery = "";
        if (!empty($searchedVal)) {
            $searchedQuery = "
            (productmaster.id LIKE '%{$searchedVal}%' OR productmaster.ringtype LIKE '%{$searchedVal}%' OR productmaster.diamondshape LIKE '%{$searchedVal}%' OR productmaster.diamondspread LIKE '%{$searchedVal}%' OR productmaster.diamondtype LIKE '%{$searchedVal}%' OR productmaster.diamondquality LIKE '%{$searchedVal}%' OR productmaster.stylenumber LIKE '%{$searchedVal}%' OR productmaster.Perstonewtinfraction LIKE '%{$searchedVal}%' OR productmaster.size LIKE '%{$searchedVal}%' OR productmaster.metal LIKE '%{$searchedVal}%' OR cartmaster.metalcolor LIKE '%{$searchedVal}%' OR domaindata.price LIKE '%{$searchedVal}%')
            ";
        }

        $this->db->select('productmaster.*, cartmaster.metalcolor, domaindata.sellingprice as price');
        $this->db->from('cartmaster');
        $this->db->join('productmaster', 'productmaster.id = cartmaster.productid');
        $this->db->join('domaindata', 'domaindata.productid = productmaster.id');
        $this->db->join('token_order_master', 'token_order_master.id = cartmaster.orderid');
        $this->db->where(['cartmaster.orderid' => $orderId, 'cartmaster.status' => 1, 'domaindata.status' => 1, 'domaindata.domainid' => $domainId]);
        $this->db->where('token_order_master.domainid', $domainId);
        // $this->db->group_by('cartmaster.id');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result();
    }

    function fetchDiamondShapes($searchedVal, $limit, $offset)
    {
        if (isset($searchedVal)) {
            $this->db->LIKE('shapetype', $searchedVal);
            $this->db->OR_LIKE('sequence', $searchedVal);
        }
        return $this->db->ORDER_BY('id', 'DESC')->LIMIT($limit, $offset)->get('diamondshape')->result();
    }

    function fetchDiamondSpreads($searchedVal, $limit, $offset)
    {
        if (isset($searchedVal)) {
            $this->db->LIKE('diamondspreadname', $searchedVal);
            $this->db->OR_LIKE('sequence', $searchedVal);
        }
        return $this->db->ORDER_BY('id', 'DESC')->LIMIT($limit, $offset)->get('diamondspreadmaster')->result();
    }

    function fetchDiamondQualities($searchedVal, $limit, $offset)
    {
        if (isset($searchedVal)) {
            $this->db->LIKE('diamondqt', $searchedVal);
            $this->db->OR_LIKE('sequence', $searchedVal);
        }
        return $this->db->ORDER_BY('id', 'DESC')->LIMIT($limit, $offset)->get('diamondqualitymaster')->result();
    }

    function fetchMetals($searchedVal, $limit, $offset)
    {
        if (isset($searchedVal)) {
            $this->db->LIKE('karat', $searchedVal);
            $this->db->OR_LIKE('sequence', $searchedVal);
        }
        return $this->db->ORDER_BY('id', 'DESC')->LIMIT($limit, $offset)->get('metalkarat')->result();
    }

    function fetchMetalColors()
    {
        return $this->db->ORDER_BY('id', 'DESC')->get('metalcolor')->result();
    }

    function insertDiamondData($tableName, $upd_data)
    {
        return ($this->db->INSERT($tableName, $upd_data)) ? 'success' : 'Something went wrong while inserting details!';
    }

    function insertQuality_or_Metal($tableName, $mainColName, $type, $sequence)
    {
        return ($this->db->INSERT($tableName, array($mainColName => $type, 'sequence' => $sequence))) ? 'success' : 'Something went wrong while inserting details!';
    }

    function insertMetalColor($name, $color, $sequence)
    {
        return ($this->db->INSERT('metalcolor', array('colorname' => $name, 'circlecolor' => $color, 'sequence' => $sequence))) ? 'success' : 'Something went wrong while inserting details!';
    }

    function fetchFilterDiamondShapes($is_superadmin = false, $domain_id=null)
    {
        if ($is_superadmin) {
            return $this->db->SELECT('pd.diamondshape AS shapetype')->order_by('pd.diamondshape', 'ASC')->group_by('pd.diamondshape')->get('productmaster pd')->result();
        }

        $userId = !$domain_id ? $_SESSION['log_userid'] : $domain_id;
        return $this->db->SELECT('pd.diamondshape AS shapetype')->join('productmaster pd', 'pd.id=dt.productid')->WHERE(['pd.status' => 1, 'dt.status' => 1, 'dt.domainid' => $userId])->group_by('pd.diamondshape')->get('domaindata dt')->result();
    }

    function fetchFilterDiamondSpreads($is_superadmin = false, $domain_id=null)
    {
        if ($is_superadmin) {
            return $this->db->SELECT('pd.diamondspread AS diamondspreadname')->order_by('pd.diamondspread', 'ASC')->group_by('pd.diamondspread')->get('productmaster pd')->result();
        }

        $userId = !$domain_id ? $_SESSION['log_userid'] : $domain_id;
        return $this->db->SELECT('pd.diamondspread AS diamondspreadname')->join('productmaster pd', 'pd.id=dt.productid')->WHERE(['pd.status' => 1, 'dt.status' => 1, 'dt.domainid' => $userId])->group_by('pd.diamondspread')->get('domaindata dt')->result();
    }

    function fetchFilterDiamondQualities($is_superadmin = false, $domain_id=null)
    {
        if ($is_superadmin) {
            return $this->db->SELECT('pd.diamondquality AS diamondqt')->order_by('pd.diamondquality', 'ASC')->group_by('pd.diamondquality')->get('productmaster pd')->result();
        }

        $userId = !$domain_id ? $_SESSION['log_userid'] : $domain_id;
        return $this->db->SELECT('pd.diamondquality AS diamondqt')->join('productmaster pd', 'pd.id=dt.productid')->WHERE(['pd.status' => 1, 'dt.status' => 1, 'dt.domainid' => $userId])->group_by('pd.diamondquality')->get('domaindata dt')->result();
    }

    function getDomainDetails($vendor_id = null)
    {
        (!empty($vendor_id)) ? $this->db->where('id', $vendor_id) : $this->db->WHERE('id', $_SESSION['log_userid']);
        return $this->db->WHERE('isactivated', 1)->get('domainmaster')->row();
    }

    function updateWebColor($webColor)
    {
        return $this->db->WHERE('id', $_SESSION['log_userid'])->UPDATE('domainmaster', array('webcolor' => $webColor)) ? 'success' : 'Something went wrong while updating the website color!';
    }

    function getDomainProductData()
    {
        return $this->db->WHERE('status', 1)->WHERE('domainid', $_SESSION['log_userid'])->get('domaindata')->result();
    }

    function updPriceConversion($conditions, $upd_data)
    {
        $this->db->WHERE($conditions)->UPDATE('domaindata', $upd_data);
        return;
    }

    function updCurrencyFormat($currency)
    {
        $this->db->WHERE('id', $_SESSION['log_userid'])->UPDATE('domainmaster', array('currency' => $currency));
        return;
    }

    function getEnquiryList()
    {
        $currentDate = date('Y-m-d');
        $this->db->SELECT('token_order_master.*, domainmaster.domainname');
        $this->db->JOIN('domainmaster', 'token_order_master.domainid = domainmaster.id');
        $this->db->WHERE(['token_order_master.isplaced' => 1]);
        if ($_SESSION['log_role'] != '1') {
            $this->db->WHERE("(token_order_master.domainid={$_SESSION['log_userid']} OR domainmaster.vendorid={$_SESSION['log_userid']})");
        }
        $this->db->WHERE("token_order_master.placed_at LIKE '{$currentDate}%'");
        $this->db->ORDER_BY('token_order_master.id', 'DESC');
        return $this->db->get('token_order_master')->result();
    }

    function getOptions($colName)
    {
        return $this->db->WHERE('status', 1)->get($colName)->result();
    }

    function addNewProduct($insData)
    {
        return $this->db->INSERT('productmaster', $insData) ? 'success' : 'Something went wrong!';
    }

    function roundOffPrice($domainId, $productId, $price)
    {
        $this->db->WHERE('domainid', $domainId)->WHERE('productid', $productId)->UPDATE('domaindata', array('price' => $price));
        return;
    }

    function updateVendorLanguages($languages)
    {
        return ($this->db->WHERE('id', $_SESSION['log_userid'])->UPDATE('domainmaster', array('languages' => $languages))) ? 'success' : 'Something went wrong!';
    }

    function fetchFilterSizes($is_superadmin = false, $domain_id=null)
    {
        if ($is_superadmin) {
            return $this->db->SELECT('pd.size AS ringsize')->order_by('pd.size', 'ASC')->group_by('pd.size')->get('productmaster pd')->result();
        }

        $userId = !$domain_id ? $_SESSION['log_userid'] : $domain_id;
        return $this->db->SELECT('pd.size AS ringsize')->join('productmaster pd', 'pd.id=dt.productid')->WHERE(['pd.status' => 1, 'dt.status' => 1, 'dt.domainid' => $userId])->group_by('pd.size')->get('domaindata dt')->result();
    }

    function fetchRingTypes()
    {
        return $this->db->WHERE('status', 1)->get('ringtypemaster')->result();
    }

    function fetchFilterMetals($is_superadmin = false, $domain_id=null)
    {
        if ($is_superadmin) {
            return $this->db->SELECT('pd.metal AS karat')->order_by('pd.metal', 'ASC')->group_by('pd.metal')->get('productmaster pd')->result();
        }

        $userId = !$domain_id ? $_SESSION['log_userid'] : $domain_id;
        return $this->db->SELECT('pd.metal AS karat')->join('productmaster pd', 'pd.id=dt.productid')->WHERE(['pd.status' => 1, 'dt.status' => 1, 'dt.domainid' => $userId])->group_by('pd.metal')->get('domaindata dt')->result();
    }

    function fetchFilterFractionWeights($is_superadmin = false, $domain_id=null)
    {
        if ($is_superadmin) {
            return $this->db->SELECT('pd.Perstonewtinfraction AS weight')->order_by('pd.Perstonewtinfraction', 'ASC')->group_by('pd.Perstonewtinfraction')->get('productmaster pd')->result();
        }

        $userId = !$domain_id ? $_SESSION['log_userid'] : $domain_id;
        return $this->db->SELECT('pd.Perstonewtinfraction AS weight')->join('productmaster pd', 'pd.id=dt.productid')->WHERE(['pd.status' => 1, 'dt.status' => 1, 'dt.domainid' => $userId])->group_by('pd.Perstonewtinfraction')->get('domaindata dt')->result();
    }

    function blockStatus($id, $tableName, $idColName, $statusColName)
    {
        return ($this->db->WHERE($idColName, $id)->UPDATE($tableName, array($statusColName => 0))) ? 'success' : 'Something went wrong!';
    }

    function unBlockStatus($id, $tableName, $idColName, $statusColName)
    {
        return ($this->db->WHERE($idColName, $id)->UPDATE($tableName, array($statusColName => 1))) ? 'success' : 'Something went wrong!';
    }

    function editCompletionStatus($orderId, $completionStatus)
    {
        return ($this->db->WHERE('id', $orderId)->UPDATE('token_order_master', array('iscompleted' => $completionStatus, 'status' => 0))) ? 'success' : 'Something went wrong!';
    }

    function completeOrder($orderId)
    {
        return ($this->db->WHERE('id', $orderId)->UPDATE('token_order_master', array('iscompleted' => 1, 'status' => 1))) ? 'success' : 'Something went wrong!';
    }

    function deletePermanently($id, $tableName, $idColName)
    {
        return ($this->db->WHERE($idColName, $id)->DELETE($tableName)) ? 'success' : 'Something went wrong!';
    }

    function getProductData($id)
    {
        return $this->db->WHERE('id', $id)->get('productmaster')->row();
    }

    function editProductDetails($id, $updData)
    {
        return $this->db->WHERE('id', $id)->UPDATE('productmaster', $updData) ? 'success' : 'Something went wrong!';
    }

    function validateOrderOperation($orderId, $userId)
    {
        $this->db->JOIN('domainmaster', 'domainmaster.id = token_order_master.domainid');
        $this->db->WHERE('token_order_master.id', $orderId);
        $this->db->WHERE('domainmaster.vendorid', $userId);
        return $this->db->get('token_order_master')->row();
    }

    function checkOrderStatus($orderId)
    {
        $this->db->SELECT('iscompleted');
        $this->db->WHERE('id', $orderId);
        return $this->db->get('token_order_master')->row();
    }

    function getOrderedUserDetails($orderId)
    {
        $this->db->SELECT('token_order_master.fname, token_order_master.lname, token_order_master.email, domainmaster.domainname');
        $this->db->JOIN('domainmaster', 'domainmaster.id = token_order_master.domainid');
        $this->db->WHERE('token_order_master.id', $orderId);
        return $this->db->get('token_order_master')->row();
    }

    function addStatusLog($orderId, $status, $domainId, $domainName)
    {
        $this->db->INSERT('orderstatusmaster', array('orderid' => $orderId, 'status' => $status, 'domainid' => $domainId, 'domainname' => $domainName));
        return $this->db->insert_id();
    }

    function fetchOrderLog($orderId)
    {
        return $this->db->SELECT('domainname, status, createdatetime')->WHERE('orderid', $orderId)->get('orderstatusmaster')->result();
    }

    function domainMasterDataCount()
    {
        return $this->db->WHERE('role != ', 1)->get('domainmaster')->num_rows();
    }

    function getDomainNames()
    {
        return $this->db->SELECT('id, domainname')->WHERE('role !=', 1)->GROUP_BY('id')->get('domainmaster')->result();
    }

    function getTableFieldsCount($tableName, $conditions = [])
    {
        if (!empty($conditions)) {
            $this->db->where($conditions);
        }
        return $this->db->get($tableName)->num_rows();
    }

    function getVendorDomainNames($domainId)
    {
        return $this->db->SELECT('id, domainname')->WHERE('vendorid', $domainId)->OR_WHERE('id', $domainId)->get('domainmaster')->result();
    }

    function getOrderFieldsCount($orderId)
    {
        return $this->db->WHERE('orderid', $orderId)->get('cartmaster')->num_rows();
    }

    function validateOrderAccess($orderId, $domainId)
    {
        $this->db->JOIN('domainmaster', 'domainmaster.id = token_order_master.domainid');
        $this->db->WHERE('token_order_master.id', $orderId);
        $this->db->WHERE('token_order_master.domainid', $domainId);
        $this->db->OR_WHERE('domainmaster.vendorid', $domainId);
        return $this->db->get('token_order_master')->num_rows();
    }

    function product_gallery_count($productId)
    {
        return $this->db->WHERE('productid', $productId)->get('productgallary')->num_rows();
    }

    function getDomainProductCount($domainId)
    {
        return $this->db->WHERE('domainid', $domainId)->get('domaindata')->num_rows();
    }

    function get_currency_type($domainId)
    {
        return $this->db->SELECT('currency')->WHERE('id', $domainId)->get('domainmaster')->row();
    }

    function get_data_price($domainId, $productId)
    {
        return $this->db->SELECT('price, sellingprice, opr_str, markup, margin, dataid')->WHERE('domainid', $domainId)->WHERE('productid', $productId)->get('domaindata')->row();
    }

    function update_domaindata_price($dataId, $updData)
    {
        return $this->db->WHERE('dataid', $dataId)->UPDATE('domaindata', $updData);
    }

    function fetch_entire_domain_data($domain_id, $limit, $offset, $page_params)
    {
        $search_qr = trim($page_params->s);
		$this->db->select("pm.id, pm.ringtype, pm.diamondshape, pm.diamondspread, pm.diamondtype, pm.diamondquality, pm.stylenumber, pm.customerSKU, pm.Perstonewtinfraction, pm.size, pm.LeadTime, pm.metal, dt.metalwt, dt.noofstones, dt.caratwt, dt.metalrate, dt.metalcost, dt.alloy, dt.totalmetal, dt.diamondrate, dt.diamondcost, dt.CFP, dt.setting, dt.rhodium, dt.MODcharges, dt.totallabour, dt.cost, dt.duty, dt.unitcost, dt.forex, dt.price, dt.markup, dt.margin, dt.opr_str, dt.sellingprice");
		$this->db->join('domaindata dt', 'dt.productid=pm.id');

		if(!empty($search_qr)) {
			$this->db->group_start();
			$this->db->like('pm.id', $search_qr);
			$this->db->or_like('pm.ringtype', $search_qr);
			$this->db->or_like('pm.diamondshape', $search_qr);
			$this->db->or_like('pm.diamondspread', $search_qr);
			$this->db->or_like('pm.diamondtype', $search_qr);
			$this->db->or_like('pm.diamondquality', $search_qr);
			$this->db->or_like('pm.stylenumber', $search_qr);
			$this->db->or_like('pm.customerSKU', $search_qr);
			$this->db->or_like('pm.Perstonewtinfraction', $search_qr);
			$this->db->or_like('pm.size', $search_qr);
			$this->db->or_like('pm.LeadTime', $search_qr);
			$this->db->or_like('pm.metal', $search_qr);
			$this->db->or_like('dt.metalwt', $search_qr);
			$this->db->or_like('dt.noofstones', $search_qr);
			$this->db->or_like('dt.caratwt', $search_qr);
			$this->db->or_like('dt.metalrate', $search_qr);
			$this->db->or_like('dt.metalcost', $search_qr);
			$this->db->or_like('dt.alloy', $search_qr);
			$this->db->or_like('dt.totalmetal', $search_qr);
			$this->db->or_like('dt.diamondrate', $search_qr);
			$this->db->or_like('dt.diamondcost', $search_qr);
			$this->db->or_like('dt.CFP', $search_qr);
			$this->db->or_like('dt.setting', $search_qr);
			$this->db->or_like('dt.rhodium', $search_qr);
			$this->db->or_like('dt.MODcharges', $search_qr);
			$this->db->or_like('dt.totallabour', $search_qr);
			$this->db->or_like('dt.cost', $search_qr);
			$this->db->or_like('dt.duty', $search_qr);
			$this->db->or_like('dt.unitcost', $search_qr);
			$this->db->or_like('dt.forex', $search_qr);
			$this->db->or_like('dt.price', $search_qr);
			$this->db->or_like('dt.markup', $search_qr);
			$this->db->or_like('dt.margin', $search_qr);
			$this->db->or_like('dt.opr_str', $search_qr);
			$this->db->or_like('dt.sellingprice', $search_qr);
			$this->db->group_end();
		}
		else if(!empty($page_params)) {
		    $this->db->group_start();
		    if (!empty(trim($page_params->shape))) $this->db->where('pm.diamondshape', trim($page_params->shape));
		    if (!empty(trim($page_params->spread))) $this->db->where('pm.diamondspread', trim($page_params->spread));
		    if (!empty(trim($page_params->type))) $this->db->where('pm.diamondtype', trim($page_params->type));
		    if (!empty(trim($page_params->quality))) $this->db->where('pm.diamondquality', str_replace('-', '/', trim($page_params->quality)));
		    if (!empty(trim($page_params->weight))) $this->db->where('pm.Perstonewtinfraction', str_replace('-', '/', trim($page_params->weight)));
		    if (!empty(trim($page_params->metal))) $this->db->where('pm.metal', trim($page_params->metal));
		    if (!empty(trim($page_params->size))) $this->db->where('pm.size', trim($page_params->size));
		    $this->db->group_end();
		}
		
        $this->db->where('dt.domainid', $domain_id);
		return $this->db->limit($limit, $offset)->get('productmaster pm')->result();
    }

    function bulk_upd_domain_data_prices($domain_id, $product_id, $upd_data)
    {
        return $this->db->WHERE('domainid', $domain_id)->WHERE('productid', $product_id)->UPDATE('domaindata', $upd_data);
    }

    function fetch_all_master_products($limit, $offset, $page_params)
    {
		$search_qr = trim($page_params->s);
		$this->db->select("pm.id, pm.ringtype, pm.diamondshape, pm.diamondspread, pm.diamondtype, pm.diamondquality, pm.stylenumber, pm.customerSKU, pm.Perstonewtinfraction, pm.size, pm.LeadTime, pm.metal, pm.metalwt, pm.noofstones, pm.perstonewt, pm.caratwt, pm.metalrate, pm.metalcost, pm.alloy, pm.totalmetal, pm.diamondrate, pm.diamondcost, pm.CFP, pm.setting, pm.rhodium, pm.MODcharges, pm.totallabour, pm.cost, pm.duty, pm.unitcost");

		if(!empty($search_qr)) {
			$this->db->group_start();
			$this->db->like('id', $search_qr);
			$this->db->or_like('ringtype', $search_qr);
			$this->db->or_like('diamondshape', $search_qr);
			$this->db->or_like('diamondspread', $search_qr);
			$this->db->or_like('diamondtype', $search_qr);
			$this->db->or_like('diamondquality', $search_qr);
			$this->db->or_like('stylenumber', $search_qr);
			$this->db->or_like('customerSKU', $search_qr);
			$this->db->or_like('Perstonewtinfraction', $search_qr);
			$this->db->or_like('size', $search_qr);
			$this->db->or_like('LeadTime', $search_qr);
			$this->db->or_like('metal', $search_qr);
			$this->db->or_like('metalwt', $search_qr);
			$this->db->or_like('noofstones', $search_qr);
			$this->db->or_like('perstonewt', $search_qr);
			$this->db->or_like('caratwt', $search_qr);
			$this->db->or_like('metalrate', $search_qr);
			$this->db->or_like('metalcost', $search_qr);
			$this->db->or_like('alloy', $search_qr);
			$this->db->or_like('totalmetal', $search_qr);
			$this->db->or_like('diamondrate', $search_qr);
			$this->db->or_like('diamondcost', $search_qr);
			$this->db->or_like('CFP', $search_qr);
			$this->db->or_like('setting', $search_qr);
			$this->db->or_like('rhodium', $search_qr);
			$this->db->or_like('MODcharges', $search_qr);
			$this->db->or_like('totallabour', $search_qr);
			$this->db->or_like('cost', $search_qr);
			$this->db->or_like('duty', $search_qr);
			$this->db->or_like('unitcost', $search_qr);
			$this->db->group_end();
		}
		else if(!empty($page_params)) {
		    $this->db->group_start();
		    if (!empty(trim($page_params->shape))) $this->db->where('diamondshape', trim($page_params->shape));
		    if (!empty(trim($page_params->spread))) $this->db->where('diamondspread', trim($page_params->spread));
		    if (!empty(trim($page_params->type))) $this->db->where('diamondtype', trim($page_params->type));
		    if (!empty(trim($page_params->quality))) $this->db->where('diamondquality', str_replace('-', '/', trim($page_params->quality)));
		    if (!empty(trim($page_params->weight))) $this->db->where('Perstonewtinfraction', str_replace('-', '/', trim($page_params->weight)));
		    if (!empty(trim($page_params->metal))) $this->db->where('metal', trim($page_params->metal));
		    if (!empty(trim($page_params->size))) $this->db->where('size', trim($page_params->size));
		    $this->db->group_end();
		}

		return $this->db->limit($limit, $offset)->get('productmaster pm')->result();
// 		return $this->db->last_query();
    }

    function get_domain_data($domain_id)
    {
        return $this->db->SELECT('id')->WHERE('vendorid', $domain_id)->get('domainmaster');
    }

    function prm_delete_domain_products($domains_selection_clause, $product_selection_clause)
    {
        return $this->db->query("DELETE FROM domaindata WHERE {$domains_selection_clause} AND {$product_selection_clause}") ? 'success' : 'Something went wrong! Please try again!!';
    }


    // bulk operations
    function insert_bulk_main_data($products_data)
    {
        return $this->db->insert('productmaster', $products_data) ? 'success' : 'Something went wrong while inserting!';
    }

    function check_product_availability($product_id)
    {
        return $this->db->WHERE('id', $product_id)->get('productmaster')->num_rows();
    }

    function update_bulk_main_data($product_id, $product_data)
    {
        return $this->db->WHERE('id', $product_id)->UPDATE('productmaster', $product_data);
    }

    function get_single_data_using_id($id, $tableName)
    {
        return $this->db->where('id', $id)->get($tableName)->row();
    }

    function insert_media($media_ins_data)
    {
        $this->db->insert('product_gallery', $media_ins_data);
        return $this->db->insert_id();
    }

    function get_product_gallery($metal_color, $media_type, $status, $per_page_count, $offset)
    {
        if (!empty($metal_color)) $this->db->WHERE('metal_color', $metal_color);

        if (!empty($media_type)) $this->db->WHERE('media_type', $media_type);

        if (!empty($status)) {
            $status = ($status == 'active') ? 1 : 0;
            $this->db->WHERE('status', $status);
        }

        $this->db->ORDER_BY('id', 'DESC');
        $this->db->limit($per_page_count, $offset);
        return $this->db->get('product_gallery')->result();
    }

    function get_searched_gallery($searched_value, $per_page_count, $offset)
    {
        if (!empty($searched_value)) {
            $this->db->OR_LIKE('style_number', $searched_value);
            $this->db->OR_LIKE('diamond_shape', $searched_value);
            $this->db->OR_LIKE('diamond_spread', $searched_value);
            $this->db->OR_LIKE('carat_weight', $searched_value);
            $this->db->OR_LIKE('metal_color', $searched_value);
            $this->db->OR_LIKE('media_type', $searched_value);
            $this->db->OR_LIKE('sequence', $searched_value);
        }

        $this->db->ORDER_BY('id', 'DESC');
        $this->db->limit($per_page_count, $offset);
        return $this->db->get('product_gallery')->result();
    }

    function update_status($table_name, $element_id, $status, $col_name)
    {
        return $this->db->where('id', $element_id)->update($table_name, [$col_name => $status]) ? 'success' : 'Something went wrong!';
    }

    function delete_element($element_id, $table_name)
    {
        return $this->db->where('id', $element_id)->delete($table_name) ? 'success' : 'Something went wrong!';
    }

    function update_element($element_id, $table_name, $col_name, $value)
    {
        return $this->db->where('id', $element_id)->update($table_name, [$col_name => $value]) ? 'success' : 'Something went wrong!';
    }

    function productmaster_product_availabilty($product_details)
    {
        return $this->db->where($product_details)->get('productmaster')->row();
    }

    function add_rejected_order_log($data)
    {
        return $this->db->insert('rejected_orders_log', $data);
    }

    function get_vendor_details($vendor_id)
    {
        return $this->db->where('id', $vendor_id)->get('domainmaster')->row();
    }

    function edit_vendor_settings($vendor_id, $edit_data)
    {
        return $this->db->where('id', $vendor_id)->update('domainmaster', $edit_data) ? true : false;
    }

    function get_vendor_products($vendor_id, $metal_type)
    {
        $this->db->select('pt.*, dt.dataid, dt.price as dt_price, dt.markup, dt.margin, dt.opr_str, dt.sellingprice');
        $this->db->join('domaindata dt', 'dt.productid=pt.id');
        $metal_lb = $metal_type == 'platinum' ? 'pt.metal =' : 'pt.metal <>';
        $this->db->where(['domainid' => $vendor_id, $metal_lb => 'platinum']);
        return $this->db->get('productmaster pt')->result();
    }

    function update_vendor_gold_base($update_data_arr, $conditions)
    {
        return $this->db->where($conditions)->update('domaindata', $update_data_arr);
    }

    /* Products total rows */
    function fetch_searched_vendor_products_count($domainId, $searchedVal)
    {
        $this->db->WHERE('id', $domainId);
        if ($this->db->get('domainmaster')->num_rows() > 0) {
            if (!empty($searchedVal)) {
                $searchedQuery = "
                    AND (productmaster.ringtype LIKE '%{$searchedVal}%' OR productmaster.diamondshape LIKE '%{$searchedVal}%' OR productmaster.diamondspread LIKE '%{$searchedVal}%' OR productmaster.diamondtype LIKE '%{$searchedVal}%' OR productmaster.diamondquality LIKE '%{$searchedVal}%' OR productmaster.stylenumber LIKE '%{$searchedVal}%' OR productmaster.customerSKU LIKE '%{$searchedVal}%' OR productmaster.Perstonewtinfraction LIKE '%{$searchedVal}%' OR productmaster.size LIKE '%{$searchedVal}%' OR productmaster.LeadTime LIKE '%{$searchedVal}%' OR productmaster.metal LIKE '%{$searchedVal}%' OR productmaster.metalwt LIKE '%{$searchedVal}%' OR productmaster.noofstones LIKE '%{$searchedVal}%' OR productmaster.perstonewt LIKE '%{$searchedVal}%' OR productmaster.caratwt LIKE '%{$searchedVal}%' OR productmaster.metalrate LIKE '%{$searchedVal}%' OR productmaster.metalcost LIKE '%{$searchedVal}%' OR productmaster.alloy LIKE '%{$searchedVal}%' OR productmaster.totalmetal LIKE '%{$searchedVal}%' OR productmaster.diamondrate LIKE '%{$searchedVal}%' OR productmaster.diamondcost LIKE '%{$searchedVal}%' OR productmaster.CFP LIKE '%{$searchedVal}%' OR productmaster.setting LIKE '%{$searchedVal}%' OR productmaster.rhodium LIKE '%{$searchedVal}%' OR productmaster.MODcharges LIKE '%{$searchedVal}%' OR productmaster.totallabour LIKE '%{$searchedVal}%' OR productmaster.cost LIKE '%{$searchedVal}%' OR productmaster.duty LIKE '%{$searchedVal}%' OR domaindata.price LIKE '%{$searchedVal}%')
                ";
            }

            $query = "
                SELECT productmaster.id, domaindata.sellingprice AS price
                FROM productmaster 
                JOIN domaindata ON productmaster.id = domaindata.productid
                WHERE (domaindata.domainid={$domainId})
                {$searchedQuery}
            ";

            return $this->db->query($query)->result();
        }
        return null;
    }

    function fetch_vendor_products_count($domainId, $ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal)
    {
        $this->db->WHERE('id', $domainId);
        if ($this->db->get('domainmaster')->num_rows() > 0) {
            $this->db->SELECT('productmaster.id, domaindata.sellingprice AS price');
            $this->db->FROM('productmaster');
            $this->db->JOIN('domaindata', 'productmaster.id = domaindata.productid');
            $this->db->WHERE('domaindata.domainid', $domainId);
            if (!empty($ringType)) $this->db->WHERE('productmaster.ringtype', $ringType);
            if (!empty($shape)) $this->db->WHERE('productmaster.diamondshape', $shape);
            if (!empty($spread)) $this->db->WHERE('productmaster.diamondspread', $spread);
            if (!empty($type)) $this->db->WHERE('productmaster.diamondtype', $type);
            if (!empty($quality)) $this->db->WHERE('productmaster.diamondquality', $quality);
            if (!empty($fractionWeight)) $this->db->WHERE('productmaster.Perstonewtinfraction', $fractionWeight);
            if (!empty($size)) $this->db->WHERE('productmaster.size', $size);
            if (!empty($metal)) $this->db->WHERE('productmaster.metal', $metal);
            return $this->db->get()->result();
        }
        return 0;
    }

    function fetch_searched_admin_products_count($searchedVal)
    {
        if (!empty($searchedVal)) {
            $searchedQuery = "
                    (productmaster.ringtype LIKE '%{$searchedVal}%' OR productmaster.diamondshape LIKE '%{$searchedVal}%' OR productmaster.diamondspread LIKE '%{$searchedVal}%' OR productmaster.diamondtype LIKE '%{$searchedVal}%' OR productmaster.diamondquality LIKE '%{$searchedVal}%' OR productmaster.stylenumber LIKE '%{$searchedVal}%' OR productmaster.customerSKU LIKE '%{$searchedVal}%' OR productmaster.Perstonewtinfraction LIKE '%{$searchedVal}%' OR productmaster.size LIKE '%{$searchedVal}%' OR productmaster.LeadTime LIKE '%{$searchedVal}%' OR productmaster.metal LIKE '%{$searchedVal}%' OR productmaster.metalwt LIKE '%{$searchedVal}%' OR productmaster.noofstones LIKE '%{$searchedVal}%' OR productmaster.perstonewt LIKE '%{$searchedVal}%' OR productmaster.caratwt LIKE '%{$searchedVal}%' OR productmaster.metalrate LIKE '%{$searchedVal}%' OR productmaster.metalcost LIKE '%{$searchedVal}%' OR productmaster.alloy LIKE '%{$searchedVal}%' OR productmaster.totalmetal LIKE '%{$searchedVal}%' OR productmaster.diamondrate LIKE '%{$searchedVal}%' OR productmaster.diamondcost LIKE '%{$searchedVal}%' OR productmaster.CFP LIKE '%{$searchedVal}%' OR productmaster.setting LIKE '%{$searchedVal}%' OR productmaster.rhodium LIKE '%{$searchedVal}%' OR productmaster.MODcharges LIKE '%{$searchedVal}%' OR productmaster.totallabour LIKE '%{$searchedVal}%' OR productmaster.cost LIKE '%{$searchedVal}%' OR productmaster.duty LIKE '%{$searchedVal}%' OR productmaster.unitcost LIKE '%{$searchedVal}%')
                ";
        }

        $query = "
                SELECT productmaster.id, productmaster.unitcost as price
                FROM productmaster 
                WHERE {$searchedQuery}
            ";

        return $this->db->query($query)->result();
    }

    function fetch_admin_products_count($ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal)
    {
        $this->db->SELECT('pm.id, pm.unitcost AS price');
        if (!empty($ringType)) $this->db->WHERE('pm.ringtype', $ringType);
        if (!empty($shape)) $this->db->WHERE('pm.diamondshape', $shape);
        if (!empty($spread)) $this->db->WHERE('pm.diamondspread', $spread);
        if (!empty($type)) $this->db->WHERE('pm.diamondtype', $type);
        if (!empty($quality)) $this->db->WHERE('pm.diamondquality', $quality);
        if (!empty($fractionWeight)) $this->db->WHERE('pm.Perstonewtinfraction', $fractionWeight);
        if (!empty($size)) $this->db->WHERE('pm.size', $size);
        if (!empty($metal)) $this->db->WHERE('pm.metal', $metal);
        return $this->db->get('productmaster pm')->result();
    }
}
