/*
==============================================================
 POPULATE.SQL FOR GATHERLY
==============================================================
*/

INSERT INTO Role (name) VALUES 
('user'), 
('admin');

INSERT INTO Users (name, email, password_hash, bio) VALUES
('Goncalo Martins', 'goncalo@gatherly.com', 'hash_goncalo123', 'Admin e criador do Gatherly. MIEIC @ FEUP.'),
('Ana Sousa', 'ana@gatherly.com', 'hash_ana456', 'Estudante de LBAW. Adoro música e tecnologia.'),
('Bruno Pinto', 'bruno@gatherly.com', 'hash_bruno789', 'Estudante de MIEC. À procura de grupos de estudo.');

INSERT INTO UserRole (user_id, role_id) VALUES
(1, 2),
(2, 1),
(3, 1);

-- Evento 1: Um evento público e gratuito que já terminou (criado pela Ana)
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
(
    'Workshop de LBAW', 
    'Sessão sobre Triggers e Transações em PostgreSQL.', 
    '2024-10-25 14:00:00', '2024-10-25 18:00:00', 
    'FEUP B001', 'public', 'finished', 
    50, 0, 2 
);

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
(
    'Grupo de Estudo PPRO', 
    'Sessão de estudo privada para o exame de PPRO.', 
    '2025-05-20 10:00:00', '2025-05-20 13:00:00', 
    'Biblioteca FEUP', 'private', 'scheduled', 
    10, 0, 2 
);

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
(
    'Workshop Avançado de SQL', 
    'Mergulho profundo em otimização de queries e FTS.', 
    '2025-05-22 09:00:00', '2025-05-22 17:00:00', 
    'FEUP B105', 'public', 'scheduled', 
    20, 15.00, 1
);

INSERT INTO EventCategory (event_id, category_id) VALUES
(1, 3), 
(1, 4), 
(2, 1), 
(3, 4); 

INSERT INTO UserEvent (event_id, user_id, status) VALUES
(1, 1, 'confirmed'),
(1, 3, 'confirmed');

INSERT INTO UserEvent (event_id, user_id, status) VALUES
(2, 2, 'confirmed'),
(2, 3, 'pending');

INSERT INTO Ticket (user_id, event_id, status) VALUES
(2, 4, 'valid'); 

INSERT INTO Transaction (ticket_id, payment_method, status) VALUES
(currval('ticket_id_seq'), 'credit_card', 'completed');

INSERT INTO Invitation (sender_id, receiver_id, event_id, status) VALUES
(2, 3, 3, 'pending');

INSERT INTO Comment (content, user_id, event_id) VALUES
('Mal posso esperar pela festa!!', 2, 2);

INSERT INTO Poll (event_id, content, is_open) VALUES
(1, 'O que acharam do Trigger de capacidade?', false); 

INSERT INTO PollOption (poll_id, option_text) VALUES
(currval('poll_id_seq'), 'Muito útil'),
(currval('poll_id_seq'), 'Útil'),
(currval('poll_id_seq'), 'Não percebi');

INSERT INTO Report (event_id, reporter_user_id, reason, details, status) VALUES
(4, 3, 'spam', 'Isto não devia ser pago, parece publicidade.', 'pending');

INSERT INTO Notification (user_id, is_read, priority) VALUES
(1, false, 'normal'); 

INSERT INTO UpdateNotification (notification_id, type, message, comment_id) VALUES
(currval('notification_id_seq'), 'comment', 'Ana Sousa comentou no teu evento "Festa de Verão FEUP"', 1);