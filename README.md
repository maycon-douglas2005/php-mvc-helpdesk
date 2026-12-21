# php-mvc-helpdesk

Micro-framework MVC construído do zero em PHP 8+ (sem framework de mercado) para servir como base de uma API REST de gestão de chamados (**Help Desk**).

> **Status:** Em desenvolvimento inicial — foco em arquitetura base (PSR-4, roteador, middlewares e camada PDO).

## Escopo planejado
- Autoloading **PSR-4** via Composer (`App\` e `Core\`)
- Roteador HTTP e pipeline de middlewares próprios
- Persistência com **PDO** e *prepared statements*
- Controle de acesso por papéis (**RBAC**: admin, técnico, solicitante)
- Ciclo de vida de status dos chamados, cálculo de **SLA** e histórico de auditoria

## Stack
PHP 8+ • Composer (PSR-4) • MVC • PDO • SQL
