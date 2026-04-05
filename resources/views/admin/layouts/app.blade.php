<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management — Админка</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fontsource/inter@5.1.0/index.css" rel="stylesheet">
    <style>
        :root {
            --brown: #8B5E3C;
            --brown-light: #A97650;
            --brown-dark: #6B4226;
            --brown-pale: #D4A574;
            --cream: #FDF6EE;
            --gray: #6C757D;
            --gray-light: #E9ECEF;
            --gray-dark: #3D3D3D;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--cream); color: var(--gray-dark); min-height: 100vh; }

        /* === SIDEBAR === */
        .sidebar {
            position: fixed; top: 0; left: 0; width: 240px; height: 100vh;
            background: var(--brown-dark); z-index: 1040;
            transition: transform .3s;
        }
        .sidebar.collapsed { transform: translateX(-240px); }
        .sidebar-brand {
            padding: 20px; display: flex; align-items: center; gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-brand .logo {
            width: 40px; height: 40px; border-radius: 12px;
            background: linear-gradient(135deg, var(--brown-pale), var(--brown-light));
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: #fff; flex-shrink: 0;
        }
        .sidebar-brand h5 { font-size: 14px; font-weight: 700; color: #fff; margin: 0; }
        .sidebar-brand small { font-size: 11px; color: var(--brown-pale); }

        .sidebar-nav { padding: 16px 12px; }
        .sidebar-nav .nav-label {
            font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px;
            color: rgba(255,255,255,.3); padding: 16px 12px 6px; font-weight: 700;
        }
        .sidebar-nav .nav-link {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 14px; border-radius: 10px; color: rgba(255,255,255,.6);
            text-decoration: none; font-size: 13px; font-weight: 500;
            transition: all .2s; margin-bottom: 2px;
        }
        .sidebar-nav .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar-nav .nav-link.active { background: var(--brown); color: #fff; }
        .sidebar-nav .nav-link i { font-size: 18px; width: 22px; text-align: center; }

        /* === MAIN === */
        .main { margin-left: 240px; transition: margin-left .3s; min-height: 100vh; }
        .main.expanded { margin-left: 0; }

        /* === NAVBAR === */
        .navbar-top {
            position: sticky; top: 0; z-index: 1030;
            background: #fff; border-bottom: 1px solid var(--gray-light);
            padding: 0 24px; height: 64px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .navbar-top .left { display: flex; align-items: center; gap: 16px; }
        .toggle-btn {
            width: 38px; height: 38px; border-radius: 10px; border: 1px solid var(--gray-light);
            background: transparent; cursor: pointer; display: flex;
            align-items: center; justify-content: center; font-size: 18px;
            color: var(--gray-dark); transition: all .2s;
        }
        .toggle-btn:hover { background: var(--gray-light); }

        .search-input {
            padding: 8px 16px 8px 40px; border-radius: 10px;
            border: 1px solid var(--gray-light); background: var(--cream);
            font-size: 13px; width: 280px; outline: none; font-family: inherit;
            transition: border .2s;
        }
        .search-input:focus { border-color: var(--brown); }
        .search-wrap { position: relative; }
        .search-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--gray); font-size: 14px; }

        .navbar-top .right { display: flex; align-items: center; gap: 8px; }
        .icon-btn {
            width: 38px; height: 38px; border-radius: 10px; border: none;
            background: transparent; cursor: pointer; position: relative;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: var(--gray); transition: all .2s;
        }
        .icon-btn:hover { background: var(--gray-light); color: var(--gray-dark); }
        .icon-btn .dot {
            position: absolute; top: 8px; right: 8px; width: 8px; height: 8px;
            border-radius: 50%; background: var(--brown); border: 2px solid #fff;
        }
        .profile-btn {
            display: flex; align-items: center; gap: 10px; padding: 4px 12px 4px 4px;
            border-radius: 12px; border: 1px solid var(--gray-light);
            background: transparent; cursor: pointer; transition: background .2s;
        }
        .profile-btn:hover { background: var(--gray-light); }
        .profile-btn .avatar {
            width: 34px; height: 34px; border-radius: 10px;
            background: linear-gradient(135deg, var(--brown), var(--brown-light));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 13px; font-weight: 700;
        }
        .profile-btn .name { font-size: 13px; font-weight: 600; color: var(--gray-dark); }
        .profile-btn i { font-size: 12px; color: var(--gray); }

        /* === CONTENT === */
        .content { padding: 28px; }
        .page-title { margin-bottom: 28px; }
        .page-title h2 { font-size: 24px; font-weight: 800; color: var(--gray-dark); margin: 0; }
        .page-title p { font-size: 13px; color: var(--gray); margin: 4px 0 0; }

        /* === STAT CARDS === */
        .stat-card {
            background: #fff; border: 1px solid var(--gray-light);
            border-radius: 16px; padding: 22px; display: flex;
            align-items: center; gap: 16px; transition: all .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.06); }
        .stat-icon {
            width: 50px; height: 50px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: #fff; flex-shrink: 0;
        }
        .stat-icon.brown { background: linear-gradient(135deg, var(--brown), var(--brown-light)); }
        .stat-icon.gray { background: linear-gradient(135deg, var(--gray), #999); }
        .stat-icon.pale { background: linear-gradient(135deg, var(--brown-pale), var(--brown-light)); }
        .stat-icon.dark { background: linear-gradient(135deg, var(--brown-dark), var(--brown)); }
        .stat-info .value { font-size: 26px; font-weight: 800; color: var(--gray-dark); }
        .stat-info .label { font-size: 12px; color: var(--gray); font-weight: 500; }

        /* === TABLE CARD === */
        .card-box {
            background: #fff; border: 1px solid var(--gray-light);
            border-radius: 16px; overflow: hidden;
        }
        .card-box-header {
            padding: 20px 24px; display: flex; align-items: center;
            justify-content: space-between; border-bottom: 1px solid var(--gray-light);
        }
        .card-box-header h6 { font-size: 16px; font-weight: 700; margin: 0; color: var(--gray-dark); }
        .btn-brown {
            padding: 8px 18px; border-radius: 10px; border: none;
            background: linear-gradient(135deg, var(--brown), var(--brown-light));
            color: #fff; font-size: 13px; font-weight: 600; cursor: pointer;
            font-family: inherit; display: inline-flex; align-items: center; gap: 6px;
            transition: all .2s;
        }
        .btn-brown:hover { opacity: .9; transform: translateY(-1px); }
        .btn-outline-brown {
            padding: 6px 14px; border-radius: 8px;
            border: 1px solid var(--brown); background: transparent;
            color: var(--brown); font-size: 12px; font-weight: 600;
            cursor: pointer; font-family: inherit; transition: all .2s;
        }
        .btn-outline-brown:hover { background: var(--brown); color: #fff; }

        .custom-table { width: 100%; border-collapse: collapse; }
        .custom-table th {
            padding: 12px 24px; font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .5px; color: var(--gray);
            border-bottom: 1px solid var(--gray-light); text-align: left; background: #FAFAFA;
        }
        .custom-table td {
            padding: 14px 24px; font-size: 13px; color: var(--gray-dark);
            border-bottom: 1px solid var(--gray-light); vertical-align: middle;
        }
        .custom-table tbody tr:hover { background: #FFF9F3; }
        .user-cell { display: flex; align-items: center; gap: 10px; }
        .user-cell .av {
            width: 34px; height: 34px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #fff; flex-shrink: 0;
        }
        .badge-st {
            padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600;
        }
        .badge-st.active { background: #E8F5E9; color: #2E7D32; }
        .badge-st.inactive { background: #FFEBEE; color: #C62828; }

        .action-btn {
            width: 30px; height: 30px; border-radius: 8px; border: 1px solid var(--gray-light);
            background: transparent; cursor: pointer; display: inline-flex;
            align-items: center; justify-content: center; font-size: 14px;
            color: var(--gray); transition: all .2s; margin-right: 4px;
        }
        .action-btn:hover { background: var(--gray-light); }
        .action-btn.edit:hover { color: var(--brown); border-color: var(--brown-pale); }
        .action-btn.delete:hover { color: #C62828; border-color: #EF9A9A; }

        /* === CRUD PLACEHOLDER === */
        .crud-placeholder {
            border: 2px dashed var(--brown-pale); border-radius: 16px;
            padding: 40px; text-align: center; margin: 24px;
        }
        .crud-placeholder i { font-size: 40px; color: var(--brown-pale); }
        .crud-placeholder h5 { font-size: 16px; font-weight: 700; color: var(--gray); margin: 12px 0 4px; }
        .crud-placeholder p { font-size: 13px; color: var(--gray); }

        /* === RESPONSIVE === */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-240px); }
            .sidebar.show { transform: translateX(0); }
            .main { margin-left: 0 !important; }
            .search-input { width: 180px; }
        }
        @media (max-width: 576px) {
            .search-wrap { display: none; }
            .content { padding: 16px; }
        }
        .overlay {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4);
            z-index: 1035;
        }
        .overlay.active { display: block; }

        /* === ANIMATION === */
        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp .4s ease forwards; }
        .fade-up:nth-child(1) { animation-delay: .05s; }
        .fade-up:nth-child(2) { animation-delay: .1s; }
        .fade-up:nth-child(3) { animation-delay: .15s; }
        .fade-up:nth-child(4) { animation-delay: .2s; }
    </style>
    <style>.info-box {
            background: #f9f9f9;
            border-radius: 10px;
            padding: 12px 15px;
            display: flex;
            flex-direction: column;
        }

        .info-box span {
            font-size: 12px;
            color: #888;
        }

        .info-box strong {
            font-size: 15px;
            margin-top: 3px;
        }</style>
    <style><style>
            /* Основной цвет */
        :root {
            --main-brown: #8B5E3C;
            --light-brown: #f5eee8;
        }

        /* Карточка */
        .card {
            border-radius: 16px;
        }

        /* Таблица */
        .table {
            border-radius: 12px;
            overflow: hidden;
        }

        /* Заголовок таблицы */
        .table-dark {
            background-color: var(--main-brown) !important;
            color: #fff;
        }

        /* Кнопки */
        .btn-primary {
            background-color: var(--main-brown);
            border: none;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background-color: #6f472d;
        }

        /* Кнопки действий */
        .btn-warning {
            border-radius: 8px;
        }

        .btn-danger {
            border-radius: 8px;
        }

        .btn-info {
            border-radius: 8px;
        }

        /* Hover строк */
        .table-hover tbody tr:hover {
            background-color: var(--light-brown);
        }

        /* Заголовок */
        h3 {
            font-weight: 600;
        }
    </style><style>
        /* Основной цвет */
        :root {
            --main-brown: #8B5E3C;
            --light-brown: #f5eee8;
        }

        /* Карточка */
        .card {
            border-radius: 16px;
        }

        /* Таблица */
        .table {
            border-radius: 12px;
            overflow: hidden;
        }

        /* Заголовок таблицы */
        .table-dark {
            background-color: var(--main-brown) !important;
            color: #fff;
        }

        /* Кнопки */
        .btn-primary {
            background-color: var(--main-brown);
            border: none;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background-color: #6f472d;
        }

        /* Кнопки действий */
        .btn-warning {
            border-radius: 8px;
        }

        .btn-danger {
            border-radius: 8px;
        }

        .btn-info {
            border-radius: 8px;
        }

        /* Hover строк */
        .table-hover tbody tr:hover {
            background-color: var(--light-brown);
        }

        /* Заголовок */
        h3 {
            font-weight: 600;
        }
    </style></style>
</head>
<body>

<!-- Overlay mobile -->
<div class="overlay" id="overlay"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo"><i class="bi bi-mortarboard-fill"></i></div>
        <div><h5>EduAdmin</h5><small>Управление школой</small></div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Меню</div>
        <a href="/" class="nav-link active"><i   class="bi bi-grid-1x2-fill"></i><span>Дашборд</span></a>
        <a href="/students" class="nav-link"><i class="bi bi-people-fill"></i><span>Ученики</span></a>
        <a href="/teachers" class="nav-link"><i class="bi bi-person-workspace"></i><span>Учителя</span></a>
        <a href="/classes" class="nav-link"><i class="bi bi-calendar-event-fill"></i><span>Классы</span></a>
        <a href="/subjects" class="nav-link"><i class="bi bi-book-fill"></i><span>Предметы</span></a>
        <a href="/schedules" class="nav-link"><i class="bi bi-calendar-event-fill"></i><span>Расписание</span></a>
        <div class="nav-label">Система</div>
        <a href="/grads" class="nav-link"><i class="bi bi-graph-up-arrow"></i><span>Оценки</span></a>
        <a href="{{ route('news.index') }}" class="nav-link">
            <i class="bi bi-newspaper"></i>
            <span>Новости</span>
        </a>
        <a href="#" class="nav-link"><i class="bi bi-chat-dots-fill"></i><span>Сообщения</span></a>
        <a href="#" class="nav-link"><i class="bi bi-gear-fill"></i><span>Настройки</span></a>
    </nav>
</aside>

<!-- MAIN -->
<div class="main" id="main">
    <!-- NAVBAR -->
    <header class="navbar-top">
        <div class="left">
            <button class="toggle-btn" id="toggleBtn"><i class="bi bi-list"></i></button>
            <div class="search-wrap">
                <i class="bi bi-search"></i>
                <input class="search-input" type="text" placeholder="Поиск...">
            </div>
        </div>
        <div class="right">
            <button class="icon-btn"><i class="bi bi-bell"></i><span class="dot"></span></button>
            <button class="icon-btn"><i class="bi bi-gear"></i></button>
            <button class="profile-btn">
                <div class="avatar">АИ</div>
                <span class="name">Алексей</span>
                <i class="bi bi-chevron-down"></i>
            </button>
        </div>
    </header>

    <!-- CONTENT -->
    <div class="content">
        <div class="page-title fade-up">
            <h2>Панель управления</h2>
            <p>Добро пожаловать! Вот общая статистика школы.</p>
        </div>

        <!-- STATS -->
        <div class="row g-3 mb-4">

            <!-- Ученики -->
            <div class="col-lg-3 col-sm-6 fade-up">
                <div class="stat-card">
                    <div class="stat-icon brown">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-info">
                        <div class="value">1248</div>
                        <div class="label">Ученики</div>
                    </div>
                </div>
            </div>

            <!-- Учителя -->
            <div class="col-lg-3 col-sm-6 fade-up">
                <a href="{{ route('teachers.index') }}" style="text-decoration: none; color: inherit;">
                    <div class="stat-card">
                        <div class="stat-icon gray">
                            <i class="bi bi-person-workspace"></i>
                        </div>
                        <div class="stat-info">
                            <div class="value">{{ \App\Models\Teacher::count() }}</div>
                            <div class="label">Учителя</div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Предметы -->
            <div class="col-lg-3 col-sm-6 fade-up">
                <div class="stat-card">
                    <div class="stat-icon pale">
                        <i class="bi bi-book-fill"></i>
                    </div>
                    <div class="stat-info">
                        <div class="value">42</div>
                        <div class="label">Предметы</div>
                    </div>
                </div>
            </div>

            <!-- Успеваемость -->
            <div class="col-lg-3 col-sm-6 fade-up">
                <div class="stat-card">
                    <div class="stat-icon dark">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div class="stat-info">
                        <div class="value">94%</div>
                        <div class="label">Успеваемость</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

        <!-- CRUD TABLE -->


{{--        <div class="card-box fade-up">--}}
{{--            <div class="card-box-header">--}}
{{--                <h6><i class="bi bi-people me-2" style="color:var(--brown)"></i>Ученики</h6>--}}
{{--                <button class="btn-brown"><i class="bi bi-plus-lg"></i> Добавить</button>--}}
{{--            </div>--}}

{{--            <div class="table-responsive">--}}
{{--                <table class="custom-table">--}}
{{--                    <thead>--}}
{{--                    <tr>--}}
{{--                        <th>#</th>--}}
{{--                        <th>Ученик</th>--}}
{{--                        <th>Класс</th>--}}
{{--                        <th>Средний балл</th>--}}
{{--                        <th>Статус</th>--}}
{{--                        <th>Действия</th>--}}
{{--                    </tr>--}}
{{--                    </thead>--}}
{{--                    <tbody>--}}
{{--                    <!-- ============================ -->--}}
{{--                    <!--   ВСТАВЬ СЮДА СВОЙ CRUD      -->--}}
{{--                    <!-- ============================ -->--}}
{{--                    <tr>--}}

{{--                        <td>1</td>--}}
{{--                        <td>--}}
{{--                            <div class="user-cell">--}}
{{--                                <div class="av" style="background:linear-gradient(135deg,var(--brown),var(--brown-light))">АК</div>--}}
{{--                                <div><div style="font-weight:600">Анна Козлова</div><div style="font-size:11px;color:var(--gray)">anna@school.ru</div></div>--}}
{{--                            </div>--}}
{{--                        </td>--}}
{{--                        <td>10 «А»</td>--}}
{{--                        <td><strong>4.8</strong></td>--}}
{{--                        <td><span class="badge-st active">Активен</span></td>--}}
{{--                        <td>--}}
{{--                            <button class="action-btn edit"><i class="bi bi-pencil"></i></button>--}}
{{--                            <button class="action-btn delete"><i class="bi bi-trash3"></i></button>--}}
{{--                        </td>--}}
{{--                    </tr>--}}
{{--                    <tr>--}}
{{--                        <td>2</td>--}}
{{--                        <td>--}}
{{--                            <div class="user-cell">--}}
{{--                                <div class="av" style="background:linear-gradient(135deg,var(--gray),#999)">ДМ</div>--}}
{{--                                <div><div style="font-weight:600">Дмитрий Морозов</div><div style="font-size:11px;color:var(--gray)">dmitry@school.ru</div></div>--}}
{{--                            </div>--}}
{{--                        </td>--}}
{{--                        <td>9 «Б»</td>--}}
{{--                        <td><strong>4.5</strong></td>--}}
{{--                        <td><span class="badge-st active">Активен</span></td>--}}
{{--                        <td>--}}
{{--                            <button class="action-btn edit"><i class="bi bi-pencil"></i></button>--}}
{{--                            <button class="action-btn delete"><i class="bi bi-trash3"></i></button>--}}
{{--                        </td>--}}
{{--                    </tr>--}}
{{--                    <tr>--}}
{{--                        <td>3</td>--}}
{{--                        <td>--}}
{{--                            <div class="user-cell">--}}
{{--                                <div class="av" style="background:linear-gradient(135deg,var(--brown-pale),var(--brown))">ЕС</div>--}}
{{--                                <div><div style="font-weight:600">Елена Смирнова</div><div style="font-size:11px;color:var(--gray)">elena@school.ru</div></div>--}}
{{--                            </div>--}}
{{--                        </td>--}}
{{--                        <td>11 «В»</td>--}}
{{--                        <td><strong>3.7</strong></td>--}}
{{--                        <td><span class="badge-st inactive">Неактивен</span></td>--}}
{{--                        <td>--}}
{{--                            <button class="action-btn edit"><i class="bi bi-pencil"></i></button>--}}
{{--                            <button class="action-btn delete"><i class="bi bi-trash3"></i></button>--}}
{{--                        </td>--}}
{{--                    </tr>--}}
{{--                    <!-- ============================ -->--}}
{{--                    <!--   КОНЕЦ PLACEHOLDER CRUD     -->--}}
{{--                    <!-- ============================ -->--}}
{{--                    </tbody>--}}
{{--                </table>--}}
{{--            </div>--}}

{{--            <!-- Pagination -->--}}
{{--            <div class="d-flex align-items-center justify-content-between p-3">--}}
{{--                <small style="color:var(--gray)">Показано 1–3 из 1,248</small>--}}
{{--                <nav>--}}
{{--                    <ul class="pagination pagination-sm mb-0">--}}
{{--                        <li class="page-item disabled"><a class="page-link" href="#">‹</a></li>--}}
{{--                        <li class="page-item active"><a class="page-link" href="#" style="background:var(--brown);border-color:var(--brown)">1</a></li>--}}
{{--                        <li class="page-item"><a class="page-link" href="#">2</a></li>--}}
{{--                        <li class="page-item"><a class="page-link" href="#">3</a></li>--}}
{{--                        <li class="page-item"><a class="page-link" href="#">›</a></li>--}}
{{--                    </ul>--}}
{{--                </nav>--}}
{{--            </div>--}}
{{--        </div>--}}
        <!-- CONTENT -->
    <div class="content">
        @yield('content')
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('main');
    const overlay = document.getElementById('overlay');
    const toggle = document.getElementById('toggleBtn');
    let mobile = window.innerWidth <= 992;

    toggle.addEventListener('click', () => {
        if (mobile) {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('active');
        } else {
            sidebar.classList.toggle('collapsed');
            main.classList.toggle('expanded');
        }
    });
    overlay.addEventListener('click', () => {
        sidebar.classList.remove('show');
        overlay.classList.remove('active');
    });
    window.addEventListener('resize', () => {
        mobile = window.innerWidth <= 992;
        if (!mobile) { sidebar.classList.remove('show'); overlay.classList.remove('active'); }
    });

    document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
        link.addEventListener('click', function(e) {

            document.querySelectorAll('.sidebar-nav .nav-link').forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });


</script>
</body>
</html>

