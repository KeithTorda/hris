<?php

require_once __DIR__ . '/../../phpmailer/src/Exception.php';
require_once __DIR__ . '/../../phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../../phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService {
    
    /**
     * Get SMTP settings from the database
     */
    private function getSettings() {
        $db = Database::getInstance();
        $db->query("SELECT setting_key, setting_value FROM settings WHERE setting_key LIKE 'smtp_%'");
        $results = $db->resultSet();
        
        $settings = [];
        foreach ($results as $row) {
            $settings[$row->setting_key] = $row->setting_value;
        }
        return $settings;
    }

    /**
     * Initializes a PHPMailer instance using DB settings
     */
    private function initMailer() {
        $settings = $this->getSettings();
        
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = $settings['smtp_host'] ?? 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $settings['smtp_username'] ?? '';
            $mail->Password   = $settings['smtp_password'] ?? '';
            $mail->SMTPSecure = $settings['smtp_encryption'] ?? PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $settings['smtp_port'] ?? 587;
            
            // Bypass SSL verification if testing locally (optional, but requested for XAMPP environments sometimes)
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // Default Sender
            $fromEmail = $settings['smtp_from_email'] ?? 'noreply@example.com';
            $fromName  = $settings['smtp_from_name'] ?? 'System Admin';
            $mail->setFrom($fromEmail, $fromName);
            
            return $mail;
        } catch (Exception $e) {
            error_log("Mailer Initialization Error: {$mail->ErrorInfo}");
            return null;
        }
    }

    /**
     * Sends an Account Approval notification
     */
    public function sendApprovalEmail($toEmail, $userName) {
        $mail = $this->initMailer();
        if (!$mail) return false;

        try {
            $mail->addAddress($toEmail, $userName);
            
            $loginUrl = url('login');
            
            $mail->isHTML(true);
            $mail->Subject = 'Your Account Has Been Approved!';
            $mail->Body    = "
                <h3>Hello {$userName},</h3>
                <p>Your registration for the HR System has been verified and approved by an Administrator.</p>
                <p>You may now log in and complete your Personal Data Sheet (PDS).</p>
                <a href='{$loginUrl}' style='display:inline-block;padding:10px 20px;background:#2563eb;color:#fff;text-decoration:none;border-radius:5px;'>Log In Now</a>
                <p>If the button doesn't work, copy and paste this link into your browser: {$loginUrl}</p>
                <br>
                <p>Thank you,<br>HR Admin</p>
            ";
            $mail->AltBody = "Hello {$userName},\n\nYour account has been approved. You may now log in at: {$loginUrl}";

            return $mail->send();
        } catch (Exception $e) {
            error_log("Approval Email Error: {$mail->ErrorInfo}");
            return false;
        }
    }

    /**
     * Sends a Password Reset link
     */
    public function sendPasswordResetEmail($toEmail, $resetToken) {
        $mail = $this->initMailer();
        if (!$mail) return false;

        try {
            $mail->addAddress($toEmail);
            
            $resetUrl = url("reset-password-form?token={$resetToken}&email=" . urlencode($toEmail));
            
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $mail->Body    = "
                <h3>Hello,</h3>
                <p>We received a request to reset your password. Click the button below to set a new password.</p>
                <p>This link is only valid for 1 hour.</p>
                <a href='{$resetUrl}' style='display:inline-block;padding:10px 20px;background:#2563eb;color:#fff;text-decoration:none;border-radius:5px;'>Reset Password</a>
                <p>If the button doesn't work, copy and paste this link into your browser: {$resetUrl}</p>
                <br>
                <p>If you did not request a password reset, please ignore this email.</p>
            ";
            $mail->AltBody = "Hello,\n\nWe received a password reset request. Reset it here: {$resetUrl}\n\nIf you didn't request this, ignore this email.";

            return $mail->send();
        } catch (Exception $e) {
            error_log("Password Reset Email Error: {$mail->ErrorInfo}");
            return false;
        }
    }
}
