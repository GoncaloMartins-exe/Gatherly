/*
==============================================================
 POPULATE.SQL SIMPLIFICADO (Happy Path)
==============================================================
*/

--==============================================================
-- 1. Utilizadores e Roles
--==============================================================

-- IDs: 1='user', 2='admin'
INSERT INTO Role (name) VALUES 
('user'), 
('admin');

-- IDs: 1='Goncalo (Admin)', 2='Ana (User)'
INSERT INTO Users (name, email, password_hash, bio) VALUES
('Goncalo (Admin)', 'admin@gatherly.com', 'hash_admin_123', 'Admin e developer. MIEIC @ FEUP.'),
('Ana (User)', 'ana@gatherly.com', 'hash_user_456', 'Estudante de LBAW.');

-- Goncalo (1) é Admin (2) e User (1). Ana (2) é User (1).
INSERT INTO UserRole (user_id, role_id) VALUES
(1, 1),
(1, 2),
(2, 1);

--==============================================================
-- 2. EVENTO 1 (Público, Gratuito)
--==============================================================

-- O Evento 1 é criado pela Ana (ID 2). Fica com o ID 1.
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
(
    'Sessão de Estudo LBAW', 
    'Sessão pública para tirar dúvidas de SQL.', 
    '2025-11-10 14:00:00', '2025-11-10 16:00:00', 
    'FEUP B001', 'public', 'scheduled', 
    50, 0, 2 -- Criado pela Ana (ID 2)
);

-- Ligar o Evento 1 à Categoria 'Education' (assumindo que o ID 4 existe)
INSERT INTO EventCategory (event_id, category_id) VALUES
(1, 4);

-- Fazer com que o Goncalo (ID 1) seja um participante 'confirmed' no Evento 1
-- ISTO TESTA O TRIGGER01 (Capacity): Passa (1/50).
INSERT INTO UserEvent (event_id, user_id, status) VALUES
(1, 1, 'confirmed');

--==============================================================
-- 3. EVENTO 2 (Público, Pago)
--==============================================================

-- O Evento 2 é criado pelo Goncalo (ID 1). Fica com o ID 2.
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
(
    'Workshop de React', 
    'Workshop pago sobre React Hooks.', 
    '2025-11-15 09:00:00', '2025-11-15 13:00:00', 
    'FEUP B105', 'public', 'scheduled', 
    10, 20.00, 1 -- Criado pelo Goncalo (ID 1)
);

-- Ligar o Evento 2 à Categoria 'Technology' (assumindo que o ID 3 existe)
INSERT INTO EventCategory (event_id, category_id) VALUES
(2, 3);

-- A Ana (ID 2) compra um bilhete para o Evento 2
-- ISTO TESTA O TRIGGER01 (Capacity): Passa (0/10).
INSERT INTO Ticket (user_id, event_id, status) VALUES
(2, 2, 'pending');

-- ISTO TESTA A TRANSAÇÃO (TRAN01): Inserção do bilhete e da transação
-- (Assumimos que o Ticket ID criado acima é 1)
INSERT INTO Transaction (ticket_id, payment_method, status) VALUES
(currval('ticket_id_seq'), 'credit_card', 'pending');

--==============================================================
-- 4. INTERAÇÕES (Comentários, Votos, Notificações)
--==============================================================

-- O Goncalo (ID 1) comenta no Evento 1
-- ISTO TESTA O TRIGGER02 (Read-only): Passa (evento 'scheduled')
-- ISTO TESTA O TRIGGER04 (Attendee): Passa (Goncalo está 'confirmed')
INSERT INTO Comment (content, user_id, event_id) VALUES
('Boa iniciativa! Estarei presente.', 1, 1);
-- (Este Comentário fica com o ID 1)

-- A Ana (ID 2), criadora do Evento 1, cria uma Poll
-- ISTO TESTA A TRANSAÇÃO (TRAN02)
INSERT INTO Poll (event_id, content) VALUES
(1, 'Que dia preferem para a próxima sessão?');
-- (Esta Poll fica com o ID 1)

INSERT INTO PollOption (poll_id, option_text) VALUES
(1, 'Segunda-feira'),
(1, 'Quarta-feira');
-- (Estas Opções ficam com os IDs 1 e 2)

-- O Goncalo (ID 1) vota na Poll 1, opção "Segunda-feira" (ID 1)
-- ISTO TESTA O TRIGGER03 (Read-only): Passa (evento 'scheduled')
-- ISTO TESTA O TRIGGER05 (Attendee): Passa (Goncalo está 'confirmed')
INSERT INTO Vote (user_id, option_id) VALUES (1, 1);

-- Criar uma notificação para a Ana (ID 2) sobre o comentário do Goncalo (ID 1)
-- ISTO TESTA A TRANSAÇÃO (TRAN03)
INSERT INTO Notification (user_id) VALUES (2);
-- (Esta Notificação fica com o ID 1)

INSERT INTO UpdateNotification (notification_id, type, message, comment_id) VALUES
(1, 'comment', 'Goncalo (Admin) comentou no teu evento "Sessão de Estudo LBAW"', 1);