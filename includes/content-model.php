<?php
// Tên bảng và tên cột chỉ lấy từ danh sách cố định, không lấy từ request.
function content_models(): array
{
    return [
        'speakers' => [
            'label' => 'Diễn giả',
            'order' => 'sort_order, id',
            'fields' => [
                'full_name' => ['Họ và tên', 'text', 100],
                'initials' => ['Chữ viết tắt', 'text', 6],
                'position' => ['Chức danh / Chuyên môn', 'text', 150],
                'affiliation' => ['Trường / Đơn vị', 'text', 150],
                'topic' => ['Chủ đề chia sẻ', 'text', 150],
                'bio' => ['Giới thiệu chi tiết', 'textarea', 500],
                'portrait_index' => ['Chân dung minh họa', 'select', ['0' => 'Không dùng ảnh', '1' => 'Chân dung 1', '2' => 'Chân dung 2', '3' => 'Chân dung 3', '4' => 'Chân dung 4', '5' => 'Chân dung 5', '6' => 'Chân dung 6']],
                'color' => ['Màu thẻ', 'select', ['peach' => 'Cam', 'blue' => 'Xanh dương', 'green' => 'Xanh lá']],
                'sort_order' => ['Thứ tự hiển thị', 'number', 999],
            ],
        ],
        'agenda_sessions' => [
            'label' => 'Lịch trình',
            'order' => 'day_number, start_time, id',
            'fields' => [
                'day_number' => ['Ngày', 'select', ['1' => '20/11/2026', '2' => '21/11/2026']],
                'start_time' => ['Giờ bắt đầu', 'time', 5],
                'end_time' => ['Giờ kết thúc', 'time', 5],
                'title' => ['Tên phiên', 'text', 150],
                'description' => ['Mô tả', 'text', 500],
                'room' => ['Địa điểm', 'text', 100],
            ],
        ],
    ];
}

function validate_content(array $model, array $input): array
{
    $values = [];
    foreach ($model['fields'] as $key => [$label, $type, $limit]) {
        $value = $input[$key] ?? '';
        if (!is_scalar($value)) {
            throw new InvalidArgumentException("$label không hợp lệ.");
        }
        $value = trim((string) $value);
        if ($value === '') {
            throw new InvalidArgumentException("Vui lòng nhập $label.");
        }
        if ($type === 'select' && !array_key_exists($value, $limit)) {
            throw new InvalidArgumentException("$label không hợp lệ.");
        }
        if ($type === 'number' && (!ctype_digit($value) || (int) $value > $limit)) {
            throw new InvalidArgumentException("$label phải từ 0 đến $limit.");
        }
        if ($type === 'time' && !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/', $value)) {
            throw new InvalidArgumentException("$label không hợp lệ.");
        }
        if (in_array($type, ['text', 'textarea'], true) && preg_match_all('/./us', $value) > $limit) {
            throw new InvalidArgumentException("$label tối đa $limit ký tự.");
        }
        $values[$key] = $value;
    }
    if (isset($values['start_time']) && $values['end_time'] <= $values['start_time']) {
        throw new InvalidArgumentException('Giờ kết thúc phải sau giờ bắt đầu.');
    }
    return $values;
}
