const translations = {
    en: {
        home: "Home",
        login: "Login",
        register: "Register",
        dashboard: "Dashboard",
        submit: "Submit Complaint",
        track: "Track",
        history: "History",
        logout: "Logout",
        delete_account: "Delete Account",
        admin_dashboard: "Admin Dashboard",
        feedback: "Feedback",
        theme: "Theme"
    },
    ms: {
        home: "Utama",
        login: "Log Masuk",
        register: "Daftar",
        dashboard: "Papan Pemuka",
        submit: "Hantar Aduan",
        track: "Jejak",
        history: "Sejarah",
        logout: "Log Keluar",
        delete_account: "Padam Akaun",
        admin_dashboard: "Papan Pemuka Admin",
        feedback: "Maklum Balas",
        theme: "Tema"
    },
    zh: {
        home: "首页",
        login: "登录",
        register: "注册",
        dashboard: "仪表板",
        submit: "提交投诉",
        track: "追踪",
        history: "历史",
        logout: "退出登录",
        delete_account: "删除账号",
        admin_dashboard: "管理员面板",
        feedback: "反馈",
        theme: "主题"
    }
};

function applyLanguage(lang) {
    const dict = translations[lang] || translations.en;
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (dict[key]) el.textContent = dict[key];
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