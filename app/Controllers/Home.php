<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        //$this->sendTestEmail();
        return view("Home/index");
    }

    private function sendTestEmail()
    {
        $email = \config\Services::email();

        $email->setTo("tikkha1@gmail.com");

        $email->setSubject("Test Email");
        $email->setMessage("Hello from <i>CodeIgniter</i>");

        if ($email->send()) {

            echo "Email sent";

        } else {

            echo "Email not sent";
        }
    }
}
