"use strict";
const $ = (selector) => document.querySelector(selector);
// Giữ Facebook Page Plugin vừa với cột footer trên desktop.
const fanpageFrame = document.querySelector('.footer-fanpage iframe');
if (fanpageFrame) {
    let resizeTimer;
    const fitFanpage = () => {
        const width = Math.max(180, Math.min(500, Math.floor(fanpageFrame.parentElement.clientWidth)));
        const url = new URL(fanpageFrame.src);
        if (url.searchParams.get('width') !== String(width)) {
            url.searchParams.set('width', String(width));
            fanpageFrame.src = url.toString();
        }
    };
    fitFanpage();
    new ResizeObserver(() => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(fitFanpage, 250);
    }).observe(fanpageFrame.parentElement);
}
function message(target, text, success = false) {
    target.replaceChildren();
    if (!text) return;
    const box = document.createElement("div");
    box.className = `alert ${success ? "alert-success" : "alert-danger"}`;
    box.textContent = text;
    target.append(box);
}
async function request(action, data = null, query = "") {
    const response = await fetch(
        `api.php?action=${action}${query}`,
        data
            ? { method: "POST", body: data, headers: { Accept: "application/json" } }
            : { headers: { Accept: "application/json" } },
    );
    let result;
    try {
        result = await response.json();
    } catch {
        throw new Error("Máy chủ trả về dữ liệu không hợp lệ. Vui lòng kiểm tra PHP.");
    }
    if (!response.ok) throw new Error(result.error || "Không thể xử lý yêu cầu.");
    return result;
}
async function busy(button, task) {
    const original = button.textContent;
    button.disabled = true;
    button.textContent = "Đang xử lý…";
    try {
        await task();
    } finally {
        button.disabled = false;
        button.textContent = original;
    }
}
const guestForm = $("#registration-form");
const lookupForm = $("#lookup-form");
if (lookupForm) {
    const resultPanel = $('#lookup-result');
    const editForm = $('#guest-edit-form');
    const statuses = { pending: 'Chờ xác nhận', confirmed: 'Đã xác nhận', cancelled: 'Đã hủy' };
    const roles = { student: 'Sinh viên', regular: 'Khách tham dự', speaker: 'Diễn giả / Nhà nghiên cứu' };
    let credentials = null;
    let currentRegistration = null;
    function showRegistration(row) {
        currentRegistration = row;
        for (const [field, value] of Object.entries({
            code: row.code,
            name: row.full_name,
            email: row.email,
            phone: row.phone,
            organization: row.organization || '—',
            ticket: roles[row.ticket_type] || row.ticket_type,
            status: statuses[row.status] || row.status,
        })) $('#result-' + field).textContent = value;
        for (const [field, value] of Object.entries({
            'full-name': row.full_name,
            email: row.email,
            phone: row.phone,
            organization: row.organization || '',
            ticket: row.ticket_type,
            notes: row.notes || '',
        })) $('#edit-' + field).value = value;
        editForm.hidden = true;
        resultPanel.hidden = false;
    }
    lookupForm.addEventListener("submit", async (event) => {
        event.preventDefault();
        resultPanel.hidden = true;
        credentials = null;
        await busy(lookupForm.querySelector('[type="submit"]'), async () => {
            try {
                const data = new FormData(lookupForm);
                const result = await request('lookup', data);
                credentials = { code: data.get('code'), email: data.get('email') };
                showRegistration(result.registration);
                message($('#lookup-message'), 'Đã tìm thấy đăng ký.', true);
            } catch (error) {
                message($('#lookup-message'), error.message);
            }
        });
    });
    $('#show-edit').onclick = () => {
        message($('#edit-message'), '');
        editForm.hidden = false;
        $('#edit-full-name').focus();
    };
    $('#cancel-edit').onclick = () => { editForm.hidden = true; };
    editForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!credentials) return;
        await busy(editForm.querySelector('[type="submit"]'), async () => {
            try {
                const data = new FormData(editForm);
                data.set('code', credentials.code);
                data.set('lookup_email', credentials.email);
                const result = await request('guest_update', data);
                credentials.email = String(data.get('email'));
                $('#lookup-email').value = credentials.email;
                showRegistration({
                    ...currentRegistration,
                    full_name: data.get('full_name'), email: data.get('email'),
                    phone: data.get('phone'), organization: data.get('organization'),
                    notes: data.get('notes'), ticket_type: data.get('ticket_type'),
                });
                message($('#lookup-message'), result.message, true);
            } catch (error) {
                message($('#edit-message'), error.message);
            }
        });
    });
    $('#delete-registration').onclick = async () => {
        if (!credentials || !window.confirm('Xóa hẳn đăng ký này? Sau khi xóa, mã đăng ký sẽ không còn dùng được.')) return;
        await busy($('#delete-registration'), async () => {
            try {
                const data = new FormData();
                data.set('csrf', lookupForm.elements.csrf.value);
                data.set('code', credentials.code);
                data.set('lookup_email', credentials.email);
                const result = await request('guest_delete', data);
                resultPanel.hidden = true;
                credentials = null;
                currentRegistration = null;
                lookupForm.reset();
                message($('#lookup-message'), result.message, true);
            } catch (error) {
                message($('#lookup-message'), error.message);
            }
        });
    };
}
if (guestForm)
    guestForm.addEventListener("submit", async (event) => {
        event.preventDefault();
        await busy(guestForm.querySelector("[type=submit]"), async () => {
            try {
                const result = await request("register", new FormData(guestForm));
                guestForm.reset();
                message($("#registration-message"), result.message, true);
            } catch (error) {
                message($("#registration-message"), error.message);
            }
        });
    });
if ($("#admin-app")) {
    const labels = {
        student: "Sinh viên",
        regular: "Khách tham dự",
        speaker: "Diễn giả",
        pending: "Chờ xác nhận",
        confirmed: "Đã xác nhận",
        cancelled: "Đã hủy",
    };
    const deletionModal = new bootstrap.Modal($("#delete-modal"));
    let rows = [],
        page = 1,
        pages = 1,
        deleteId = null,
        sequence = 0,
        searchTimer;
    function cell(text, className = "") {
        const td = document.createElement("td");
        td.textContent = text;
        td.className = className;
        return td;
    }
    async function load() {
        const current = ++sequence;
        try {
            const query = new URLSearchParams({
                q: $("#search").value,
                status: $("#status-filter").value,
                page,
            });
            const data = await request("list", null, "&" + query);
            if (current !== sequence) return;
            rows = data.rows;
            page = data.page;
            pages = data.pages;
            const tbody = $("#registration-rows");
            tbody.replaceChildren();
            for (const row of rows) {
                const tr = document.createElement("tr");
                tr.append(cell(row.code, "registration-code"));
                const person = cell("");
                const name = document.createElement("strong");
                name.textContent = row.full_name;
                const org = document.createElement("small");
                org.className = "d-block text-secondary";
                org.textContent = row.organization || "—";
                person.append(name, org);
                tr.append(person);
                const contact = cell(row.email);
                const phone = document.createElement("small");
                phone.className = "d-block text-secondary";
                phone.textContent = row.phone;
                contact.append(phone);
                tr.append(contact, cell(labels[row.ticket_type]));
                const status = cell("");
                const badge = document.createElement("span");
                badge.className = `status-badge ${row.status}`;
                badge.textContent = labels[row.status];
                status.append(badge);
                tr.append(status);
                const actions = cell("");
                const group = document.createElement("div");
                group.className = "d-flex flex-wrap gap-2";
                if (row.status !== "confirmed") {
                    const confirm = document.createElement("button");
                    confirm.type = "button";
                    confirm.className = "btn btn-sm btn-success";
                    confirm.textContent = "Xác nhận";
                    confirm.setAttribute("aria-label", `Xác nhận đăng ký của ${row.full_name}`);
                    confirm.onclick = () => changeStatus(row.id, "confirmed", confirm, group);
                    group.append(confirm);
                }
                if (row.status !== "cancelled") {
                    const cancel = document.createElement("button");
                    cancel.type = "button";
                    cancel.className = "btn btn-sm btn-outline-secondary";
                    cancel.textContent = "Hủy đăng ký";
                    cancel.setAttribute("aria-label", `Hủy đăng ký của ${row.full_name}`);
                    cancel.onclick = () => changeStatus(row.id, "cancelled", cancel, group);
                    group.append(cancel);
                }
                const remove = document.createElement("button");
                remove.className = "btn btn-sm btn-outline-danger";
                remove.textContent = "Xóa";
                remove.setAttribute("aria-label", `Xóa đăng ký của ${row.full_name}`);
                remove.onclick = () => {
                    deleteId = row.id;
                    $("#delete-description").textContent =
                        `Bạn muốn xóa đăng ký ${row.code} của ${row.full_name}?`;
                    message($("#delete-message"), "");
                    deletionModal.show();
                };
                group.append(remove);
                actions.append(group);
                tr.append(actions);
                tbody.append(tr);
            }
            if (!rows.length) {
                const tr = document.createElement("tr");
                const td = cell(
                    "Không có đăng ký phù hợp. Thử thay đổi bộ lọc.",
                    "text-center text-secondary p-5",
                );
                td.colSpan = 6;
                tr.append(td);
                tbody.append(tr);
            }
            for (const key of ["total", "pending", "confirmed", "cancelled"])
                $(`#stat-${key}`).textContent = data.stats[key];
            $("#pagination-label").textContent =
                `${data.total} đăng ký · Trang ${page}/${pages}`;
            $("#previous-page").disabled = page <= 1;
            $("#next-page").disabled = page >= pages;
        } catch (error) {
            if (current !== sequence) return;
            message($("#admin-message"), error.message);
            $("#registration-rows").replaceChildren();
            $("#previous-page").disabled = true;
            $("#next-page").disabled = true;
        }
    }
    async function changeStatus(id, status, button, group) {
        const buttons = [...group.querySelectorAll("button")];
        buttons.forEach((item) => { item.disabled = true; });
        await busy(button, async () => {
            try {
                const data = new FormData();
                data.set("id", id);
                data.set("status", status);
                data.set("csrf", $("#admin-app").dataset.csrf);
                const result = await request("status", data);
                message($("#admin-message"), result.message, true);
                await load();
            } catch (error) {
                message($("#admin-message"), error.message);
            } finally {
                buttons.forEach((item) => { item.disabled = false; });
            }
        });
    }
    $("#confirm-delete").onclick = async () => {
        await busy($("#confirm-delete"), async () => {
            const data = new FormData();
            data.set("id", deleteId);
            data.set("csrf", $("#admin-app").dataset.csrf);
            try {
                const result = await request("delete", data);
                deletionModal.hide();
                message($("#admin-message"), result.message, true);
                await load();
            } catch (error) {
                message($("#delete-message"), error.message);
            }
        });
    };
    $("#search").addEventListener("input", () => {
        clearTimeout(searchTimer);
        ++sequence;
        searchTimer = setTimeout(() => {
            page = 1;
            load();
        }, 300);
    });
    $("#status-filter").onchange = () => {
        page = 1;
        load();
    };
    $("#previous-page").onclick = () => {
        if (page > 1) {
            page--;
            load();
        }
    };
    $("#next-page").onclick = () => {
        if (page < pages) {
            page++;
            load();
        }
    };
    load();
}
