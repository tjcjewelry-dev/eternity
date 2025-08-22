<?php

error_reporting(0);
header('Access-Control-Allow-Origin: *');
class Api extends CI_Controller
{

    var $DOMAIN_PATTERN = '/^www.|^\/+|\/.*/i';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_mod');
    }

    function validate_domain()
    {
        $clientDomain = preg_replace($this->DOMAIN_PATTERN, '', parse_url($_SERVER['HTTP_REFERER'])['host']);
        $domainName = trim($this->input->post('domainName'));
        $domainRegName = preg_replace($this->DOMAIN_PATTERN, '', $domainName);
        $domainKey = trim($this->input->post('domainKey'));

        if (empty($domainName) && empty($domainKey)) {
            echo 'Domain Name & Domain key is required!';
            return;
        }

        if($clientDomain != $domainRegName) {
            echo "Domain name doesn't authenticate!";
            return;
        }

        $domain = $this->Api_mod->verifyDomainAndGetDetails($domainName);

        if (empty($domain)) {
            echo 'No domain found!';
            return;
        }

        if ($domain->isactivated == '0') {
            echo 'Your domain is blocked by the admin! Please contact to reactivate it!!';
            return;
        }

        if ($domain->domainkey != $domainKey) {
            echo 'Provided domain key is wrong!';
            return;
        }

        $isDomainHaveProducts = $this->Api_mod->checkIfDomainHaveProducts($domain->id);

        if ($isDomainHaveProducts <= 0) {
            echo 'Products are not allocated to your domain!!';
            return;
        }

        $data['storageData'] = array('vendorId' => $domain->id, 'vendorName' => $domain->username, 'vendorDomain' => $domainName, 'currency' => $domain->currency);
        $data['status'] = 'success';
        echo json_encode($data);
    }

    function recommendChecks($domainId, $domainName)
    {
        if (empty($domainId)) {
            echo 'Vendor token ended!';
            exit(0);
        }

        $domainRegName = preg_replace($this->DOMAIN_PATTERN, '', $domainName);
        $clientDomain = preg_replace($this->DOMAIN_PATTERN, '', parse_url($_SERVER['HTTP_REFERER'])['host']);
        
        if ($clientDomain != $domainRegName) {
            echo "Domain name doesn't authenticate!";
            exit(0);
            return;
        }

        $isDomainHaveProducts = $this->Api_mod->checkIfDomainHaveProducts($domainId);

        if ($isDomainHaveProducts <= 0) {
            echo 'Products are not allocated to your domain!!';
            exit(0);
        }
    }

    function fetch_website_color($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        echo $this->Api_mod->fetchWebColor($domainId)->webcolor;
    }

    function fetch_shapes($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);
  
        $data['allShapes'] = $this->Api_mod->fetchAllShapes();
        $data['defaultShape'] = $this->Api_mod->fetchDefaultAvailableShapeForUser($domainId);
        $data['availableShapes'] = $this->Api_mod->fetchAvailableShapesForUser($domainId);
        echo json_encode($data);
    }

    function fetch_all_diamond_spreads($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        $data['allSpreads'] = $this->Api_mod->fetchAllDiamondSpreads();
        echo json_encode($data);
    }

    function fetch_all_carat_weights($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        $data['allWeights'] = $this->Api_mod->fetchAllCaratWeights();
        echo json_encode($data);
    }

    function fetch_diamond_spreads($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        $diamondShape = $this->input->post('diamondShape');
        if (!empty($diamondShape)) {
            $data['allSpreads'] = $this->Api_mod->fetchDiamondSpreadsAsPerShape($domainId, $diamondShape);
            echo json_encode($data);
        }
    }

    function fetch_carat_weight($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        $diamondShape = $this->input->post('diamondShape');
        if (!empty($diamondShape)) {
            $data['allWeights'] = $this->Api_mod->fetchCaratWeightsAsPerShape($domainId, $diamondShape);
            echo json_encode($data);
        }
    }

    function fetch_diamond_qualities($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        $diamondShape = $this->input->post('diamondShape');
        if (!empty($diamondShape)) {
            $data['allQualities'] = $this->Api_mod->fetchAllQualities();
            $data['defaultQuality'] = $this->Api_mod->fetchDefaultQualityAsPerShape($domainId, $diamondShape);
            $data['availableQualities'] = $this->Api_mod->fetchQualitiesAsPerShape($domainId, $diamondShape);
            echo json_encode($data);
        }
    }

    function fetch_metal_colors($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        $data['allColors'] = $this->Api_mod->fetchAllMetalColors();
        echo json_encode($data);
    }

    function fetch_metals($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        $data['allMetals'] = $this->Api_mod->fetchAllMetals();
        echo json_encode($data);
    }

    function fetch_ring_sizes($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        $diamondShape = $this->input->post('diamondShape');
        if (!empty($diamondShape)) {
            $data['allSizes'] = $this->Api_mod->fetchAllRingSizes($domainId, $diamondShape);
            echo json_encode($data);
        }
    }
    
    function fetch_diff_ring_sizes($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        $diamondShape = $this->input->post('diamondShape');
        if (!empty($diamondShape)) {
            $data['allSizes'] = $this->Api_mod->fetchAllRingSizes($domainId, $diamondShape);
            $data['allEuSizes'] = $this->Api_mod->fetchAllEuRingSizes($domainId, $diamondShape);
            echo json_encode($data);
        }
    }

    function fetch_main_product($domainId, $domainName) {
        $this->recommendChecks($domainId, $domainName);
        $diamondShape = $this->input->post('diamondShape');
        $diamondSpread = $this->input->post('diamondSpread');
        $caratWeight = $this->input->post('caratWeight');
        $diamondType = $this->input->post('diamondType');
        $diamondQuality = $this->input->post('diamondQuality');
        $metalColor = $this->input->post('metalColor');
        $metal = $this->input->post('metal');
        $currency = strtolower(trim($this->input->post('currency')));
        $ringSize = $this->input->post('ringSize');

        if (!empty($diamondSpread)) {
            $currency = empty($currency) ? 'usd' : $currency;
            $conditionsArr = array('productmaster.diamondshape' => $diamondShape, 'productmaster.diamondspread' => $diamondSpread, 'productmaster.diamondtype' => $diamondType, 'productmaster.Perstonewtinfraction' => $caratWeight, 'productmaster.diamondquality' => $diamondQuality, 'productmaster.metal' => $metal);
            $data['mainProduct'] = $this->Api_mod->fetchMainProduct($domainId, $conditionsArr, $currency, $ringSize);
            if (!empty($data['mainProduct'])) {
                $productId = $data['mainProduct']->id;
                $gallery = $this->Api_mod->fetchProductGallery($productId, $metalColor);
                if(empty($gallery)) {
                    $gallery = $this->Api_mod->fetchProductGalleryAsPerStyleNo($data['mainProduct']->stylenumber, $diamondShape, $diamondSpread, $ringSize, $diamondType, $metal,  $metalColor);
                }
                $data['gallery'] = $gallery;
            }
            echo json_encode($data);
        }
    }
    
    private function sendMail($subject, $msg, $to)
	{
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: ecom@tjceternity.com" . "\r\n";
        $headers .= 'Bcc: myshahapur@gmail.com' . "\r\n";
        $headers .= 'Cc: s.kukadia@tjc.me, ecom@tjc.me' . "\r\n";

        if(mail($to, $subject, $msg, $headers)) {
            return 'success';
        } 

        return 'Mail not sent!';
	}
	
	private function sendUserOrderPlacedMail($subject, $domainName, $to, $detailsArr) {
	    
        $detailsHtml = '';
        foreach($detailsArr as $detail) {
            $detailsHtml .= "
                <tr style='text-transform: uppercase;'>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail['metal']}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail['metalColor']}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail['diamondSpread']}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail['styleNumber']}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail['size']}</td>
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
                                    <span style='font-size: 2.5rem; text-transform: lowercase; font-weight: bold;'>tjc.me</span>
                                </th>
                            </tr>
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
                                <td><span style='font-size: 2.275rem; margin-top: -15px; text-transform: lowercase; font-weight: bold;'>{$domainName}</span></td>
                            </tr>
                        </tfoot>
                    </table>
                </center>
            </body>
            </html>
        ";
        
        return $this->sendMail($subject, $msg, $to);
	    
	}
	
	private function sendOrderPlacedRequestToDomain($subject, $domainName, $to, $fname, $lname, $email, $contactNo, $total, $orderId) {
	    
	    $msg = "
            <!DOCTYPE html>
            <html lang='en'>
            
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Order Request!</title>
            </head>
            
            <body id='body' style='font-family: sans-serif; padding: 80px 30px;'>
                <center>
                <table style='width: min(550px, 100%); text-align: center; color: rgba(61, 61, 61, 0.8);'>
                    <thead>
                        <tr>
                            <th>
                                <h4 style='font-size: 1.5rem; text-transform: uppercase;'>order placed by</h4>
                                <h1 style='font-size: 2.75rem; text-transform: lowercase; margin-top: -15px;'>{$domainName}</h1>
                            </th>
                        </tr>   
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <table style='width: 100%; text-align: left; margin: 60px 0;'>
                                    <tbody>
                                        <tr style='display: flex; align-items: center; gap: 30px; margin-bottom: 35px;'>
                                            <td style='display: block; margin-right: 25px;'>
                                                <label style='text-transform: uppercase; font-size: 1.125rem; color: #5b5b5b;'>first name</label>
                                                <input type='text' value='{$fname}' style='text-transform: capitalize; width: 100%; padding: 20px 5px 5px; font-size: 0.95rem; border: none; border-bottom: 1px solid rgba(61, 61, 61, 0.8); background: none;' disabled />
                                            </td>
                                            <td>
                                                <label style='text-transform: uppercase; font-size: 1.125rem; color: #5b5b5b;'>last name</label>
                                                <input type='text' value='{$lname}' style='text-transform: capitalize; width: 100%; padding: 20px 5px 5px; font-size: 0.95rem; border: none; border-bottom: 1px solid rgba(61, 61, 61, 0.8); background: none;' disabled />
                                            </td>
                                        </tr>
                                        <tr style='display: block; margin-bottom: 35px;'>
                                            <td style='display: block;'>
                                                <label style='text-transform: uppercase; font-size: 1.125rem; color: #5b5b5b;'>e-mail</label>
                                                <input type='text' value='{$email}' style='text-transform: lowercase; width: 100%; padding: 20px 5px 5px; font-size: 0.95rem; border: none; border-bottom: 1px solid rgba(61, 61, 61, 0.8); background: none;' disabled />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label style='text-transform: uppercase; font-size: 1.125rem; color: #5b5b5b;'>contact no.</label>
                                                <input type='text' value='{$contactNo}' style='width: 100%; padding: 20px 5px 5px; font-size: 0.95rem; border: none; border-bottom: 1px solid rgba(61, 61, 61, 0.8); background: none;' disabled />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>
                                <button style='font-size: 1.125rem; background-color: rgba(61, 61, 61, 0.8); color: #eee; text-transform: uppercase; padding: 10px 18px; border-radius: 30px; margin-bottom: 10px; outline: none; border: none; letter-spacing: 1.5px;' disabled>order id</button>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <h4 style='font-size: 1.5rem;'>{$orderId}</h4>
                            </td>
                        </tr>
                        <tr>
                            <td style='text-align: left;'>
                                <label style='text-transform: uppercase; font-size: 1.125rem; color: #5b5b5b;'>sub-total</label>
                                <input type='text' value='{$total}' style='width: 100%; padding: 20px 5px 5px; font-size: 0.95rem; border: none; border-bottom: 1px solid rgba(61, 61, 61, 0.8); background: none;' disabled />
                            </td>
                        </tr>
                    </tfoot>
                </table>
                </center>
            </body>
            
            </html>
        ";
        
        $this->sendMail($subject, $msg, $to);
	    
	}
    
    private function curl_mail_request($method, $mail_file_url, $domain_sender_mail, $domain_name, $to, $details_arr) {
        $details_arr = json_encode($details_arr);

        $fields = [
            '_method' => $method,
            '_sender_mail'      => $domain_sender_mail,
            '_domain_name' => $domain_name,
            '_to'         => $to,
            '_order_details' => $details_arr,
        ];        

        $fields_string = http_build_query($fields);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $mail_file_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        return $response;
    }

    function place_order($domainId, $domainName)
    {
        $this->recommendChecks($domainId, $domainName);

        $fname = trim($this->input->post('fname'));
        $lname = trim($this->input->post('lname'));
        $email = strtolower(trim($this->input->post('email')));
        $contactNo = trim($this->input->post('contactno'));
        $comment = trim($this->input->post('comment'));
        $total = trim($this->input->post('total'));
        $userCart = $this->input->post('userCart');

        if (empty($fname) || empty($lname) || empty($email) || empty($contactNo)) {
            echo 'Name , Email & Mobile No. is required!';
            return;
        }

        if (preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $fname) || preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $lname)) {
            echo 'First & Last Name should not contain any special characters!';
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo 'Email is invalid!';
            return;
        }

        if (!filter_var($contactNo, FILTER_VALIDATE_INT) || preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $contactNo)) {
            echo 'Contact Number should only contain digits!';
            return;
        }

        if (empty($userCart) || empty(json_decode($userCart))) {
            echo 'No products in user cart!';
            return;
        }

        $userCart = json_decode($userCart);
        $i = 0;
        $detailsArr = array();
        $orderPlacingId = '';
        foreach ($userCart as $cart) {
            if (empty($cart->id) || empty($cart->metalColor)) return;
            if ($i == 0) {
                $orderId = $this->Api_mod->generateOrderId($domainId, $fname, $lname, $email, $contactNo, $comment, $total);
                $orderPlacingId = $orderId;
            }
            $cartArr = array('productid' => $cart->id, 'metalcolor' => $cart->metalColor, 'orderid' => $orderId);
            array_push($detailsArr, array('diamondSpread' => $cart->diamondSpread, 'styleNumber' => $cart->styleNumber, 'size' => $cart->size, 'metalColor' => $cart->metalColor, 'metal' => $cart->metal));
            $this->Api_mod->insertInCart($cartArr);
            $i++;
        }
        
        $domain_data = $this->Api_mod->verifyDomainAndGetDetails($domainName);
        
        $domain_sender_mail = $domain_data->sendermail;
        $mail_flag = $domain_data->mail_flag;
        $mail_file_url = $domain_data->mailfileurl;

        if($mail_flag == '1') {
            echo $this->curl_mail_request('USER_ORDER_MAIL', $mail_file_url, $domain_sender_mail, $domainName, $email, $detailsArr);
            return;
        }
        
        $this->sendUserOrderPlacedMail('Order placed!', $domainName, $email, $detailsArr);
        
        $this->sendOrderPlacedRequestToDomain('Order request!', $domainName, $domain_data->receivermail, $fname, $lname, $email, $contactNo, $total, $orderPlacingId);
        
        echo 'success';
    }

    function fetch_provided_languages($domainName)
    {
        $domainRegName = preg_replace($this->DOMAIN_PATTERN, '', $domainName);
        $clientDomain = preg_replace($this->DOMAIN_PATTERN, '', parse_url($_SERVER['HTTP_REFERER'])['host']);
        
        if ($clientDomain != $domainRegName) {
            echo "Domain name doesn't authenticate!";
            exit(0);
            return;
        }

        $data['providedLanguages'] = $this->Api_mod->getProvidedLanguages($domainName);
        echo json_encode($data);
        return;
    }
}
