<?php
error_reporting(0);

class Master extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model("Master_mod");
	}

	public function index()
	{
		if (!empty($_SESSION['log_userid']))
			redirect('master/dashboard');
		$this->load->view('master/login');
	}

	public function login()
	{
		if (!empty($_SESSION['log_userid']))
			redirect('master/dashboard');
		if (!empty($this->input->post())) {

			$username = trim($this->input->post('username'));
			$password = trim($this->input->post('password'));

			if (!empty($username) && !empty($password)) {

				$login = $this->Master_mod->login($username);
				if ($login) {

					if ($login->isactivated == '1') {
						if (password_verify($password, $login->password)) {
							$_SESSION['log_username'] = $username;
							$_SESSION['log_userid'] = $login->id;
							$_SESSION['log_domainname'] = $login->domainname;
							$_SESSION['log_domainkey'] = $login->domainkey;
							$_SESSION['log_role'] = $login->role;
							$_SESSION['log_webcolor'] = $login->webcolor;
							$_SESSION['log_currency'] = $login->currency;
							$_SESSION['log_scriptfile'] = $login->scriptfile;
							$_SESSION['log_provider'] = $login->vendorid;
							$_SESSION['log_sendermail'] = $login->sendermail;
							$_SESSION['log_receivermail'] = $login->receivermail;
							$_SESSION['log_mailfile_url'] = $login->mailfileurl;
							redirect('/master/dashboard');
							return;
						} else {
							$data['error'] = 'Password not matched!';
						}
					} else {
						$data['error'] = 'Your account is deactivated!';
					}
				} else {
					$data['error'] = 'Username not found!';
				}
			} else {
				$data['error'] = 'Please provide email & password!';
			}

			$this->load->view('master/login', $data);
		}
	}

	function dashboard()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}
		$data['enquiryList'] = $this->Master_mod->getEnquiryList();
		$this->load->view('master/dashboard', $data);
	}

	function domainmaster()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		$vendorId = trim($this->input->get('vendor'));
		$currency = trim($this->input->get('currency'));
		$status = trim($this->input->get('status'));

		$this->load->library('pagination');
		$config['base_url'] = base_url('master/domainmaster');
		$config['per_page'] = 15;
		$config['reuse_query_string'] = true;
		$config['total_rows'] = $this->Master_mod->domainMasterDataCount();
		$this->pagination->initialize($config);

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		$domains = !empty($searchedVal) ? $this->Master_mod->fetch_searched_domainmaster_data($searchedVal, $config['per_page'], $this->uri->segment(3)) : $this->Master_mod->domain_data($vendorId, $currency, $status, $config['per_page'], $this->uri->segment(3));
		if ($domains) {
			$data['domain_master'] = $domains;
		}
		$data['domains'] = $this->Master_mod->getDomainNames();
		$this->load->view('master/domainmaster', $data);
	}

	function logout()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		$this->session->sess_destroy();
		redirect('/master');
	}

	function sendPasswordMail($from, $to, $domainName, $username, $password)
	{
		$subject = "Username & Password to access your dashboard..";

		$msg = "
            <html>
                <head>
                    <title>Email</title>
                    <meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\">
                </head>
                <body bgcolor=\"#FFFFFF\" leftmargin=\"0\" topmargin=\"0\" marginwidth=\"0\" marginheight=\"0\">
                    <br/>
                    <table style=\"margin: 0 auto; width: 700; padding: 20px;\">
                        <tr style=\"color:black;text-align: center;line-height: 20px;\">
                            <td style=\"border:1px solid black;\"><br/>
                                <h1 style=\" font-weight: bold; font-family: calibri;color:black;\">{$domainName}</h1><br/>
                                <p style=\"font-size: 20px; font-weight: bold; font-family: calibri;color:black;\">Username : {$username}</p>
                                <p style=\"font-size: 20px; font-weight: bold; font-family: calibri;color:black;\">Password : {$password}</p>
                                <a href=\"https://tjceternity.com/master/dashboard\" style=\"font-size: 20px;  font-family: calibri; color:#000;margin: 50px 0;\">Click to use the Configurator</a>
                            </td>
                        </tr>
                    </table>
                </body>
            </html>
        ";

		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
		$headers .= "From: {$from}" . "\r\n";
		$headers .= 'Bcc: s.kukadia@tjc.me, ecom@tjc.me, techie04@outlook.com, pashtesahil2183@gmail.com' . "\r\n";

		if (mail($to, $subject, $msg, $headers)) {
			return 'success';
		}

		return 'Mail not sent!';
	}

	function hashPassword()
	{
		$str = "skko@1964";
		echo password_hash($str, PASSWORD_BCRYPT);
	}

	function adddomian()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		$data = $this->input->post('data');

		$domainname = $data['domainname'];

		$this->db->SELECT('*');
		$this->db->FROM('domainmaster');
		$this->db->WHERE('domainname', $domainname);
		$domain_exist = $this->db->get();
		if ($domain_exist->num_rows() > 0) {
			echo "Domain with name '{$domainname}' already exists!";
		} else {
			// 			$from = trim($_SESSION['log_sendermail']);
			$from = 'info@tjceternity.com';
			$domainName = trim($_SESSION['log_domainname']);
			$to = strtolower(trim($data['receivermail']));
			$username = trim($data['username']);
			$password = trim($data['password']);
			// 			$mailFileUrl = trim($_SESSION['log_mailfile_url']);
			// 			$mailStatus = $this->sendMail($mailFileUrl, "method=sendPass&from={$from}&to={$to}&domainName={$domainName}&username={$username}&password={$password}");

			$mailStatus = $this->sendPasswordMail($from, $to, $domainName, $username, $password);

			if ($mailStatus == 'success') {
				$file = FILES_ROOT . 'assets/master/detail-script.txt';
				$fp = fopen($file, "r") or die("Unable to open file!");
				$scriptCode = fread($fp, filesize($file));
				$scriptCode = str_replace("{{{your_domain_name}}}", $domainname, $scriptCode);
				$scriptCode = str_replace("{{{your_domain_key}}}", $data['domainkey'], $scriptCode);

				$current_time = time();
				$file_name = $current_time . $data['username'] . '.txt';

				$file_location = FILES_ROOT . '/assets/master/domain_scripts/' . $file_name;

				$scriptFile = fopen($file_location, "w") or die("\nUnable to open file!");
				fwrite($scriptFile, $scriptCode);
				fclose($scriptFile);

				if ($scriptFile) {
					$data['scriptfile'] = $file_name;
					$data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
					if ($_SESSION['log_role'] == '0') {
						$data['vendorid'] = $_SESSION['log_userid'];
					}
					$this->db->INSERT('domainmaster', $data);
					if ($this->db->affected_rows() > 0) {
						echo 'success';
					} else {
						echo 'Something went wrong!';
					}
				} else {
					echo 'Something went wrong!';
				}
			} else {
				echo $mailStatus;
			}
		}
	}

	function update_mail_file_url()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}

		$id = trim($_SESSION['log_userid']);

		if (empty($id)) {
			echo 'Id required!';
			return;
		}

		$url = trim($this->input->post('newurl'));
		if (empty($url)) {
			echo 'URL required!';
			return;
		}

		if ($this->db->WHERE('id', $id)->UPDATE('domainmaster', array('mailfileurl' => $url))) {
			$_SESSION['log_mailfile_url'] = $url;
			echo 'success';
		} else {
			echo 'Something went wrong!';
		}
		return;
	}

	private function sendMail($url, $postFields)
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		$ch = curl_init();

		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		$server_output = curl_exec($ch);

		curl_close($ch);

		return $server_output;
	}

	function save_file($filename)
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		$file_path = FILES_ROOT . '/assets/master/domain_scripts/' . $filename;

		if (file_exists($file_path)) {

			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header("Cache-Control: no-cache, must-revalidate");
			header("Expires: 0");
			header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
			header('Content-Length: ' . filesize($file_path));
			header('Pragma: public');

			flush();

			readfile($file_path);

			die();
		} else {
			echo 'File does not exists';
		}
	}

	function save_mail_file()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}

		$file_path = FILES_ROOT . '/assets/master/mail-script.php';

		if (file_exists($file_path)) {

			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header("Cache-Control: no-cache, must-revalidate");
			header("Expires: 0");
			header('Content-Disposition: attachment; filename=mail-script.php');
			header('Content-Length: ' . filesize($file_path));
			header('Pragma: public');

			flush();

			readfile($file_path);

			die();
		} else {
			echo 'File does not exists';
		}
	}

	function products()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}
		$this->load->library('pagination');
		$config['base_url'] = base_url('master/products');
		$config['per_page'] = 100;
		$config['reuse_query_string'] = true;

		$ringType = $this->input->get('ringtype');
		$shape = $this->input->get('shape');
		$spread = $this->input->get('spread');
		$type = $this->input->get('type');
		$quality = $this->input->get('quality');
		$fractionWeight = $this->input->get('weight');
		$size = $this->input->get('size');
		$metal = $this->input->get('metal');
		$is_clc = $this->input->get('clc') == 'true';

		if (!empty($quality)) $quality = str_replace('-', '/', $quality);
		if (!empty($fractionWeight)) $fractionWeight = str_replace('-', '/', $fractionWeight);

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		if ($_SESSION['log_role'] == '1') {
			$all_ids = !empty($searchedVal) ? $this->Master_mod->fetch_searched_admin_products_count($searchedVal) : $this->Master_mod->fetch_admin_products_count($ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal);
			$config['total_rows'] = sizeof($all_ids);
		} else if ($_SESSION['log_role'] != '1') {
			$all_ids = !empty($searchedVal) ? $this->Master_mod->fetch_searched_vendor_products_count($_SESSION['log_userid'], $searchedVal) : $this->Master_mod->fetch_vendor_products_count($_SESSION['log_userid'], $ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal);
			$config['total_rows'] = sizeof($all_ids);
			$data['vendor_details'] = $this->Master_mod->getDomainDetails($_SESSION['log_userid']);
		}

		if ($is_clc) {
			return $this->output->set_content_type('application/json')->set_output(json_encode($all_ids));
		}

		// 		$data['ringTypes'] = $this->Master_mod->fetchRingTypes();
		$data['diamondShapes'] = $this->Master_mod->fetchFilterDiamondShapes($_SESSION['log_role'] == '1');
		$data['diamondSpreads'] = $this->Master_mod->fetchFilterDiamondSpreads($_SESSION['log_role'] == '1');
		$data['diamondQualities'] = $this->Master_mod->fetchFilterDiamondQualities($_SESSION['log_role'] == '1');
		$data['allFractionWeights'] = $this->Master_mod->fetchFilterFractionWeights($_SESSION['log_role'] == '1');
		$data['sizes'] = $this->Master_mod->fetchFilterSizes($_SESSION['log_role'] == '1');
		$data['metals'] = $this->Master_mod->fetchFilterMetals($_SESSION['log_role'] == '1');
		// 		$all_ids = array_slice($all_ids, 0, 30000);
		// 		$data['all_ids'] = $all_ids;
		// 		$data['arr_ids'] = $arr_ids;
		$data['total_products_count'] = $config['total_rows'];

		$offset = $this->uri->segment(3);

		$this->pagination->initialize($config);
		if ($_SESSION['log_role'] == '1') {
			$data['products_arr'] = !empty($searchedVal) ? $this->Master_mod->fetch_searched_admin_products($config['per_page'], $offset, $searchedVal) : $this->Master_mod->fetch_admin_products($config['per_page'], $offset, $ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal);
		} else {
			$data['products_arr'] = !empty($searchedVal) ? $this->Master_mod->fetch_searched_vendor_products($_SESSION['log_userid'], $config['per_page'], $offset, $searchedVal) : $this->Master_mod->fetch_vendor_products($config['per_page'], $offset, $_SESSION['log_userid'], $ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal);
		}

		if (!empty($data['products_arr'])) $data['firstId'] = $data['products_arr'][0]->id;

		$data['domains'] = $this->Master_mod->fetch_domains();
		$_SESSION['last_product_id'] = $data['products_arr'][sizeof($data['products_arr']) - 1]->id;

		// 		print_r($data['arr_ids']);
		$this->load->view('master/products', $data);
	}

	function product_gallery($id)
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		$product = $this->Master_mod->master_product_gallery($id, $searchedVal);

		$data['products'] = $product;
		$this->load->view('master/product-gallery', $data);
	}

	function add_to_domain()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}

		$domain = $this->input->post('domain');
		$products = $this->input->post('products');

		if (!empty($domain) && !empty($products)) {
			$products = json_decode($products);
			$provider_currency_req = $this->Master_mod->checkDomainCurrency($_SESSION['log_userid']);
			$providerCurrency = $provider_currency_req->currency;
			$currency = $this->Master_mod->checkDomainCurrency($domain)->currency;

			if ($providerCurrency != $currency) {
				if ($provider_currency_req->isfixed_conversion == '1') {
					$rate = $providerCurrency == 'USD' ? $provider_currency_req->usd_to_euro : $provider_currency_req->euro_to_usd;
				} else {
					$curl_req = $this->curlRequest($providerCurrency, $currency);
					if (empty($curl_req['success'])) {
						echo 'Curl request failed!';
						return;
					}
					$rate = $curl_req['rates'][$currency];
				}

				$symbol = $currency == 'USD' ? '$' : '€';
				foreach ($products as $product) {
					$price = trim(preg_replace('/[$,\'%"`~;:€]/', '', $product->price));
					$price *= $rate;
					$price = $symbol . round($price, 2);
					$product->price = $price;
					$product->sellingprice = $price;
					$product->details = $this->Master_mod->get_product_info($product->productid ?: $product->id, $domain);
					$product->forex = $rate;
				}
			}
			$addProducts = $this->Master_mod->add_products_to_domain($domain, $products);
			echo $addProducts;
		} else {
			echo 'Try again!';
		}
	}

	function domaindata($domain_id)
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}

		if (empty($domain_id)) {
			// if ($_SESSION['log_role'] == '1') {
			// }
			echo '<script>history.back();</script>';
			return;
		}

		// validate domainid
		$access = $this->Master_mod->validateDomainDataAccess($domain_id, $_SESSION['log_userid']);
		if ($_SESSION['log_role'] != '1' && empty($access)) {
			echo 'Access denied!';
			return;
		}

		$this->load->library('pagination');
		$config['base_url'] = base_url("master/domaindata/{$domain_id}");
		$config['per_page'] = 100;
		$config['reuse_query_string'] = true;

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		$ringType = $this->input->get('ringtype');
		$shape = $this->input->get('shape');
		$spread = $this->input->get('spread');
		$type = $this->input->get('type');
		$quality = $this->input->get('quality');
		$fractionWeight = $this->input->get('weight');
		$size = $this->input->get('size');
		$metal = $this->input->get('metal');
		if (!empty($quality))
			$quality = str_replace('-', '/', $quality);
		if (!empty($fractionWeight))
			$fractionWeight = str_replace('-', '/', $fractionWeight);

		$data['ringTypes'] = $this->Master_mod->fetchRingTypes();
		$data['diamondShapes'] = $this->Master_mod->fetchFilterDiamondShapes(false, $domain_id);
		$data['diamondSpreads'] = $this->Master_mod->fetchFilterDiamondSpreads(false, $domain_id);
		$data['diamondQualities'] = $this->Master_mod->fetchFilterDiamondQualities(false, $domain_id);
		$data['allFractionWeights'] = $this->Master_mod->fetchFilterFractionWeights(false, $domain_id);
		$data['sizes'] = $this->Master_mod->fetchFilterSizes(false, $domain_id);
		$data['metals'] = $this->Master_mod->fetchFilterMetals(false, $domain_id);
		$data['vendorDetails'] = $this->Master_mod->getDomainDetails($domain_id);

		$domain_products_count = !empty($searchedVal) ? $this->Master_mod->fetch_searched_domain_data_count($domain_id, $searchedVal) : $this->Master_mod->fetch_domain_data_count($domain_id, $ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal);

		$config['total_rows'] = $domain_products_count;
		$this->pagination->initialize($config);

		$domain_products = !empty($searchedVal) ? $this->Master_mod->fetch_searched_domain_data($domain_id, $config['per_page'], $this->uri->segment(4), $searchedVal) : $this->Master_mod->fetch_domain_data($domain_id, $ringType, $shape, $spread, $type, $quality, $fractionWeight, $size, $metal, $config['per_page'], $this->uri->segment(4));
		$data['domain_products'] = $domain_products;
		$data['total_products_count'] = $domain_products_count;
		$this->load->view('master/domaindata', $data);
	}

	/*
	function update_price($domainid)
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		$percent_val = $this->input->post('percentage_val');
		$products = $this->input->post('products');

		if (!empty($domainid) && !empty($percent_val) && !empty($products)) {
			// $products = json_decode($products);
			if (filter_var($percent_val, FILTER_VALIDATE_INT)) {

				$product_details = $this->Master_mod->get_product_details($products, $domainid);
				if (!empty($product_details)) {
					foreach ($product_details as $key => $val) {
						$currency = (str_contains($val, '$')) ? '$' : '€';
						$val = str_replace(',', '', $val);
						$val = str_replace('$', '', $val);
						$val = str_replace('€', '', $val);
						$val = trim($val);
						$percent_amount = ($percent_val * $val) / 100;
						$new_price = $val + $percent_amount;
						$new_price = $currency . number_format($new_price);
						$product_details[$key] = $new_price;
					}
					$upd_details = $this->Master_mod->update_price($product_details, $domainid);
					echo $upd_details;
				} else {
					echo 'No products found!';
				}
			} else {
				echo 'Please only add positive or negative number!';
			}
		} else {
			echo 'Please select products and percentage!';
		}
	}
	*/

	function update_price($domainId)
	{
		$data = json_decode($this->input->post('data'));
		if (!$data || empty($data)) {
			echo 'Invalid data!';
			return;
		}

		$updValue = trim($data->upd_price);
		$productIds = $data->products;
		$updateMethod = strtolower(trim($data->{'price-upd-method'}));
		$clc_opr = strtolower(trim($data->clcopr));

		if (empty($productIds)) {
			echo 'No products found!';
			return;
		}

		if (empty($domainId) || empty($productIds) || empty($updValue) || empty($updateMethod)) {
			echo 'Credentials required!';
			return;
		}

		if (!preg_match('/^markup$|^margin$|^precise$|^price-clc$/', $updateMethod)) {
			echo 'Update method provided is wrong!';
			return;
		}

		$updValue = preg_replace('/[$,\'"`~;:€]/', '', $updValue);
		if (trim($_SESSION['log_role']) != '1') {
			$updValue = abs($updValue);
		}

		if ($updateMethod == 'price-clc') {
			$price_oprs_arr = ['add' => '+', 'sub' => '-', 'mul' => '*', 'div' => '/'];
			if (!preg_match('/^add$|^sub$|^mul$|^div$/', $clc_opr)) {
				echo 'Please select a valid operation method!';
				return;
			}

			if ($updValue == 0) {
				echo "Operations can't be achievable with numeric '0'!";
				return;
			}

			$clc_opr_str = "{$price_oprs_arr[$clc_opr]} {$updValue}";
		} else {
			if ($updValue <= 0) {
				echo 'Value should be greater than 0!';
				return;
			}
		}

		if ($updateMethod == 'margin' && $updValue >= 100) {
			echo 'Margin percent value should be less than 100!';
			return;
		}

		// $tableName = ($updateMethod == 'precise') ? 'price' : $updateMethod;

		$currQuery = $this->Master_mod->get_currency_type($domainId);
		if (empty($currQuery)) {
			echo 'Your domain is not present!';
			return;
		}

		$currencyType = strtolower(trim($currQuery->currency));
		$currSymbol = ($currencyType == 'usd') ? '$' : '€';
		// $updValue = $currSymbol . $updValue;

		foreach ($productIds as $productId_obj) {
			$productId = $productId_obj->id;
			$markupVal = null;
			$marginVal = null;
			$sellingPriceVal = null;

			$domainDtQuery = $this->Master_mod->get_data_price($domainId, $productId);

			if (empty($domainDtQuery)) continue;

			$unitCost = preg_replace('/[$,\'"`~;:€]/', '', trim($domainDtQuery->price));

			switch ($updateMethod) {
				case 'markup':
					$markupVal = $updValue;
					$sellingPriceVal = ($unitCost * ($markupVal / 100)) + $unitCost;
					$marginVal = (($sellingPriceVal - $unitCost) / $sellingPriceVal) * 100;
					$clc_opr_str = '';
					break;

				case 'margin':
					$marginVal = $updValue;
					$sellingPriceVal = ($unitCost / ((100 - $marginVal) / 100));
					$markupVal = (($sellingPriceVal - $unitCost) / $unitCost) * 100;
					$clc_opr_str = '';
					break;

				case 'precise':
					$sellingPriceVal = $updValue;
					$markupVal = (($sellingPriceVal - $unitCost) / $unitCost) * 100;
					$marginVal = (($sellingPriceVal - $unitCost) / $sellingPriceVal) * 100;
					$clc_opr_str = '';
					break;

				case 'price-clc':
					$markupVal = 0;
					$marginVal = 0;
					if ($clc_opr == 'add') $sellingPriceVal = $unitCost + $updValue;
					else if ($clc_opr == 'sub') $sellingPriceVal = $unitCost - $updValue;
					else if ($clc_opr == 'mul') $sellingPriceVal = $unitCost * $updValue;
					else if ($clc_opr == 'div') $sellingPriceVal = $unitCost / $updValue;
					break;
			}

			$sellingPriceVal = $currSymbol . '' . round($sellingPriceVal, 2);
			$markupVal = round($markupVal, 2);
			$marginVal = round($marginVal, 2);

			$this->Master_mod->update_domaindata_price($domainDtQuery->dataid, ['sellingprice' => $sellingPriceVal, 'markup' => $markupVal, 'margin' => $marginVal, 'opr_str' => $clc_opr_str]);
		}

		echo 'success';
		return;
	}

	private function custom_round($number)
	{
		$integer_part = round($number);
		$decimal_part = $number - $integer_part;

		$last_part = $integer_part % 10;

		if ($last_part > 5) {
			$integer_part = $integer_part + (10 - $last_part);
		} elseif ($last_part >= 1 && $last_part < 5) {
			$integer_part = $integer_part + (5 - $last_part);
		}

		$round_number = $integer_part;

		if ($decimal_part != 0) {
			$round_number = round($round_number, 0, PHP_ROUND_HALF_DOWN);
		}

		return $round_number;
	}

	function round_of_price()
	{
		$data = json_decode($this->input->post('data'));
		$domainId = $data->domainId;
		$products = $data->products;

		if (empty($domainId)) {
			echo 'Domain Id required!';
			return;
		}

		if (empty($products) || sizeof($products) <= 0) {
			echo 'No products sent to round off!';
			return;
		}

		$currQuery = $this->Master_mod->get_currency_type($domainId);
		if (empty($currQuery)) {
			echo 'Your domain is not present!';
			return;
		}

		$currencyType = strtolower(trim($currQuery->currency));
		$currSymbol = ($currencyType == 'usd') ? '$' : '€';

		foreach ($products as $product) {
			$domainDtQuery = $this->Master_mod->get_data_price($domainId, $product->id);

			if (empty($domainDtQuery)) continue;

			$unitCost = preg_replace('/[$,\'"`~;:€]/', '', trim($domainDtQuery->price));
			$oldSellingPrice = preg_replace('/[$,\'"`~;:€]/', '', trim($domainDtQuery->sellingprice));
			$sellingPriceVal = $this->custom_round($oldSellingPrice);

			/*
			$reminder = $oldSellingPrice % 25;
			$newPrice = $oldSellingPrice;
			if ($reminder != 0) {
				$remainingAddon = 25 - $reminder;
				$newPrice = number_format($oldSellingPrice + $remainingAddon);
			}
			$sellingPriceVal = $newPrice;
			*/

			$markupVal = (($sellingPriceVal - $unitCost) / $unitCost) * 100;
			$marginVal = (($sellingPriceVal - $unitCost) / $sellingPriceVal) * 100;

			$sellingPriceVal = $currSymbol . '' . round($sellingPriceVal, 2);
			$markupVal = round($markupVal, 2);
			$marginVal = round($marginVal, 2);

			$this->Master_mod->update_domaindata_price($domainDtQuery->dataid, ['sellingprice' => $sellingPriceVal, 'markup' => $markupVal, 'margin' => $marginVal]);
		}

		echo 'success';
		return;
	}

	function insert_id_n_color()
	{
		if (empty($_SESSION['log_userid']) && $_SESSION['log_role'] != '1') {
			redirect('/master/');
		}

		$mediaIds = trim($this->input->post('media'));

		if (empty($mediaIds)) {
			echo 'No media selected!';
			return;
		}

		$mediaIds = json_decode($mediaIds);
		$productId = trim($this->input->post('productid'));
		$metalColor = trim($this->input->post('metalcolor'));
		$sequence = trim($this->input->post('sequence'));

		if (empty($productId) && empty($metalColor) && empty($sequence)) {
			echo 'Atleast one of the field is required to update!';
			return;
		}

		if (!empty($sequence)) {
			if (!filter_var($sequence, FILTER_VALIDATE_INT)) {
				echo 'Sequece should be an integer!';
				return;
			} else {
				$sequence = abs($sequence);
			}
		}



		$productIds = explode(',', $productId);
		$i = 1;

		if (!empty($productIds)) {
			foreach ($productIds as $id) {
				$id = trim($id);
				if ($i == 1) {
					foreach ($mediaIds as $mediaId) {
						if (!empty($id)) {
							$this->db->WHERE('id', $mediaId)->UPDATE('productgallary', array('productid' => $id));
						}
					}
				} else {
					foreach ($mediaIds as $mediaId) {
						$media = $this->db->WHERE('id', $mediaId)->get('productgallary')->row();
						$mediaName = $media->image;
						$mediaSourceType = $media->sourcetype;
						$insArray = array('image' => $mediaName, 'productid' => $id, 'sourcetype' => $mediaSourceType);
						if (!empty($metalColor)) {
							$insArray['metalcolor'] = $metalColor;
						}
						if (!empty($sequence)) {
							$insArray['sequence'] = $sequence;
						}
						$this->db->INSERT('productgallary', $insArray);
					}
				}
				$i++;
			}
		}

		if (!empty($metalColor)) {
			foreach ($mediaIds as $mediaId) {
				$this->db->WHERE('id', $mediaId)->UPDATE('productgallary', array('metalcolor' => $metalColor));
			}
		}

		if (!empty($sequence)) {
			foreach ($mediaIds as $mediaId) {
				$this->db->WHERE('id', $mediaId)->UPDATE('productgallary', array('sequence' => $sequence));
			}
		}

		echo 'success';
		return;
	}

	function edit_gallery_details()
	{
		if (empty($_SESSION['log_userid']) && $_SESSION['log_role'] != '1') {
			redirect('/master/');
		}

		$id = trim($this->input->post('id'));

		if (empty($id)) {
			echo 'Id is not provided!';
			return;
		}

		$metalColor = trim($this->input->post('metalcolor'));
		$sequence = trim($this->input->post('sequence'));

		if (!empty($metalColor)) {
			$this->db->WHERE('id', $id)->UPDATE('productgallary', array('metalcolor' => $metalColor));
		}

		if (!empty($sequence)) {
			if (!filter_var($sequence, FILTER_VALIDATE_INT)) {
				echo 'Sequence should only contain digits!';
				return;
			}

			$sequence = abs($sequence);
			$this->db->WHERE('id', $id)->UPDATE('productgallary', array('sequence' => $sequence));
		}

		echo 'success';
	}

	function upload_media()
	{
		if (empty($_SESSION['log_userid']) && $_SESSION['log_role'] != '1') {
			redirect('/master/');
			return;
		}

		if (!empty($_FILES['file']['name'])) {
			$folderName = trim($this->input->post('folder'));

			$new_name = time() . $_FILES["file"]['name'];
			$new_name = str_replace(' ', '_', $new_name);
			$config['file_name'] = $new_name;
			$config['upload_path'] = "assets/demo/images/products/{$folderName}/";
			$config['allowed_types'] = 'mp4|jpeg|jpg|png|webp';

			$this->load->library('upload', $config);

			if (!$this->upload->do_upload('file')) {
				echo $this->upload->display_errors();
			} else {
				$mediaType = $folderName == 'videos' ? 'Video' : 'Image';
				echo $this->Master_mod->insertInGallery($new_name, $mediaType);
			}

			return;
		}

		echo 'Something went wrong!';
		return;
	}

	function orders()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		$completionStatusArr = array(
			'not-started',
			'completed',
			'accepted',
			'on-hold',
			'rejected'
		);

		$domainId = trim($this->input->get('domain'));
		$orderStatus = strtolower(trim($this->input->get('orderstatus')));
		$completionstatus = strtolower(trim($this->input->get('completionstatus')));

		$this->load->library('pagination');
		$config['base_url'] = base_url('master/orders');
		$config['per_page'] = 15;
		$config['reuse_query_string'] = true;

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		if ($_SESSION['log_role'] == '1') {
			$ordersList = empty($searchedVal) ? $this->Master_mod->getOrdersForAdmin($domainId, $orderStatus, $completionstatus, $completionStatusArr, $config['per_page'], $this->uri->segment(3)) : $this->Master_mod->getSearchedOrdersForAdmin($searchedVal, $config['per_page'], $this->uri->segment(3));
			$config['total_rows'] = $this->Master_mod->getTableFieldsCount('token_order_master', ['isplaced' => 1]);
		} else {
			$ordersList = !empty($searchedVal) ? $this->Master_mod->getSearchedOrdersForVendors($searchedVal, $config['per_page'], $this->uri->segment(3)) : $this->Master_mod->getOrderForVendors($domainId, $orderStatus, $completionstatus, $completionStatusArr, $config['per_page'], $this->uri->segment(3));
			$config['total_rows'] = $this->Master_mod->getVendorOrdersCount('token_order_master');
		}

		$this->pagination->initialize($config);

		foreach ($ordersList as $order) {
			$order->log = $this->Master_mod->fetchOrderLog($order->id);
		}

		$data['ordersArr'] = $ordersList;
		$data['completionStatus'] = $completionStatusArr;
		$data['domains'] = ($_SESSION['log_role'] == '1') ? $this->Master_mod->getDomainNames() : $this->Master_mod->getVendorDomainNames($_SESSION['log_userid']);


		$this->load->view('master/order', $data);
	}

	function orderproducts($orderId, $domainId)
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		if (empty($orderId)) redirect('/master/orders');

		// validate user to access order id
		$validateUserAccess = $this->Master_mod->validateOrderAccess($orderId, $_SESSION['log_userid']);
		if ($_SESSION['log_role'] != '1' && empty($validateUserAccess)) {
			echo "<script>history.back();</script>";
			return;
		}

		$this->load->library('pagination');
		$config['base_url'] = base_url("master/orderproducts/{$orderId}/{$domainId}");
		$config['per_page'] = 15;
		$config['reuse_query_string'] = true;
		$config['total_rows'] = $this->Master_mod->getOrderFieldsCount($orderId);
		$this->pagination->initialize($config);

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		$data['productsArr'] = $this->Master_mod->fetchOrderDetails($orderId, $domainId, $searchedVal, $config['per_page'], $this->uri->segment(5));
		$this->load->view('master/order-products', $data);
	}

	function diamondshapes()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$this->load->library('pagination');
		$config['base_url'] = base_url('master/diamondshapes');
		$config['per_page'] = 8;
		$config['reuse_query_string'] = true;
		$config['total_rows'] = $this->Master_mod->getTableFieldsCount('diamondshape');
		$this->pagination->initialize($config);

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		$data['diamondShapes'] = $this->Master_mod->fetchDiamondShapes($searchedVal, $config['per_page'], $this->uri->segment(3));
		$this->load->view('master/diamond-shapes', $data);
	}

	function diamondspreads()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$this->load->library('pagination');
		$config['base_url'] = base_url('master/diamondspreads');
		$config['per_page'] = 8;
		$config['reuse_query_string'] = true;
		$config['total_rows'] = $this->Master_mod->getTableFieldsCount('diamondspreadmaster');
		$this->pagination->initialize($config);

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		$data['diamondSpreads'] = $this->Master_mod->fetchDiamondSpreads($searchedVal, $config['per_page'], $this->uri->segment(3));
		$this->load->view('master/diamond-spreads', $data);
	}

	function diamondqualities()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$this->load->library('pagination');
		$config['base_url'] = base_url('master/diamondqualities');
		$config['per_page'] = 15;
		$config['reuse_query_string'] = true;
		$config['total_rows'] = $this->Master_mod->getTableFieldsCount('diamondqualitymaster');
		$this->pagination->initialize($config);

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		$data['diamondQualities'] = $this->Master_mod->fetchDiamondQualities($searchedVal, $config['per_page'], $this->uri->segment(3));
		$this->load->view('master/diamond-quality', $data);
	}

	function metals()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$this->load->library('pagination');
		$config['base_url'] = base_url('master/metals');
		$config['per_page'] = 15;
		$config['reuse_query_string'] = true;
		$config['total_rows'] = $this->Master_mod->getTableFieldsCount('metalkarat');
		$this->pagination->initialize($config);

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		$data['metals'] = $this->Master_mod->fetchMetals($searchedVal, $config['per_page'], $this->uri->segment(3));
		$this->load->view('master/metal', $data);
	}

	function metalcolors()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$data['metalColors'] = $this->Master_mod->fetchMetalColors();
		$this->load->view('master/metal-colors', $data);
	}

	function addDiamond_ShapeAndSpread($tableName, $mainColumnName, $folderName)
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$type = trim($this->input->post('type'));
		$sequence = trim($this->input->post('sequence', TRUE));
		$spread_group = trim($this->input->post('spread-group'));

		if (empty($type) || empty($sequence) || empty($_FILES['file']['name'])) {
			echo 'All Fields are required!';
			return;
		}

		$isSpread = strtolower(trim($folderName)) == 'spreads';
		if ($isSpread) {
			if (empty($spread_group)) {
				echo 'Spread group required!';
				return;
			}
		}

		$new_name = time() . $_FILES["file"]['name'];
		$new_name = str_replace(' ', '_', $new_name);
		$config['file_name'] = $new_name;
		$config['upload_path'] = "assets/demo/images/{$folderName}";
		$config['allowed_types'] = 'jpeg|jpg|png|webp';
		$this->load->library('upload', $config);
		if (!$this->upload->do_upload('file')) {
			echo $this->upload->display_errors();
			return;
		}

		$upd_data = ['image' => $new_name, $mainColumnName => $type, 'sequence' => $sequence];
		if ($isSpread) $upd_data['group'] = $spread_group;
		echo $this->Master_mod->insertDiamondData($tableName, $upd_data);
	}

	function addDiamondQuality_and_Metal($tableName, $mainColName)
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$type = trim($this->input->post('type'));
		$sequence = trim($this->input->post('sequence'));

		if (empty($type) || empty($sequence)) {
			echo 'All fields are required!';
			return;
		}

		echo $this->Master_mod->insertQuality_or_Metal($tableName, $mainColName, $type, $sequence);
	}

	function addMetalColor()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$name = $this->input->post('name');
		$color = $this->input->post('color');
		$sequence = $this->input->post('sequence');

		if (empty($name) || empty($color) || empty($sequence)) {
			echo 'All fields are required!';
			return;
		}

		echo $this->Master_mod->insertMetalColor($name, $color, $sequence);
	}

	function settings()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		$data['domainDetails'] = $this->Master_mod->getDomainDetails();
		unset($data['domainDetails']->password);
		$this->load->view('master/settings', $data);
	}

	function editWebColor()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		$webColor = trim($this->input->post('webcolor'));
		if (empty($webColor)) {
			echo 'Web Color is required!';
			return;
		}

		if (strtolower($webColor) == strtolower($_SESSION['log_webcolor'])) {
			echo 'Same web color provided!';
			return;
		}

		$status = $this->Master_mod->updateWebColor($webColor);
		if ($status == 'success')
			$_SESSION['log_webcolor'] = $webColor;
		echo $status;
	}

	function curlRequest($base, $conversionCurrency)
	{
		$requestHeaders = [
			// 'apikey:4p3yAQ42hM3WrBa1f6QiXnAdkgFDPuaO'
			'apikey:zJ5d1fSvhLujefXvUGCfsHyu9vc0IFOM'
		];
		$ch = curl_init("https://api.apilayer.com/exchangerates_data/latest?base=" . $base . "&symbols=" . $conversionCurrency);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $requestHeaders);
		$data = curl_exec($ch);
		if (curl_errno($ch)) {
			echo "Curl request failed!";
			exit(0);
		}

		curl_close($ch);
		$json = json_decode($data, true);
		return $json;
	}

	function changeUserCurrency()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] == '1') {
			redirect('/master');
			return;
		}

		$currency = $this->input->post('currency');

		if (empty($currency)) {
			echo 'Currency is not provided!';
			return;
		}

		if ($currency == $_SESSION['log_currency']) {
			echo 'Currency provided is same!';
			return;
		}

		$productData = $this->Master_mod->getDomainProductData();
		if (empty($productData) || sizeof($productData) <= 0) {
			echo 'No products provided to your account!';
			return;
		}
		$provider_vendor_currency = $this->Master_mod->checkDomainCurrency($_SESSION['log_provider'] == 0 ? 1 : $_SESSION['log_provider']);
		$is_vn_n_curr_same = $provider_vendor_currency->currency == $currency;
		$data = $this->curlRequest($_SESSION['log_currency'], $currency);

		if ($data['success']) {
			$rate = ($currency == 'USD') ? $data['rates']['USD'] : $data['rates']['EUR'];
			$symbol = ($currency == 'USD') ? '$' : '€';
			foreach ($productData as $product) {
				$newPrice = trim(preg_replace('/[$,\'%"`~;:€]/', '', $product->price));
				$newPrice *= $rate;
				$tmp_price = $newPrice;
				$newPrice = $symbol . round($newPrice, 2);
				$markup_percent = $product->markup;
				$selling_price = empty($markup_percent) ? $newPrice : $symbol . round((($tmp_price * ($markup_percent / 100)) + $tmp_price), 2);
				$update_data = ['price' => $newPrice, 'sellingprice' => $selling_price, 'forex' => $rate];
				if($is_vn_n_curr_same) $update_data['forex'] = 0;
				$this->Master_mod->updPriceConversion(['dataid' => $product->dataid, 'domainid' => $product->domainid], $update_data);
			}
			$this->Master_mod->updCurrencyFormat($currency);
			$_SESSION['log_currency'] = $currency;
			echo 'success';
			return;
		} else {
			echo 'Curl request unsuccessful!';
			return;
		}
	}

	function update_languages()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] == '1') {
			redirect('/master');
		}

		$languages = $this->input->post('languages');
		if (empty($languages)) {
			echo 'No languages provided!';
			return;
		}

		echo $this->Master_mod->updateVendorLanguages($languages);
		return;
	}

	function profile()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}

		$this->load->view('master/profile');
	}

	function productmanager()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$data['diamondShapes'] = $this->Master_mod->getOptions('diamondshape');
		$data['diamondSpreads'] = $this->Master_mod->getOptions('diamondspreadmaster');
		$data['diamondQualities'] = $this->Master_mod->getOptions('diamondqualitymaster');
		$data['ringSizes'] = $this->Master_mod->getOptions('ringsizeymaster');
		$data['metals'] = $this->Master_mod->getOptions('metalkarat');
		$this->load->view('master/product-manager', $data);
	}

	function add_new_product()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
			return;
		}

		$insData = $this->input->post();
		echo $this->Master_mod->addNewProduct($insData);
		return;
	}

	function block_status()
	{
		if (empty($_SESSION['log_userid'])) {
			echo "Admin's request not found!";
			return;
		}

		$id = trim($this->input->post('id'));
		$tableName = trim($this->input->post('tableName'));
		$idColName = trim($this->input->post('idColName'));
		$statusColName = trim($this->input->post('statusColName'));

		if (empty($id) || empty($tableName) || empty($idColName) || empty($statusColName)) {
			echo 'Required Data is not provided!';
			return;
		}

		echo $this->Master_mod->blockStatus($id, $tableName, $idColName, $statusColName);
	}

	function un_block_status()
	{
		if (empty($_SESSION['log_userid'])) {
			echo "Admin's request not found!";
			return;
		}

		$id = trim($this->input->post('id'));
		$tableName = trim($this->input->post('tableName'));
		$idColName = trim($this->input->post('idColName'));
		$statusColName = trim($this->input->post('statusColName'));

		if (empty($id) || empty($tableName) || empty($idColName) || empty($statusColName)) {
			echo 'Required Data is not provided!';
			return;
		}

		echo $this->Master_mod->unBlockStatus($id, $tableName, $idColName, $statusColName);
	}

	private function sendUserMail($subject, $msg, $to)
	{

		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
		$headers .= "From: ecom@tjceternity.com" . "\r\n";
		$headers .= 'Bcc: s.kukadia@tjc.me, ecom@tjc.me, techie04@outlook.com, pashtesahil2183@gmail.com' . "\r\n";

		if (mail($to, $subject, $msg, $headers)) {
			return 'success';
		}

		return 'Mail not sent!';
	}

	private function sendUserRejectionMail($subject, $domainName, $to, $fname, $lname, $reason)
	{

		$msg = "
            <html>
                <head>
                    <title>Order Rejection email</title>
                    <meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\">
                </head>
                <body bgcolor=\"#FFFFFF\" leftmargin=\"0\" topmargin=\"0\" marginwidth=\"0\" marginheight=\"0\">
                    <br/>
                    <table cellpadding='5' style=\"margin: 0 auto; width: 700; padding: 20px;\">
                        <tr style=\"color:black;text-align: center;line-height: 20px;\">
                            <td style=\"border:1px solid black;\"><br/>
                                <h3 style=\" font-weight: bold; font-family: calibri;color:black;\">{$domainName}</h3>
                                <p style=\"font-size: 16px; font-weight: bold; font-family: calibri;color:black;\">Hello,<span style='text-transform: capitalize;'>{$fname} {$lname}!</span> Your order has been rejected!</p>
                            </td>
                        </tr>
                        <tr style=\"color:black; text-align: center; line-height: 20px;\">
                            <td style=\"border: 1px solid black;\">
                                <h4 style=\"font-size: 14px; font-weight: bold; font-family: calibri;color:black;\">{$reason}</h3>
                            </td>
                        </tr>
                    </table>
                </body>
            </html>
        ";

		return $this->sendUserMail($subject, $msg, $to);
	}

	function edit_completion_status()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}

		$orderId = trim($this->input->post('orderid'));
		$completionStatus = trim($this->input->post('completion_status'));

		if (empty($orderId) || !isset($completionStatus)) {
			echo 'Required Details are not provided!';
			return;
		}

		$validateOperation = $this->Master_mod->validateOrderOperation($orderId, $_SESSION['log_userid']);

		if ($_SESSION['log_role'] != '1' && empty($validateOperation)) {
			echo "You don't have the authority!";
			return;
		}

		if ($completionStatus != '0' && $completionStatus != '2' && $completionStatus != '3' && $completionStatus != '4') {
			echo 'Completion status provided is wrong!';
			return;
		}

		if ($completionStatus == '4') {
			$rejectionReason = trim($this->input->post('reason'));

			if (empty($rejectionReason)) {
				echo 'Please enter the reason for rejecting the order!';
				return;
			}

			$details = $this->Master_mod->getOrderedUserDetails($orderId);
			if (empty($details)) {
				echo "Something wen't wrong!";
				return;
			}

			$this->sendUserRejectionMail('Order rejected!', $details->domainname, openssl_decrypt($details->email, CIPHER_ALGORITHM, ALGORITHM_KEY), $details->fname, $details->lname, $rejectionReason);
			$this->Master_mod->add_rejected_order_log(['order_id' => $orderId, 'by_domain' => $_SESSION['log_userid'], 'reason' => $rejectionReason]);
		}

		$this->Master_mod->addStatusLog($orderId, $completionStatus, $_SESSION['log_userid'], $_SESSION['log_domainname']);

		echo $this->Master_mod->editCompletionStatus($orderId, $completionStatus);
	}

	function complete_order()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}

		$orderId = $this->input->post('orderId');

		if (empty($orderId)) {
			echo 'Order Id not provided!';
			return;
		}

		// Order only completed by super admin or by the domain who provided it
		$validateOperation = $this->Master_mod->validateOrderOperation($orderId, $_SESSION['log_userid']);
		if ($_SESSION['log_role'] != '1' && empty($validateOperation)) {
			echo "You don't have the authority!";
			return;
		}

		$this->Master_mod->addStatusLog($orderId, 1, $_SESSION['log_userid'], $_SESSION['log_domainname']);

		echo $this->Master_mod->completeOrder($orderId);
		return;
	}

	function permanent_deletion()
	{
		if (empty($_SESSION['log_userid'])) {
			echo "Admin's request not found!";
			return;
		}

		$id = trim($this->input->post('id'));
		$tableName = trim($this->input->post('tableName'));
		$idColName = trim($this->input->post('idColName'));

		if (empty($id) || empty($tableName) || empty($idColName)) {
			echo 'Required Data is not provided!';
			return;
		}

		echo $this->Master_mod->deletePermanently($id, $tableName, $idColName);
	}

	function edit_diamond_shapes()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
			return;
		}

		$id = trim($this->input->post('id'));

		if (empty($id)) {
			echo 'Id not provided!';
			return;
		}

		$type = trim($this->input->post('type'));
		$sequence = trim($this->input->post('sequence'));

		$tableName = 'diamondshape';

		if (!empty($_FILES['file']['name'])) {
			$new_name = time() . $_FILES["file"]['name'];
			$new_name = str_replace(' ', '_', $new_name);
			$config['file_name'] = $new_name;
			$config['upload_path'] = "assets/demo/images/shapes";
			$config['allowed_types'] = 'jpeg|jpg|png|webp|gif';
			$this->load->library('upload', $config);
			if (!$this->upload->do_upload('file')) {
				echo $this->upload->display_errors();
				return;
			} else {
				$this->db->WHERE('id', $id)->UPDATE($tableName, array('image' => $new_name));
			}
		}

		if (!empty($type)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('shapetype' => $type));
		}

		if (!empty($sequence)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('sequence' => $sequence));
		}

		$currentTime = date('Y-m-d H:i:s');
		$this->db->WHERE('id', $id)->UPDATE($tableName, array('updatetime' => $currentTime));
		echo 'success';
	}

	function edit_diamond_spreads()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
			return;
		}

		$id = trim($this->input->post('id'));

		if (empty($id)) {
			echo 'Id not provided!';
			return;
		}

		$type = trim($this->input->post('type'));
		$sequence = trim($this->input->post('sequence'));
		$spread_group = trim($this->input->post('spread-group'));

		$tableName = 'diamondspreadmaster';

		if (!empty($_FILES['file']['name'])) {
			$new_name = time() . $_FILES["file"]['name'];
			$new_name = str_replace(' ', '_', $new_name);
			$config['file_name'] = $new_name;
			$config['upload_path'] = "assets/demo/images/spreads";
			$config['allowed_types'] = 'jpeg|jpg|png|webp|gif';
			$this->load->library('upload', $config);
			if (!$this->upload->do_upload('file')) {
				echo $this->upload->display_errors();
				return;
			} else {
				$this->db->WHERE('id', $id)->UPDATE($tableName, array('image' => $new_name));
			}
		}

		if (!empty($type)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('diamondspreadname' => $type));
		}

		if (!empty($spread_group)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('group' => $spread_group));
		}

		if (!empty($sequence)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('sequence' => $sequence));
		}

		$currentTime = date('Y-m-d H:i:s');
		$this->db->WHERE('id', $id)->UPDATE($tableName, array('updatedatetime' => $currentTime));
		echo 'success';
	}

	function edit_quality()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
			return;
		}

		$id = trim($this->input->post('id'));

		if (empty($id)) {
			echo 'Id not provided!';
			return;
		}

		$type = trim($this->input->post('type'));
		$sequence = trim($this->input->post('sequence'));

		$tableName = 'diamondqualitymaster';

		if (!empty($type)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('diamondqt' => $type));
		}

		if (!empty($sequence)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('sequence' => $sequence));
		}

		$currentTime = date('Y-m-d H:i:s');
		$this->db->WHERE('id', $id)->UPDATE($tableName, array('updatedatetime' => $currentTime));
		echo 'success';
	}

	function edit_metal()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
			return;
		}

		$id = trim($this->input->post('id'));

		if (empty($id)) {
			echo 'Id not provided!';
			return;
		}

		$type = trim($this->input->post('type'));
		$sequence = trim($this->input->post('sequence'));

		$tableName = 'metalkarat';

		if (!empty($type)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('karat' => $type));
		}

		if (!empty($sequence)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('sequence' => $sequence));
		}

		$currentTime = date('Y-m-d H:i:s');
		$this->db->WHERE('id', $id)->UPDATE($tableName, array('updatetime' => $currentTime));
		echo 'success';
	}

	function edit_metal_color()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
			return;
		}

		$id = trim($this->input->post('id'));

		if (empty($id)) {
			echo 'Id not provided!';
			return;
		}

		$name = trim($this->input->post('name'));
		$color = trim($this->input->post('color'));
		$sequence = trim($this->input->post('sequence'));

		$tableName = 'metalcolor';

		if (!empty($type)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('colorname' => $name));
		}

		if (!empty($color)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('circlecolor' => $color));
		}

		if (!empty($sequence)) {
			$this->db->WHERE('id', $id)->UPDATE($tableName, array('sequence' => $sequence));
		}

		$currentTime = date('Y-m-d H:i:s');
		$this->db->WHERE('id', $id)->UPDATE($tableName, array('updatetime' => $currentTime));
		echo 'success';
	}

	function edit_product($id)
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
			return;
		}

		$productData = $this->Master_mod->getProductData($id);
		if (empty($productData)) {
			redirect('/products');
			return;
		}

		$data['productDetails'] = $productData;
		$data['diamondShapes'] = $this->Master_mod->getOptions('diamondshape');
		$data['diamondSpreads'] = $this->Master_mod->getOptions('diamondspreadmaster');
		$data['diamondQualities'] = $this->Master_mod->getOptions('diamondqualitymaster');
		$data['ringSizes'] = $this->Master_mod->getOptions('ringsizeymaster');
		$data['metals'] = $this->Master_mod->getOptions('metalkarat');
		$this->load->view('master/product-manager', $data);
	}

	function edit_product_details()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$id = $this->input->post('id');
		if (empty($id)) {
			echo 'Product Id not provided!';
			return;
		}

		$updData = $this->input->post();
		unset($updData['id']);

		echo $this->Master_mod->editProductDetails($id, $updData);
	}

	function delete_domain()
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
		}

		$id = trim($this->input->post('domainId'));
		if (empty($id)) {
			echo 'Domain Id is not provided!';
			return;
		}

		$this->Master_mod->deletePermanently($id, 'domainmaster', 'id');
		echo $this->Master_mod->deletePermanently($id, 'domaindata', 'domainid');
	}

	function delete_multiple_media()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$mediaIds = trim($this->input->post('media'));

		if (empty($mediaIds)) {
			echo 'Media Id(s) required!';
			return;
		}

		$mediaIds = json_decode($mediaIds);
		if (empty($mediaIds) || sizeof($mediaIds) <= 0) {
			echo 'Media Id(s) required!';
			return;
		}

		foreach ($mediaIds as $mediaId) {
			$this->Master_mod->deletePermanently($mediaId, 'productgallary', 'id');
		}

		echo 'success';
		return;
	}

	function delete_multiple_products()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}

		$productIds = trim($this->input->post('products'));

		if (empty($productIds)) {
			echo 'Media Id(s) required!';
			return;
		}

		$productIds = json_decode($productIds);
		if (empty($productIds) || sizeof($productIds) <= 0) {
			echo 'Media Id(s) required!';
			return;
		}

		foreach ($productIds as $productId) {
			$product_id = $productId->id ?: $productId;
			$this->Master_mod->deletePermanently($product_id, 'productmaster', 'id');
			$this->Master_mod->deletePermanently($product_id, 'domaindata', 'productid');
		}

		echo 'success';
		return;
	}

	function delete_domain_products()
	{
		if ($_SESSION['log_role'] != '1') {
			echo "You don't have the authority!";
			return;
		}

		$domain_id = trim($this->input->post('domainId'));
		$product_ids = json_decode(trim($this->input->post('products')));

		if (empty($domain_id)) {
			echo 'Domain not found!';
			return;
		}

		if (empty($product_ids)) {
			echo 'Products not selected!';
			return;
		}

		$traverse_child_domains = true; // search for vendor's child id
		$current_domain_id = $domain_id; // set current domain id
		$domain_ids = [$domain_id]; // this will store all the vendor ids
		while ($traverse_child_domains) {
			$domain_data = $this->Master_mod->get_domain_data($current_domain_id); // get the domain data of the current id
			if ($domain_data->num_rows() == 0) { // if domain data not found end the traversal
				$traverse_child_domains = false;
				break;
			}

			// if data found push the domain id in the array and change the current domain id
			$current_domain_id = $domain_data->row()->id;
			array_push($domain_ids, $current_domain_id);
		}

		$domain_ids_implode = implode(" OR domainid=", $domain_ids);
		$product_ids_implode = implode(" OR productid=", $product_ids);

		$domains_selection_clause = "(domainid={$domain_ids_implode})";
		$product_selection_clause = "(productid={$product_ids_implode})";
		echo $this->Master_mod->prm_delete_domain_products($domains_selection_clause, $product_selection_clause);
	}

	function fetch_entire_domain_data()
	{
		if ($_SESSION['log_role'] != '1') return;

		$domain_id = trim($this->input->post('domainId', TRUE));
		$limit = $this->input->post('limit');
		$offset = $this->input->post('offset');
		$page_params = json_decode($this->input->post('pageParams'));

		if (empty($domain_id) || empty($limit)) return;

		// $limit = 50;
		// $offset = 0;
		// $response = [];
		// while(true) {
		$data = $this->Master_mod->fetch_entire_domain_data($domain_id, $limit, $offset, $page_params);
		//  if(!$data || sizeof($data) == 0) break;
		//  $response = array_merge($response, $data);
		//  $offset += $limit;
		// }
		$data['products'] = $data;
		echo json_encode($data);
	}

	function update_domain_data_prices()
	{
		if ($_SESSION['log_role'] != '1') return;

		$domain_id = trim($this->input->post('domainId', TRUE));
		$domain_data = trim($this->input->post('domainData'));

		if (empty($domain_id)) {
			echo 'Credentials required!';
			return;
		}

		$domain_data = json_decode($domain_data);
		if (empty($domain_data)) {
			echo 'Domain Data required!';
			return;
		}

		foreach ($domain_data as $data) {
			$product_id = trim($data->productid);
			if (empty($product_id)) {
				echo 'Product Id is missing in the field!';
				return;
			}

			$currQuery = $this->Master_mod->get_currency_type($domain_id);
			if (empty($currQuery)) {
				echo 'Your domain is not present!';
				return;
			}

			$currencyType = strtolower(trim($currQuery->currency));
			$currSymbol = ($currencyType == 'usd') ? '$' : '€';

			$upd_data = [];
			$domainDtQuery = $this->Master_mod->get_data_price($domain_id, $product_id);
			if (empty($domainDtQuery)) continue;

			$unit_price = trim(preg_replace('/[$,\'%"`~;:€]/', '', $data->unitprice));
			$selling_price = trim(preg_replace('/[$,\'%"`~;:€]/', '', $data->sellingprice));
			$markup = trim(preg_replace('/[$,\'%"`~;:€]/', '', $data->markup));
			$margin = trim(preg_replace('/[$,\'%"`~;:€]/', '', $data->margin));

			$unit_cost = trim(preg_replace('/[$,\'%"`~;:€]/', '', $domainDtQuery->price));
			$opr_str = trim($domainDtQuery->opr_str);

			if (!empty($unit_price)) {
				$upd_data['price'] = $currSymbol . round($unit_price, 2);
				if (!empty($opr_str)) {
					$operand = trim(preg_replace('/[*\/+-]/', '', $opr_str));
					if (preg_match('/^[*]/', $opr_str)) $opr_selling_price = $currSymbol . round($unit_price * $operand, 2);
					else if (preg_match('/^[\/]/', $opr_str)) $opr_selling_price = $currSymbol . round($unit_price / $operand, 2);
					else if (preg_match('/^[+]/', $opr_str)) $opr_selling_price = $currSymbol . round($unit_price + $operand, 2);
					else if (preg_match('/^[-]/', $opr_str)) $opr_selling_price = $currSymbol . round($unit_price - $operand, 2);
					$upd_data['sellingprice'] = $opr_selling_price;
					$upd_data['markup'] = 0;
					$upd_data['margin'] = 0;
				} else {
					$upd_data['sellingprice'] = $currSymbol . ($unit_price + round($unit_price * (trim($domainDtQuery->markup) / 100), 2));
				}
			} else if (!empty($selling_price)) {
				$upd_data['sellingprice'] = $currSymbol . round($selling_price, 2);
				$upd_data['markup'] = round(((($selling_price - $unit_cost) / $unit_cost) * 100), 2);
				$upd_data['margin'] = round(((($selling_price - $unit_cost) / $selling_price) * 100), 2);
				$upd_data['opr_str'] = '';
			} else if (isset($markup) && $markup != "") {
				$upd_data['markup'] = $markup;
				$sellingPriceVal = ($unit_cost * ($markup / 100)) + $unit_cost;
				$upd_data['margin'] = round(((($sellingPriceVal - $unit_cost) / $sellingPriceVal) * 100), 2);
				$upd_data['sellingprice'] = $currSymbol . round($sellingPriceVal, 2);
				$upd_data['opr_str'] = '';
			} else if (isset($margin) && $margin != "") {
				$upd_data['margin'] = $margin;
				$sellingPriceVal = ($unit_cost / ((100 - $margin) / 100));
				$upd_data['markup'] = round(((($sellingPriceVal - $unit_cost) / $unit_cost) * 100), 2);
				$upd_data['sellingprice'] = $currSymbol . round($sellingPriceVal, 2);
				$upd_data['opr_str'] = '';
			}

			if (!$this->Master_mod->bulk_upd_domain_data_prices($domain_id, $product_id, $upd_data)) continue;
		}

		echo 'success';
	}

	function fetch_entire_products_data()
	{
		if ($_SESSION['log_role'] != '1') return;

		$limit = $this->input->post('limit');
		$offset = $this->input->post('offset');
		$page_params = json_decode($this->input->post('pageParams'));

		$data['products'] = $this->Master_mod->fetch_all_master_products($limit, $offset, $page_params);
		echo json_encode($data);
	}

	function bulk_main_data_operations()
	{
		if ($_SESSION['log_role'] != '1') return;

		$opr_method = strtolower(trim($this->input->post('operationMethod', TRUE)));
		$products_data = json_decode($this->input->post('products'));

		if (empty($opr_method) || !preg_match('/insert|update/', $opr_method)) {
			echo 'Operation method is invalid!';
			return;
		}

		if (empty($products_data)) {
			echo 'Products Data is required!';
			return;
		}

		if ($opr_method == 'insert') {
			foreach ($products_data as $product) {
				// check for product availability
				if (!empty($this->Master_mod->productmaster_product_availabilty(['ringtype' => $product->ringtype, 'diamondshape' => $product->diamondshape, 'diamondspread' => $product->diamondspread, 'diamondtype' => $product->diamondtype, 'diamondquality' => $product->diamondquality, 'stylenumber' => $product->stylenumber, 'Perstonewtinfraction' => $product->Perstonewtinfraction, 'size' => $product->size, 'metal' => $product->metal]))) {
					continue;
				}

				$this->Master_mod->insert_bulk_main_data($product);
			}
			echo 'success';
			return;
		} else if ($opr_method == 'update') {
			$row_count = 1;
			foreach ($products_data as $product) {
				$product_id = trim($product->id);
				if (empty($product_id)) {
					echo "On row {$row_count} -> Product id is absent!";
					return;
				}

				// check if product present
				if ($this->Master_mod->check_product_availability($product_id) == 0) {
					echo "On row {$row_count} -> Product with id - {$product_id} is not present in database!";
					return;
				}

				$row_count++;
				unset($product->id);
				$this->Master_mod->update_bulk_main_data($product_id, $product);
			}

			echo 'success';
			return;
		}

		echo 'Invalid operation!';
	}

	/* new media upload process started */
	function media()
	{
		if (empty($_SESSION['log_userid']) && $_SESSION['log_role'] != '1') {
			redirect('/master/');
		}

		$metalColor = trim($this->input->get('metalcolor'));
		$mediaType = trim($this->input->get('mediatype'));
		$status = strtolower(trim($this->input->get('status')));

		$this->load->library('pagination');
		$config['base_url'] = base_url('master/media');
		$config['per_page'] = 25;
		$config['total_rows'] = $this->Master_mod->mediaCount();
		$config['reuse_query_string'] = true;
		$this->pagination->initialize($config);

		$searchedVal = trim($_GET['s']);

		if (isset($searchedVal)) {
			$searchedVal = str_replace('+', ' ', $searchedVal);
			$searchedVal = str_replace('*-', '/', $searchedVal);
		}

		$data['metal_colors'] = $this->Master_mod->fetchMetalColors();
		$data['media_arr'] = !empty($searchedVal) ? $this->Master_mod->get_searched_gallery($searchedVal, $config['per_page'], $this->uri->segment(3)) : $this->Master_mod->get_product_gallery($metalColor, $mediaType, $status, $config['per_page'], $this->uri->segment(3));
		$this->load->view('master/media', $data);
	}

	function media_upload()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			redirect('/master');
		}
		$this->load->view('master/media-upload');
	}

	function upload_mass_media()
	{
		if (empty($_SESSION['log_userid']) || $_SESSION['log_role'] != '1') {
			echo json_encode(['status' => 'error', 'msg' => 'Administrator not found!']);
			return;
		}

		$extensions_list = ['.jpg', '.jpeg', '.png', '.mp4', '.gif', '.webp'];
		$extension = trim($this->input->post('extension', true));
		$name_without_ext = trim($this->input->post('name-without-ext', true));

		if (!(in_array($extension, $extensions_list))) {
			echo json_encode(['status' => 'error', 'msg' => 'File is not an image or video!']);
			return;
		}

		$media_file_name = $_FILES['media']['name'];
		if (empty($media_file_name) || empty($name_without_ext)) {
			echo json_encode(['status' => 'error', 'msg' => 'File name is invalid!']);
			return;
		}

		$name_data_arr = explode('~', $name_without_ext);
		if (sizeof($name_data_arr) != 6) {
			echo json_encode(['status' => 'error', 'msg' => 'Format of the data present in the name is invalid!']);
			return;
		}

		$style_no = trim($name_data_arr[0]);
		$shape_id = trim($name_data_arr[1]);
		$spread_id = trim($name_data_arr[2]);
		$carat_weight_id = trim($name_data_arr[3]);
		$metal_color_tag = strtolower(trim($name_data_arr[4]));
		$sequence = trim($name_data_arr[5]);

		$shape = trim($this->Master_mod->get_single_data_using_id($shape_id, 'diamondshape')->shapetype);
		if (empty($shape)) {
			echo json_encode(['status' => 'error', 'msg' => "Shape with id - '{$shape_id}' not found!"]);
			return;
		}

		$spread = trim($this->Master_mod->get_single_data_using_id($spread_id, 'diamondspreadmaster')->diamondspreadname);
		if (empty($spread)) {
			echo json_encode(['status' => 'error', 'msg' => "Diamond Spread with id - '{$spread_id}' not found!"]);
			return;
		}

		$carat_weight = trim($this->Master_mod->get_single_data_using_id($carat_weight_id, 'fractionstoneweight')->weight);
		if (empty($carat_weight)) {
			echo json_encode(['status' => 'error', 'msg' => "Carat Weight with id - '{$carat_weight_id}' not found!"]);
			return;
		}

		$metal_colors_list = ['wg' => 'White Gold', 'yg' => 'Yellow Gold', 'rg' => 'Rose Gold', 'w' => 'White'];
		$metal_color = $metal_colors_list[$metal_color_tag];
		if (empty($metal_color)) {
			echo json_encode(['status' => 'error', 'msg' => "Metal Color tag - '{$metal_color_tag}' is invalid!"]);
			return;
		}

		if (empty($sequence)) {
			echo json_encode(['status' => 'error', 'msg' => "Sequence shouldn't be empty!"]);
			return;
		}

		$media_type = $extension == '.mp4' ? 'Video' : 'Image';
		$media_folder = $media_type == 'Video' ? 'videos' : 'images';

		$new_file_name = $_FILES['media']['name'];
		if (!move_uploaded_file($_FILES['media']['tmp_name'], FILES_ROOT . "assets/demo/images/products/{$media_folder}/{$new_file_name}")) {
			echo json_encode(['status' => 'error', 'msg' => "Error while uploading!"]);
			return;
		}

		$media_ins_data = ['style_number' => $style_no, 'diamond_shape' => $shape, 'diamond_spread' => $spread, 'carat_weight' => $carat_weight, 'metal_color' => $metal_color, 'media_type' => $media_type, 'file' => $new_file_name, 'sequence' => $sequence, 'ip' => $this->input->ip_address()];
		if (!$this->Master_mod->insert_media($media_ins_data)) {
			echo json_encode(['status' => 'error', 'msg' => "Insertion in database goes wrong!"]);
			return;
		}

		echo json_encode(['status' => 'success', 'msg' => "Successfully inserted!"]);
		return;
	}

	function update_status()
	{
		$table_name = trim($this->input->post('tableName'));
		$element_id = trim($this->input->post('elementId'));
		$status = trim($this->input->post('status'));
		$col_name = trim($this->input->post('colName'));

		if (empty($table_name) || empty($element_id) || empty($status) || empty($col_name)) {
			echo 'Credentials required!';
			return;
		}

		if ($col_name == 'status') {
			$status = ($status == 'active') ? 1 : 0;
		}

		echo $this->Master_mod->update_status($table_name, $element_id, $status, $col_name);
	}

	function delete_tag()
	{
		$table_name = trim($this->input->post('tableName', true));
		$element_id = trim($this->input->post('elementId', true));

		if (empty($table_name) || empty($element_id)) {
			echo 'Credentials required!';
			return;
		}

		echo $this->Master_mod->delete_element($element_id, $table_name);
	}

	function update_element()
	{
		$element_id = trim($this->input->post('elementId', true));
		$table_name = trim($this->input->post('tableName', true));
		$col_name = trim($this->input->post('colName', true));
		$value = trim($this->input->post('value', true));

		if (empty($element_id) || empty($col_name) || empty($table_name)) {
			echo 'Credentials Required!';
			return;
		}

		echo $this->Master_mod->update_element($element_id, $table_name, $col_name, $value);
		return;
	}

	function delete_multiple()
	{
		$element_ids = json_decode($this->input->post('elementIds'));
		$table_name = $this->input->post('tableName');

		if (empty($table_name)) {
			echo 'Credentials required!';
			return;
		}

		if (empty($element_ids)) {
			echo 'No selected items found!';
			return;
		}

		foreach ($element_ids as $element_id) {
			$this->Master_mod->delete_element($element_id, $table_name);
		}

		echo 'success';
	}
	/* new media upload process ended */

	/* edit_settings page functioning - started */
	function edit_settings($vendor_id)
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}

		$details = $this->Master_mod->get_vendor_details($vendor_id);
		if (empty($details)) {
			redirect('/master/domainmaster');
			return;
		}

		$access = $this->Master_mod->validateDomainDataAccess($vendor_id, $_SESSION['log_userid']);
		if ($_SESSION['log_role'] != '1' && empty($access)) {
			echo 'Access denied!';
			return;
		}

		$data['vendor_details'] = $details;
		$this->load->view('master/edit-vendor-settings', $data);
	}

	function edit_settings_operations($vendor_id, $redirection = false)
	{
		if (empty($_SESSION['log_userid'])) {
			redirect('/master');
			return;
		}

		if (empty($redirection)) {
			$access = $this->Master_mod->validateDomainDataAccess($vendor_id, $_SESSION['log_userid']);
			if ($_SESSION['log_role'] != '1' && empty($access)) {
				echo 'Access denied!';
				return;
			}
		} else {
			if ($_SESSION['log_userid'] != $vendor_id) {
				echo 'Access denied!';
				return;
			}
		}

		$sender_mail = trim($this->input->post('sender-mail', true));
		$receiver_mail = trim($this->input->post('receiver-mail', true));
		$gold_base = trim($this->input->post('gold-base', true));
		$platinum_base = trim($this->input->post('platinum-base', true));
		$base_permission = strtolower(trim($this->input->post('base-permission', true)));
		$fixConversionRatesOption = strtolower(trim($this->input->post('fix-conversion-rates', true)));
		$usd_to_euro_rate = trim($this->input->post('usd-to-euro', true));
		$euro_to_usd_rate = trim($this->input->post('euro-to-usd', true));

		if (empty($sender_mail) || empty($receiver_mail) || empty($fixConversionRatesOption) || empty($gold_base) || empty($platinum_base) || empty($base_permission)) {
			echo 'Required data absent!';
			return;
		}

		if (!filter_var($sender_mail, FILTER_VALIDATE_EMAIL)) {
			echo 'Invalid Sender Mail!';
			return;
		}

		if (!filter_var($receiver_mail, FILTER_VALIDATE_EMAIL)) {
			echo 'Invalid Receiver Mail!';
			return;
		}

		if (!filter_var($gold_base, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2000]])) {
			echo 'Gold base should be an integer and greater than 2000!';
			return;
		}

		if (!filter_var($platinum_base, FILTER_VALIDATE_INT, ['options' => ['min_range' => 700]])) {
			echo 'Platinum base should be an integer and greater than 700!';
			return;
		}

		if ($fixConversionRatesOption == 'yes') {
			if (empty($usd_to_euro_rate) || empty($euro_to_usd_rate)) {
				echo 'One of the rate is missing!';
				return;
			}
		} else {
			$usd_to_euro_rate = '';
			$euro_to_usd_rate = '';
		}

		$base_permission = $base_permission == 'yes' ? 1 : 0;

		$edit_data = ['sendermail' => $sender_mail, 'receivermail' => $receiver_mail, 'isfixed_conversion' => $fixConversionRatesOption == 'yes' ? 1 : 0, 'usd_to_euro' => $usd_to_euro_rate, 'euro_to_usd' => $euro_to_usd_rate, 'gold_base' => $gold_base, 'platinum_base' => $platinum_base, 'is_base_activation_permitted' => $base_permission];

		$edit_response = $this->Master_mod->edit_vendor_settings($vendor_id, $edit_data);
		if (empty($edit_response)) {
			echo 'Something went wrong! Please try again!!';
			return;
		}

		if (!empty($redirection)) {
			redirect("master/settings#profile-settings");
			return;
		}
		redirect("master/edit_settings/{$vendor_id}");
		return;
	}
	/* edit_settings page functioning - ended */

	function edit_vendor_gl_pl_bases()
	{
		$curr_logon_user = $_SESSION['log_userid'];
		if (empty($curr_logon_user)) {
			redirect('/master');
			return;
		}

		$vendor_details = $this->Master_mod->getDomainDetails($curr_logon_user);
		if (empty($vendor_details)) {
			echo 'Vendor not present!';
			return;
		}

		if ($vendor_details->is_base_activation_permitted == 0) {
			echo "Vendor don't have permission to update bases!";
			return;
		}

		$gold_base = trim($this->input->post('gold-base', true));
		$platinum_base = trim($this->input->post('platinum-base', true));

		if (empty($gold_base) || empty($platinum_base)) {
			echo 'Required data absent!';
			return;
		}

		if (!filter_var($gold_base, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2000]])) {
			echo 'Gold base should be an integer and greater than 2000!';
			return;
		}

		if (!filter_var($platinum_base, FILTER_VALIDATE_INT, ['options' => ['min_range' => 700]])) {
			echo 'Platinum base should be an integer and greater than 700!';
			return;
		}

		$edit_response = $this->Master_mod->edit_vendor_settings($curr_logon_user, ['gold_base' => $gold_base, 'platinum_base' => $platinum_base]);
		if (!$edit_response) {
			echo 'Something went wrong! Please try again!!';
			return;
		}

		redirect("master/settings#update-vnd-bases");
		return;
	}

	/*
	function upd_prd_base_prices()
	{
		if ($_SESSION['log_role'] != '1') {
			redirect('master/dashboard');
			return;
		}

		$domain_id = trim($this->input->post('domainId', TRUE));
		$operation = strtolower(trim($this->input->post('opr', TRUE)));

		$provider_curr_query = $this->Master_mod->checkDomainCurrency($_SESSION['log_userid']);
		$receiver_curr_query = $this->Master_mod->checkDomainCurrency($domain_id);
		$curr_el_currency_type = trim($provider_curr_query->currency);
		$dmt_currency_type = trim($receiver_curr_query->currency);

		if (empty($curr_el_currency_type) || empty($dmt_currency_type)) {
			echo 'Domain authentication failed!';
			return;
		}

		$symbol = strtolower($dmt_currency_type) == 'usd' ? '$' : '€';
		if (strtolower($curr_el_currency_type) != strtolower($dmt_currency_type)) {
			if ($provider_curr_query->isfixed_conversion == '1') {
				$rate = $curr_el_currency_type == 'USD' ? $provider_curr_query->usd_to_euro : $provider_curr_query->euro_to_usd;
			} else {
				$curr_rate_req = $this->curlRequest($curr_el_currency_type, $dmt_currency_type);
				if (empty($curr_rate_req['success'])) {
					echo 'Curl request failed!';
					return;
				}
				$rate = $curr_rate_req['rates'][$dmt_currency_type];
			}
		}

		$domain_products_list = $this->Master_mod->get_vendor_products($domain_id, $operation);
		if (empty($domain_products_list)) {
			echo 'Products not present!';
			return;
		}

		foreach ($domain_products_list as $prd) {
			$metal = strtolower(trim($prd->metal));

			if ($metal == 'platinum') {
				$metal_rate = trim($receiver_curr_query->platinum_base);
				$metal_rate = ($metal_rate + (($metal_rate * 10) / 100)) / 31.1034 * 0.95 / 0.999;
				$metal_rate += ($metal_rate * 22) / 100;
			} else {
				$cl_mt = $metal == '14k' ? 14 : 18;
				$gold_base = trim($receiver_curr_query->gold_base);
				$metal_rate = ($gold_base / 31.1034) * ($cl_mt / 24);
			}

			$total_metal_cost = $metal_rate * trim($prd->metalwt);
			$prd_cost = $total_metal_cost + trim($prd->diamondcost) + trim($prd->totallabour);
			$duty = empty(trim($prd->duty)) ? 0 : trim($prd->duty);
			if($symbol == '€') $duty = 0;
			$prd_unit_cost = $prd_cost + $duty;
			if(!empty($rate)) $prd_unit_cost *= $rate;

			$markup_val = trim($prd->markup);
			$margin_val = trim($prd->margin);
			$opr_str_val = trim($prd->opr_str);

			if (!empty($markup_val)) {
				$selling_price_val = ($prd_unit_cost * ($markup_val / 100)) + $prd_unit_cost;
				$margin_val = (($selling_price_val - $prd_unit_cost) / $selling_price_val) * 100;
				$clc_opr_str = '';
			} else if (!empty($margin_val)) {
				$selling_price_val = ($prd_unit_cost / ((100 - $margin_val) / 100));
				$markup_val = (($selling_price_val - $prd_unit_cost) / $prd_unit_cost) * 100;
				$clc_opr_str = '';
			} else if(!empty($opr_str_val)) {
				$markup_val = 0;
				$margin_val = 0;
				$clc_opr_str = $opr_str_val;
				$opr_value = trim(preg_replace('/[\/\+\-\*]/', '', $opr_str_val));
				if(preg_match('/^[+]/', $opr_str_val)) $selling_price_val = $prd_unit_cost + $opr_value;
				else if(preg_match('/^[-]/', $opr_str_val)) $selling_price_val = $prd_unit_cost - $opr_value;
				else if(preg_match('/^[\*]/', $opr_str_val)) $selling_price_val = $prd_unit_cost * $opr_value;
				else if(preg_match('/^[\/]/', $opr_str_val)) $selling_price_val = $prd_unit_cost / $opr_value;
			} else {
				$selling_price_val = $prd_unit_cost;
				$clc_opr_str = '';
				$margin_val = 0;
				$markup_val = 0;
			}

			$upd_dt = [ 'price' => $symbol . round($prd_unit_cost, 2), 'markup' => round($markup_val, 2), 'margin' => round($margin_val, 2), 'opr_str' => $clc_opr_str, 'sellingprice' => $symbol . round($selling_price_val, 2) ];
			$this->Master_mod->update_vendor_gold_base($upd_dt, [ 'dataid' => $prd->dataid ]);
		}

		echo 'success';
	}
	*/

	function upd_prd_base_prices()
	{

		$domain_id = trim($this->input->post('domainId', TRUE));
		$operation = strtolower(trim($this->input->post('opr', TRUE)));
		if ($_SESSION['log_role'] != '1') {
			$vnd_details = $this->Master_mod->getDomainDetails($domain_id);
			if (empty($vnd_details)) {
				redirect('master/dashboard');
				return;
			}

			if ($vnd_details->is_base_activation_permitted == 0) {
				echo "Permissions required!";
				return;
			}
		}

		$prd_vnd_id = !empty($vnd_details) ? $vnd_details->vendorid : $_SESSION['log_userid'];
		$provider_curr_query = $this->Master_mod->checkDomainCurrency(empty($prd_vnd_id) ? 1 : $prd_vnd_id);
		$receiver_curr_query = $this->Master_mod->checkDomainCurrency($domain_id);
		$curr_el_currency_type = trim($provider_curr_query->currency);
		$dmt_currency_type = trim($receiver_curr_query->currency);

		if (empty($curr_el_currency_type) || empty($dmt_currency_type)) {
			echo 'Domain authentication failed!';
			return;
		}

		$symbol = strtolower($dmt_currency_type) == 'usd' ? '$' : '€';
		if (strtolower($curr_el_currency_type) != strtolower($dmt_currency_type)) {
			if ($provider_curr_query->isfixed_conversion == '1') {
				$rate = $curr_el_currency_type == 'USD' ? $provider_curr_query->usd_to_euro : $provider_curr_query->euro_to_usd;
			} else {
				$curr_rate_req = $this->curlRequest($curr_el_currency_type, $dmt_currency_type);
				if (empty($curr_rate_req['success'])) {
					echo 'Curl request failed!';
					return;
				}
				$rate = $curr_rate_req['rates'][$dmt_currency_type];
			}
		}

		$domain_products_list = $this->Master_mod->get_vendor_products($domain_id, $operation);
		if (empty($domain_products_list)) {
			echo 'Products not present!';
			return;
		}

		foreach ($domain_products_list as $prd) {
			$metal = strtolower(trim($prd->metal));

			if ($metal == 'platinum') {
				$metal_rate = trim($receiver_curr_query->platinum_base);
				$metal_rate = ($metal_rate + (($metal_rate * 10) / 100)) / 31.1034 * 0.95 / 0.999;
				$metal_rate += ($metal_rate * 22) / 100;
			} else {
				$cl_mt = $metal == '14k' ? 14 : 18;
				$gold_base = trim($receiver_curr_query->gold_base);
				$metal_rate = ($gold_base / 31.1034) * ($cl_mt / 24);
				$metal_rate += ($metal_rate * (12 / 100));
			}

			$total_metal_cost = $metal_rate * trim($prd->metalwt);
			$prd_cost = $total_metal_cost + trim($prd->diamondcost) + trim($prd->totallabour);
			$duty = empty(trim($prd->duty)) ? 0 : trim($prd->duty);
			$prd_unit_cost = $prd_cost + $duty;
			if (!empty($rate)) $prd_unit_cost *= $rate;

			$markup_val = trim($prd->markup);
			$margin_val = trim($prd->margin);
			$opr_str_val = trim($prd->opr_str);

			if (!empty($markup_val)) {
				$selling_price_val = ($prd_unit_cost * ($markup_val / 100)) + $prd_unit_cost;
				$margin_val = (($selling_price_val - $prd_unit_cost) / $selling_price_val) * 100;
				$clc_opr_str = '';
			} else if (!empty($margin_val)) {
				$selling_price_val = ($prd_unit_cost / ((100 - $margin_val) / 100));
				$markup_val = (($selling_price_val - $prd_unit_cost) / $prd_unit_cost) * 100;
				$clc_opr_str = '';
			} else if (!empty($opr_str_val)) {
				$markup_val = 0;
				$margin_val = 0;
				$clc_opr_str = $opr_str_val;
				$opr_value = trim(preg_replace('/[\/\+\-\*]/', '', $opr_str_val));
				if (preg_match('/^[+]/', $opr_str_val)) $selling_price_val = $prd_unit_cost + $opr_value;
				else if (preg_match('/^[-]/', $opr_str_val)) $selling_price_val = $prd_unit_cost - $opr_value;
				else if (preg_match('/^[\*]/', $opr_str_val)) $selling_price_val = $prd_unit_cost * $opr_value;
				else if (preg_match('/^[\/]/', $opr_str_val)) $selling_price_val = $prd_unit_cost / $opr_value;
			} else {
				$selling_price_val = $prd_unit_cost;
				$clc_opr_str = '';
				$margin_val = 0;
				$markup_val = 0;
			}

			$upd_dt = ['metalrate' => round($metal_rate, 2), 'metalcost' => round($total_metal_cost, 2), 'cost' => round($prd_cost, 2), 'unitcost' => round($prd_cost + $duty, 2), 'forex' => round($rate, 2), 'price' => $symbol . round($prd_unit_cost, 2), 'markup' => round($markup_val, 2), 'margin' => round($margin_val, 2), 'opr_str' => $clc_opr_str, 'sellingprice' => $symbol . round($selling_price_val, 2)];
			// 			$upd_dt = [ price' => $symbol . round($prd_unit_cost, 2), 'markup' => round($markup_val, 2), 'margin' => round($margin_val, 2), 'opr_str' => $clc_opr_str, 'sellingprice' => $symbol . round($selling_price_val, 2) ];
			$this->Master_mod->update_vendor_gold_base($upd_dt, ['dataid' => $prd->dataid]);
		}

		echo 'success';
	}
}
