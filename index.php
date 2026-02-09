<?php
require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isRemoteEnabled', true); // This determines if it has acces outside this envioment, like img links
$options->set('isPhpEnabled', true);

$dompdf = new Dompdf($options);


$dynamic = "Roodkapje ging op pad door het bos en kwam de grote boze vieze smerige harige stinkende wolf tegen";
$html = '
<style>
    .page-break {
        page-break-before: always;
    }
</style>
<div style="position: fixed; top: 0; left: 0; right: 0; height: 50px; text-align: center;">
    Mijn Header
</div>
<h1>Hello PDF</h1><p>'.$dynamic.'</p>

<img src="https://placehold.co/600x400"> <!-- This is an image from the web -->

<div class="page-break"></div>
<h1>Hello Page2</h1><p>Dit is another test.</p>
<div style="position: fixed; bottom: 0; left: 0; right: 0; height: 50px; text-align: center;">
    Company - Companystraat 12 - email@company.com - +32 058405984095809</span>
</div>
';


$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$canvas = $dompdf->getCanvas();
$canvas->page_text(520, 570, "Pagina {PAGE_NUM} van {PAGE_COUNT}", null, 10, [0, 0, 0]);
$dompdf->stream('voorbeeld.pdf',[
    'Attachment' => false // true = download, false = inline
]);
 