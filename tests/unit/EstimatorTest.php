<?php

use App\Libraries\Estimator;
use CodeIgniter\Test\CIUnitTestCase;

final class EstimatorTest extends CIUnitTestCase
{
    public function testPricePerPackAndIndustrialExclusion(): void
    {
        $estimate = (new Estimator())->calculate([['name' => 'Garam', 'quantity' => 2]], [
            'Garam' => [
                ['id'=>1, 'name'=>'Garam Industri', 'price'=>1000],
                ['id'=>2, 'name'=>'Garam Dapur 500g', 'price'=>'6500.00'],
                ['id'=>3, 'name'=>'Garam Dapur 250g', 'price'=>3500],
            ],
        ]);
        $this->assertSame(7000, $estimate['total']);
        $this->assertSame([3, 2], array_column($estimate['items'][0]['products'], 'id'));
    }

    public function testRiceDoesNotIncludeRiceFlour(): void
    {
        $flour = ['id'=>43, 'name'=>'Tepung Beras Rose Brand', 'price'=>8000];
        $rice = ['id'=>9, 'name'=>'Beras Ramos Eceran 1kg', 'price'=>15000];
        $estimate = (new Estimator())->calculate([
            ['name'=>'Beras', 'quantity'=>2], ['name'=>'Tepung Beras', 'quantity'=>1],
        ], ['Beras'=>[$flour, $rice], 'Tepung Beras'=>[$flour]]);
        $this->assertSame([$rice], $estimate['items'][0]['products']);
        $this->assertSame(38000, $estimate['total']);
    }

    public function testPartialEstimateHasNoFinalTotal(): void
    {
        $estimate = (new Estimator())->calculate([
            ['name'=>'Beras', 'quantity'=>2], ['name'=>'Susu', 'quantity'=>1],
        ], [
            'Beras' => [['id'=>5, 'name'=>'Beras 1kg', 'price'=>15000]],
            'Susu' => [['id'=>7, 'name'=>'Susu', 'price'=>null]],
        ]);
        $this->assertNull($estimate['total']);
        $this->assertSame(30000, $estimate['subtotal']);
        $this->assertSame(1, $estimate['missing']);
    }
}
