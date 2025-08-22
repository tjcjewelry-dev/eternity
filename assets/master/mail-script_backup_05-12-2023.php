<?php

    $method = $_POST['method'];
    if(empty($method)) {
        echo 'Method is required to send mail!';
        return;
    }

    function sendPasswordMail($from, $to, $username, $password) {
        $subject = "Username & Password to access your dashboard..";

        $msg = "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Password Mail</title>
                <style>
                    * {
                        font-family: sans-serif;
                    }

                    table, td, tr {
                        border: 1px solid tomato;
                        border-collapse: collapse;
                    }
                    table td {
                        padding: 15px 20px;
                    }

                    table tr td:first-child {
                        background-color: #a6e6e6;
                        color: #f7f7f7;
                        font-weight: 600;
                    }
                </style>
            </head>
            <body>
                <table>
                    <tr>
                        <td>Username</td>
                        <td>{$username}</td>
                    </tr>
                    <tr>
                        <td>Password</td>
                        <td>{$password}</td>
                    </tr>
                </table>
            </body>
            </html>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: {$from}" . "\r\n";
        $headers .= 'Cc: myshahapur@gmail.com' . "\r\n";
        $headers .= 'Bcc: ecom@tjc.me, s.kukadia@tjc.me' . "\r\n";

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
        $password = $_POST['password'];
        echo sendPasswordMail($from, $to, $username, $password);
    }

?>