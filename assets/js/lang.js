const translations = {
    en: {
        home: "Home", login: "Login", register: "Register",
        dashboard: "Dashboard", submit: "Submit Complaint", track: "Track",
        history: "History", logout: "Logout", delete_account: "Delete Account",
        admin_dashboard: "Admin Dashboard", feedback: "Feedback", theme: "Theme",

        login_title: "Login", email: "Email", password: "Password",
        forgot_password: "Forgot Password?",
        invalid_login: "Invalid email or password.",
        registered_success: "Registration successful. Please log in.",

        register_title: "Student Registration", name: "Name",
        room_number: "Room Number", phone: "Phone", btn_register: "Register",

        welcome: "Welcome", total_complaints: "Total Complaints",
        pending: "Pending", resolved: "Resolved",

        submit_title: "Submit Maintenance Complaint",
        title: "Title", category: "Category",
        location: "Location (Block / Room)", description: "Description",
        photo: "Photo Evidence", btn_submit: "Submit Complaint",

        track_title: "Track My Complaints",
        tracking_no: "Tracking No", status: "Status",
        urgency: "Urgency", submitted: "Submitted",

        history_title: "Maintenance History",
        resolved_at: "Resolved At", action: "Action", give_feedback: "Give Feedback",

        feedback_title: "Feedback", rating: "Rating (1-5)",
        comments: "Comments", btn_feedback: "Submit Feedback",

        admin_title: "Admin Dashboard",
        student: "Student", assign_technician: "Assign Technician",
        update_status: "Update Status", assign: "Assign", update: "Update",

        delete_title: "Delete My Account",
        delete_warning: "Warning: This will permanently delete your account and all complaints.",
        confirm_password: "Confirm Password", btn_delete: "Delete Account",
        incorrect_password: "Incorrect password."
    },
    ms: {
        home: "Utama", login: "Log Masuk", register: "Daftar",
        dashboard: "Papan Pemuka", submit: "Hantar Aduan", track: "Jejak",
        history: "Sejarah", logout: "Log Keluar", delete_account: "Padam Akaun",
        admin_dashboard: "Papan Pemuka Admin", feedback: "Maklum Balas", theme: "Tema",

        login_title: "Log Masuk", email: "E-mel", password: "Kata Laluan",
        forgot_password: "Lupa Kata Laluan?",
        invalid_login: "E-mel atau kata laluan tidak sah.",
        registered_success: "Pendaftaran berjaya. Sila log masuk.",

        register_title: "Pendaftaran Pelajar", name: "Nama",
        room_number: "Nombor Bilik", phone: "Telefon", btn_register: "Daftar",

        welcome: "Selamat Datang", total_complaints: "Jumlah Aduan",
        pending: "Menunggu", resolved: "Selesai",

        submit_title: "Hantar Aduan Penyelenggaraan",
        title: "Tajuk", category: "Kategori",
        location: "Lokasi (Blok / Bilik)", description: "Penerangan",
        photo: "Bukti Foto", btn_submit: "Hantar Aduan",

        track_title: "Jejak Aduan Saya",
        tracking_no: "No Jejak", status: "Status",
        urgency: "Kecemasan", submitted: "Dihantar",

        history_title: "Sejarah Penyelenggaraan",
        resolved_at: "Selesai Pada", action: "Tindakan", give_feedback: "Beri Maklum Balas",

        feedback_title: "Maklum Balas", rating: "Penilaian (1-5)",
        comments: "Komen", btn_feedback: "Hantar Maklum Balas",

        admin_title: "Papan Pemuka Admin",
        student: "Pelajar", assign_technician: "Tugaskan Juruteknik",
        update_status: "Kemas Kini Status", assign: "Tugaskan", update: "Kemas Kini",

        delete_title: "Padam Akaun Saya",
        delete_warning: "Amaran: Ini akan memadam akaun anda dan semua aduan secara kekal.",
        confirm_password: "Sahkan Kata Laluan", btn_delete: "Padam Akaun",
        incorrect_password: "Kata laluan salah."
    },
    zh: {
        home: "首页", login: "登录", register: "注册",
        dashboard: "仪表板", submit: "提交投诉", track: "追踪",
        history: "历史", logout: "退出登录", delete_account: "删除账号",
        admin_dashboard: "管理员面板", feedback: "反馈", theme: "主题",

        login_title: "登录", email: "邮箱", password: "密码",
        forgot_password: "忘记密码？",
        invalid_login: "邮箱或密码无效。",
        registered_success: "注册成功，请登录。",

        register_title: "学生注册", name: "姓名",
        room_number: "房间号", phone: "电话", btn_register: "注册",

        welcome: "欢迎", total_complaints: "投诉总数",
        pending: "待处理", resolved: "已解决",

        submit_title: "提交维修投诉",
        title: "标题", category: "类别",
        location: "位置（楼栋 / 房间）", description: "描述",
        photo: "照片证据", btn_submit: "提交投诉",

        track_title: "追踪我的投诉",
        tracking_no: "追踪编号", status: "状态",
        urgency: "紧急程度", submitted: "提交时间",

        history_title: "维修历史",
        resolved_at: "解决时间", action: "操作", give_feedback: "提供反馈",

        feedback_title: "反馈", rating: "评分 (1-5)",
        comments: "评论", btn_feedback: "提交反馈",

        admin_title: "管理员面板",
        student: "学生", assign_technician: "分配技术员",
        update_status: "更新状态", assign: "分配", update: "更新",

        delete_title: "删除我的账号",
        delete_warning: "警告：这将永久删除您的账号和所有投诉。",
        confirm_password: "确认密码", btn_delete: "删除账号",
        incorrect_password: "密码错误。"
    }
};

function applyLanguage(lang) {
    const dict = translations[lang] || translations.en;

    // Translate text content
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (dict[key] !== undefined) el.textContent = dict[key];
    });

    // Translate placeholders
    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
        const key = el.getAttribute('data-i18n-placeholder');
        if (dict[key] !== undefined) el.placeholder = dict[key];
    });
}

function changeLanguage(lang) {
    localStorage.setItem('dormtide-lang', lang);
    applyLanguage(lang);
}

document.addEventListener('DOMContentLoaded', () => {
    const savedLang = localStorage.getItem('dormtide-lang') || 'en';
    const selector = document.querySelector('.lang-select');
    if (selector) selector.value = savedLang;
    applyLanguage(savedLang);
});