<?php
/**
 * PHPMailer main class.
 * This is a minimal stub for workspace demo purposes only.
 * For production, use the full PHPMailer from https://github.com/PHPMailer/PHPMailer
 */

namespace PHPMailer\PHPMailer;

class PHPMailer {
    const ENCRYPTION_STARTTLS = 'tls';
    public $isSMTP_called = false;
    public $Host;
    public $SMTPAuth;
    public $Username;
    public $Password;
    public $SMTPSecure;
    public $Port;
    public $From;
    public $FromName;
    public $Subject;
    public $Body;
    public $AltBody;
    public $isHTML = false;
    private $to = [];
    private $attachments = [];

    public function __construct($exceptions = false) {}
    public function isSMTP() { $this->isSMTP_called = true; }
    public function setFrom($address, $name = '') { $this->From = $address; $this->FromName = $name; }
    public function addAddress($address, $name = '') { $this->to[] = [$address, $name]; }
    public function addAttachment($path, $name = '') { $this->attachments[] = [$path, $name]; }
    public function isHTML($isHtml = true) { $this->isHTML = $isHtml; }
    public function send() { return true; }
}
