# Requisitos — php-mvc-helpdesk (v1)

## Requisitos Funcionais (RF)

- RF01: Cadastro (sempre como `requester`), login (Bearer opaco SHA-256), logout e `/auth/me`.
- RF02: Listagem de categorias (autenticado) e criação (`admin`).
- RF03: Abertura, listagem (com filtros e paginação) e visualização de chamados.
- RF04: Atribuição de técnico, mudança de prioridade e transição de status com validação de fluxo.
- RF05: Comentários públicos e internos (`is_internal` restrito a técnico/admin).
- RF06: Histórico de auditoria automático (_append-only_) para alterações no chamado.
- RF07: Gestão básica de usuários e alteração de papel (`admin`).

## Requisitos Não Funcionais (RNF)

- RNF01: PHP puro (PSR-4), PDO com _prepared statements_ (zero SQL concatenado).
- RNF02: Senhas com `password_hash()` e tokens salvos com hash SHA-256.
- RNF03: Datas persistidas em UTC; respostas e erros em JSON sem _stack trace_.
- RNF04: Alteração em chamado + registro em `ticket_history` na mesma transação PDO.

## Regras de Negócio

- Fluxo válido de status (violação = `409 Conflict`): `open` -> `in_progress`/`cancelled`; `in_progress` -> `waiting_requester`/`resolved`/`cancelled`; `waiting_requester` -> `in_progress`/`cancelled`; `resolved` -> `closed`/`in_progress`.
- SLA corrido em UTC: `urgent` 4h | `high` 8h | `medium` 24h | `low` 48h.
- Anti-IDOR: `requester` só acessa próprios chamados e nunca recebe notas internas.

## Fora de escopo (v1)

- Front-end, upload de anexos, e-mail, WebSocket, SLA por horário comercial e multi-tenant.
