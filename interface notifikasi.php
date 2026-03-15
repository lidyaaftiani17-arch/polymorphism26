```php
<?php

interface Notifikasi {
    public function kirim();
}

class Email implements Notifikasi {
    public function kirim(){
        echo "Notifikasi dikirim melalui Email <br>";
    }
}

class SMS implements Notifikasi {
    public function kirim(){
        echo "Notifikasi dikirim melalui SMS <br>";
    }
}

class WhatsApp implements Notifikasi {
    public function kirim(){
        echo "Notifikasi dikirim melalui WhatsApp <br>";
    }
}


/* PEMANGGILAN */

echo "<h3>Sistem Notifikasi</h3>";

$email = new Email();
$sms = new SMS();
$wa = new WhatsApp();

$email->kirim();
$sms->kirim();
$wa->kirim();

?>
```
