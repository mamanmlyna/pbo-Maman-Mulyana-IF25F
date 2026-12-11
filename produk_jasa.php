<?php

//panggil file PropertyConstant
require_once('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;
//Object
$produk = new Jasa();

$produk->setkode('P0001')
       ->setNama('Laptop')
       ->setHarga(1000000)
       ->setStok(5);

//hasil 
echo "kode:".$produk->getKode();
echo "</br>";

echo "produk:".$produk->getNama();
echo "</br>";

echo "harga:".$produk->getHarga();
echo "</br>";

echo "stok:".$produk->getStok();
echo "</br>";

echo "Pajak:".$produk->Pajak(). "%";
echo "</br>";

echo "Total Harga Setelah Pajak:Rp.".$produk->total() ;
echo "</br>";

echo "<br/>";
echo "Metode Pembayaran: ". $produk->payment(new Qris);

