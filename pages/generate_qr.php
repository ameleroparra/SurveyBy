<?php

require 'vendor/autoload.php';

use Endroid\QrCode\BUilder\Builder;
use Endroid\QrCode\Writer\PngWriter;

// Get the survey ID from the query parameter
$surveyId = $_GET['survey_id'];
$url = "http://localhost/display_survey.php?survey_id=" . urlencode($surveyId);


$result = Builder::create()
    ->writer(new PngWriter())
    ->data($url)
    ->build();

// Set the content type header and output the QR code image
header('Content-Type: ' . $result->getMimeType());
echo $result->getString();
