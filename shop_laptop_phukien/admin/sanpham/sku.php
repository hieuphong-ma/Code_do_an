<?php
// Trả về SKU gợi ý (JSON) cho form thêm sản phẩm. Chỉ để xem trước, mã thật được cấp khi lưu.
require_once __DIR__ . '/../../config/app.php';
require_staff(true);
header('Content-Type: application/json; charset=utf-8');
$cat = DanhMuc::find((int)get('danhmuc'));
echo json_encode(['sku' => $cat ? SanPham::suggestSku($cat['TenDanhMuc'], get('ten')) : ''], JSON_UNESCAPED_UNICODE);
