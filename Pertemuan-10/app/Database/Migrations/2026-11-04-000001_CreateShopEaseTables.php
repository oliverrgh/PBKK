<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateShopEaseTables extends Migration
{
    public function up(): void
    {
        // 1. users
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'ENUM', 'constraint' => ['customer', 'admin', 'operator'], 'default' => 'customer'],
            'phone'         => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email', 'uq_users_email');
        $this->forge->addKey('role', false, false, 'idx_users_role');
        $this->forge->createTable('users', true);

        // 2. categories
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 140],
            'description' => ['type' => 'TEXT', 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug', 'uq_categories_slug');
        $this->forge->addKey('is_active', false, false, 'idx_categories_active');
        $this->forge->createTable('categories', true);

        // 3. products
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'category_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 180],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'description' => ['type' => 'TEXT', 'null' => true],
            'price'       => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => '0.00'],
            'stock'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'      => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug', 'uq_products_slug');
        $this->forge->addKey('category_id', false, false, 'idx_products_category');
        $this->forge->addKey('name', false, false, 'idx_products_name');
        $this->forge->addKey('status', false, false, 'idx_products_status');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT', 'fk_products_category');
        $this->forge->createTable('products', true);

        // 4. carts
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('user_id', 'uq_carts_user');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE', 'fk_carts_user');
        $this->forge->createTable('carts', true);

        // 5. cart_items
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'cart_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'product_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'quantity'   => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['cart_id', 'product_id'], 'uq_cart_items_cart_product');
        $this->forge->addKey('product_id', false, false, 'idx_cart_items_product');
        $this->forge->addForeignKey('cart_id', 'carts', 'id', 'CASCADE', 'CASCADE', 'fk_cart_items_cart');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE', 'fk_cart_items_product');
        $this->forge->createTable('cart_items', true);

        // 6. addresses
        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'        => ['type' => 'BIGINT', 'unsigned' => true],
            'recipient_name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'phone'          => ['type' => 'VARCHAR', 'constraint' => 30],
            'address'        => ['type' => 'TEXT'],
            'city'           => ['type' => 'VARCHAR', 'constraint' => 100],
            'province'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'postal_code'    => ['type' => 'VARCHAR', 'constraint' => 15],
            'is_default'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id', false, false, 'idx_addresses_user');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE', 'fk_addresses_user');
        $this->forge->createTable('addresses', true);

        // 7. orders
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'           => ['type' => 'BIGINT', 'unsigned' => true],
            'address_id'        => ['type' => 'BIGINT', 'unsigned' => true],
            'order_number'      => ['type' => 'VARCHAR', 'constraint' => 40],
            'order_date'        => ['type' => 'DATETIME'],
            'subtotal'          => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => '0.00'],
            'shipping_cost'     => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => '0.00'],
            'total'             => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => '0.00'],
            'order_status'      => ['type' => 'ENUM', 'constraint' => ['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'], 'default' => 'pending_payment'],
            'notes'             => ['type' => 'TEXT', 'null' => true],
            'status_updated_by' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'status_updated_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_number', 'uq_orders_number');
        $this->forge->addKey('user_id', false, false, 'idx_orders_user');
        $this->forge->addKey('address_id', false, false, 'idx_orders_address');
        $this->forge->addKey('order_date', false, false, 'idx_orders_date');
        $this->forge->addKey('order_status', false, false, 'idx_orders_status');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT', 'fk_orders_user');
        $this->forge->addForeignKey('address_id', 'addresses', 'id', 'CASCADE', 'RESTRICT', 'fk_orders_address');
        $this->forge->addForeignKey('status_updated_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_orders_updated_by');
        $this->forge->createTable('orders', true);

        // 8. order_items
        $this->forge->addField([
            'id'           => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'     => ['type' => 'BIGINT', 'unsigned' => true],
            'product_id'   => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 180],
            'price'        => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'quantity'     => ['type' => 'INT', 'unsigned' => true],
            'subtotal'     => ['type' => 'DECIMAL', 'constraint' => '15,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id', false, false, 'idx_order_items_order');
        $this->forge->addKey('product_id', false, false, 'idx_order_items_product');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE', 'fk_order_items_order');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'SET NULL', 'fk_order_items_product');
        $this->forge->createTable('order_items', true);

        // 9. payments
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'          => ['type' => 'BIGINT', 'unsigned' => true],
            'method'            => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Transfer Bank Manual'],
            'amount'            => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => '0.00'],
            'proof_file'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'payment_status'    => ['type' => 'ENUM', 'constraint' => ['unpaid', 'submitted', 'verified', 'rejected'], 'default' => 'unpaid'],
            'verification_note' => ['type' => 'TEXT', 'null' => true],
            'verified_by'       => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'verified_at'       => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_id', 'uq_payments_order');
        $this->forge->addKey('payment_status', false, false, 'idx_payments_status');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE', 'fk_payments_order');
        $this->forge->addForeignKey('verified_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_payments_verified_by');
        $this->forge->createTable('payments', true);

        // 10. shipments
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'        => ['type' => 'BIGINT', 'unsigned' => true],
            'courier'         => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'tracking_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'shipment_status' => ['type' => 'ENUM', 'constraint' => ['pending', 'packed', 'shipped', 'delivered'], 'default' => 'pending'],
            'shipped_at'      => ['type' => 'DATETIME', 'null' => true],
            'delivered_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_by'      => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_id', 'uq_shipments_order');
        $this->forge->addKey('shipment_status', false, false, 'idx_shipments_status');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE', 'fk_shipments_order');
        $this->forge->addForeignKey('updated_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_shipments_updated_by');
        $this->forge->createTable('shipments', true);

        // 11. order_status_logs (Audit trail for BR-012)
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'order_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'changed_by'  => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'status_type' => ['type' => 'ENUM', 'constraint' => ['order', 'payment', 'shipment'], 'default' => 'order'],
            'old_status'  => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'new_status'  => ['type' => 'VARCHAR', 'constraint' => 40],
            'note'        => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id', false, false, 'idx_logs_order');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE', 'fk_logs_order');
        $this->forge->addForeignKey('changed_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_logs_changed_by');
        $this->forge->createTable('order_status_logs', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('order_status_logs', true);
        $this->forge->dropTable('shipments', true);
        $this->forge->dropTable('payments', true);
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('addresses', true);
        $this->forge->dropTable('cart_items', true);
        $this->forge->dropTable('carts', true);
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('categories', true);
        $this->forge->dropTable('users', true);
    }
}
