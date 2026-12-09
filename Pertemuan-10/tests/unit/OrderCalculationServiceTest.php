<?php

use App\Services\OrderCalculationService;
use CodeIgniter\Test\CIUnitTestCase;

final class OrderCalculationServiceTest extends CIUnitTestCase
{
    private OrderCalculationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new OrderCalculationService();
    }

    public function testValidateRejectsInactiveProduct(): void
    {
        $result = $this->service->validateItemForPurchase(1, 10, 'inactive', true);
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('tidak aktif', $result['message']);
    }

    public function testValidateRejectsInactiveCategory(): void
    {
        $result = $this->service->validateItemForPurchase(1, 10, 'active', false);
        $this->assertFalse($result['valid']);
    }

    public function testValidateRejectsZeroOrNegativeQuantity(): void
    {
        $this->assertFalse($this->service->validateItemForPurchase(0, 10, 'active')['valid']);
        $this->assertFalse($this->service->validateItemForPurchase(-2, 10, 'active')['valid']);
    }

    public function testValidateRejectsQuantityExceedingStock(): void
    {
        $result = $this->service->validateItemForPurchase(6, 5, 'active');
        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('melebihi stok', $result['message']);
    }

    public function testValidateAcceptsValidActiveItem(): void
    {
        $result = $this->service->validateItemForPurchase(3, 5, 'active', true);
        $this->assertTrue($result['valid']);
    }

    public function testCalculateItemSubtotalUsesExactDecimal(): void
    {
        $this->assertSame('330000.00', $this->service->calculateItemSubtotal(165000, 2));
        $this->assertSame('899000.00', $this->service->calculateItemSubtotal('899000.00', 1));
    }

    public function testCalculateShippingCostFlatAndFreeThreshold(): void
    {
        $this->assertSame('0.00', $this->service->calculateShippingCost(0));
        $this->assertSame('15000.00', $this->service->calculateShippingCost(499999));
        $this->assertSame('0.00', $this->service->calculateShippingCost(500000));
        $this->assertSame('0.00', $this->service->calculateShippingCost(1184000));
    }

    public function testCalculateOrderSummaryCreatesSnapshotsAndTotals(): void
    {
        $cartItems = [
            [
                'product_id'      => 8,
                'name'            => 'Tumbler Stainless Vacuum 750ml',
                'price'           => '165000.00',
                'stock'           => 10,
                'quantity'        => 2,
                'status'          => 'active',
                'category_active' => 1,
            ],
        ];

        $summary = $this->service->calculateOrderSummary($cartItems);

        $this->assertSame('330000.00', $summary['subtotal']);
        $this->assertSame('15000.00', $summary['shipping_cost']);
        $this->assertSame('345000.00', $summary['total']);
        $this->assertCount(1, $summary['items']);
        $this->assertSame('Tumbler Stainless Vacuum 750ml', $summary['items'][0]['product_name']);
        $this->assertSame('165000.00', $summary['items'][0]['price']);
        $this->assertSame('330000.00', $summary['items'][0]['subtotal']);
    }

    public function testCalculateOrderSummaryThrowsWhenStockInsufficient(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->calculateOrderSummary([
            [
                'product_id'      => 1,
                'name'            => 'Headphone Wireless Studio Pro',
                'price'           => '899000.00',
                'stock'           => 1,
                'quantity'        => 3,
                'status'          => 'active',
                'category_active' => 1,
            ],
        ]);
    }
}
