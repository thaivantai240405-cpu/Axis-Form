<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== RESTORING PRODUCTS ===\n\n";

$products = [
    [
        'ten_sanpham' => 'Giường Ngủ SCARLET - MOHO Signature',
        'loai_sanpham' => 'Giường ngủ',
        'gia' => 5990000,
        'gia_goc' => 7990000,
        'so_luong' => 15,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/products/giuong-ngu-scarlet.jpg',
        'mo_ta' => 'Giường ngủ cao cấp MOHO với thiết kế hiện đại',
        'loai_hien_thi' => 'ban_chay',
        'is_new' => true,
    ],
    [
        'ten_sanpham' => 'Ghế Sofa Băng 2m5 FLORENCE',
        'loai_sanpham' => 'Sofa',
        'gia' => 8990000,
        'gia_goc' => 11990000,
        'so_luong' => 8,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/products/sofa-florence.jpg',
        'mo_ta' => 'Sofa băng dài 2m5 phong cách Bắc Âu',
        'loai_hien_thi' => 'goi_y',
        'is_new' => false,
    ],
    [
        'ten_sanpham' => 'Bộ Bàn Ghế Ăn 4-6 Ghế Gỗ Tự Nhiên SERENA',
        'loai_sanpham' => 'Bàn ăn',
        'gia' => 12990000,
        'gia_goc' => 15990000,
        'so_luong' => 12,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/products/ban-an-serena.jpg',
        'mo_ta' => 'Bộ bàn ăn gỗ tự nhiên cao cấp',
        'loai_hien_thi' => 'ban_chay',
        'is_new' => true,
    ],
    [
        'ten_sanpham' => 'Tủ Quần Áo MOHO HOBRO 301 3 Cánh',
        'loai_sanpham' => 'Tủ quần áo',
        'gia' => 6990000,
        'gia_goc' => 8990000,
        'so_luong' => 20,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/products/tu-quan-ao-hobro.jpg',
        'mo_ta' => 'Tủ quần áo 3 cánh thiết kế tiện dụng',
        'loai_hien_thi' => 'goi_y',
        'is_new' => false,
    ],
    [
        'ten_sanpham' => 'Kệ TV MOHO HOBRO 301 (Màu Nâu 180)',
        'loai_sanpham' => 'Kệ tivi',
        'gia' => 3990000,
        'gia_goc' => 4990000,
        'so_luong' => 10,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/products/ke-tv-hobro.jpg',
        'mo_ta' => 'Kệ tivi gỗ công nghiệp cao cấp',
        'loai_hien_thi' => 'ban_chay',
        'is_new' => false,
    ],
    [
        'ten_sanpham' => 'Bàn Làm Việc MOHO OSLO 201',
        'loai_sanpham' => 'Bàn làm việc',
        'gia' => 2990000,
        'gia_goc' => 3990000,
        'so_luong' => 25,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/products/ban-lam-viec-oslo.jpg',
        'mo_ta' => 'Bàn làm việc hiện đại tiện dụng',
        'loai_hien_thi' => 'goi_y',
        'is_new' => true,
    ],
    [
        'ten_sanpham' => 'Tủ Kệ Tivi Gỗ MOHO VIENNA 201',
        'loai_sanpham' => 'Kệ tivi',
        'gia' => 4590000,
        'gia_goc' => 5990000,
        'so_luong' => 18,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/products/ke-tv-vienna.jpg',
        'mo_ta' => 'Kệ tivi gỗ tự nhiên cao cấp',
        'loai_hien_thi' => 'ban_chay',
        'is_new' => false,
    ],
    [
        'ten_sanpham' => 'Giường Ngủ Gỗ Tự Nhiên MOHO HOBRO 301',
        'loai_sanpham' => 'Giường ngủ',
        'gia' => 7990000,
        'gia_goc' => 9990000,
        'so_luong' => 14,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/products/giuong-hobro.jpg',
        'mo_ta' => 'Giường ngủ gỗ tự nhiên sang trọng',
        'loai_hien_thi' => 'goi_y',
        'is_new' => true,
    ],
];

foreach ($products as $product) {
    \App\Models\Product::create($product);
    echo "✅ Created: {$product['ten_sanpham']}\n";
}

echo "\n🎉 Done! Created " . count($products) . " products\n";

// Also create admin user
$admin = \App\Models\User::updateOrCreate(
    ['email' => 'admin@interior.com'],
    [
        'full_name' => 'Admin',
        'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
        'phone_number' => '0900000000',
        'role' => 'admin',
    ]
);

$customer = \App\Models\User::updateOrCreate(
    ['email' => 'customer@test.com'],
    [
        'full_name' => 'Customer Test',
        'password' => \Illuminate\Support\Facades\Hash::make('123456'),
        'phone_number' => '0900000001',
        'role' => 'customer',
    ]
);

echo "\n✅ Users created:\n";
echo "Admin: admin@interior.com / admin123\n";
echo "Customer: customer@test.com / 123456\n";
