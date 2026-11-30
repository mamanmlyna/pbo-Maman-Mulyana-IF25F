<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstant.php');

use Pbo\Marketplace\Produk;


class Jasa extends Produk {
     public function payment($tipe) {

        return match($tipe){
            "virtual" => "Virtual Account",
            "qris" => "QRIS",
            "cod" => "CASH ON DELIVERY",
            default => "hanya bisa va dan qris"
        };
    }
}

