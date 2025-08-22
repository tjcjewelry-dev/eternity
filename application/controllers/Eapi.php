<?php

error_reporting(0);

class Eapi extends CI_Controller
{

    private $DOMAIN_PATTERN = '/^www.|^\/+|\/.*/i';
    private $products_limit = 30;
    private $REGEX_CHARS = '/^[a-zA-Z]+$/';
    private $REGEX_INT = '/^\d+$/';

    function __construct()
    {
        parent::__construct();
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST");
        header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
        $this->load->model('Eapi_mod'); // load our model for our main api
        $this->load->library('RateLimiter', ['max_requests' => 45, 'time_window' => 20]); // load the limiter library
    }

    /* Utility functions started */
    private function limit_rate() {
        $client_ip = $this->input->ip_address();
        
        if (!$this->ratelimiter->check_rate_limit($client_ip)) {
            $this->basic_json_output(429, [ 'msg' => 'Rate limit exceeded. Please try again later.' ]);
            exit;
        }

        return true;
    }

    function decode_domain_name($encoded_domain_name)
    {
        return trim(preg_replace('/_-_/', '/', $encoded_domain_name));
    }

    function validate_using_regex($pattern, $subject)
    {
        return preg_match($pattern, $subject);
    }

    private function normal_variable_sanitization($str)
    {
        return trim(filter_var($str, FILTER_SANITIZE_SPECIAL_CHARS));
    }

    private function basic_json_output($status, $data)
    {
        return $this->output->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }

    private function set_request_method($method)
    {
        if ($_SERVER['REQUEST_METHOD'] != strtoupper($method)) {
            return $this->basic_json_output(404, ['msg' => 'No Url Found']);
        }

        return 'success';
    }

    private function recommend_checks($domain_id, $domain_name)
    {
        $domain_id = trim($this->normal_variable_sanitization($domain_id));
        $domain_name = trim($this->normal_variable_sanitization($domain_name));

        if (empty($domain_id)) {
            echo 'Vendor token ended!';
            exit(0);
        }

        $domain_reg_name = preg_replace($this->DOMAIN_PATTERN, '', $domain_name);
        $client_domain = preg_replace($this->DOMAIN_PATTERN, '', parse_url($_SERVER['HTTP_REFERER'])['host']);
        
        // if ($client_domain != $domain_reg_name && $client_domain != 'tjceternity.com') {
        //     return $this->basic_json_output(401, [ 'msg' => "Domain name doesn't authenticate!" ]);
        // }

        $is_domain_have_products = $this->Eapi_mod->check_if_domain_have_products($domain_id);

        if (empty($is_domain_have_products) || $is_domain_have_products <= 0) {
            return $this->basic_json_output(404, ['msg' => 'Products are not allocated to your domain!']);
        }

        return 'success';
    }

    private function main_checks($domain_id, $domain_name, $request_method)
    {
        $domain_name = $this->decode_domain_name($domain_name);
        $request_method_response = $this->set_request_method($request_method);
        if ($request_method_response != 'success') return $request_method_response;

        $recommend_checks_response = $this->recommend_checks($domain_id, $domain_name);
        if ($recommend_checks_response != 'success') return $recommend_checks_response;

        return 'valid';
    }

    private function generate_unique_token($domain_id, $domain_name)
    {
        return bin2hex(random_bytes(16) . $domain_id . $domain_name);
    }
    
    private function send_mail_through_curl($url, $post_fields) {
        $ch = curl_init($url);
		$payload = json_encode(["data" => $post_fields]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$result = curl_exec($ch);
		curl_close($ch);
		return $result;
    }
    
    private function sendMail($subject, $msg, $to)
	{ 
	    /*
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: ecom@tjceternity.com" . "\r\n";
        $headers .= 'Bcc: pashtesahil2183@gmail.com,techie04@outlook.com' . "\r\n";
        // $headers .= 'Bcc: pashtesahil2183@gmail.com,s.kukadia@tjc.me,ecom@tjc.me,j.gajera@tjc.me' . "\r\n";
        // $headers .= 'Cc: s.kukadia@tjc.me, ecom@tjc.me' . "\r\n";

        if(mail($to, $subject, $msg, $headers)) {
            return 'success';
        } 

        return 'Mail not sent!';
        */
        return $this->send_mail_through_curl("http://coredevelopers.co.in/tjcapi/tjceternity.php", [ "subject" => $subject, "msg" => $msg, "to" => $to ]);
	}
    /* Utility functions ended */

    /* api links started */
    function validate() {
        $this->limit_rate();
        $domain_name = $this->normal_variable_sanitization(trim($this->input->get('dname', true)));
        $domain_key = preg_replace('/\s/', '+', $this->normal_variable_sanitization(trim($this->input->gvet('dkey', true))));

        if (empty($domain_name) || empty($domain_key)) {
            return $this->basic_json_output(401, ['msg' => 'Credentials Required!']);
        }

        $domain_reg_name = preg_replace($this->DOMAIN_PATTERN, '', $domain_name);
        $client_domain = preg_replace($this->DOMAIN_PATTERN, '', parse_url($_SERVER['HTTP_REFERER'])['host']);

        // if ($client_domain != $domain_reg_name && $client_domain != 'tjceternity.com') {
        //     return $this->basic_json_output(401, [ 'msg' => "Domain name doesn't authenticate!" ]);
        // }

        $validation_response = $this->Eapi_mod->validate_domain_credentials($domain_name, $domain_key);

        if (empty($validation_response)) {
            return $this->basic_json_output(401, ['msg' => "The provided domain credentials are invalid!"]);
        }

        $is_domain_have_products = $this->Eapi_mod->check_if_domain_have_products($validation_response->id);
        if (empty($is_domain_have_products) || $is_domain_have_products <= 0) {
            return $this->basic_json_output(404, ['msg' => 'Products are not allocated to your domain!']);
        }

        return $this->basic_json_output(200, ['vendorData' => ['domainId' => trim($validation_response->id), 'domainUsername' => trim($validation_response->username), 'currency' => trim($validation_response->currency), 'webcolor' => trim($validation_response->webcolor)]]);
    }

    function shapes($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $type = strtolower($this->normal_variable_sanitization(trim($this->input->get('type', true))));
        if (empty($type)) {
            $data['shapes']['all'] = $this->Eapi_mod->get_all_shapes(); // get all shapes from our db
            $available_shapes = $this->Eapi_mod->fetch_available_shapes_for_user($domain_id); // fetch all the available shapes present for the vendor
            $data['shapes']['default'] = $available_shapes[0]; // take the first available diamond shape as the default shape
            $data['shapes']['available'] = $available_shapes;
            return $this->basic_json_output(200, $data);
        } else {
            if ($type == 'all') {
                $data['shapes']['all'] = $this->Eapi_mod->get_all_shapes();
            } else if ($type == 'available') {
                $data['shapes']['available'] = $this->Eapi_mod->fetch_available_shapes_for_user($domain_id);
            } else {
                return $this->basic_json_output(200, ['shapes' => null]);
            }
            return $this->basic_json_output(200, $data);
        }
    }

    function spreads($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $type = strtolower($this->normal_variable_sanitization(trim($this->input->get('type', true))));
        $shape = $this->normal_variable_sanitization(trim($this->input->get('shape', true)));

        if (!empty($shape)) {
            $data['spreads']['all'] = $this->Eapi_mod->fetch_diamond_spreads_as_per_shape($domain_id, $shape);
        } else if (!empty($type)) {
            if ($type == 'all') {
                $data['spreads']['all'] = $this->Eapi_mod->fetch_all_diamond_spreads();
            } else if ($type == 'available') {
                $data['spreads']['available'] = $this->Eapi_mod->fetch_available_diamond_spreads($domain_id);
            } else {
                $data['spreads'] = null;
            }
        } else {
            $data['spreads']['all'] = $this->Eapi_mod->fetch_all_diamond_spreads();
            $data['spreads']['available'] = $this->Eapi_mod->fetch_available_diamond_spreads($domain_id);
        }

        $this->basic_json_output(200, $data);
    }

    function carat_weights($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $type = strtolower($this->normal_variable_sanitization(trim($this->input->get('type', true))));
        $shape = $this->normal_variable_sanitization(trim($this->input->get('shape', true)));

        if (!empty($shape)) {
            $data['caratweights']['all'] = $this->Eapi_mod->fetch_carat_weights_as_per_shape($domain_id, $shape);
        } else if (!empty($type)) {
            if ($type == 'all') {
                $data['caratweights']['all'] = $this->Eapi_mod->fetch_all_carat_weights();
            } else if ($type == 'available') {
                $data['caratweights']['available'] = $this->Eapi_mod->fetch_available_carat_weights($domain_id);
            } else {
                $data['caratweights'] = null;
            }
        } else {
            $data['caratweights']['all'] = $this->Eapi_mod->fetch_all_carat_weights();
            $data['caratweights']['available'] = $this->Eapi_mod->fetch_available_carat_weights($domain_id);
        }

        $this->basic_json_output(200, $data);
    }

    function diamond_types($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['diamondtypes']['all'] = $this->Eapi_mod->fetch_diamond_types();
        $this->basic_json_output(200, $data);
    }

    function diamond_qualities($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $type = strtolower($this->normal_variable_sanitization(trim($this->input->get('type', true))));

        if (empty($type)) {
            $data['diamondqualities']['all'] = $this->Eapi_mod->fetch_all_diamond_qualities(); // get all shapes from our db
            $data['diamondqualities']['available'] = $this->Eapi_mod->fetch_available_diamond_qualities($domain_id);;
            return $this->basic_json_output(200, $data);
        } else {
            if ($type == 'all') {
                $data['diamondqualities']['all'] = $this->Eapi_mod->fetch_all_diamond_qualities();
            } else if ($type == 'available') {
                $data['diamondqualities']['available'] = $this->Eapi_mod->fetch_available_diamond_qualities($domain_id);
            } else {
                return $this->basic_json_output(200, ['diamondqualities' => null]);
            }
            return $this->basic_json_output(200, $data);
        }
    }

    function metals($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $type = strtolower($this->normal_variable_sanitization(trim($this->input->get('type', true))));

        if (empty($type)) {
            $data['metals']['all'] = $this->Eapi_mod->fetch_metal_karats(); // get all shapes from our db
            $data['metals']['available'] = $this->Eapi_mod->fetch_available_metal_karats($domain_id);
            return $this->basic_json_output(200, $data);
        } else {
            if ($type == 'all') {
                $data['metals']['all'] = $this->Eapi_mod->fetch_metal_karats();
            } else if ($type == 'available') {
                $data['metals']['available'] = $this->Eapi_mod->fetch_available_metal_karats($domain_id);
            } else {
                return $this->basic_json_output(200, ['metals' => null]);
            }
            return $this->basic_json_output(200, $data);
        }
    }

    function metal_colors($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['metalcolors']['all'] = $this->Eapi_mod->fetch_metal_colors();
        return $this->basic_json_output(200, $data);
    }

    function ring_sizes($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $type = strtolower($this->normal_variable_sanitization(trim($this->input->get('type', true))));
        $shape = $this->normal_variable_sanitization(trim($this->input->get('shape', true)));

        if (!empty($shape)) {
            $data['ringsizes']['all'] = $this->Eapi_mod->fetch_ring_sizes_as_per_shape($domain_id, $shape);
        } else if (!empty($type)) {
            if ($type == 'all') {
                $data['ringsizes']['all'] = $this->Eapi_mod->fetch_ring_sizes();
            } else if ($type == 'available') {
                $data['ringsizes']['available'] = $this->Eapi_mod->fetch_available_ring_sizes($domain_id);
            } else {
                $data['ringsizes'] = null;
            }
        } else {
            $data['ringsizes']['all'] = $this->Eapi_mod->fetch_ring_sizes();
            $data['ringsizes']['available'] = $this->Eapi_mod->fetch_available_ring_sizes($domain_id);
        }

        $this->basic_json_output(200, $data);
    }

    function products($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $fetching_type = strtolower($this->normal_variable_sanitization(trim($this->uri->segment(5))));

        if ($fetching_type == 'list') {
            $offset = strtolower($this->normal_variable_sanitization(trim($this->input->get('page', true))));
            $offset = (empty($offset) || $offset < 0) ? 0 : ($offset - 1) * $this->products_limit;

            $order = strtolower($this->normal_variable_sanitization(trim($this->input->get('order', true))));
            $order = (empty($order) || $order == 'asc') ? 'ASC' : 'DESC';

            $shape = $this->normal_variable_sanitization(trim($this->input->get('shape', true)));
            $spread = $this->normal_variable_sanitization(trim($this->input->get('spread', true)));
            $carat = $this->normal_variable_sanitization(trim($this->input->get('carat', true)));
            $dtype = $this->normal_variable_sanitization(trim($this->input->get('dtype', true)));
            $dquality = $this->normal_variable_sanitization(trim($this->input->get('dquality', true)));
            $metal = $this->normal_variable_sanitization(trim($this->input->get('metal', true)));

            $filters = [];

            if (!empty($shape)) $filters['diamondshape'] = $shape;
            if (!empty($spread)) $filters['diamondspread'] = $spread;
            if (!empty($carat)) $filters['Perstonewtinfraction'] = $carat;
            if (!empty($dtype)) $filters['diamondtype'] = $dtype;
            if (!empty($dquality)) $filters['diamondquality'] = $dquality;
            if (!empty($metal)) $filters['metal'] = $metal;

            $products = $this->Eapi_mod->fetch_available_products($domain_id, $this->products_limit, $offset, $order, $filters);

            foreach ($products as $product) {
                $product->gallery = $this->Eapi_mod->fetch_available_product_gallery($product->stylenumber, $product->diamondshape, $product->diamondspread, $product->Perstonewtinfraction);
            }

            $data['products'] = $products;
            return $this->basic_json_output(200, $data);
        } else if ($fetching_type == 'main') {
            $shape = $this->normal_variable_sanitization(trim($this->input->get('shape', true)));
            $spread = $this->normal_variable_sanitization(trim($this->input->get('spread', true)));
            $carat = $this->normal_variable_sanitization(trim($this->input->get('carat', true)));
            $dtype = $this->normal_variable_sanitization(trim($this->input->get('dtype', true)));
            $dquality = $this->normal_variable_sanitization(trim($this->input->get('dquality', true)));
            $metal = $this->normal_variable_sanitization(trim($this->input->get('metal', true)));
            $mcolor = $this->normal_variable_sanitization($this->input->get('mcolor', true));
            $rsize = $this->normal_variable_sanitization($this->input->get('rsize', true));

            $ring_size_type = preg_match('/eu/i', $rsize) ? 'eu' : 'usd';

            if (empty($shape) || empty($dtype) || empty($dquality) || empty($metal) || empty($mcolor) || empty($rsize) || empty($spread) || empty($carat)) return $this->basic_json_output(401, ['msg' => 'Required data is absent!']);

            $product_data = $this->Eapi_mod->fetch_api_main_product($shape, $dtype, $dquality, $metal, $rsize, $spread, $carat, $ring_size_type, $domain_id);

            if (!empty($product_data)) {
                $gallery = $this->Eapi_mod->fetch_product_gallery($product_data->stylenumber, $product_data->diamondshape, $product_data->diamondspread, $product_data->Perstonewtinfraction, $mcolor);
                if (!empty($gallery)) $product_data->gallery = $gallery;
            }
            return $this->basic_json_output(200, ['product' => $product_data]);
        } else if ($fetching_type == 'count') {
            $data['products']['count'] = $this->Eapi_mod->fetch_total_products_count($domain_id)->count;
            return $this->basic_json_output(200, $data);
        } else {
            return $this->basic_json_output(400, ['products' => null]);
        }
    }

    function selections($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $fetching_type = strtolower($this->normal_variable_sanitization(trim($this->uri->segment(5))));

        if ($fetching_type == 'default') {
            $data['shapes']['all'] = $this->Eapi_mod->get_all_shapes(); // get all shapes from our db
            $available_shapes = $this->Eapi_mod->fetch_available_shapes_for_user($domain_id); // fetch all the available shapes present for the vendor
            $data['shapes']['default'] = $available_shapes[0]; // take the first available diamond shape as the default shape
            $data['shapes']['available'] = $available_shapes;

            /* Filter as per shape started */
            foreach ($available_shapes as $avl_shape) {
                $diamond_shape = $avl_shape->diamondshape;
                $data['data'][$diamond_shape]['diamondspreads'] = $this->Eapi_mod->fetch_diamond_spreads_as_per_shape($domain_id, $diamond_shape);
                $data['data'][$diamond_shape]['caratweights'] = $this->Eapi_mod->fetch_carat_weights_as_per_shape($domain_id, $diamond_shape);
                $data['data'][$diamond_shape]['karats'] = $this->Eapi_mod->fetch_metal_karat_as_per_shape($domain_id, $diamond_shape);
                $data['data'][$diamond_shape]['ringsizes']['us'] = $this->Eapi_mod->fetch_ring_sizes_as_per_shape($domain_id, $diamond_shape);
                $data['data'][$diamond_shape]['ringsizes']['eu'] = $this->Eapi_mod->fetch_eu_ring_sizes_as_per_shape($domain_id, $diamond_shape);
            }
            /* Filter as per shape ended */

            $data['spreads']['all'] = $this->Eapi_mod->fetch_all_diamond_spreads();
            $data['spreads']['groups'] = $this->Eapi_mod->fetch_all_diamond_spread_groups();

            $data['caratweights']['all'] = $this->Eapi_mod->fetch_all_carat_weights();

            $data['diamondtypes']['all'] = $this->Eapi_mod->fetch_diamond_types();
            $data['diamondqualities']['all'] = $this->Eapi_mod->fetch_all_diamond_qualities();
            $data['diamondqualities']['available'] = $this->Eapi_mod->fetch_available_diamond_qualities($domain_id);

            $data['metalkarats']['all'] = $this->Eapi_mod->fetch_metal_karats();
            $data['metalkarats']['available'] = $this->Eapi_mod->fetch_available_metal_karats($domain_id);

            $data['ringsizes']['all'] = $this->Eapi_mod->fetch_ring_sizes();

            $data['metalcolors']['all'] = $this->Eapi_mod->fetch_metal_colors();
            return $this->basic_json_output(200, $data);
        }

        return $this->basic_json_output(400, [ 'msg' => 'Invalid Path!' ]);
    }

    function order($domain_id, $domain_name) {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if($main_checks_response != 'valid') return $main_checks_response;

        $order_type = strtolower($this->normal_variable_sanitization(trim($this->uri->segment(5))));

        if ($order_type == 'add') {
            $post_data = json_decode(file_get_contents('php://input'));
            $post_data = empty($post_data) ? $this->input->post() : $post_data;

            if(empty($post_data)) return $this->basic_json_output(400, [ 'msg' => 'Please passed the credentials!' ]);

            $data = $post_data->data;
            $data = empty($data) ? $post_data['data'] : $data;

            if(empty($data)) return $this->basic_json_output(400, [ 'msg' => 'Data is absent!' ]);

            $order_data = $data->order;
            $order_data = empty($order_data) ? $data['order'] : $order_data;
            
            $fname = $this->normal_variable_sanitization(trim($order_data->fname));
            $fname = empty($fname) ? $this->normal_variable_sanitization(trim($order_data['fname'])) : $fname;
            
            $lname = $this->normal_variable_sanitization(trim($order_data->lname));
            $lname = empty($lname) ? $this->normal_variable_sanitization(trim($order_data['lname'])) : $lname;
            
            $email = strtolower($this->normal_variable_sanitization(trim($order_data->email)));
            $email = empty($email) ? $this->normal_variable_sanitization(trim($order_data['email'])) : $email;
            
            $contactno = $this->normal_variable_sanitization(trim($order_data->contactno));
            $contactno = empty($contactno) ? $this->normal_variable_sanitization(trim($order_data['contactno'])) : $contactno;
            
            $comment = $this->normal_variable_sanitization(trim($order_data->comment));
            $comment = empty($comment) ? $this->normal_variable_sanitization(trim($order_data['comment'])) : $comment;
            
            $totalprice = $this->normal_variable_sanitization(trim($order_data->totalprice));
            $totalprice = empty($totalprice) ? $this->normal_variable_sanitization(trim($order_data['totalprice'])) : $totalprice;
            
            if(empty($order_data) || empty($fname) || empty($lname) || empty($email) || empty($contactno) || empty($totalprice)) return $this->basic_json_output(400, [ 'msg' => 'Order data is missing!' ]);

            if(!filter_var($email, FILTER_VALIDATE_EMAIL)) return $this->basic_json_output(400, [ 'msg' => 'Invalid email!' ]);

            $products = $data->products;
            $products = empty($products) ? $data['products'] : $products;
            if(empty($products)) return $this->basic_json_output(400, [ 'msg' => 'Products data required!' ]);

            $cart_products_ins_data = [];
            foreach($products as $product) {
                $productid = $product->productid;
                $productid = empty($productid) ? $product['productid'] : $productid;
                
                $mcolor = $product->mcolor;
                $mcolor = empty($mcolor) ? $product['mcolor'] : $mcolor;
                
                $rsize = $product->rsize;
                $rsize = empty($rsize) ? $product['rsize'] : $rsize;
                
                if(empty($productid) || empty($mcolor) || empty($rsize)) return $this->basic_json_output(400, [ 'msg' => 'Parameters missing in one of the products data!' ]);

                // validate the product data
                $ring_size_type = preg_match('/eu/i', $rsize) ? 'eu' : 'usd';
                if(!$this->Eapi_mod->validate_order_product($domain_id, $productid, $rsize, $ring_size_type)) return $this->basic_json_output(400, [ 'msg' => "Product with id - {$productid} is not validate for your domain!" ]);

                array_push($cart_products_ins_data, [ 'productid' => $productid, 'metalcolor' => $mcolor, 'ringsize' => $rsize, 'ip' => $this->input->ip_address() ]);
            }

            $encrypted_email = openssl_encrypt($email, CIPHER_ALGORITHM, ALGORITHM_KEY);
            $encrypted_contact = openssl_encrypt($contactno, CIPHER_ALGORITHM, ALGORITHM_KEY);

            // generate order id
            $curr_order_id = $this->Eapi_mod->generate_order_id([ 'domainid' => $domain_id, 'fname' => $fname, 'lname' => $lname, 'email' => $encrypted_email, 'contactno' => $encrypted_contact, 'comment' => $comment, 'totalprice' => $totalprice, 'isplaced' => 1, 'placed_at' => date('Y-m-d H:i:s'), 'ip' => $this->input->ip_address() ]);

            if(empty($curr_order_id)) return $this->basic_json_output(400, [ 'msg' => 'Order processing goes wrong!' ]);

            $final_ins_data = [];
            foreach($cart_products_ins_data as $cart_ins_data) {
                $cart_ins_data['orderid'] = $curr_order_id;
                array_push($final_ins_data, $cart_ins_data);
            }

            if(!$this->Eapi_mod->insert_order_cart_products($final_ins_data)) return $this->basic_json_output(400, [ 'msg' => 'Order processing goes wrong!' ]);
            
            $order_cart_data = $this->Eapi_mod->fetch_user_orders($curr_order_id, $domain_id);
            $domain_details = $this->Eapi_mod->get_domain_details([ 'id' => $domain_id ]);
            $this->sendUserOrderPlacedMail('Order Placed Successfully!', $domain_name, $email, $order_cart_data);
            $this->sendOrderPlacedRequestToDomain('An Order has been placed on your eternity platform!', $domain_name, $domain_details->receivermail, $fname, $lname, $email, $contactno, $curr_order_id);

            return $this->basic_json_output(201, [ 'status' => 'success', 'orderid' => $curr_order_id ]);
        }

        return $this->basic_json_output(400, [ 'msg' => 'Path not found!' ]);
    }
    /* api links ended */

    /* Get Diamond Spreads functions started */
    function get_all_diamond_spreads($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['allSpreads'] = $this->Eapi_mod->fetch_all_diamond_spreads();
        $this->basic_json_output(200, $data);
    }

    function get_diamond_spreads_filter_by_shape($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $diamond_shape = $this->normal_variable_sanitization($this->input->post("shape"));
        if (empty($diamond_shape)) {
            return $this->basic_json_output(400, ['msg' => 'Diamond Shape required!']);
        }

        $data['spreads'] = $this->Eapi_mod->fetch_diamond_spreads_as_per_shape($domain_id, $diamond_shape);
        return $this->basic_json_output(200, $data);
    }

    function get_available_diamond_spreads($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['availableSpreads'] = $this->Eapi_mod->fetch_available_diamond_spreads($domain_id);
        return $this->basic_json_output(200, $data);
    }
    /* Get Diamond Spreads functions ended */

    /* Get carat weight per stone started */
    function get_all_carat_weights($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['allCaratWeights'] = $this->Eapi_mod->fetch_all_carat_weights();
        $this->basic_json_output(200, $data);
    }

    function get_carat_weights_filter_by_shape($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $diamond_shape = $this->normal_variable_sanitization($this->input->post("shape"));
        if (empty($diamond_shape)) {
            return $this->basic_json_output(400, ['msg' => 'Diamond Shape required!']);
        }

        $data['caratWeights'] = $this->Eapi_mod->fetch_carat_weights_as_per_shape($domain_id, $diamond_shape);
        return $this->basic_json_output(200, $data);
    }

    function get_available_carat_weights($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['availableCaratWeights'] = $this->Eapi_mod->fetch_available_carat_weights($domain_id);
        return $this->basic_json_output(200, $data);
    }
    /* Get carat weight per stone ended */

    /* Get diamond type & quality started */
    function get_diamond_types($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['diamondTypes'] = $this->Eapi_mod->fetch_diamond_types();
        $this->basic_json_output(200, $data);
    }

    function get_all_diamond_qualities($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['diamondQualities'] = $this->Eapi_mod->fetch_all_diamond_qualities();
        $this->basic_json_output(200, $data);
    }

    function get_available_diamond_qualities($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['availableDiamondQualities'] = $this->Eapi_mod->fetch_available_diamond_qualities($domain_id);
        return $this->basic_json_output(200, $data);
    }
    /* Get diamond type & quality ended */

    /* Get metal karat started */
    function get_metal_karats($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['metals'] = $this->Eapi_mod->fetch_metal_karats();
        $this->basic_json_output(200, $data);
    }

    function get_available_metal_karats($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['availableMetals'] = $this->Eapi_mod->fetch_available_metal_karats($domain_id);
        $this->basic_json_output(200, $data);
    }
    /* Get metal karat ended */

    /* Get ring sizes started */
    function get_ring_sizes($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['ring_sizes'] = $this->Eapi_mod->fetch_ring_sizes();
        $this->basic_json_output(200, $data);
    }

    function get_available_ring_sizes($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['available_ring_sizes'] = $this->Eapi_mod->fetch_available_ring_sizes($domain_id);
        $this->basic_json_output(200, $data);
    }

    function get_ring_sizes_filter_by_shape($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $diamond_shape = $this->normal_variable_sanitization($this->input->post("shape"));
        if (empty($diamond_shape)) {
            return $this->basic_json_output(400, ['msg' => 'Diamond Shape required!']);
        }

        $data['ring_sizes'] = $this->Eapi_mod->fetch_ring_sizes_as_per_shape($domain_id, $diamond_shape);
        $this->basic_json_output(200, $data);
    }
    /* Get ring sizes ended */

    /* Get default data started */
    function get_default_data($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $order_id = $this->normal_variable_sanitization($this->input->post('orderid', true));

        /* First Diamond Shapes */
        $data['shapes']['all'] = $this->Eapi_mod->get_all_shapes(); // get all shapes from our db
        $available_shapes = $this->Eapi_mod->fetch_available_shapes_for_user($domain_id); // fetch all the available shapes present for the vendor
        $data['shapes']['default'] = $available_shapes[0]; // take the first available diamond shape as the default shape
        $data['shapes']['available'] = $available_shapes;

        /* Filter as per shape started */
        foreach ($available_shapes as $avl_shape) {
            $diamond_shape = $avl_shape->diamondshape;
            $data['data'][$diamond_shape]['diamondspreads'] = $this->Eapi_mod->fetch_diamond_spreads_as_per_shape($domain_id, $diamond_shape);
            $data['data'][$diamond_shape]['caratweights'] = $this->Eapi_mod->fetch_carat_weights_as_per_shape($domain_id, $diamond_shape);
            $data['data'][$diamond_shape]['karats'] = $this->Eapi_mod->fetch_metal_karat_as_per_shape($domain_id, $diamond_shape);
            $data['data'][$diamond_shape]['ringsizes']['us'] = $this->Eapi_mod->fetch_ring_sizes_as_per_shape($domain_id, $diamond_shape);
            $data['data'][$diamond_shape]['ringsizes']['eu'] = $this->Eapi_mod->fetch_eu_ring_sizes_as_per_shape($domain_id, $diamond_shape);
        }
        /* Filter as per shape ended */

        $data['spreads']['all'] = $this->Eapi_mod->fetch_all_diamond_spreads();
        $data['spreads']['groups'] = $this->Eapi_mod->fetch_all_diamond_spread_groups();

        $data['caratweights']['all'] = $this->Eapi_mod->fetch_all_carat_weights();

        $data['diamondtypes']['all'] = $this->Eapi_mod->fetch_diamond_types();
        $data['diamondqualities']['all'] = $this->Eapi_mod->fetch_all_diamond_qualities();
        $data['diamondqualities']['available'] = $this->Eapi_mod->fetch_available_diamond_qualities($domain_id);

        $data['metalkarats']['all'] = $this->Eapi_mod->fetch_metal_karats();
        $data['metalkarats']['available'] = $this->Eapi_mod->fetch_available_metal_karats($domain_id);

        $data['ringsizes']['all'] = $this->Eapi_mod->fetch_ring_sizes();

        $data['metalcolors']['all'] = $this->Eapi_mod->fetch_metal_colors();

        $data['orderProductsCount'] = $this->Eapi_mod->fetch_user_orders_count($order_id, $domain_id);

        return $this->basic_json_output(200, $data);
    }
    
    function get_default_data_ep($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $order_id = $this->normal_variable_sanitization($this->input->post('orderid', true));

        /* First Diamond Shapes */
        $data['shapes']['all'] = $this->Eapi_mod->get_all_shapes(); // get all shapes from our db
        $available_shapes = $this->Eapi_mod->fetch_available_shapes_for_user($domain_id); // fetch all the available shapes present for the vendor
        $data['shapes']['default'] = $available_shapes[0]; // take the first available diamond shape as the default shape
        $data['shapes']['available'] = $available_shapes;

        /* Filter as per shape started */
        foreach ($available_shapes as $avl_shape) {
            $diamond_shape = $avl_shape->diamondshape;
            $diamond_spreads = $this->Eapi_mod->fetch_diamond_spreads_as_per_shape($domain_id, $diamond_shape);

            foreach ($diamond_spreads as $diamond_spread) { // fetch carat weights based on shape and spread
                $diamond_spread_name = $diamond_spread->diamondspreadname;
                $carat_weights = $this->Eapi_mod->fetch_carat_weights_as_per_shape($domain_id, $diamond_shape, $diamond_spread_name);

                // fetch diamond types based on shape, spread and carat weights
                foreach ($carat_weights as $carat_weight) {
                    $ct_weight = $carat_weight->weight;
                    $diamond_types = $this->Eapi_mod->fetch_diamond_types_con($domain_id, $diamond_shape, $diamond_spread_name, $ct_weight);

                    $carat_weight->diamondtypes = $diamond_types;
                }

                $diamond_spread->caratweights = $carat_weights;
            }

            $data['data'][$diamond_shape]['diamondspreads'] = $diamond_spreads;
        }
        /* Filter as per shape ended */

        $data['spreads']['all'] = $this->Eapi_mod->fetch_all_diamond_spreads();
        $data['spreads']['groups'] = $this->Eapi_mod->fetch_all_diamond_spread_groups();

        $data['caratweights']['all'] = $this->Eapi_mod->fetch_all_carat_weights();

        $data['diamondtypes']['all'] = $this->Eapi_mod->fetch_diamond_types();
        $data['diamondqualities']['all'] = $this->Eapi_mod->fetch_all_diamond_qualities();

        $data['metalkarats']['all'] = $this->Eapi_mod->fetch_metal_karats();
        $data['metalkarats']['available'] = $this->Eapi_mod->fetch_available_metal_karats($domain_id);

        // $data['ringsizes']['all'] = $this->Eapi_mod->fetch_ring_sizes();

        $data['metalcolors']['all'] = $this->Eapi_mod->fetch_metal_colors();

        $data['orderProductsCount'] = $this->Eapi_mod->fetch_user_orders_count($order_id, $domain_id);

        return $this->basic_json_output(200, $data);
    }

    function get_rem_default_data($domain_id, $domain_name)
    {
        $this->limit_rate();
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $diamond_shape = $this->normal_variable_sanitization(trim($this->input->post('shape', true)));
        $diamond_spread_name = $this->normal_variable_sanitization(trim($this->input->post('diamondSpread', true)));
        $ct_weight = $this->normal_variable_sanitization(trim($this->input->post('caratWeight', true)));
        $dt_type = $this->normal_variable_sanitization(trim($this->input->post('diamondType', true)));

        if (empty($diamond_shape) || empty($diamond_spread_name) || empty($ct_weight) || empty($dt_type)) return $this->basic_json_output(200, ['isAvailable' => 0]);

        $diamond_qualities = $this->Eapi_mod->fetch_available_diamond_qualities($domain_id, ['pd.diamondshape' => $diamond_shape, 'pd.diamondspread' => $diamond_spread_name, 'pd.Perstonewtinfraction' => $ct_weight, 'pd.diamondtype' => $dt_type]);

        // fetch metal karats based on shape, spread, carat weights, dmd type and dmd quality
        foreach ($diamond_qualities as $diamond_quality) {
            $dt_quality = $diamond_quality->diamondqt;
            $metals = $this->Eapi_mod->fetch_available_metal_karats($domain_id, ['pd.diamondshape' => $diamond_shape, 'pd.diamondspread' => $diamond_spread_name, 'pd.Perstonewtinfraction' => $ct_weight, 'pd.diamondtype' => $dt_type, 'pd.diamondquality' => $dt_quality]);

            // fetch ring-sizes based on shape, spread, carat weights, dmd type, dmd quality and metal karat
            foreach ($metals as $metal) {
                $mt_karat = $metal->karat;
                $metal->ringsizes['us'] = $this->Eapi_mod->fetch_ring_sizes_as_per_shape($domain_id, $diamond_shape, ['pd.diamondspread' => $diamond_spread_name, 'pd.Perstonewtinfraction' => $ct_weight, 'pd.diamondtype' => $dt_type, 'pd.diamondquality' => $dt_quality, 'pd.metal' => $mt_karat]);
                $metal->ringsizes['eu'] = $this->Eapi_mod->fetch_eu_ring_sizes_as_per_shape($domain_id, $diamond_shape, ['pd.diamondspread' => $diamond_spread_name, 'pd.Perstonewtinfraction' => $ct_weight, 'pd.diamondtype' => $dt_type, 'pd.diamondquality' => $dt_quality, 'pd.metal' => $mt_karat]);
            }

            $diamond_quality->metalkarats = $metals;
        }
        
        return $this->basic_json_output(200, ['isAvailable' => 1, 'data' => $diamond_qualities]);
    }
    /* Get default data ended */

    /* Get available products as per limit */
    function get_available_products($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $offset = trim($this->uri->segment(5));
        $offset = (empty($offset) || $offset < 0) ? 0 : ($offset - 1) * $this->products_limit;

        $order = strtolower($this->normal_variable_sanitization(trim($this->input->get('order', true))));
        $order = (empty($order) || $order == 'asc') ? 'ASC' : 'DESC';

        $products = $this->Eapi_mod->fetch_available_products($domain_id, $this->products_limit, $offset, $order);

        foreach ($products as $product) {
            $product->gallery = $this->Eapi_mod->fetch_available_product_gallery($product->stylenumber, $product->diamondshape, $product->diamondspread, $product->Perstonewtinfraction);
        }

        $data['products'] = $products;
        return $this->basic_json_output(200, $data);
    }

    function get_total_products_count($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $data['totalcount'] = $this->Eapi_mod->fetch_total_products_count($domain_id)->count;
        return $this->basic_json_output(200, $data);
    }
    /* Get available products as per limit */


    /* USER related functions started */
    function generate_unique_user_token($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'get');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $user_token = $this->generate_unique_token($domain_id, $domain_name);
        $ip = $this->input->ip_address();
        $user_agent = $_SERVER['HTTP_USER_AGENT'];

        $response = $this->Eapi_mod->add_user_token(['token' => $user_token, 'domain_id' => $domain_id, 'domain_name' => $domain_name, 'ip' => $ip, 'user_agent' => $user_agent]);
        return $this->basic_json_output(200, ['status' => 'success', 'token' => $user_token, 'response' => $response]);
    }

    function validate_token($domain_id, $domain_name)
    {
        $domain_name = $this->decode_domain_name($domain_name);

        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $user_token = $this->normal_variable_sanitization(trim($this->input->post('token', true)));
        $validation_response = $this->Eapi_mod->validate_user_token($user_token, $domain_id);

        if (empty($validation_response)) {
            $generated_user_token = $this->generate_unique_token($domain_id, $domain_name);
            $ip = $this->input->ip_address();
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
            $validation_response = $this->Eapi_mod->add_user_token(['token' => $generated_user_token, 'domain_id' => $domain_id, 'domain_name' => $domain_name, 'ip' => $ip, 'user_agent' => $user_agent]);
            $user_token = $generated_user_token;
        }

        $current_validation_id = $validation_response->id;
        $current_validation_id = empty($current_validation_id) ? $validation_response['id'] : $current_validation_id;

        $validate_token_order = $this->Eapi_mod->validate_token_order($current_validation_id, $domain_id);

        if (empty($validate_token_order)) {
            // create order id
            $ins_order_data = ['domainid' => $domain_id, 'token_id' => $current_validation_id, 'ip' => $this->input->ip_address()];
            $user_order_id = $this->Eapi_mod->generate_order_id($ins_order_data);
        } else {
            $user_order_id = $validate_token_order->id;
        }

        return $this->basic_json_output(200, ['token' => $user_token, 'tokenid' => $current_validation_id, 'orderid' => $user_order_id]);
    }

    function add_to_cart($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $metal_color = $this->normal_variable_sanitization(trim($this->input->post('metalColor', true)));
        $ring_size = $this->normal_variable_sanitization(trim($this->input->post('ringSize', true)));
        $product_id = $this->normal_variable_sanitization(trim($this->input->post('productId', true)));
        $order_id = $this->normal_variable_sanitization(trim($this->input->post('orderid', true)));

        if (empty($metal_color) || empty($product_id) || empty($order_id) || empty($ring_size)) return $this->basic_json_output(401, ['msg' => 'Credentials required!']);

        $check_product_availability = $this->Eapi_mod->check_product_availability(['metalcolor' => $metal_color, 'productid' => $product_id, 'orderid' => $order_id, 'status' => 1]);

        if (!empty($check_product_availability)) return $this->basic_json_output(200, ['status' => 'error', 'msg' => 'Product already in the cart!']);

        $cart_ins_data = ['orderid' => $order_id, 'productid' => $product_id, 'metalcolor' => $metal_color, 'ringsize' => $ring_size, 'ip' => $this->input->ip_address()];
        $this->Eapi_mod->add_to_cart($cart_ins_data);
        return $this->basic_json_output(200, ['status' => 'success', 'msg' => 'Successfully added in your cart..']);
    }

    function get_user_cart($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $order_id = $this->normal_variable_sanitization($this->input->post('orderid', true));

        if (empty($order_id)) return $this->basic_json_output(401, ['msg' => 'Credentials required!']);

        $user_cart_products = $this->Eapi_mod->fetch_user_orders($order_id, $domain_id);

        foreach ($user_cart_products as $product) {
            $gallery = $this->Eapi_mod->fetch_product_gallery($product->stylenumber, $product->diamondshape, $product->diamondspread, $product->Perstonewtinfraction, $product->metalcolor);
            if (!empty($gallery)) $product->gallery = $gallery;
        }

        $data['products'] = $user_cart_products;
        return $this->basic_json_output(200, $data);
    }

    function remove_from_cart($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $order_id = $this->normal_variable_sanitization($this->input->post('orderid', true));
        $product_id = $this->normal_variable_sanitization($this->input->post('productId', true));
        $metal_color = $this->normal_variable_sanitization($this->input->post('metalColor', true));

        if (empty($order_id) || empty($product_id) || empty($metal_color)) return $this->basic_json_output(401, ['msg' => 'Credentials required to delete the product!']);

        return $this->Eapi_mod->remove_from_cart(['orderid' => $order_id, 'productid' => $product_id, 'metalcolor' => $metal_color]) ? $this->basic_json_output(200, ['msg' => 'Successfully removed the product from your cart..']) : $this->basic_json_output(401, ['msg' => 'Something went wrong!']);
    }
    /* USER related functions ended */

    /* Vendor Validation Start */
    function validate_domain()
    {
        $domain_name = $this->decode_domain_name($this->normal_variable_sanitization(trim($this->input->post('domainName', true))));
        $domain_key = $this->normal_variable_sanitization(trim($this->input->post('domainKey', true)));

        if (empty($domain_name) || empty($domain_key)) {
            return $this->basic_json_output(401, ['msg' => 'Credentials Required!']);
        }

        $domain_reg_name = preg_replace($this->DOMAIN_PATTERN, '', $domain_name);
        $client_domain = preg_replace($this->DOMAIN_PATTERN, '', parse_url($_SERVER['HTTP_REFERER'])['host']);

        // if ($client_domain != $domain_reg_name && $client_domain != 'tjceternity.com') {
        //     return $this->basic_json_output(401, [ 'msg' => "Domain name doesn't authenticate!" ]);
        // }

        $validation_response = $this->Eapi_mod->validate_domain_credentials($domain_name, $domain_key);

        if (empty($validation_response)) {
            return $this->basic_json_output(401, ['msg' => "The provided domain credentials are invalid!"]);
        }
        
        if ($validation_response->isactivated == '0') {
            return $this->basic_json_output(401, ['msg' => "This domain is blocked by the admin!"]);
        }

        $is_domain_have_products = $this->Eapi_mod->check_if_domain_have_products($validation_response->id);
        if (empty($is_domain_have_products) || $is_domain_have_products <= 0) {
            return $this->basic_json_output(404, ['msg' => 'Products are not allocated to your domain!']);
        }

        return $this->basic_json_output(200, ['vendorData' => ['domainId' => trim($validation_response->id), 'domainUsername' => trim($validation_response->username), 'currency' => trim($validation_response->currency), 'webcolor' => trim($validation_response->webcolor)]]);
    }
    /* Vendor Validation End */

    function get_main_product($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $diamond_shape = $this->normal_variable_sanitization($this->input->post('shape', true));
        $diamond_type = $this->normal_variable_sanitization($this->input->post('diamondType', true));
        $diamond_quality = $this->normal_variable_sanitization($this->input->post('diamondQuality', true));
        $metal = $this->normal_variable_sanitization($this->input->post('metal', true));
        $metal_color = $this->normal_variable_sanitization($this->input->post('metalColor', true));
        $ring_size = $this->normal_variable_sanitization($this->input->post('ringSize', true));
        $diamond_spread = $this->normal_variable_sanitization($this->input->post('diamondSpread', true));
        $carat_weight = $this->normal_variable_sanitization($this->input->post('caratWeight', true));
        $token_id = $this->normal_variable_sanitization($this->input->post('tokenid', true));

        $ring_size_type = preg_match('/eu/i', $ring_size) ? 'eu' : 'usd';

        if (empty($diamond_shape) || empty($diamond_type) || empty($diamond_quality) || empty($metal) || empty($metal_color) || empty($ring_size) || empty($diamond_spread) || empty($carat_weight)) return $this->basic_json_output(401, ['msg' => 'Required data is absent!']);

        $product_data = $this->Eapi_mod->fetch_main_product($diamond_shape, $diamond_type, $diamond_quality, $metal, $ring_size, $diamond_spread, $carat_weight, $ring_size_type, $domain_id);

        if (!empty($product_data)) {
            $gallery = $this->Eapi_mod->fetch_product_gallery($product_data->stylenumber, $product_data->diamondshape, $product_data->diamondspread, $product_data->Perstonewtinfraction, $metal_color);
            if (!empty($gallery)) $product_data->gallery = $gallery;
            $this->Eapi_mod->add_selection_log($diamond_shape, $diamond_type, $diamond_quality, $metal, $ring_size, $diamond_spread, $carat_weight, $ring_size_type, $domain_id, $token_id, $this->input->ip_address());
        }

        return $this->basic_json_output(200, ['product' => $product_data]);
    }
    
    private function sendUserOrderPlacedMail($subject, $domain_name, $to, $details_arr) {
        
        $detailsHtml = '';
        foreach($details_arr as $detail) {
            $detailsHtml .= "
                <tr style='text-transform: uppercase;'>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail->metal}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail->metalcolor}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail->diamondspread}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail->stylenumber}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail->ringsize}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>qty: 1</td>
                </tr>
            ";
        }
	    
	    $msg = "
            <!DOCTYPE html>
            <html lang='en'>
            
            <head>
                <meta charset='UTF-8' />
                <meta name='viewport' content='width=device-width, initial-scale=1.0' />
                <title>Order Placed</title>
            </head>
            
            <body id='body' style='font-family: sans-serif; padding: 80px 30px;'>
                <center>
                    <table style='width: min(500px, 100%); text-align: center; color: rgba(61, 61, 61, 0.8);'>
                        <thead>
                            <tr>
                                <th>
                                    <h4 style='font-size: 1.5rem; margin-top: 10px;'>
                                        Your order has been placed successfully.
                                    </h4>
                                </th>
                            </tr>
                            <tr>
                                <th>
                                    <button style='font-size: 1.125rem; background-color: rgba(61, 61, 61, 0.8); color: #eee; text-transform: uppercase; padding: 10px 18px; border-radius: 30px; margin-top: 30px; outline: none; border: none; letter-spacing: 1.5px;' disabled>order detail</button>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <table cellpadding='5' style='width: 100%; border: 1px solid rgba(61, 61, 61, 0.8); border-radius: 8px; box-shadow: 0 0 0 1px #666; border-spacing: 0; overflow: hidden; margin: 30px 0; font-size: 0.875rem;'>
                                        <tbody>
                                            {$detailsHtml}
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td><h4 style='font-size: 1.5rem; text-transform: uppercase; margin-bottom: 10px;'>thanks</h4></td>
                            </tr>
                            <tr>
                                <td><span style='font-size: 2.275rem; margin-top: -15px; text-transform: lowercase; font-weight: bold;'>{$domain_name}</span></td>
                            </tr>
                        </tfoot>
                    </table>
                </center>
            </body>
            </html>
        ";
        
        return $this->sendMail($subject, $msg, $to);
	    
	}
	
	private function sendOrderPlacedRequestToDomain($subject, $domainName, $to, $fname, $lname, $email, $contactNo, $orderId) { 
	    $msg = "
            <!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Order Request!</title>
</head>

<body style='font-family: sans-serif; padding: 80px 30px; width: min(550px, 100%); min-width: 500px;'>
    <center style='width: min(550px, 100%); min-width: 500px;'>
        <table style='width: min(550px, 100%); min-width: 500px; text-align: center; color: rgba(61, 61, 61, 0.8);'>
            <thead>
                <tr>
                    <th>
                        <h4 style='font-size: 1.5rem; text-transform: uppercase;'>order placed by</h4>
                        <h1 style='font-size: 2.75rem; text-transform: lowercase; margin-top: -15px;'>{$domainName}</h1>
                    </th>
                </tr>
            </thead>
            <tbody style='width: 100%;'>
                <tr style='width: 100%;'>
                    <td style='width: 100%;'>
                        <table style='width: 100%; text-align: left; margin: 60px 0;'>
                            <tbody>
                                <tr style='display: flex; align-items: center; gap: 30px; margin-bottom: 35px;'>
                                    <td style='display: block; margin-right: 25px; width: 50%;'>
                                        <table style='width: 100%;'>
                                            <tr>
                                                <td style='text-transform: uppercase; font-size: 1.125rem; color: #5b5b5b;'>
                                                    first name
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style='text-transform: capitalize; width: 100%; padding: 12px 5px 5px; font-size: 0.95rem; border: none; border-bottom: 1px solid rgba(61, 61, 61, 0.8); background: none;'>
                                                    {$fname}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td style='width: 50%;'>
                                        <table style='width: 100%;'>
                                            <tr>
                                                <td style='text-transform: uppercase; font-size: 1.125rem; color: #5b5b5b;'>
                                                    last name
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style='text-transform: capitalize; width: 100%; padding: 12px 5px 5px; font-size: 0.95rem; border: none; border-bottom: 1px solid rgba(61, 61, 61, 0.8); background: none;'>
                                                    {$lname}
                                                </td>
                                            </tr>
                                        </table>    
                                    </td>
                                </tr>
                                <tr style='display: block; margin-bottom: 35px;'>
                                    <td style='display: block;'>
                                        <table style='width: 100%;'>
                                            <tr>
                                                <td style='text-transform: uppercase; font-size: 1.125rem; color: #5b5b5b;'>
                                                    e-mail
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style='text-transform: capitalize; width: 100%; padding: 12px 5px 5px; font-size: 0.95rem; border: none; border-bottom: 1px solid rgba(61, 61, 61, 0.8); background: none;'>
                                                    {$email}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table style='width: 100%;'>
                                            <tr>
                                                <td style='text-transform: uppercase; font-size: 1.125rem; color: #5b5b5b;'>
                                                    contact no.
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style='text-transform: capitalize; width: 100%; padding: 12px 5px 5px; font-size: 0.95rem; border: none; border-bottom: 1px solid rgba(61, 61, 61, 0.8); background: none;'>
                                                    {$contactNo}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td style='font-size: 1.125rem; background-color: rgba(61, 61, 61, 0.8); background: rgba(61, 61, 61, 0.8); color: #eee; text-transform: uppercase; padding: 10px 18px; border-radius: 30px; margin-bottom: 10px; outline: none; border: none; letter-spacing: 1.5px;'>order id</td>
                </tr>
                <tr>
                    <td>
                        <h4 style='font-size: 1.5rem;'>{$orderId}</h4>
                    </td>
                </tr>
            </tfoot>
        </table>
    </center>
</body>

</html>
        ";
        
        return $this->sendMail($subject, $msg, $to);
	}

    function place_order($domain_id, $domain_name)
    {
        $main_checks_response = $this->main_checks($domain_id, $domain_name, 'post');
        if ($main_checks_response != 'valid') return $main_checks_response;

        $fname = $this->normal_variable_sanitization($this->input->post('fname', true));
        $lname = $this->normal_variable_sanitization($this->input->post('lname', true));
        $email = strtolower($this->normal_variable_sanitization($this->input->post('email', true)));
        $contactno = $this->normal_variable_sanitization($this->input->post('contactno', true));
        $comment = $this->normal_variable_sanitization($this->input->post('comment', true));
        $totalprice = $this->normal_variable_sanitization($this->input->post('totalprice', true));
        $orderid = $this->normal_variable_sanitization($this->input->post('orderid', true));

        if (empty($orderid)) return $this->basic_json_output(401, ['status' => 'error', 'msg' => 'Credentials required!']);

        if (empty($fname) || empty($lname) || empty($email) || empty($contactno)) return $this->basic_json_output(200, ['status' => 'error', 'msg' => 'All fields are required!']);

        /* validations started */
        if (!$this->validate_using_regex($this->REGEX_CHARS, $fname) || !$this->validate_using_regex($this->REGEX_CHARS, $lname)) return $this->basic_json_output(200, ['status' => 'error', 'msg' => 'First & Last Name should only contain alphabets!']);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return $this->basic_json_output(200, ['status' => 'error', 'msg' => 'Invalid Email!']);

        if (!$this->validate_using_regex($this->REGEX_INT, $contactno)) return $this->basic_json_output(200, ['status' => 'error', 'msg' => 'Invalid Contact Number!']);
        /* validations ended */

        // check if order id is present or not
        $order_id_validation = $this->Eapi_mod->validate_order_id($orderid, $domain_id);
        if (empty($order_id_validation)) return $this->basic_json_output(200, ['status' => 'error', 'msg' => 'Order credentials mismatched!']);

        // place order now
        $encrypted_email = openssl_encrypt($email, CIPHER_ALGORITHM, ALGORITHM_KEY);
        $encrypted_contact = openssl_encrypt($contactno, CIPHER_ALGORITHM, ALGORITHM_KEY);

        $upd_order_data = ['fname' => $fname, 'lname' => $lname, 'email' => $encrypted_email, 'contactno' => $encrypted_contact, 'comment' => $comment, 'totalprice' => $totalprice, 'isplaced' => 1, 'placed_at' => date('Y-m-d H:i:s')];
        $place_order_response = $this->Eapi_mod->place_order($orderid, $upd_order_data);
        
        $domain_details = $this->Eapi_mod->get_domain_details([ 'id' => $domain_id ]);
        // get cart products data
        $order_cart_data = $this->Eapi_mod->fetch_user_orders($orderid, $domain_id);
        $this->sendUserOrderPlacedMail('Order Placed Successfully!', $domain_name, $email, $order_cart_data);
        $this->sendOrderPlacedRequestToDomain('An Order has been placed on your eternity platform!', $domain_name, $domain_details->receivermail, $fname, $lname, $email, $contactno, $orderid);

        if (empty($place_order_response)) return $this->basic_json_output(200, ['status' => 'error', 'msg' => 'Something went wrong!']);

        return $this->basic_json_output(200, ['status' => 'success', 'msg' => 'Successfully placed your order..']);
    }
}
