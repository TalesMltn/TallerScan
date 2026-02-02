<div class="flex justify-center mt-4">
    {!! $getState() ? (new \Picqer\Barcode\BarcodeGeneratorSVG())->getBarcode($getState(), \Picqer\Barcode\BarcodeGeneratorSVG::TYPE_CODE_128, 2, 60) : 'Aún no generado' !!}
</div>