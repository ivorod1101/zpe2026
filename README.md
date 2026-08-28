# EcoMonitor
## Simulador de Gestão Inteligente de Energia

MVP para o Hackathon ZPE Barcarena 2026.

### Stack
- PHP 8+
- MySQL/MariaDB
- XAMPP
- HTML5/CSS3/JavaScript
- Chart.js via CDN
- Wokwi (simulação opcional do ESP32)

### Instalação
1. Copie a pasta `EcoMonitor` para:
   `C:\xampp\htdocs\EcoMonitor`
2. Abra o XAMPP e inicie:
   - Apache
   - MySQL
3. Abra:
   `http://localhost/phpmyadmin`
4. Crie/importa o banco executando:
   `database/ecomonitor.sql`
5. Acesse:
   `http://localhost/EcoMonitor/`

### Configuração do banco
Arquivo:
`backend/config/database.php`

Padrão XAMPP:
- host: localhost
- usuário: root
- senha: vazia
- banco: ecomonitor

### Modo de demonstração
Na tela Configurações, defina:
- modo: demonstração
- tolerância: 10 segundos

No cenário real:
- modo: real
- tolerância: 10 minutos

### Wokwi
A pasta `wokwi/` contém um exemplo de ESP32 + 3 sensores PIR + LEDs.
A simulação pode ser usada para demonstrar a camada IoT.
