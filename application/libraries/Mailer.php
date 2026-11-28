<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Mailer
{

    public $mail_config;
    private $sch_setting;

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->load->model('emailconfig_model');
        $this->CI->mail_config = $this->CI->emailconfig_model->getActiveEmail();
        $this->CI->load->model('setting_model');
        $this->sch_setting = $this->CI->setting_model->get();
    }

    public function send_mail($toemail, $subject, $body, $FILES = array(), $cc = "")
    {
        $mail_config = $this->CI->mail_config;
        if (empty($mail_config)) {
            log_message('error', 'MAIL send failed: no active email configuration.');
            return false;
        }

        $school_name  = !empty($this->sch_setting[0]['name']) ? $this->sch_setting[0]['name'] : 'School';
        $school_email = !empty($this->sch_setting[0]['email']) ? trim($this->sch_setting[0]['email']) : '';
        $smtp_email   = !empty($mail_config->smtp_username) ? trim($mail_config->smtp_username) : '';
        $from_email   = filter_var($smtp_email, FILTER_VALIDATE_EMAIL) ? $smtp_email : $school_email;

        if (!filter_var($from_email, FILTER_VALIDATE_EMAIL)) {
            log_message('error', 'MAIL send failed: configure a valid school or SMTP sender email address.');
            return false;
        }

        $mail          = new PHPMailer();
        $mail->CharSet = 'UTF-8';
        if ($mail_config->email_type == "smtp") {
            if (empty($mail_config->smtp_server)) {
                log_message('error', 'MAIL send failed: SMTP server is missing.');
                return false;
            }

            $mail->IsSMTP();
            $mail->SMTPAuth = $smtp_email !== '';
            if (!empty($mail_config->ssl_tls)) {
                $mail->SMTPSecure = $mail_config->ssl_tls;
            }
            $mail->Host     = $mail_config->smtp_server;
            $mail->Port     = !empty($mail_config->smtp_port) ? (int) $mail_config->smtp_port : 25;
            $mail->Username = $smtp_email;
            $mail->Password = $mail_config->smtp_password;
        } else {
            $mail->IsMail();
        }

        if (!$mail->SetFrom($from_email, $school_name)) {
            log_message('error', 'MAIL send failed: sender email address is invalid.');
            return false;
        }
        $mail->AddReplyTo($from_email, $school_name);
        if (!empty($FILES)) {
            if (isset($_FILES['files']) && !empty($_FILES['files'])) {
                $no_files = count($_FILES["files"]['name']);
                for ($i = 0; $i < $no_files; $i++) {
                    if ($_FILES["files"]["error"][$i] > 0) {
                        echo "Error: " . $_FILES["files"]["error"][$i] . "<br>";
                    } else {
                        $file_tmp  = $_FILES["files"]["tmp_name"][$i];
                        $file_name = $_FILES["files"]["name"][$i];
                        $mail->AddAttachment($file_tmp, $file_name);
                    }
                }
            }
        }
        if ($cc != "") {

            $mail->AddCC($cc);
        }

        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = trim(html_entity_decode(strip_tags(str_replace(array('<br>', '<br/>', '<br />'), "\n", $body)), ENT_QUOTES, 'UTF-8'));
        $mail->IsHTML(true);
        if (!$mail->AddAddress($toemail)) {
            log_message('error', 'MAIL send failed: recipient email address is invalid.');
            return false;
        }
        if ($mail->Send()) {
            return true;
        } else {
            log_message('error', 'MAIL send failed: ' . $mail->ErrorInfo);
            return false;
        }
    }

}
