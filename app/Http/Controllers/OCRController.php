<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Smalot\PdfParser\Parser;

class OCRController extends Controller
{
    public function index()
    {
        return view('ocr_form');
    }

    public function scan(Request $request)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpeg,png,jpg,pdf|max:10240',
        ]);

        $file = $request->file('image');
        $filePath = $file->getPathName();
        $extension = $file->getClientOriginalExtension();

        $text = '';

        if ($extension === 'pdf') {
            try {
                $parser = new Parser();
                $pdf = $parser->parseFile($filePath);
                $text = $pdf->getText();
            } catch (\Exception $e) {
                // If PDF parsing fails, we'll try OCR as a fallback
            }

            // If no text was extracted from the PDF (likely a scanned PDF)
            if (empty(trim($text))) {
                $ocr = new TesseractOCR($filePath);
                $ocr->executable('C:\\Users\\SINC\\AppData\\Local\\Programs\\Tesseract-OCR\\tesseract.exe');
                
                try {
                    $text = $ocr->run();
                } catch (\Exception $e) {
                    return back()->withErrors(['image' => 'OCR failed for PDF: ' . $e->getMessage() . '. Please ensure the PDF is not encrypted or corrupted.']);
                }
            }
        } else {
            // It's an image
            $ocr = new TesseractOCR($filePath);
            $ocr->executable('C:\\Users\\SINC\\AppData\\Local\\Programs\\Tesseract-OCR\\tesseract.exe');

            try {
                $text = $ocr->run();
            } catch (\Exception $e) {
                return back()->withErrors(['image' => 'OCR failed: ' . $e->getMessage()]);
            }
        }

        return view('ocr_result', compact('text'));
    }
}
