<?php

error_reporting(0);
class Mail extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }

    private function send_mail($subject, $msg, $config, $from, $from_name, $to) { 
        $this->load->library('email', $config);
        $this->email->set_mailtype('html');
        $this->email->message($msg);
        $this->email->set_header('Content-Type', 'text/html');
        $this->email->from($from, $from_name);
        $this->email->to($to);
        $this->email->subject($subject);

        return $this->email->send() ? 'success' : 'Mail not sent!';
	}

    private function generate_message($domain_name, $details_arr) { 
        $detailsHtml = '';
        foreach($details_arr as $detail) {
            $detailsHtml .= "
                <tr style='text-transform: uppercase;'>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail->metal}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail->metalColor}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail->diamondSpread}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail->styleNumber}</td>
                    <td style='border: 1px solid rgba(61, 61, 61, 0.8);'>{$detail->size}</td>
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
                                <td><span style='font-size: 2.275rem; margin-top: -15px; text-transform: lowercase; font-weight: bold;'>{$domain_name}</span></td>
                            </tr>
                        </tfoot>
                    </table>
                </center>
            </body>
            </html>
        ";
        
        return $msg;
	}

    private function shoot_cavrois_mail($subject, $sender_mail, $sender_name, $password, $domain_name, $to, $details_arr) {
        $mail_msg = $this->generate_message($domain_name, $details_arr);

        $config = array(
            'Content-Type' => 'text/html',
            'mailtype'  => 'html',
            'charset'   => 'utf-8',
            'protocol'  => 'smtp',
            'smtp_host' => 'smtp.office365.com',
            'smtp_port' => 587,
            'smtp_crypto' => 'starttls', // or 'tls'
            'smtp_user' => $sender_mail,
            'smtp_pass' => $password,
        );

        return $this->send_mail($subject, $mail_msg, $config, $sender_mail, $sender_name, $to);
    }

    function cavrois()
    {
        $method = trim($this->input->post('_method'));
        if (empty($method)) {
            echo 'Method is required to send mail!';
            return;
        }

        if($method == 'USER_ORDER_MAIL') {
            $sender_mail = strtolower(trim($this->input->post('_sender_mail')));
            $domain_name = strtolower(trim($this->input->post('_domain_name')));
            $user_mail = strtolower(trim($this->input->post('_to')));
            $order_details = json_decode($this->input->post('_order_details'));
            $subject = 'Order placed!';
    
            echo $this->shoot_cavrois_mail($subject, $sender_mail, "Cavrois", "Jur5th4g2:22Jaz38(X!3C-.JgVzQ%4+SH=?", $domain_name, $user_mail, $order_details);
            return;
        }
    }
}

?>