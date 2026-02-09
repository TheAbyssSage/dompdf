<?php

require __DIR__ . '/vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

$qr = new QrCode('https://i.pinimg.com/736x/bf/6e/29/bf6e296386c67b027cd3d234e3c6efa4.jpg');
$writer = new PngWriter();
$result = $writer->write($qr);

$qrBase64 = base64_encode($result->getString());
?>

<img src="data:image/png;base64,<?php echo $qrBase64 ?>" width="500">
