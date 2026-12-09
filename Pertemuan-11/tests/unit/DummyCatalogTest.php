<?php

use App\Libraries\DummyCatalog;
use PHPUnit\Framework\TestCase;

final class DummyCatalogTest extends TestCase
{
    public function testDummyCatalogRetainedFromPertemuan10(): void
    {
        $this->assertCount(5, DummyCatalog::getCategoriesWithProductCount());
        $this->assertCount(12, DummyCatalog::getActiveProducts());
        $this->assertNull(DummyCatalog::findActiveBySlug('produk-arsip-lama-nonaktif'));
    }
}
