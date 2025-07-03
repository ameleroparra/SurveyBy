<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'vendor/autoload.php';
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

// Get the survey ID
$surveyId = $_GET['survey_id'];
$url = "http://localhost/display_survey.php?survey_id=" . urlencode($surveyId);

$qrCode = new QrCode($url);
$writer = new PngWriter();
$result = $writer->write($qrCode);

header('Content-Type: image/png');
echo $result->getString();