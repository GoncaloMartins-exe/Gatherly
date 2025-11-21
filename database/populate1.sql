INSERT INTO Users (name, email, password_hash, bio, profile_picture) VALUES
('Alice Admin', 'alice.admin@feup.pt', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4hZ1a.GZTi', 'System Administrator and Event Manager.', 'https://randomuser.me/api/portraits/women/1.jpg'),
('Bob Organizer', 'bob.builder@feup.pt', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4hZ1a.GZTi', 'Tech enthusiast and hackathon organizer.', 'https://randomuser.me/api/portraits/men/2.jpg'),
('Carol Musician', 'carol.sing@feup.pt', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4hZ1a.GZTi', 'Jazz lover and piano player.', NULL),
('David Student', 'david.stu@feup.pt', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4hZ1a.GZTi', 'Computer Science student.', 'https://randomuser.me/api/portraits/men/4.jpg'),
('Eve Tester', 'eve.qa@feup.pt', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4hZ1a.GZTi', 'Just here to test things.', NULL),
('Frank Chef', 'frank.cook@feup.pt', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4hZ1a.GZTi', 'Gastronomy expert.', NULL),
('Grace Gamer', 'grace.g@feup.pt', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4hZ1a.GZTi', 'Esports player.', NULL),
('Heidi Security', 'heidi.sec@feup.pt', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4hZ1a.GZTi', 'Network security specialist.', NULL),
('Ivan Investor', 'ivan.money@feup.pt', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4hZ1a.GZTi', 'Startup angel investor.', NULL),
('Judy Law', 'judy.l@feup.pt', '$2b$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj4hZ1a.GZTi', 'Legal consultant.', NULL);

INSERT INTO UserRole (user_id, role_id) VALUES 
(1, 2), 
(2, 1), 
(3, 1), 
(4, 1), 
(5, 1), 
(6, 1), 
(7, 1), 
(8, 1), 
(9, 1), 
(10, 2);

INSERT INTO Category (name, description) VALUES
('Academic', 'Lectures, defenses and seminars'),
('Nightlife', 'Parties and social gatherings')
ON CONFLICT (name) DO NOTHING;

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('FEUP Tech Days 2025', 'Annual technology conference covering AI, Cloud, and IoT.', (NOW() + INTERVAL '15 days'), (NOW() + INTERVAL '17 days'), 'Auditorium B001', 'public', 'scheduled', 300, 15.50, 2),
('Sunset Jazz Session', 'Private acoustic session for music lovers.', (NOW() - INTERVAL '2 hours'), (NOW() + INTERVAL '2 hours'), 'Rooftop Bar', 'private', 'ongoing', 30, 45.00, 3),
('Sushi Masterclass', 'Learn how to make authentic sushi.', (NOW() - INTERVAL '30 days'), (NOW() - INTERVAL '30 days' + INTERVAL '4 hours'), 'Culinary School', 'public', 'scheduled', 15, 25.00, 6),
('Padel Tournament', 'Weekend amateur tournament.', (NOW() + INTERVAL '5 days'), (NOW() + INTERVAL '5 days' + INTERVAL '8 hours'), 'Top Padel Center', 'public', 'scheduled', 4, 10.00, 7),
('Open Air Cinema', 'Cancelled due to rain prediction.', (NOW() + INTERVAL '2 days'), (NOW() + INTERVAL '2 days' + INTERVAL '3 hours'), 'City Park', 'public', 'scheduled', 200, 0, 2);

INSERT INTO EventCategory (event_id, category_id) VALUES
(1, (SELECT id FROM Category WHERE name = 'Technology')),
(1, (SELECT id FROM Category WHERE name = 'Networking')),
(2, (SELECT id FROM Category WHERE name = 'Music')),
(3, (SELECT id FROM Category WHERE name = 'Food & Drink')),
(4, (SELECT id FROM Category WHERE name = 'Sports')),
(5, (SELECT id FROM Category WHERE name = 'Art & Culture'));

INSERT INTO UserEvent (event_id, user_id, status) VALUES
(1, 3, 'confirmed'),
(1, 4, 'confirmed'),
(1, 5, 'pending'),
(1, 8, 'confirmed'),
(1, 9, 'confirmed'),
(2, 1, 'confirmed'),
(2, 3, 'confirmed'),
(2, 4, 'confirmed'),
(3, 2, 'confirmed'),
(3, 6, 'confirmed'),
(3, 9, 'confirmed'),
(4, 2, 'confirmed'),
(4, 7, 'confirmed'),
(4, 8, 'confirmed'),
(4, 9, 'confirmed'),
(4, 5, 'rejected'),
(5, 4, 'confirmed');

INSERT INTO Comment (content, user_id, event_id, created_at) VALUES
('Looking forward to the AI talks!', 3, 1, NOW() - INTERVAL '2 days'),
('Is there student discount available?', 4, 1, NOW() - INTERVAL '1 day'),
('Amazing atmosphere!', 1, 2, NOW() - INTERVAL '10 minutes'),
('Best sushi I ever made.', 2, 3, NOW() - INTERVAL '29 days'),
('Sad it was cancelled.', 4, 5, NOW());

INSERT INTO Poll (content, event_id, is_open) VALUES
('Which track are you most interested in?', 1, TRUE),
('Rate the venue quality', 3, TRUE);

INSERT INTO PollOption (poll_id, option_text) VALUES
(1, 'Artificial Intelligence'),
(1, 'Cybersecurity'),
(1, 'Cloud Computing'),
(2, 'Excellent'),
(2, 'Good'),
(2, 'Poor');

INSERT INTO Vote (user_id, option_id) VALUES
(3, 1),
(4, 2),
(8, 2),
(9, 3),
(2, 4),
(9, 5);

INSERT INTO Invitation (sender_id, receiver_id, event_id, status) VALUES
(2, 5, 1, 'pending'),
(3, 1, 2, 'accepted'),
(7, 10, 4, 'pending');

INSERT INTO Ticket (user_id, event_id, status) VALUES
(3, 1, 'valid'),
(9, 1, 'valid'),
(1, 2, 'used'),
(4, 2, 'used'),
(2, 3, 'used');

INSERT INTO Transaction (ticket_id, payment_method, status) VALUES
(1, 'credit_card', 'completed'),
(2, 'paypal', 'completed'),
(3, 'credit_card', 'completed'),
(4, 'paypal', 'completed'),
(5, 'credit_card', 'completed');

INSERT INTO File (name, path, event_id) VALUES
('schedule_v1.pdf', '/files/events/1/schedule.pdf', 1),
('ingredients_list.jpg', '/files/events/3/list.jpg', 3);

INSERT INTO Report (event_id, reporter_user_id, reason, details, status) VALUES
(5, 4, 'misleading', 'Cancellation notice was too late.', 'pending');

INSERT INTO Notification (user_id, priority, is_read) VALUES 
(5, 'high', FALSE),
(3, 'medium', TRUE),
(4, 'low', FALSE);

INSERT INTO UpdateNotification (notification_id, type, message, invitation_id) 
VALUES (1, 'invitation', 'Bob invited you to FEUP Tech Days', 1);

INSERT INTO UpdateNotification (notification_id, type, message, event_id) 
VALUES (2, 'eventupdate', 'Room changed for Tech Days', 1);

INSERT INTO UpdateNotification (notification_id, type, message, poll_id) 
VALUES (3, 'poll', 'New poll available', 1);

UPDATE Event SET status = 'finished' WHERE id = 3;
UPDATE Event SET status = 'cancelled' WHERE id = 5;
UPDATE Poll SET is_open = FALSE WHERE event_id = 3;