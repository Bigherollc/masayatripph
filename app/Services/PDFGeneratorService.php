<?php

namespace App\Services;

use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Support\Facades\View;

class PDFGeneratorService
{
    /**
     * Generate PDF from a Blade view
     *
     * @param string $view
     * @param array $data
     * @param string $fileName
     * @return mixed
     */
    public static function generateFromView(string $view, array $data, string $fileName)
    {
        $html = View::make($view, $data)->render();

        return SnappyPdf::loadHTML($html)
            ->setPaper('a4')
            ->setOption('margin-top', '10mm')
            ->setOption('margin-bottom', '10mm')
            ->download($fileName);
    }

    /**
     * Generate PDF from raw HTML
     *
     * @param string $htmlContent
     * @param string $fileName
     * @return mixed
     */
    public static function generateFromHtml(string $htmlContent, string $fileName)
    {
        return SnappyPdf::loadHTML($htmlContent)
            ->setPaper('a4')
            ->setOption('margin-top', '10mm')
            ->setOption('margin-bottom', '10mm')
            ->download($fileName);
    }
}
