<?php
class DonHangController
{
    /** Khách hàng đặt hàng từ giỏ. Trả về lỗi hoặc chuyển hướng tới trang thành công. */
    public static function checkout(array $user): ?string
    {
        $info = ['ten' => post('ten'), 'sdt' => post('sdt'), 'diachi' => post('diachi'), 'ghichu' => mb_substr(post('ghichu'), 0, 500)];
        if (mb_strlen($info['ten']) > 120 || mb_strlen($info['diachi']) > 255) return 'Họ tên hoặc địa chỉ quá dài.';
        $method = post('phuongthuc');
        if (mb_strlen($info['ten']) < 2) return 'Vui lòng nhập họ tên người nhận.';
        if (!validate_phone($info['sdt'])) return 'Số điện thoại nhận hàng không hợp lệ (10 số, bắt đầu bằng 0).';
        if (mb_strlen($info['diachi']) < 10) return 'Vui lòng nhập địa chỉ giao hàng đầy đủ (số nhà, phường/xã, quận/huyện, tỉnh/thành).';
        if (!in_array($method, ['COD', 'CHUYEN_KHOAN'], true)) return 'Vui lòng chọn phương thức thanh toán.';
        try {
            $oid = DonHang::createFromCart((int)$user['kh_id'], $info, $method);
        } catch (RuntimeException $e) {
            return $e->getMessage();
        }
        redirect('pages/taikhoan.php?tab=donhang&id=' . $oid . '&moi=1');
        return null;
    }

    public static function customerCancel(array $user): void
{
    if (!is_post() || post('action') !== 'cancel') return;

    csrf_check();

    $id = (int)post('id');

    try {
        DonHang::updateStatus(
            $id,
            'DA_HUY',
            null,
            'Khách hàng hủy đơn',
            (int)$user['kh_id'],
            ['CHO_XAC_NHAN', 'DA_XAC_NHAN']
        );

        flash('success', 'Đã hủy đơn hàng.');
    } catch (RuntimeException $e) {
        flash('danger', $e->getMessage());
    }

    redirect('pages/taikhoan.php?tab=donhang&id=' . $id);
}

/** Khách hàng xác nhận đã nhận hàng */
public static function customerConfirmReceived(array $user): void
{
    if (!is_post() || post('action') !== 'confirm_received') return;

    csrf_check();

    $id = (int)post('id');

    try {
        DonHang::updateStatus(
            $id,
            'DA_GIAO',
            null,
            'Khách hàng xác nhận đã nhận hàng',
            (int)$user['kh_id'],
            ['DANG_GIAO']
        );

        flash('success', 'Xác nhận đã nhận hàng thành công.');
    } catch (RuntimeException $e) {
        flash('danger', $e->getMessage());
    }

    redirect('pages/taikhoan.php?tab=donhang&id=' . $id);
}

    
public static function handleAdmin(): void
{
    if (!is_post()) return;

    csrf_check();

    $id = (int)post('id');
    $nv = (int)current_user()['nv_id'];

    try {
        if (post('action') === 'status') {

            $newStatus = post('status');

            // Cập nhật trạng thái đơn hàng
            DonHang::updateStatus(
                $id,
                $newStatus,
                $nv,
                post('note') ?: null
            );

            // Nếu đơn hàng được xác nhận thì tạo phiếu xuất kho
            if ($newStatus === 'DA_XAC_NHAN') {
                Kho::createExportFromOrder($id, $nv);
            }

            flash('success', 'Đã cập nhật trạng thái đơn hàng.');

        } elseif (post('action') === 'paid') {

            DonHang::markPaid($id, $nv);

            flash('success', 'Đã ghi nhận thanh toán.');
        }

    } catch (RuntimeException $e) {
        flash('danger', $e->getMessage());
    }

    redirect('admin/donhang/detail.php?id=' . $id);
}

}
