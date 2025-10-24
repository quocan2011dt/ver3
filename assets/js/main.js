/* main.js — JS chung cho hệ thống quản lý điểm hạnh kiểm
   Đặt ở: assets/js/main.js
   Yêu cầu: mỗi trang có <body data-page="..."> để init đúng module
*/

/* =========================
   CẤU HÌNH CHUNG
   ========================= */
const API_ROOT = 'api'; // thư mục chứa các API PHP, ví dụ "api/get_dashboard_data.php"
const TIMEOUT_MS = 15000;

/* =========================
   HỖ TRỢ: Fetch wrapper
   - method: 'GET'|'POST'...
   - body: object (JS) -> sẽ gửi JSON nếu có
   - returns: parsed JSON or throws
*/
async function api(path, { method = 'GET', body = null, asFormData = false } = {}) {
  const url = `${API_ROOT}/${path}`;
  const opts = { method, headers: {} };

  if (body && !asFormData) {
    opts.headers['Content-Type'] = 'application/json; charset=utf-8';
    opts.body = JSON.stringify(body);
  } else if (body && asFormData) {
    opts.body = body; // FormData
  }

  // timeout helper
  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), TIMEOUT_MS);
  opts.signal = controller.signal;

  try {
    const res = await fetch(url, opts);
    clearTimeout(timer);
    if (!res.ok) {
      const text = await res.text().catch(()=>null);
      throw new Error(`HTTP ${res.status} - ${res.statusText} ${text ? '| '+text : ''}`);
    }
    // Try parse JSON, fallback to text
    const ct = res.headers.get('content-type') || '';
    if (ct.includes('application/json')) return await res.json();
    return await res.text();
  } catch (err) {
    clearTimeout(timer);
    throw err;
  }
}

/* =========================
   UI HELPERS (toast, confirm)
   ========================= */
function showToast(msg, type = 'info', timeout = 4000) {
  // type: info, success, error, warning
  const id = 'global-toast';
  let el = document.getElementById(id);
  if (!el) {
    el = document.createElement('div');
    el.id = id;
    el.style.cssText = 'position:fixed;right:20px;bottom:20px;z-index:9999;font-family:inherit;';
    document.body.appendChild(el);
  }
  const item = document.createElement('div');
  item.textContent = msg;
  item.style.cssText = `
    background:${type === 'success'? '#2ecc71' : type === 'error'? '#e74c3c' : type === 'warning'? '#f39c12':'#3498db'};
    color:white;padding:10px 14px;margin-top:8px;border-radius:8px;box-shadow:0 6px 14px rgba(0,0,0,0.12);
  `;
  el.appendChild(item);
  setTimeout(()=> {
    item.style.opacity = 0;
    item.style.transform = 'translateX(20px)';
    setTimeout(()=> item.remove(), 400);
  }, timeout);
}

function confirmDialog(message) {
  return new Promise((resolve) => {
    const ok = confirm(message);
    resolve(ok);
  });
}

/* =========================
   Validation helpers
   ========================= */
function validatePasswordRules(pw) {
  // 8-32 chars, at least 1 upper, 1 lower, 1 digit, 1 special
  if (typeof pw !== 'string') return { ok:false, err:'Mật khẩu không hợp lệ' };
  if (pw.length < 8 || pw.length > 32) return { ok:false, err:'Mật khẩu cần 8–32 ký tự' };
  if (!/[A-Z]/.test(pw)) return { ok:false, err:'Cần ít nhất 1 ký tự in hoa' };
  if (!/[a-z]/.test(pw)) return { ok:false, err:'Cần ít nhất 1 ký tự thường' };
  if (!/[0-9]/.test(pw)) return { ok:false, err:'Cần ít nhất 1 chữ số' };
  if (!/[!@#\$%\^&\*\(\)\-_=\+\[\]\{\};:'",.<>\/\?\\|`~]/.test(pw)) return { ok:false, err:'Cần ít nhất 1 ký tự đặc biệt' };
  return { ok:true };
}

/* =========================
   LOAD header include (common sidebar)
   - expects file: includes/header.html or similar served via HTTP
   - in local XAMPP use relative path ../includes/header.html if needed
*/
async function loadHeader() {
  const placeholder = document.getElementById('header-placeholder');
  if (!placeholder) return;
  try {
    const html = await api('get_header.php'); // expected to return raw HTML
    placeholder.innerHTML = html;
  } catch (err) {
    // fallback: try fetch static file
    try {
      const text = await fetch('includes/header.html').then(r => r.text());
      placeholder.innerHTML = text;
    } catch (e) {
      console.error('Không tải được header:', err);
    }
  }
}

/* =========================
   PAGE: dashboard-admin (thống kê + ds học sinh)
   Expects API: api/get_dashboard_data.php
*/
async function initDashboardAdmin() {
  // safe guard
  const elTotal = document.getElementById('totalStudents');
  if (!elTotal) return;

  async function refresh() {
    try {
      const data = await api('get_dashboard_data.php');
      // data expected: { totalStudents, activeStudents, averageScore, totalClasses, students: [...] }
      document.getElementById('totalStudents').textContent = data.totalStudents ?? '--';
      document.getElementById('activeStudents').textContent = data.activeStudents ?? '--';
      document.getElementById('averageScore').textContent = data.averageScore ?? '--';
      document.getElementById('totalClasses').textContent = data.totalClasses ?? '--';

      const tbody = document.getElementById('studentsTableBody');
      if (!tbody) return;
      const rows = (data.students || []).map(s => `
        <tr>
          <td>${escapeHtml(s.name || '')}</td>
          <td>${escapeHtml(s.class_name || s.class || '-')}</td>
          <td>${escapeHtml(String(s.score ?? '0'))}</td>
          <td><span class="status-badge ${s.status === 'active' ? 'status-active' : 'status-inactive'}">${s.status === 'active'? 'Đang học':'Tạm nghỉ'}</span></td>
          <td>
            <div class="action-buttons">
              <button class="btn btn-primary btn-sm" data-action="view" data-id="${s.id}">Xem</button>
              <button class="btn btn-secondary btn-sm" data-action="edit" data-id="${s.id}">Sửa</button>
              <button class="btn btn-danger btn-sm" data-action="delete" data-id="${s.id}">Xóa</button>
            </div>
          </td>
        </tr>
      `).join('');
      tbody.innerHTML = rows;
    } catch (err) {
      console.error(err);
      showToast('Không thể tải dữ liệu dashboard', 'error');
    }
  }

  // event delegation for table buttons
  document.getElementById('studentsTableBody')?.addEventListener('click', async (ev) => {
    const btn = ev.target.closest('button[data-action]');
    if (!btn) return;
    const id = btn.dataset.id;
    const action = btn.dataset.action;
    if (action === 'view') {
      // open modal or redirect
      showToast(`Xem chi tiết HS ID=${id}`, 'info');
      // optionally call api/get_student.php?id=...
    } else if (action === 'edit') {
      // open edit UI (you should implement modal)
      showToast(`Mở form chỉnh sửa HS ID=${id}`, 'info');
    } else if (action === 'delete') {
      const ok = await confirmDialog('Bạn có chắc muốn xóa học sinh này?');
      if (!ok) return;
      try {
        await api('delete_student.php', { method: 'POST', body: { id } });
        showToast('Đã xóa học sinh', 'success');
        await refresh();
      } catch (err) {
        console.error(err);
        showToast('Xóa thất bại', 'error');
      }
    }
  });

  // initial load
  refresh();

  // expose refresh for debugging
  window.refreshDashboard = refresh;
}

/* =========================
   PAGE: points-manage (tổ trưởng nhập điểm)
   Expects endpoints: api/get_group_students.php?group_id=..., api/save_points.php
*/
async function initPointsManage() {
  // expect container ids: #pointsTableBody, #savePointsBtn
  const tbody = document.getElementById('pointsTableBody');
  const saveBtn = document.getElementById('savePointsBtn');
  if (!tbody) return;

  // load group students for current user's group (server can use session to filter)
  async function load() {
    try {
      const data = await api('get_group_students.php'); // returns { students: [{id,name,score}] }
      tbody.innerHTML = (data.students || []).map(s => `
        <tr data-id="${s.id}">
          <td>${escapeHtml(s.name)}</td>
          <td><input type="number" step="1" class="point-input" value="${s.score ?? 0}" /></td>
          <td><input type="text" class="point-note" value="${escapeHtml(s.note||'')}" /></td>
        </tr>
      `).join('');
    } catch (err) {
      console.error(err);
      showToast('Không thể tải danh sách tổ', 'error');
    }
  }

  saveBtn?.addEventListener('click', async () => {
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const payload = rows.map(r => {
      return {
        student_id: r.dataset.id,
        score: parseInt(r.querySelector('.point-input').value || 0),
        note: r.querySelector('.point-note').value || ''
      };
    });
    try {
      await api('save_points.php', { method: 'POST', body: { points: payload } });
      showToast('Lưu điểm thành công', 'success');
    } catch (err) {
      console.error(err);
      showToast('Lưu điểm thất bại', 'error');
    }
  });

  load();
}

/* =========================
   PAGE: complaints
   - submit complaint (student)
   - admin/teacher view & respond
   Endpoints: api/submit_complaint.php, api/get_complaints.php, api/respond_complaint.php
*/
async function initComplaints() {
  const form = document.getElementById('complaintForm');
  const list = document.getElementById('complaintsList');
  if (form) {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const fd = new FormData(form); // supports file upload
      try {
        await api('submit_complaint.php', { method:'POST', body: fd, asFormData: true });
        showToast('Gửi khiếu nại thành công', 'success');
        form.reset();
      } catch (err) {
        console.error(err);
        showToast('Gửi khiếu nại thất bại', 'error');
      }
    });
  }
  if (list) {
    try {
      const data = await api('get_complaints.php');
      list.innerHTML = (data.complaints || []).map(c => `
        <div class="card">
          <h4>${escapeHtml(c.title || 'Khiếu nại')}</h4>
          <p>${escapeHtml(c.content || '')}</p>
          <p><small>${escapeHtml(c.created_at || '')} - ${escapeHtml(c.status||'')}</small></p>
          ${c.image_path ? `<img src="${escapeHtml(c.image_path)}" alt="img" style="max-width:150px"/>` : ''}
          ${ (c.role === 'admin' || c.role === 'teacher') ? `<div>
              <button class="btn btn-primary" data-action="reply" data-id="${c.id}">Phản hồi</button>
            </div>` : ''}
        </div>
      `).join('');
    } catch (err) {
      console.error(err);
    }
    // delegation reply buttons...
  }
}

/* =========================
   PAGE: notifications
   - load notifications and send (admin)
   api/get_notifications.php, api/send_notification.php
*/
async function initNotifications() {
  const list = document.getElementById('notificationList');
  const form = document.getElementById('notificationForm');
  if (list) {
    try {
      const data = await api('get_notifications.php');
      list.innerHTML = (data.notifications || []).map(n => `
         <div class="card"><h4>${escapeHtml(n.title)}</h4><p>${escapeHtml(n.message)}</p><small>${escapeHtml(n.created_at)}</small></div>
      `).join('');
    } catch (err) {
      console.error(err);
    }
  }
  form?.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const body = {
      title: form.title.value,
      message: form.message.value,
      target_role: form.target_role.value
    };
    try {
      await api('send_notification.php', { method: 'POST', body });
      showToast('Gửi thông báo thành công', 'success');
      form.reset();
      await initNotifications();
    } catch (err) {
      console.error(err);
      showToast('Gửi thông báo thất bại', 'error');
    }
  });
}

/* =========================
   PAGE: auth (login / register / reset)
   Endpoints: api/login.php, api/register.php, api/request_reset.php
*/
function initAuthLogin() {
  const form = document.getElementById('loginForm');
  if (!form) return;
  form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const data = {
      username: form.username.value.trim(),
      password: form.password.value
    };
    try {
      const res = await api('login.php', { method: 'POST', body: data });
      // Expect { success:true, redirect: '/dashboard_admin.php' }
      if (res.success) {
        showToast('Đăng nhập thành công', 'success');
        window.location.href = res.redirect || 'dashboard_admin.php';
      } else {
        showToast(res.message || 'Đăng nhập thất bại', 'error');
      }
    } catch (err) {
      console.error(err);
      showToast('Lỗi kết nối', 'error');
    }
  });
}

function initAuthRegister() {
  const form = document.getElementById('registerForm');
  if (!form) return;
  form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const pw = form.password.value;
    const v = validatePasswordRules(pw);
    if (!v.ok) { showToast(v.err, 'warning'); return; }
    const data = {
      fullname: form.fullname.value.trim(),
      username: form.username.value.trim(),
      password: pw,
      email: form.email.value.trim()
    };
    try {
      const res = await api('register.php', { method: 'POST', body: data });
      if (res.success) {
        showToast('Yêu cầu tạo tài khoản đã gửi tới admin', 'success');
        form.reset();
      } else {
        showToast(res.message || 'Tạo tài khoản thất bại', 'error');
      }
    } catch (err) {
      console.error(err);
      showToast('Lỗi kết nối', 'error');
    }
  });
}

function initAuthReset() {
  const form = document.getElementById('resetForm');
  if (!form) return;
  form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const username = form.username.value.trim();
    try {
      const res = await api('request_password_reset.php', { method: 'POST', body: { username } });
      if (res.success) {
        showToast('Yêu cầu đặt lại mật khẩu đã gửi. Hãy chờ admin duyệt.', 'success');
      } else {
        showToast(res.message || 'Yêu cầu thất bại', 'error');
      }
    } catch (err) {
      console.error(err);
      showToast('Lỗi kết nối', 'error');
    }
  });
}

/* =========================
   PAGE: account (manage accounts)
   - admin can approve registrations, change class for student
   Endpoints: api/get_pending_accounts.php, api/approve_account.php, api/change_class.php
*/
async function initAccount() {
  const pendingList = document.getElementById('pendingAccounts');
  if (!pendingList) return;
  try {
    const data = await api('get_pending_accounts.php');
    pendingList.innerHTML = (data.accounts || []).map(a => `
      <div class="card">
        <p>${escapeHtml(a.fullname)} (${escapeHtml(a.username)})</p>
        <button class="btn btn-primary" data-action="approve" data-id="${a.id}">Duyệt</button>
        <button class="btn btn-danger" data-action="reject" data-id="${a.id}">Từ chối</button>
      </div>
    `).join('');
    pendingList.addEventListener('click', async (ev) => {
      const btn = ev.target.closest('button[data-action]');
      if (!btn) return;
      const id = btn.dataset.id, action = btn.dataset.action;
      try {
        const res = await api('approve_account.php', { method: 'POST', body: { id, action } });
        showToast(res.message || 'Hoàn tất', 'success');
        await initAccount();
      } catch (err) {
        console.error(err); showToast('Lỗi khi xử lý', 'error');
      }
    });
  } catch (err) {
    console.error(err);
  }
}

/* =========================
   small helper: escape HTML
*/
function escapeHtml(unsafe) {
  if (unsafe === null || unsafe === undefined) return '';
  return String(unsafe)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

/* =========================
   PAGE INIT dispatcher
*/
document.addEventListener('DOMContentLoaded', () => {
  loadHeader().catch(()=>{});
  const page = document.body.dataset.page || document.body.getAttribute('data-page') || '';

  // common: attach global handlers (example: logout if btn exists)
  const logoutBtn = document.querySelector('.logout-btn');
  if (logoutBtn) logoutBtn.addEventListener('click', async (ev) => {
    ev.preventDefault();
    try {
      await api('logout.php', { method: 'POST' });
      window.location.href = 'login.php';
    } catch (err) {
      console.error(err);
      window.location.href = 'login.php';
    }
  });

  switch (page) {
    case 'dashboard-admin':
      initDashboardAdmin(); break;
    case 'points-manage':
      initPointsManage(); break;
    case 'complaints':
      initComplaints(); break;
    case 'notifications':
      initNotifications(); break;
    case 'login':
      initAuthLogin(); break;
    case 'register':
      initAuthRegister(); break;
    case 'reset-password':
      initAuthReset(); break;
    case 'account':
      initAccount(); break;
    default:
      // optional: auto init dashboard for teacher/student if similar id
      if (page.startsWith('dashboard-')) initDashboardAdmin();
  }
});

// Mobile menu toggle (ensure your HTML has #menuToggle, #sidebar, #sidebarOverlay)
// assets/js/main.js
document.addEventListener('DOMContentLoaded', function () {
  // Mobile menu
  const menuToggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');

  if (menuToggle && sidebar && sidebarOverlay) {
    menuToggle.addEventListener('click', function (e) {
      e.preventDefault();
      sidebar.classList.toggle('show');
      sidebarOverlay.classList.toggle('show');
    });
    sidebarOverlay.addEventListener('click', function () {
      sidebar.classList.remove('show');
      sidebarOverlay.classList.remove('show');
    });
  }

  // Per-page initializers: <body data-page="...">
  const page = document.body.dataset.page;
  if (page === 'dashboard_admin') {
    // call initDashboardAdmin(); // implement page-specific functions in separate modules
  }
  // ... other page inits
});

