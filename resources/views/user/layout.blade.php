<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Painel do Usuário') - GF War</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }

        .nav-menu {
            display: flex;
            gap: 20px;
        }

        .nav-menu a {
            color: #333;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-menu a:hover {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .nav-menu a.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-header {
            border-bottom: 2px solid rgba(102, 126, 234, 0.1);
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        }

        .btn-warning {
            background: linear-gradient(135deg, #ffc107, #fd7e14);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 193, 7, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #e83e8c);
            color: white;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
        }

        .btn-info {
            background: linear-gradient(135deg, #17a2b8, #138496);
            color: white;
            box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
        }

        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(23, 162, 184, 0.4);
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 12px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.8);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid rgba(102, 126, 234, 0.2);
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.2);
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .alert-info {
            background: rgba(23, 162, 184, 0.1);
            color: #17a2b8;
            border: 1px solid rgba(23, 162, 184, 0.2);
        }

        .alert-warning {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.2);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-item {
            background: rgba(102, 126, 234, 0.1);
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #667eea;
        }

        .info-label {
            font-size: 12px;
            color: #666;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 16px;
            color: #333;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .nav-menu {
                flex-wrap: wrap;
                justify-content: center;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            width: 100px;
            height: 100px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 70%;
            right: 5%;
            animation-delay: 3s;
        }

        .shape:nth-child(3) {
            width: 80px;
            height: 80px;
            bottom: 10%;
            left: 15%;
            animation-delay: 6s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-30px) rotate(180deg);
            }
        }

        /* Estilos para personagens */
        .characters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .character-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .character-card.online {
            border-color: #28a745;
            background: rgba(40, 167, 69, 0.05);
        }

        .character-card.offline {
            border-color: #6c757d;
            background: rgba(108, 117, 125, 0.05);
        }

        .character-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .character-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }

        .character-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .character-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-indicator.online {
            background: #28a745;
            box-shadow: 0 0 10px rgba(40, 167, 69, 0.5);
        }

        .status-indicator.offline {
            background: #6c757d;
        }

        .character-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .info-row .label {
            font-size: 12px;
            color: #666;
            font-weight: 500;
        }

        .info-row .value {
            font-size: 14px;
            color: #333;
            font-weight: 600;
        }

        /* Estilos para tabela de personagens */
        .characters-table {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .table-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr 1fr;
            gap: 15px;
            padding: 20px;
            background: rgba(102, 126, 234, 0.1);
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .table-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr 1fr;
            gap: 15px;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            align-items: center;
        }

        .table-row:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .table-row.online {
            background: rgba(40, 167, 69, 0.05);
        }

        .table-row.offline {
            background: rgba(108, 117, 125, 0.05);
        }

        .character-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .character-id {
            font-size: 11px;
            color: #666;
        }

        .level-badge {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 4px;
        }

        .class-name {
            font-size: 11px;
            color: #666;
            font-weight: 500;
            text-align: center;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-badge.online {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }

        .status-badge.offline {
            background: rgba(108, 117, 125, 0.2);
            color: #6c757d;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        .empty-message {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .empty-subtitle {
            font-size: 14px;
            color: #666;
        }

        /* Estilos para exibição de gold */
        .gold-display {
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .gold-display .stat-number {
            font-size: 1.8rem;
            line-height: 1.2;
        }

        /* Estilos para cada tipo de moeda */
        .gold-coin {
            color: #ffd700;
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(255, 215, 0, 0.3);
            background: linear-gradient(135deg, #ffd700, #ffed4e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-flex;
            align-items: center;
            gap: 2px;
        }

        .silver-coin {
            color: #c0c0c0;
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(192, 192, 192, 0.3);
            background: linear-gradient(135deg, #c0c0c0, #e8e8e8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-flex;
            align-items: center;
            gap: 2px;
        }

        .bronze-coin {
            color: #cd7f32;
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(205, 127, 50, 0.3);
            background: linear-gradient(135deg, #cd7f32, #daa520);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-flex;
            align-items: center;
            gap: 2px;
        }

        /* Efeito de brilho para as moedas */
        .gold-coin:hover {
            animation: goldGlow 2s ease-in-out infinite alternate;
        }

        .silver-coin:hover {
            animation: silverGlow 2s ease-in-out infinite alternate;
        }

        .bronze-coin:hover {
            animation: bronzeGlow 2s ease-in-out infinite alternate;
        }

        @keyframes goldGlow {
            from { text-shadow: 1px 1px 3px rgba(255, 215, 0, 0.3); }
            to { text-shadow: 1px 1px 8px rgba(255, 215, 0, 0.8), 0 0 15px rgba(255, 215, 0, 0.4); }
        }

        @keyframes silverGlow {
            from { text-shadow: 1px 1px 3px rgba(192, 192, 192, 0.3); }
            to { text-shadow: 1px 1px 8px rgba(192, 192, 192, 0.8), 0 0 15px rgba(192, 192, 192, 0.4); }
        }

        @keyframes bronzeGlow {
            from { text-shadow: 1px 1px 3px rgba(205, 127, 50, 0.3); }
            to { text-shadow: 1px 1px 8px rgba(205, 127, 50, 0.8), 0 0 15px rgba(205, 127, 50, 0.4); }
        }

        /* Estilos para cards de estatísticas com gold */
        .stat-card .gold-display {
            font-size: 1.4rem;
            justify-content: center;
            text-align: center;
        }

        /* Estilos para tabela de personagens */
        .table-row .gold-display {
            font-size: 0.9rem;
            justify-content: flex-start;
        }

        /* Estilos para cards de personagens */
        .character-card .gold-display {
            font-size: 0.95rem;
            justify-content: flex-start;
        }

        /* Estilos para tabelas de vendas */
        .sales-table {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .sales-table .table-header {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr 1fr 1fr;
            gap: 15px;
            padding: 20px;
            background: rgba(102, 126, 234, 0.1);
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .sales-table .table-row {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr 1fr 1fr;
            gap: 15px;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            align-items: center;
        }

        .sales-table .table-row:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .account-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .account-id {
            font-size: 11px;
            color: #666;
        }

        /* Badges para status */
        .badge {
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-success {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
        }

        .badge-primary {
            background: rgba(102, 126, 234, 0.2);
            color: #667eea;
        }

        .badge-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }

        .badge-secondary {
            background: rgba(108, 117, 125, 0.2);
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .characters-grid {
                grid-template-columns: 1fr;
            }

            .table-header,
            .table-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .table-header {
                display: none;
            }

            .table-row {
                display: block;
                padding: 20px;
                margin-bottom: 10px;
                border-radius: 10px;
            }

            .table-row > div {
                margin-bottom: 8px;
            }

            .table-row > div:before {
                content: attr(data-label) ": ";
                font-weight: 600;
                color: #666;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <header class="header">
        <div class="header-content">
            <div class="logo">⚔️ GF War</div>

            <nav class="nav-menu">
                <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
                <a href="{{ route('user.profile') }}" class="{{ request()->routeIs('user.profile') ? 'active' : '' }}">👤 Perfil</a>
                <a href="{{ route('user.characters') }}" class="{{ request()->routeIs('user.characters') ? 'active' : '' }}">⚔️ Personagens</a>
                <a href="{{ route('user.gold-sales') }}" class="{{ request()->routeIs('user.gold-sales') || request()->routeIs('user.sell-gold') ? 'active' : '' }}">💰 Gold</a>
                <a href="{{ route('user.character-sales') }}" class="{{ request()->routeIs('user.character-sales') || request()->routeIs('user.sell-character') ? 'active' : '' }}">🧙 Personagens</a>
                <a href="{{ route('user.settings') }}" class="{{ request()->routeIs('user.settings') ? 'active' : '' }}">⚙️ Configurações</a>
                <a href="{{ route('user.history') }}" class="{{ request()->routeIs('user.history') ? 'active' : '' }}">📊 Histórico</a>
            </nav>

            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(session('username'), 0, 1)) }}
                </div>
                <div>
                    <div style="font-weight: 600; color: #333;">{{ session('username') }}</div>
                    <div style="font-size: 12px; color: #666;">{{ session('realname') ?: 'Usuário' }}</div>
                </div>
                <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">🚪 Sair</a>
            </div>
        </div>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
