<?php

use App\Libraries\DummyCatalog;
use PHPUnit\Framework\TestCase;

final class DummyCatalogTest extends TestCase
{
    public function testActiveProductsExcludeInactiveItem(): void
    {
        $active = DummyCatalog::getActiveProducts();
        $this->assertCount(12, $active);

        foreach ($active as $prod) {
            $this->assertSame('active', $prod['status']);
        }
        $this->assertNull(DummyCatalog::findActiveBySlug('produk-arsip-lama-nonaktif'));
    }

    public function testCategoriesIncludeAccurateActiveCounts(): void
    {
        $categories = DummyCatalog::getCategoriesWithProductCount();
        $this->assertCount(5, $categories);

        $totalCount = array_sum(array_column($categories, 'active_product_count'));
        $this->assertSame(12, $totalCount);
    }

    public function testFilterProductsSearchCategorySortAndPaginate(): void
    {
        $page1 = DummyCatalog::filterProducts(null, null, 'price_asc', 1, 9);
        $this->assertSame(12, $page1['total']);
        $this->assertSame(2, $page1['totalPages']);
        $this->assertCount(9, $page1['items']);
        $this->assertLessThanOrEqual($page1['items'][1]['price'], $page1['items'][0]['price']);

        $page2 = DummyCatalog::filterProducts(null, null, 'price_asc', 2, 9);
        $this->assertCount(3, $page2['items']);

        $filtered = DummyCatalog::filterProducts('Headphone', 'elektronik-gadget', 'newest', 1, 9);
        $this->assertSame(1, $filtered['total']);
        $this->assertSame('headphone-wireless-studio-pro', $filtered['items'][0]['slug']);
    }

    public function testRelatedProductsExcludeCurrentProduct(): void
    {
        $related = DummyCatalog::getRelatedProducts(1, 1, 4);
        $this->assertCount(3, $related);
        foreach ($related as $item) {
            $this->assertNotSame(1, $item['id']);
            $this->assertSame(1, $item['category_id']);
        }
    }
}
