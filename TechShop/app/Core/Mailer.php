<?php
class Mailer {
 public static function envoyer(array $n): string {
  $transport=option('TECHSHOP_MAIL_TRANSPORT','local');
  if ($transport==='local') return 'local';
  $autoload=__DIR__.'/../../vendor/autoload.php';
  if (!is_file($autoload)) throw new RuntimeException('Exécutez composer install pour activer SMTP.');
  require_once $autoload;
  $mail=new PHPMailer\PHPMailer\PHPMailer(true);
  $mail->CharSet='UTF-8'; $mail->Timeout=10;
  $mail->setFrom(option('TECHSHOP_MAIL_FROM','boutique@example.com'),'TechShop');
  $mail->addAddress($n['destinataire']); $mail->Subject=$n['sujet']; $mail->Body=$n['contenu'];
  if ($transport==='smtp') {
   $mail->isSMTP(); $mail->Host=option('TECHSHOP_SMTP_HOST');
   if ($mail->Host==='') throw new RuntimeException('Serveur SMTP manquant.');
   $mail->Port=(int)option('TECHSHOP_SMTP_PORT',587);
   $mail->SMTPSecure=option('TECHSHOP_SMTP_SECURITY','tls');
   $mail->SMTPAuth=option('TECHSHOP_SMTP_USER')!=='';
   $mail->Username=option('TECHSHOP_SMTP_USER'); $mail->Password=option('TECHSHOP_SMTP_PASSWORD');
  } elseif ($transport==='mail') $mail->isMail();
  else throw new RuntimeException('Transport e-mail inconnu.');
  $mail->send(); return 'envoye';
 }
}
