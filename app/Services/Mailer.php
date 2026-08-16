<?php
/**
 * Mailer Service
 * Wrapper for PHPMailer.
 */

namespace App\Services;

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\Models\Smtp;

class Mailer {
    protected $smtp;

    public function __construct() {
        $smtpModel = new Smtp();
        $this->smtp = $smtpModel->getDefault();
    }

    public function send($to, $subject, $body, $data = [], $logId = null) {
        if (!$this->smtp) {
            throw new \Exception("Default SMTP settings not found.");
        }

        // Handle Base URL (Fix for CLI/worker environments)
        if (isset($_SERVER['HTTP_HOST'])) {
            $baseUrl = 'http://' . $_SERVER['HTTP_HOST'] . explode('/index.php', $_SERVER['REQUEST_URI'])[0] . '/index.php';
        } else {
            $baseUrl = 'http://email-mkg-app.test/index.php';
        }

        // 1. Prepare Public Tokens & URLs
        $unsubscribeUrl = "";
        if (isset($data['unsubscribe_token'])) {
            $unsubscribeUrl = $baseUrl . "?route=unsubscribe&email=" . urlencode($to) . "&token=" . $data['unsubscribe_token'];
            if ($logId) {
                $unsubscribeUrl .= "&log_id=" . $logId;
            }
        }

        // 2. Replace Placeholders (First Name, Last Name, Unsubscribe URL, etc.)
        $replacements = [
            'unsubscribe_url' => $unsubscribeUrl,
            'email' => $to
        ];
        
        // Merge all contact data for replacement (first_name, last_name, etc.)
        foreach ($data as $key => $value) {
            if (is_scalar($value)) {
                $replacements[$key] = $value;
            }
        }

        foreach ($replacements as $key => $value) {
            $keyTag = '{{' . $key . '}}';
            $subject = str_replace($keyTag, $value, $subject);
            $body = str_replace($keyTag, $value, $body);
        }

        // 3. Tracking (Only if logId is provided)
        if ($logId) {
            // A. Link Rewriting (Track Clicks) - Improved Regex for single/double/no quotes
            $body = preg_replace_callback('/href=([\'"]?)([^>\'"]+)\1/i', function($matches) use ($baseUrl, $logId) {
                $quote = $matches[1];
                $originalUrl = $matches[2];
                
                // Skip tracking for system links or fragments
                if (strpos($originalUrl, 'mailto:') === 0 || 
                    strpos($originalUrl, '#') === 0 || 
                    strpos($originalUrl, '{{') !== false) {
                    return $matches[0];
                }
                
                $trackingUrl = $baseUrl . "?route=tracking/click&log_id=$logId&url=" . urlencode($originalUrl);
                return 'href=' . $quote . $trackingUrl . $quote;
            }, $body);

            // B. Open Tracking Pixel
            $pixelUrl = $baseUrl . "?route=tracking/open&log_id=$logId";
            $body .= '<img src="' . $pixelUrl . '" width="1" height="1" style="display:none !important;" />';
        }

        // 4. Global Unsubscribe Footer (Only append if not manually placed via placeholder)
        if (strpos($body, 'unsubscribe_url') === false && !empty($unsubscribeUrl)) {
            $footer = "<br><hr><p style='font-size:12px; color:#999; text-align:center;'>" .
                      "Has recibido este correo porque estás suscrito a nuestra lista.<br>" .
                      "<a href='$unsubscribeUrl'>Darse de baja / Unsubscribe</a></p>";
            $body .= $footer;
        }

        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = $this->smtp['host'];
            $mail->SMTPAuth   = !empty($this->smtp['username']);
            $mail->Username   = $this->smtp['username'];
            $mail->Password   = $this->smtp['password'];
            $mail->SMTPSecure = $this->smtp['encryption'] === 'none' ? false : $this->smtp['encryption'];
            $mail->Port       = $this->smtp['port'];

            // Recipients
            $mail->setFrom($this->smtp['from_email'], $this->smtp['from_name']);
            $mail->addAddress($to);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->AltBody = strip_tags($body);

            return $mail->send();
        } catch (Exception $e) {
            throw new \Exception("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }
    }
}
