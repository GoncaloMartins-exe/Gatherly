CREATE SCHEMA IF NOT EXISTS thingy;
SET search_path TO thingy;

-- Drop Triggers & Functions
DROP FUNCTION IF EXISTS check_event_capacity() CASCADE;
DROP FUNCTION IF EXISTS check_event_readonly_comment() CASCADE;
DROP FUNCTION IF EXISTS check_event_readonly_vote() CASCADE;
DROP FUNCTION IF EXISTS check_attendee_comment() CASCADE;
DROP FUNCTION IF EXISTS check_attendee_vote() CASCADE;
DROP FUNCTION IF EXISTS events_search_update() CASCADE;
DROP FUNCTION IF EXISTS users_search_update() CASCADE;

-- Drop Tables
DROP TABLE IF EXISTS Users CASCADE;
DROP TABLE IF EXISTS Event CASCADE;
DROP TABLE IF EXISTS UserEvent CASCADE;
DROP TABLE IF EXISTS Comment CASCADE;
DROP TABLE IF EXISTS Invitation CASCADE;
DROP TABLE IF EXISTS Role CASCADE;
DROP TABLE IF EXISTS UserRole CASCADE;
DROP TABLE IF EXISTS Notification CASCADE;
DROP TABLE IF EXISTS File CASCADE;
DROP TABLE IF EXISTS Category CASCADE;
DROP TABLE IF EXISTS EventCategory CASCADE;
DROP TABLE IF EXISTS Poll CASCADE;
DROP TABLE IF EXISTS PollOption CASCADE;
DROP TABLE IF EXISTS Vote CASCADE;
DROP TABLE IF EXISTS Ticket CASCADE;
DROP TABLE IF EXISTS Transaction CASCADE;
DROP TABLE IF EXISTS UpdateNotification CASCADE;
DROP TABLE IF EXISTS Report CASCADE;

-- Drop Types
DROP TYPE IF EXISTS Priority_message;
DROP TYPE IF EXISTS Role_type;
DROP TYPE IF EXISTS Notification_type;
DROP TYPE IF EXISTS visibility_enum;
DROP TYPE IF EXISTS event_status_enum;
DROP TYPE IF EXISTS user_event_status_enum;
DROP TYPE IF EXISTS invitation_status_enum;
DROP TYPE IF EXISTS payment_method_enum;
DROP TYPE IF EXISTS transaction_status_enum;
DROP TYPE IF EXISTS ticket_status_enum;
DROP TYPE IF EXISTS report_reason_enum;
DROP TYPE IF EXISTS report_status_enum;


--Types
CREATE TYPE Priority_message AS ENUM ('low', 'medium', 'high');
CREATE TYPE Role_type AS ENUM ('user', 'admin');
CREATE TYPE Notification_type AS ENUM ('comment', 'poll', 'eventupdate', 'invitation');
CREATE TYPE visibility_enum AS ENUM ('public', 'private');
CREATE TYPE event_status_enum AS ENUM ('scheduled', 'ongoing', 'finished', 'cancelled');
CREATE TYPE user_event_status_enum AS ENUM ('pending', 'confirmed', 'cancelled', 'rejected');
CREATE TYPE invitation_status_enum AS ENUM ('accepted', 'rejected', 'pending');
CREATE TYPE payment_method_enum AS ENUM ('credit_card', 'paypal');
CREATE TYPE transaction_status_enum AS ENUM ('pending', 'completed', 'cancelled');
CREATE TYPE ticket_status_enum AS ENUM ('used', 'expired', 'pending','valid','cancelled');
CREATE TYPE report_reason_enum AS ENUM ('spam','fraud','inappropriate','misleading','other');
CREATE TYPE report_status_enum AS ENUM ('pending','action_taken','rejected');

--Users
CREATE TABLE Users (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    profile_picture VARCHAR(255),
    bio VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Event (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    title VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    start_date TIMESTAMP NOT NULL,
    end_date TIMESTAMP NOT NULL,
    location VARCHAR(100) NOT NULL,
    visibility visibility_enum NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status event_status_enum NOT NULL,
    capacity INT NOT NULL,
    price FLOAT NOT NULL,
    creator_id INT REFERENCES Users(id) ON DELETE SET NULL
);

CREATE TABLE UserEvent (
    event_id INT NOT NULL REFERENCES Event(id) ON DELETE CASCADE,
    user_id INT NOT NULL REFERENCES Users(id) ON DELETE CASCADE,
    status user_event_status_enum NOT NULL DEFAULT 'pending',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (event_id, user_id)
);

CREATE TABLE Comment (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_id INT REFERENCES Users(id) ON DELETE SET NULL,
    event_id INT REFERENCES Event(id) ON DELETE CASCADE
);

CREATE TABLE Invitation (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    sender_id INT REFERENCES Users(id) ON DELETE CASCADE,
    receiver_id INT REFERENCES Users(id) ON DELETE CASCADE,
    event_id INT REFERENCES Event(id) ON DELETE CASCADE,
    status invitation_status_enum NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CHECK (sender_id != receiver_id)
);

--Role
CREATE TABLE Role (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name Role_type DEFAULT 'user'
);

--UserRole
CREATE TABLE UserRole (
    user_id INT REFERENCES Users(id) ON DELETE CASCADE,
    role_id INT REFERENCES Role(id) ON DELETE CASCADE,
    PRIMARY KEY (user_id, role_id)
);

--Notification
CREATE TABLE Notification (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    user_id INT REFERENCES Users(id) ON DELETE CASCADE,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    priority Priority_message DEFAULT 'medium'
);

--File
CREATE TABLE File (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name VARCHAR(255) NOT NULL,
    path TEXT NOT NULL UNIQUE,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    event_id INT REFERENCES Event(id) ON DELETE CASCADE
);

--Category
CREATE TABLE Category (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT
);

--EventCategory
CREATE TABLE EventCategory (
    event_id INT REFERENCES Event(id) ON DELETE CASCADE,
    category_id INT REFERENCES Category(id) ON DELETE CASCADE,
    PRIMARY KEY(event_id, category_id)
);

--Poll
CREATE TABLE Poll (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    content VARCHAR(1024) NOT NULL,
    is_open BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    event_id INT REFERENCES Event(id) ON DELETE CASCADE
);

--PollOption
CREATE TABLE PollOption (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    poll_id INT NOT NULL REFERENCES Poll(id) ON DELETE CASCADE,
    option_text VARCHAR(255) NOT NULL
);

--Vote
CREATE TABLE Vote (
    user_id INT REFERENCES Users(id) ON DELETE CASCADE,
    option_id INT REFERENCES PollOption(id) ON DELETE CASCADE,
    voted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, option_id)
);

--Ticket
CREATE TABLE Ticket (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    user_id INT NOT NULL REFERENCES Users(id) ON DELETE CASCADE,
    event_id INT NOT NULL REFERENCES Event(id) ON DELETE CASCADE,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ticket_status_enum NOT NULL
);

--Transaction
CREATE TABLE Transaction (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    ticket_id INT NOT NULL UNIQUE REFERENCES Ticket(id) ON DELETE CASCADE,
    payment_method payment_method_enum NOT NULL,
    status transaction_status_enum NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

--UpdateNotifications
CREATE TABLE UpdateNotification (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    notification_id INT NOT NULL UNIQUE REFERENCES Notification(id) ON DELETE CASCADE,
    type Notification_type NOT NULL,
    message VARCHAR(255),

    event_id INT REFERENCES Event(id) ON DELETE CASCADE,
    poll_id INT REFERENCES Poll(id) ON DELETE CASCADE,
    comment_id INT REFERENCES Comment(id) ON DELETE CASCADE,
    invitation_id INT REFERENCES Invitation(id) ON DELETE CASCADE,

    CHECK (
        (type = 'eventupdate' AND event_id IS NOT NULL AND poll_id IS NULL AND comment_id IS NULL AND invitation_id IS NULL)
        OR (type = 'poll' AND poll_id IS NOT NULL AND event_id IS NULL AND comment_id IS NULL AND invitation_id IS NULL)
        OR (type = 'comment' AND comment_id IS NOT NULL AND event_id IS NULL AND poll_id IS NULL AND invitation_id IS NULL)
        OR (type = 'invitation' AND invitation_id IS NOT NULL AND event_id IS NULL AND poll_id IS NULL AND comment_id IS NULL)
    )
);

CREATE TABLE Report (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    event_id INT REFERENCES Event(id) ON DELETE SET NULL,
    reporter_user_id INT NOT NULL REFERENCES Users(id) ON DELETE CASCADE,
    reason report_reason_enum NOT NULL,
    details TEXT,
    status report_status_enum NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE(event_id, reporter_user_id)
);

-- Performance Indexes

-- IDX01
CREATE INDEX idx_notifications_user_created ON Notification USING btree (user_id, created_at DESC);

-- IDX02
CREATE INDEX idx_events_start_date ON Event USING btree (start_date);
CLUSTER Event USING idx_events_start_date;

-- IDX03
CREATE INDEX idx_votes_poll_option_id ON Vote USING hash (option_id);

-- IDX04
CREATE INDEX idx_comments_event_created ON Comment USING btree (event_id, created_at DESC);

-- IDX05
CREATE INDEX idx_invitations_receiver_id ON Invitation USING btree (receiver_id);

-- Full-Text Search IDX01

-- 1. Add column to events to store computed ts_vectors.
ALTER TABLE Event
ADD COLUMN tsvectors TSVECTOR;

-- 2. Create a function to automatically update ts_vectors.
CREATE FUNCTION events_search_update() RETURNS TRIGGER AS $$
BEGIN
 IF TG_OP = 'INSERT' THEN
        NEW.tsvectors = (
         setweight(to_tsvector('english', coalesce(NEW.title, '')), 'A') ||
         setweight(to_tsvector('english', coalesce(NEW.description, '')), 'B')
        );
 END IF;
 IF TG_OP = 'UPDATE' THEN
        IF (NEW.title IS DISTINCT FROM OLD.title OR NEW.description IS DISTINCT FROM OLD.description) THEN
         NEW.tsvectors = (
          setweight(to_tsvector('english', coalesce(NEW.title, '')), 'A') ||
          setweight(to_tsvector('english', coalesce(NEW.description, '')), 'B')
         );
        END IF;
 END IF;
 RETURN NEW;
END $$
LANGUAGE plpgsql;

-- 3. Create a trigger before insert or update on events.
CREATE TRIGGER events_search_update
 BEFORE INSERT OR UPDATE ON Event
 FOR EACH ROW
 EXECUTE PROCEDURE events_search_update();

-- 4. Finally, create a GIN index for ts_vectors.
CREATE INDEX idx_events_gin_search ON Event USING GIN (tsvectors);

-- Full-Text Search IDX02

-- 1. Add column to users to store computed ts_vectors.
ALTER TABLE users
ADD COLUMN tsvectors TSVECTOR;

-- 2. Create a function to automatically update ts_vectors.
CREATE FUNCTION users_search_update() RETURNS TRIGGER AS $$
BEGIN
 IF TG_OP = 'INSERT' THEN
        NEW.tsvectors = (
         setweight(to_tsvector('english', coalesce(NEW.name, '')), 'A') ||
         setweight(to_tsvector('english', coalesce(NEW.bio, '')), 'B')
        );
 END IF;
 IF TG_OP = 'UPDATE' THEN
        IF (NEW.name IS DISTINCT FROM OLD.name OR NEW.bio IS DISTINCT FROM OLD.bio) THEN
         NEW.tsvectors = (
          setweight(to_tsvector('english', coalesce(NEW.name, '')), 'A') ||
          setweight(to_tsvector('english', coalesce(NEW.bio, '')), 'B')
         );
        END IF;
 END IF;
 RETURN NEW;
END $$
LANGUAGE plpgsql;

-- 3. Create a trigger before insert or update on users.
CREATE TRIGGER users_search_update
 BEFORE INSERT OR UPDATE ON users
 FOR EACH ROW
 EXECUTE PROCEDURE users_search_update();

-- 4. Finally, create a GIN index for ts_vectors.
CREATE INDEX idx_users_gin_search ON users USING GIN (tsvectors);

--TRIGGER01
CREATE FUNCTION check_event_capacity() RETURNS TRIGGER AS
$BODY$
DECLARE
    event_capacity INT;
    current_confirmed INT;
BEGIN
    IF (TG_OP = 'INSERT' AND NEW.status = 'confirmed') OR 
       (TG_OP = 'UPDATE' AND NEW.status = 'confirmed' AND OLD.status != 'confirmed') THEN

        SELECT capacity INTO event_capacity
        FROM Event
        WHERE id = NEW.event_id
        FOR UPDATE;

        SELECT COUNT(*) INTO current_confirmed
        FROM UserEvent
        WHERE event_id = NEW.event_id AND status = 'confirmed';

        IF current_confirmed >= event_capacity THEN
            RAISE EXCEPTION 'Event has reached its maximum capacity of confirmed attendees.';
        END IF;

    END IF;

    RETURN NEW;
END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER trigger_check_capacity
    BEFORE INSERT OR UPDATE ON UserEvent
    FOR EACH ROW
    EXECUTE PROCEDURE check_event_capacity();
    
-- TRIGGER02
CREATE FUNCTION check_event_readonly_comment() RETURNS TRIGGER AS
$BODY$
DECLARE
    current_event_status event_status_enum;
BEGIN
    SELECT status INTO current_event_status
    FROM Event
    WHERE id = NEW.event_id;

    IF current_event_status = 'finished' OR current_event_status = 'cancelled' THEN
        RAISE EXCEPTION 'Cannot comment on an event that is finished or cancelled.';
    END IF;

    RETURN NEW;
END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER trigger_check_readonly_comment
    BEFORE INSERT ON Comment
    FOR EACH ROW
    EXECUTE PROCEDURE check_event_readonly_comment();

-- TRIGGER03
CREATE FUNCTION check_event_readonly_vote() RETURNS TRIGGER AS
$BODY$
DECLARE
    current_event_status event_status_enum;
BEGIN
    SELECT e.status INTO current_event_status
    FROM Event e
    JOIN Poll p ON e.id = p.event_id
    JOIN PollOption po ON p.id = po.poll_id
    WHERE po.id = NEW.option_id;

    IF current_event_status = 'finished' OR current_event_status = 'cancelled' THEN
        RAISE EXCEPTION 'Cannot vote in a poll for an event that is finished or cancelled.';
    END IF;

    RETURN NEW;
END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER trigger_check_readonly_vote
    BEFORE INSERT ON Vote
    FOR EACH ROW
    EXECUTE PROCEDURE check_event_readonly_vote();

-- TRIGGER04
CREATE FUNCTION check_attendee_comment() RETURNS TRIGGER AS
$BODY$
DECLARE
    attendee_status user_event_status_enum;
BEGIN
    SELECT status INTO attendee_status
    FROM UserEvent
    WHERE user_id = NEW.user_id AND event_id = NEW.event_id;

    IF attendee_status IS NULL OR attendee_status != 'confirmed' THEN
        RAISE EXCEPTION 'Only confirmed attendees can comment on this event.';
    END IF;

    RETURN NEW;
END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER trigger_check_attendee_comment
    BEFORE INSERT ON Comment
    FOR EACH ROW
    EXECUTE PROCEDURE check_attendee_comment();

-- TRIGGER05
CREATE FUNCTION check_attendee_vote() RETURNS TRIGGER AS
$BODY$
DECLARE
    is_confirmed_attendee BOOLEAN;
BEGIN
    SELECT EXISTS (
        SELECT 1
        FROM UserEvent ue
        JOIN Poll p ON ue.event_id = p.event_id
        JOIN PollOption po ON p.id = po.poll_id
        WHERE
            po.id = NEW.option_id
            AND ue.user_id = NEW.user_id
            AND ue.status = 'confirmed'
    ) INTO is_confirmed_attendee;

    IF NOT is_confirmed_attendee THEN
        RAISE EXCEPTION 'Only confirmed attendees can vote in this poll.';
    END IF;

    RETURN NEW;
END;
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER trigger_check_attendee_vote
    BEFORE INSERT ON Vote
    FOR EACH ROW
    EXECUTE PROCEDURE check_attendee_vote();

--Categories--
INSERT INTO Category (name, description) VALUES
('Music', 'Concerts, festivals, and live performances'),
('Sports', 'Competitive events, matches, and tournaments'),
('Technology', 'Tech talks, workshops, and hackathons'),
('Education', 'Lectures, seminars, and training sessions'),
('Food & Drink', 'Tastings, food festivals, and culinary events'),
('Health & Wellness', 'Yoga, fitness, and wellness workshops'),
('Art & Culture', 'Exhibitions, theater, and cultural events'),
('Networking', 'Professional meetups and networking events'),
('Gaming', 'Esports tournaments, game launches, and conventions'),
('Travel & Outdoors', 'Hiking, adventure trips, and outdoor activities'),
('Business', 'Conferences, corporate events, and trade shows'),
('Charity', 'Fundraisers, charity galas, and awareness campaigns');

--Roles--
INSERT INTO Role (name) VALUES ('user'), ('admin');

INSERT INTO Users (name, email, password_hash, bio, profile_picture) VALUES
('Alice Admin', 'alice@gatherly.app', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sou a administradora.', 'http://path.to/alice.png'),
('Bob Creator', 'bob@gatherly.app', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Gosto de tecnologia e criar eventos.', 'http://path.to/bob.png'),
('Carol Musician', 'carol@gatherly.app', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Criadora de eventos de música.', 'http://path.to/carol.png'),
('David Attendee', 'david@gatherly.app', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Estou sempre pronto para um evento.', 'http://path.to/david.png'),
('Eve Tester', 'eve@gatherly.app', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'A participar em tudo.', 'http://path.to/eve.png');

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