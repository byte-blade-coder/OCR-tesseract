# Laravel OCR Project

A powerful and simple Optical Character Recognition (OCR) application built with Laravel 12. This project allows users to upload images and PDF files to extract text content efficiently.

## Features

- **Image OCR**: Extract text from images (JPEG, PNG, JPG) using Tesseract OCR.
- **PDF Text Extraction**:
    - **Digital PDFs**: Direct text extraction for near-instant results.
    - **Scanned PDFs**: Fallback to OCR for images embedded within PDFs.
- **Modern UI**: Clean and responsive interface built with Tailwind CSS.
- **Advanced Uploads**: Supports Drag & Drop and Image Pasting (Ctrl+V).
- **100% Offline**: All processing is done locally on your machine. No data is sent to external APIs.

## Libraries & Technologies Used

### Backend
- **[Laravel 12](https://laravel.com/)**: The world's most popular PHP framework for web artisans.
- **[Tesseract OCR for PHP](https://github.com/thiagoalessio/tesseract-ocr-php)**: A wrapper for the Tesseract OCR engine.
- **[PdfParser](https://github.com/smalot/pdfparser)**: A standalone PHP library to extract text from PDF files.

### Frontend
- **[Tailwind CSS](https://tailwindcss.com/)**: A utility-first CSS framework for rapid UI development.
- **Native JavaScript**: Used for drag-and-drop and clipboard (paste) functionality.

## Prerequisites

To run this project, you must have the following installed on your system:

1.  **PHP 8.2+**
2.  **Composer**
3.  **Tesseract OCR Engine**:
    - **Windows**: Install from [UB-Mannheim](https://github.com/UB-Mannheim/tesseract/wiki).
    - **Linux**: `sudo apt install tesseract-ocr`
    - **macOS**: `brew install tesseract`
4.  **Ghostscript** (Required for processing scanned PDFs):
    - **Windows**: Install from [Ghostscript.com](https://ghostscript.com/releases/gsdnld.html).

## Installation

1.  Clone the repository:
    ```bash
    git clone <repository-url>
    cd laravel-ocr
    ```

2.  Install dependencies:
    ```bash
    composer install
    ```

3.  Configure environment:
    - Copy `.env.example` to `.env`.
    - Generate application key: `php artisan key:generate`.
    - **Important**: Update the Tesseract executable path in `app/Http/Controllers/OCRController.php` to match your system installation.

4.  Run migrations:
    ```bash
    php artisan migrate
    ```

5.  Start the development server:
    ```bash
    php artisan serve
    ```

## Usage

1.  Open your browser to `http://localhost:8000`.
2.  Upload an image or PDF file using the drag-and-drop zone or the browse button.
3.  Click **Scan Image** to process the file.
4.  View the extracted text on the results page.
