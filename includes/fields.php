<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="full_name">Họ và tên <span>*</span>
        </label>
        <input class="form-control" id="full_name" name="full_name" maxlength="100"
            autocomplete="name" required placeholder="Nguyễn Minh Anh">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="email">Email <span>*</span>
        </label>
        <input class="form-control" id="email" name="email" type="email" maxlength="150"
            autocomplete="email" required placeholder="ban@example.com">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="phone">Số điện thoại <span>*</span>
        </label>
        <input class="form-control" id="phone" name="phone" type="tel" maxlength="20"
            autocomplete="tel" required placeholder="0901 234 567">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="organization">Trường / Đơn vị</label>
        <input class="form-control" id="organization" name="organization" maxlength="150"
            placeholder="Học viện Công nghệ BCVT">
    </div>
    <div class="col-12">
        <label class="form-label" for="ticket_type">Bạn tham gia với vai trò <span>*</span>
        </label>
        <select class="form-select" id="ticket_type" name="ticket_type" required>
            <option value="student">Sinh viên</option>
            <option value="regular">Khách tham dự</option>
            <option value="speaker">Diễn giả / Nhà nghiên cứu</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label" for="notes">Ghi chú</label>
        <textarea class="form-control" id="notes" name="notes" rows="3" maxlength="1000"
            placeholder="Chia sẻ nhu cầu hỗ trợ hoặc câu hỏi của bạn…"></textarea>
    </div>
</div>
