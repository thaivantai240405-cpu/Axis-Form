<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Xóa dữ liệu cũ
echo "Đang xóa dữ liệu cũ...\n";
// Sử dụng delete thay vì truncate để tránh lỗi foreign key
\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
Product::truncate();
\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

// Tạo sản phẩm mới với ĐẦY ĐỦ các trường bắt buộc
echo "Đang tạo sản phẩm...\n";
$products = [
    [
        'loai_sanpham' => 'Giường ngủ',
        'ten_sanpham' => 'Giường Ngủ MOHO VLINE 601',
        'thuong_hieu' => 'MOHO',
        'kich_thuoc' => '160x200cm',
        'chat_lieu' => 'Gỗ MDF phủ Melamine',
        'gia' => 5990000,
        'gia_goc' => 7990000,
        'so_luong' => 50,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/v1730426114/giuong-ngu-moho-vline-601_lxqz1o.jpg',
        'cloudinary_public_id' => 'giuong-ngu-moho-vline-601_lxqz1o',
        'mo_ta' => 'Giường ngủ hiện đại với thiết kế tối giản, chất liệu gỗ cao cấp. Khung giường chắc chắn, đầu giường có ngăn để đồ tiện lợi.',
        'loai_hien_thi' => 'Bán chạy',
        'is_new' => 0,
        'free_ship' => 1,
        'sold_count' => 150,
        'rating_avg' => 4.5,
        'rating_count' => 48,
    ],
    [
        'loai_sanpham' => 'Sofa',
        'ten_sanpham' => 'Sofa Băng MOHO KOLMAR 901',
        'thuong_hieu' => 'MOHO',
        'kich_thuoc' => '180x85x75cm',
        'chat_lieu' => 'Vải bố cao cấp',
        'gia' => 8990000,
        'gia_goc' => 10990000,
        'so_luong' => 30,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/v1730426114/sofa-bang-moho-kolmar-901_kj7qwx.jpg',
        'cloudinary_public_id' => 'sofa-bang-moho-kolmar-901_kj7qwx',
        'mo_ta' => 'Sofa băng 3 chỗ ngồi, thiết kế Bắc Âu sang trọng. Vải bọc cao cấp, đệm mút D32 êm ái. Khung gỗ thông chắc chắn.',
        'loai_hien_thi' => 'Bán chạy',
        'is_new' => 1,
        'free_ship' => 1,
        'sold_count' => 95,
        'rating_avg' => 4.8,
        'rating_count' => 62,
    ],
    [
        'loai_sanpham' => 'Bàn ăn',
        'ten_sanpham' => 'Bộ Bàn Ăn MOHO NEXO 601',
        'thuong_hieu' => 'MOHO',
        'kich_thuoc' => '120x70x75cm',
        'chat_lieu' => 'Gỗ cao su tự nhiên',
        'gia' => 6990000,
        'gia_goc' => 8990000,
        'so_luong' => 25,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/v1730426114/bo-ban-an-moho-nexo-601_dpvqla.jpg',
        'cloudinary_public_id' => 'bo-ban-an-moho-nexo-601_dpvqla',
        'mo_ta' => 'Bộ bàn ăn 4 ghế hiện đại, thiết kế tối giản. Mặt bàn gỗ cao su tự nhiên bền đẹp. Ghế êm ái với đệm simili cao cấp.',
        'loai_hien_thi' => 'Mới về',
        'is_new' => 1,
        'free_ship' => 1,
        'sold_count' => 78,
        'rating_avg' => 4.6,
        'rating_count' => 35,
    ],
    [
        'loai_sanpham' => 'Tủ quần áo',
        'ten_sanpham' => 'Tủ Quần Áo MOHO VIENNA 601',
        'thuong_hieu' => 'MOHO',
        'kich_thuoc' => '180x200x55cm',
        'chat_lieu' => 'Gỗ MDF phủ Melamine',
        'gia' => 7990000,
        'gia_goc' => 9990000,
        'so_luong' => 20,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/v1730426114/tu-quan-ao-moho-vienna-601_mxbzcv.jpg',
        'cloudinary_public_id' => 'tu-quan-ao-moho-vienna-601_mxbzcv',
        'mo_ta' => 'Tủ quần áo 3 cánh rộng rãi với gương lớn. Nhiều ngăn chia tiện dụng, thanh treo quần áo chắc chắn. Ray trượt êm ái.',
        'loai_hien_thi' => 'Bán chạy',
        'is_new' => 0,
        'free_ship' => 1,
        'sold_count' => 112,
        'rating_avg' => 4.7,
        'rating_count' => 56,
    ],
    [
        'loai_sanpham' => 'Kệ tivi',
        'ten_sanpham' => 'Kệ Tivi MOHO VLINE 801',
        'thuong_hieu' => 'MOHO',
        'kich_thuoc' => '160x40x45cm',
        'chat_lieu' => 'Gỗ MDF phủ Melamine',
        'gia' => 3990000,
        'gia_goc' => 4990000,
        'so_luong' => 40,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/v1730426114/ke-tivi-moho-vline-801_nqhpbx.jpg',
        'cloudinary_public_id' => 'ke-tivi-moho-vline-801_nqhpbx',
        'mo_ta' => 'Kệ tivi hiện đại thiết kế thông minh. Có 2 ngăn kéo và kệ mở để đầu DVD, loa. Chịu tải tốt, phù hợp TV đến 55 inch.',
        'loai_hien_thi' => 'Giảm giá',
        'is_new' => 0,
        'free_ship' => 1,
        'sold_count' => 203,
        'rating_avg' => 4.4,
        'rating_count' => 89,
    ],
    [
        'loai_sanpham' => 'Bàn làm việc',
        'ten_sanpham' => 'Bàn Làm Việc MOHO WORKS 701',
        'thuong_hieu' => 'MOHO',
        'kich_thuoc' => '120x60x75cm',
        'chat_lieu' => 'Gỗ MDF phủ Melamine',
        'gia' => 2990000,
        'gia_goc' => 3990000,
        'so_luong' => 35,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/v1730426114/ban-lam-viec-moho-works-701_ofgkpl.jpg',
        'cloudinary_public_id' => 'ban-lam-viec-moho-works-701_ofgkpl',
        'mo_ta' => 'Bàn làm việc có 2 ngăn kéo tiện lợi. Thiết kế gọn gàng, phù hợp làm việc tại nhà hoặc văn phòng. Mặt bàn rộng rãi.',
        'loai_hien_thi' => 'Mới về',
        'is_new' => 1,
        'free_ship' => 1,
        'sold_count' => 134,
        'rating_avg' => 4.5,
        'rating_count' => 71,
    ],
    [
        'loai_sanpham' => 'Sofa',
        'ten_sanpham' => 'Sofa Góc MOHO LAUREL 901',
        'thuong_hieu' => 'MOHO',
        'kich_thuoc' => '250x160x75cm',
        'chat_lieu' => 'Vải nhung cao cấp',
        'gia' => 12990000,
        'gia_goc' => 15990000,
        'so_luong' => 15,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/v1730426114/sofa-goc-moho-laurel-901_zxmwnb.jpg',
        'cloudinary_public_id' => 'sofa-goc-moho-laurel-901_zxmwnb',
        'mo_ta' => 'Sofa góc L lớn, thiết kế sang trọng phong cách Châu Âu. Vải nhung mềm mại, đệm mút D35 cao cấp. Khung gỗ sồi bền vững.',
        'loai_hien_thi' => 'Bán chạy',
        'is_new' => 0,
        'free_ship' => 1,
        'sold_count' => 67,
        'rating_avg' => 4.9,
        'rating_count' => 43,
    ],
    [
        'loai_sanpham' => 'Giường ngủ',
        'ten_sanpham' => 'Giường Ngủ Bọc Nệm MOHO HOBRO 601',
        'thuong_hieu' => 'MOHO',
        'kich_thuoc' => '180x200cm',
        'chat_lieu' => 'Khung gỗ bọc vải nỉ',
        'gia' => 8990000,
        'gia_goc' => 11990000,
        'so_luong' => 18,
        'anh_sanpham' => 'https://res.cloudinary.com/dtbfbrvvy/image/upload/v1730426114/giuong-ngu-boc-nem-moho-hobro-601_abcdef.jpg',
        'cloudinary_public_id' => 'giuong-ngu-boc-nem-moho-hobro-601_abcdef',
        'mo_ta' => 'Giường ngủ cao cấp với đầu giường bọc nệm mềm mại. Thiết kế sang trọng, hiện đại. Khung giường chắc chắn, có hộc chứa đồ.',
        'loai_hien_thi' => 'Giảm giá',
        'is_new' => 1,
        'free_ship' => 1,
        'sold_count' => 89,
        'rating_avg' => 4.7,
        'rating_count' => 52,
    ],
];

foreach ($products as $productData) {
    Product::create($productData);
    echo "✓ Đã tạo sản phẩm: {$productData['ten_sanpham']}\n";
}

// Tạo users
echo "\nĐang tạo tài khoản...\n";

$users = [
    [
        'full_name' => 'Administrator',
        'email' => 'admin@interior.com',
        'password' => Hash::make('admin123'),
        'phone_number' => '0901234567',
        'role' => 'admin',
    ],
    [
        'full_name' => 'Khách Hàng Test',
        'email' => 'customer@test.com',
        'password' => Hash::make('123456'),
        'phone_number' => '0987654321',
        'role' => 'customer',
    ],
    [
        'full_name' => 'Nguyễn Văn Long',
        'email' => 'long@gmail.com',
        'password' => Hash::make('123456'),
        'phone_number' => '0912345678',
        'role' => 'customer',
    ],
    [
        'full_name' => 'Test User Account',
        'email' => 'test@test.com',
        'password' => Hash::make('123456'),
        'phone_number' => '0923456789',
        'role' => 'customer',
    ],
];

foreach ($users as $userData) {
    User::updateOrCreate(
        ['email' => $userData['email']],
        $userData
    );
    echo "✓ Đã tạo user: {$userData['email']}\n";
}

echo "\n✅ Hoàn tất khôi phục dữ liệu!\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "Bạn có thể đăng nhập với:\n";
echo "- Admin: admin@interior.com / admin123\n";
echo "- Customer: customer@test.com / 123456\n";
echo "- Customer: long@gmail.com / 123456\n";
echo "- Customer: test@test.com / 123456\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
