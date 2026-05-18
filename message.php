<?php
  $voorkeur = htmlspecialchars($_POST['voorkeur']);
  $apparaat = htmlspecialchars($_POST['apparaat']);
  $Probleem = htmlspecialchars($_POST['Probleem']);
  $merk = htmlspecialchars($_POST['merk']);
  $email = htmlspecialchars($_POST['email']);
  $naam = htmlspecialchars($_POST['naam']);
  $adres = htmlspecialchars($_POST['adres']);
  $telefoon = htmlspecialchars($_POST['telefoon']);
  $message = htmlspecialchars($_POST['message']);

  if(!empty($Probleem) && !empty($merk) && !empty($email) && !empty($naam) && !empty($adres) && !empty($telefoon) && !empty($message)){
    if(filter_var($email, FILTER_VALIDATE_EMAIL)){
      $receiver = "info@meswada.net"; //enter that email address where you want to receive all messages
      $subject = "From: $name <$email>";
      $body = "voorkeur: $voorkeur\napparaat: $apparaat\nProbleem: $Probleem\nmerk: $merk\nemail: $email\nnaam: $naam\nadres: $adres\ntelefoon: $telefoon\nmessage:\n$message\n\nRegards,\n$name";
      $sender = "From: $email";
      if(mail($receiver, $subject, $body, $sender)){
         echo "Bedankt, Uw bericht is verzonden";
      }else{
         echo "Sorry, UW bericht niet verzenden!";
      }
    }else{
      echo "Vul Een Geldig E-mailadres in!";
    }
  }else{
    echo "E-mail en Berichtveld is Verplicht!";
  }
?>
