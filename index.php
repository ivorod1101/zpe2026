<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoMonitor | Dashboard</title>
    <link rel="stylesheet" href="frontend/css/style.css">
</head>
<body>
<div class="app">
    <aside class="sidebar">
       <div class="brand">
    <img src="img/logo.png" alt="logo" class="brand-logo">
    <div>
        <strong>EcoMonitor</strong>
        <small>Gestão Energética</small>
    </div>
</div>
        <nav>
            <button class="nav-btn active" data-page="dashboard">📊 Dashboard</button>
            <button class="nav-btn" data-page="simulador">🎮 Simulador</button>
            <button class="nav-btn" data-page="eventos">🧾 Eventos</button>
            <button class="nav-btn" data-page="configuracoes">⚙️ Configurações</button>
        </nav>
        <div class="sidebar-footer">MVP • Hackathon ZPE Barcarena 2026</div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1 id="page-title">Dashboard</h1>
                <p id="page-subtitle">Monitoramento inteligente dos ambientes</p>
            </div>
            <div class="mode-badge" id="mode-badge">DEMONSTRAÇÃO</div>
        </header>

        <section id="page-dashboard" class="page active">
            <!-- BLOCO ATUALIZADO COM AS MÉTRICAS ESG E FINANCEIRAS DA ZPE -->
            <div class="cards">
                <div class="metric"><span>🏢 Ambientes</span><strong id="m-salas">0</strong><small>monitorados</small></div>
                <div class="metric"><span>⚡ Equipamentos</span><strong id="m-ligados">0</strong><small>ligados agora</small></div>
                <div class="metric"><span>🔌 Automáticos</span><strong id="m-auto">0</strong><small>desligamentos</small></div>
                <div class="metric"><span>⚡ Energia Salva</span><strong id="m-kwh">0,0 kWh</strong><small>desperdício evitado</small></div>
                <div class="metric"><span>💰 Economia</span><strong id="m-economia">R$ 0,00</strong><small>retorno estimado</small></div>
                <div class="metric"><span>🍃 Carbono</span><strong id="m-co2">0,00 kg</strong><small>CO₂ evitado (ESG)</small></div>
                <div class="metric"><span>🌱 Eco Score</span><strong id="eco-score">87</strong><small>indicador do sistema</small></div>
            </div>

            <div class="section-head"><h2>Ambientes</h2><button class="secondary" onclick="carregarDashboard()">↻ Atualizar</button></div>
            <div id="rooms" class="rooms"></div>
            <div class="grid-2">
                <div class="panel">
                    <h2>Consumo estimado</h2>
                    <!-- Container ajustado para o Chart.js com altura fixa -->
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="energyChart"></canvas>
                    </div>
                </div>
                <div class="panel">
                    <h2>Últimos eventos</h2>
                    <div id="recent-events"></div>
                </div>
            </div>
        </section>

        <section id="page-simulador" class="page">
            <div class="hero">
                <div><span class="eyebrow">PROTÓTIPO FUNCIONAL</span><h2>Simule a presença sem sensores físicos</h2><p>Os botões representam os eventos que futuramente serão enviados por sensores IoT/ESP32.</p></div>
                <div class="hero-icon">📡</div>
            </div>
            <div id="simulator-rooms" class="rooms"></div>
            <div class="panel demo-guide">
                <h2>Roteiro de demonstração</h2>
                <ol>
                    <li>Clique em <b>Entrar</b> em uma sala.</li>
                    <li>Observe luz e climatização ligarem.</li>
                    <li>Clique em <b>Sair</b>.</li>
                    <li>O sistema inicia a contagem de ausência.</li>
                    <li>Ao atingir o tempo configurado, o sistema desliga as cargas automaticamente.</li>
                    <li>Abra Eventos para mostrar o registro da ocorrência.</li>
                </ol>
            </div>
        </section>

        <section id="page-eventos" class="page">
            <div class="section-head"><div><h2>Histórico de eventos</h2><p>Registro das ações do EcoMonitor.</p></div><button class="danger" onclick="limparEventos()">Limpar histórico</button></div>
            <div class="panel table-wrap">
                <table><thead><tr><th>Data/Hora</th><th>Sala</th><th>Tipo</th><th>Descrição</th></tr></thead><tbody id="events-table"></tbody></table>
            </div>
        </section>

        <section id="page-configuracoes" class="page">
            <div class="panel settings">
                <h2>Configurações da automação</h2>
                <p>Defina o tempo de tolerância antes do desligamento automático.</p>
                <label>Modo</label>
                <select id="cfg-modo"><option value="demonstracao">Demonstração</option><option value="real">Real</option></select>
                <label>Tempo de tolerância (segundos)</label>
                <input type="number" id="cfg-tempo" min="1" value="10">
                <p class="hint">Para o cenário real, 10 minutos correspondem a <b>600 segundos</b>. Para o pitch, use 10 segundos.</p>
                <button class="primary" onclick="salvarConfiguracao()">Salvar configuração</button>
            </div>
            <div class="panel">
                <h2>Arquitetura do MVP</h2>
                <div class="architecture"><div>👤 Entrada/Saída</div><span>→</span><div>⚙️ Motor de regras</div><span>→</span><div>💡❄️ Cargas</div><span>→</span><div>🗄️ PHP + MySQL</div><span>→</span><div>📊 Dashboard</div></div>
                <p class="hint">Próxima etapa: substituir a entrada simulada por dados de sensores ESP32/Wokwi.</p>
            </div>
        </section>
    </main>
</div>
<div id="toast" class="toast"></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="frontend/js/app.js"></script>
</body>
</html>