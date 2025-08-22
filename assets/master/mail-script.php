<?php

    $method = $_POST['method'];
    if(empty($method)) {
        echo 'Method is required to send mail!';
        return;
    }

    function sendPasswordMail($from, $to, $domainName, $username, $password) {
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
                                <p style=\"font-size: 20px;  font-family: calibri; color:#000;margin: 50px 0;\">We will get back to you in 2 to 3 working days.</p>
                            </td>
                        </tr>
                    </table>
                </body>
            </html>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: {$from}" . "\r\n";
        $headers .= 'Cc: myshahapur@gmail.com' . "\r\n";
        $headers .= 'Bcc: s.kukadia@tjc.me, ecom@tjc.me' . "\r\n";

        if(mail($to, $subject, $msg, $headers)) {
            return 'success';
        } 

        return 'Mail not sent!';
    }

    $from = $_POST['from'];
    $to = $_POST['to'];

    if(empty($from) || empty($to)) {
        echo 'From & To parameter is required!';
        return;
    }

    if($method == 'sendPass') {
        $username = $_POST['username'];
        $domainName = $_POST['domainName'];
        $password = $_POST['password'];
        echo sendPasswordMail($from, $to, $domainName, $username, $password);
    }

?>