INSERT INTO Users (name, email, password_hash, bio, profile_picture) VALUES
('Alice Admin', 'alice@gatherly.app', '$2b$10$...', 'Sou a administradora.', 'http://path.to/alice.png'),
('Bob Creator', 'bob@gatherly.app', '$2b$10$...', 'Gosto de tecnologia e criar eventos.', 'http://path.to/bob.png'),
('Carol Musician', 'carol@gatherly.app', '$2b$10$...', 'Criadora de eventos de música.', 'http://path.to/carol.png'),
('David Attendee', 'david@gatherly.app', '$2b$10$...', 'Estou sempre pronto para um evento.', 'http://path.to/david.png'),
('Eve Tester', 'eve@gatherly.app', '$2b$10$...', 'A participar em tudo.', 'http://path.to/eve.png');

INSERT INTO UserRole (user_id, role_id) VALUES
(1, 2),
(2, 1),
(3, 1),
(4, 1),
(5, 1);

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Public Tech Talk', 'Uma palestra sobre o futuro da IA.', (NOW() + INTERVAL '1 week'), (NOW() + INTERVAL '1 week' + INTERVAL '2 hours'), 'FEUP', 'public', 'scheduled', 50, 0, 2),
('Private Concert', 'Concerto acústico privado.', (NOW() + INTERVAL '2 hours'), (NOW() + INTERVAL '5 hours'), 'Sala de Concertos', 'private', 'ongoing', 10, 25.50, 3),
('Past Food Fest', 'O festival de comida do mês passado.', (NOW() - INTERVAL '1 month'), (NOW() - INTERVAL '1 month' + INTERVAL '8 hours'), 'Parque da Cidade', 'public', 'finished', 200, 10, 2),
('Cancelled Event', 'Este evento foi cancelado.', (NOW() + INTERVAL '2 days'), (NOW() + INTERVAL '3 days'), 'Online', 'public', 'cancelled', 100, 0, 3);

INSERT INTO EventCategory (event_id, category_id) VALUES
(1, 3),
(2, 1),
(3, 5),
(4, 3);

INSERT INTO UserEvent (event_id, user_id, status) VALUES
(1, 2, 'confirmed'),
(1, 4, 'confirmed'),
(1, 5, 'confirmed'),
(2, 3, 'confirmed'),
(2, 4, 'pending'),
(3, 2, 'confirmed');

INSERT INTO Invitation (sender_id, receiver_id, event_id, status) VALUES
(3, 5, 2, 'pending');

INSERT INTO Comment (content, user_id, event_id) VALUES
('Mal posso esperar por este Tech Talk!', 4, 1),
('Obrigado a todos por virem!', 2, 1);

INSERT INTO Poll (content, event_id) VALUES
('Qual o próximo tópico de Tech Talk?', 1),
('Gostaram do concerto?', 2);

INSERT INTO PollOption (poll_id, option_text) VALUES
(1, 'Quantum Computing'),
(1, 'Web 4.0'),
(1, 'AI Ethics'),
(2, 'Sim, foi incrível!'),
(2, 'Não foi o meu estilo.');

INSERT INTO Vote (user_id, option_id) VALUES
(4, 2),
(5, 3);

INSERT INTO Ticket (user_id, event_id, status) VALUES
(3, 3, 'used');

INSERT INTO Transaction (ticket_id, payment_method, status) VALUES
(1, 'paypal', 'completed');

INSERT INTO File (name, path, event_id) VALUES
('AI_Slides.pdf', '/files/events/1/ai_slides.pdf', 1);

INSERT INTO Report (event_id, reporter_user_id, reason, details) VALUES
(2, 5, 'inappropriate', 'A música estava demasiado alta e perturbadora.');

INSERT INTO Notification (user_id, priority) VALUES (4, 'medium');
INSERT INTO UpdateNotification (notification_id, type, message, comment_id)
VALUES (1, 'comment', 'Bob Creator comentou no Public Tech Talk', 2);

INSERT INTO Notification (user_id, priority) VALUES (2, 'low');
INSERT INTO UpdateNotification (notification_id, type, message, poll_id)
VALUES (2, 'poll', 'Uma nova sondagem foi adicionada ao Public Tech Talk', 1);

INSERT INTO Notification (user_id, priority) VALUES (5, 'high');
INSERT INTO UpdateNotification (notification_id, type, message, invitation_id)
VALUES (3, 'invitation', 'Carol Musician convidou-te para Private Concert', 1);

INSERT INTO Notification (user_id, priority) VALUES (4, 'medium');
INSERT INTO UpdateNotification (notification_id, type, message, event_id)
VALUES (4, 'eventupdate', 'A localização do Public Tech Talk foi atualizada.', 1);

COMMIT;