<?php

namespace App\Services;

class BookingService
{
        public function make(){

        }

        public function sendMail(){

        }

        public function generateReceipt(){
            return PDFGeneratorService::generateFromView(
                'pdf.receipt.booking',
                [],'booking.pdf');
        }
}
