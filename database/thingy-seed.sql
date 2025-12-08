CREATE SCHEMA IF NOT EXISTS lbaw25101;
SET search_path TO lbaw25101;

-- Drop Triggers & Functions
DROP FUNCTION IF EXISTS check_event_capacity() CASCADE;
DROP FUNCTION IF EXISTS check_event_readonly_comment() CASCADE;
DROP FUNCTION IF EXISTS check_event_readonly_vote() CASCADE;
DROP FUNCTION IF EXISTS check_attendee_comment() CASCADE;
DROP FUNCTION IF EXISTS check_attendee_vote() CASCADE;
DROP FUNCTION IF EXISTS events_search_update() CASCADE;
DROP FUNCTION IF EXISTS users_search_update() CASCADE;
DROP FUNCTION IF EXISTS purchase_ticket(INT, INT, payment_method_enum) CASCADE;

-- Drop Tables
DROP TABLE IF EXISTS Users CASCADE;
DROP TABLE IF EXISTS password_reset_tokens CASCADE;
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
DROP TABLE IF EXISTS comment_votes CASCADE;

-- Drop Types
DROP TYPE IF EXISTS Priority_message;
DROP TYPE IF EXISTS Role_type;
DROP TYPE IF EXISTS visibility_enum;
DROP TYPE IF EXISTS event_status_enum;
DROP TYPE IF EXISTS user_event_status_enum;
DROP TYPE IF EXISTS invitation_status_enum;
DROP TYPE IF EXISTS payment_method_enum CASCADE;
DROP TYPE IF EXISTS transaction_status_enum;
DROP TYPE IF EXISTS ticket_status_enum;
DROP TYPE IF EXISTS report_reason_enum;
DROP TYPE IF EXISTS report_status_enum;
DROP TYPE IF EXISTS Notification_type CASCADE;

--Types
CREATE TYPE Priority_message AS ENUM ('low', 'medium', 'high');
CREATE TYPE Role_type AS ENUM ('user', 'admin');
CREATE TYPE visibility_enum AS ENUM ('public', 'private');
CREATE TYPE event_status_enum AS ENUM ('scheduled', 'ongoing', 'finished', 'cancelled');
CREATE TYPE user_event_status_enum AS ENUM ('pending', 'confirmed', 'cancelled', 'rejected', 'awaiting_payment');
CREATE TYPE invitation_status_enum AS ENUM ('accepted', 'rejected', 'pending');
CREATE TYPE payment_method_enum AS ENUM ('credit_card', 'paypal', 'mbway');
CREATE TYPE transaction_status_enum AS ENUM ('pending', 'completed', 'cancelled');
CREATE TYPE ticket_status_enum AS ENUM ('used', 'expired', 'pending','valid','cancelled');
CREATE TYPE report_reason_enum AS ENUM ('spam','fraud','inappropriate','misleading','other');
CREATE TYPE report_status_enum AS ENUM ('pending','action_taken','rejected');
CREATE TYPE Notification_type AS ENUM (
    'event_update_request', 
    'event_update_accepted', 
    'event_update_rejected', 
    'event_approval_request',
    'poll', 
    'comment', 
    'invitation',
    'event_edited',
    'ticket_gift',
    'file_uploaded',
    'participant_added',
    'comment_vote'
);

--Users
CREATE TABLE Users (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_picture VARCHAR(255),
    is_blocked BOOLEAN DEFAULT FALSE,
    bio VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE password_reset_tokens (
    email VARCHAR(150) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL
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
    latitude FLOAT,
    longitude FLOAT,
    creator_id INT REFERENCES Users(id) ON DELETE SET NULL,
    requires_approval BOOLEAN NOT NULL DEFAULT FALSE,
    image_path TEXT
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
    event_id INT REFERENCES Event(id) ON DELETE CASCADE,
    user_id INT REFERENCES Users(id) ON DELETE SET NULL,
    mime_type VARCHAR(50)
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

    -- Foreign Keys
    event_id INT REFERENCES Event(id) ON DELETE CASCADE,
    poll_id INT REFERENCES Poll(id) ON DELETE CASCADE,
    comment_id INT REFERENCES Comment(id) ON DELETE CASCADE,
    invitation_id INT REFERENCES Invitation(id) ON DELETE CASCADE,

    CHECK (
    (
        type IN ('event_update_request', 'event_approval_request', 'event_update_accepted', 'event_update_rejected', 'event_edited', 'participant_added', 'ticket_gift', 'file_uploaded')
        AND event_id IS NOT NULL 
        AND poll_id IS NULL 
        AND comment_id IS NULL 
        AND invitation_id IS NULL
    )
    OR
    (
        type = 'poll' 
        AND poll_id IS NOT NULL 
        AND event_id IS NULL 
        AND comment_id IS NULL 
        AND invitation_id IS NULL
    )
    OR
    (
        type IN ('comment', 'comment_vote')
        AND comment_id IS NOT NULL 
        AND event_id IS NULL 
        AND poll_id IS NULL 
        AND invitation_id IS NULL
    )
    OR
    (
        type = 'invitation' 
        AND invitation_id IS NOT NULL 
        AND event_id IS NULL 
        AND poll_id IS NULL 
        AND comment_id IS NULL
    )
  )
);

CREATE TABLE Report (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    event_id INT NOT NULL REFERENCES Event(id) ON DELETE CASCADE, 
    comment_id INT REFERENCES Comment(id) ON DELETE CASCADE,
    reporter_user_id INT NOT NULL REFERENCES Users(id) ON DELETE CASCADE,
    reason report_reason_enum NOT NULL,
    details TEXT,
    status report_status_enum NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CHECK (
        (comment_id IS NOT NULL) OR 
        (comment_id IS NULL AND event_id IS NOT NULL) 
    )
);

CREATE TABLE comment_votes (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    comment_id INTEGER NOT NULL REFERENCES comment(id) ON DELETE CASCADE,
    is_upvote BOOLEAN NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT unique_user_comment_vote UNIQUE (user_id, comment_id)
);

CREATE UNIQUE INDEX idx_unique_comment_report
ON Report (reporter_user_id, comment_id)
WHERE comment_id IS NOT NULL;

CREATE UNIQUE INDEX idx_unique_event_report
ON Report (reporter_user_id, event_id)
WHERE comment_id IS NULL;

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

-- IDX06
CREATE INDEX idx_reports_comment_id ON Report USING btree (comment_id);

-- IDX07
CREATE INDEX idx_reports_status_comment_event ON Report USING btree (status, comment_id, event_id);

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
         setweight(to_tsvector('english', coalesce(NEW.location, '')), 'A') ||
         setweight(to_tsvector('english', coalesce(NEW.description, '')), 'B')
        );
 END IF;
 IF TG_OP = 'UPDATE' THEN
        IF (NEW.title IS DISTINCT FROM OLD.title OR NEW.description IS DISTINCT FROM OLD.description OR NEW.location IS DISTINCT FROM OLD.location) THEN
         NEW.tsvectors = (
          setweight(to_tsvector('english', coalesce(NEW.title, '')), 'A') ||
          setweight(to_tsvector('english', coalesce(NEW.location, '')), 'A') ||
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


CREATE OR REPLACE FUNCTION purchase_ticket(
    p_user_id INT, 
    p_event_id INT, 
    p_payment_method payment_method_enum
) 
RETURNS VOID AS $$
DECLARE
    v_ticket_id INT;
    v_current_attendees INT;
    v_capacity INT;
    v_status user_event_status_enum;
BEGIN
    -- 1. Verificar Capacidade
    SELECT capacity INTO v_capacity FROM Event WHERE id = p_event_id;
    
    SELECT COUNT(*) INTO v_current_attendees 
    FROM UserEvent 
    WHERE event_id = p_event_id AND status = 'confirmed';

    IF v_current_attendees >= v_capacity THEN
        RAISE EXCEPTION 'O evento está esgotado.';
    END IF;

    -- 2. Verificar estado atual
    SELECT status INTO v_status 
    FROM UserEvent 
    WHERE user_id = p_user_id AND event_id = p_event_id;

    IF v_status = 'confirmed' THEN
        RAISE EXCEPTION 'Já possuis bilhete para este evento.';
    END IF;
    
    IF v_status = 'pending' THEN
        RAISE EXCEPTION 'A tua inscrição ainda aguarda aprovação do organizador.';
    END IF;


    -- 3. Criar o Bilhete
    INSERT INTO Ticket (user_id, event_id, status, purchase_date)
    VALUES (p_user_id, p_event_id, 'valid', NOW())
    RETURNING id INTO v_ticket_id;

    -- 4. Criar a Transação
    INSERT INTO Transaction (ticket_id, payment_method, status, created_at)
    VALUES (v_ticket_id, p_payment_method, 'completed', NOW());

    -- 5. Atualizar ou Inserir na tabela UserEvent
    INSERT INTO UserEvent (user_id, event_id, status, joined_at)
    VALUES (p_user_id, p_event_id, 'confirmed', NOW())
    ON CONFLICT (user_id, event_id) 
    DO UPDATE SET status = 'confirmed', joined_at = NOW();

END;
$$ LANGUAGE plpgsql;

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

-- ================================================================
-- POPULATE.SQL - DADOS DE TESTE PARA GATHERLY
-- ================================================================

-- 1. UTILIZADORES (Password para todos é 'password')
-- A hash é: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
INSERT INTO Users (name, email, password, bio, profile_picture, is_blocked) VALUES
('Alice Admin',     'alice@gatherly.app', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administradora do sistema.', NULL, FALSE),
('Bob Creator',     'bob@gatherly.app',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Organizador de eventos de tecnologia.', NULL, FALSE),
('Carol Singer',    'carol@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Adoro música e concertos.', NULL, FALSE),
('Dave Developer',  'dave@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Full-stack developer.', NULL, FALSE),
('Eve Events',      'eve@example.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sempre à procura de novidades.', NULL, FALSE),
('Frank Fitness',   'frank@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Personal trainer e entusiasta de saúde.', NULL, FALSE),
('Grace Gamer',     'grace@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Esports e convenções de jogos.', NULL, FALSE),
('Heidi Hiker',     'heidi@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Natureza é a minha casa.', NULL, FALSE),
('Ivan Investor',   'ivan@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Business networking.', NULL, FALSE),
('Judy Jazz',       'judy@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Música clássica e jazz.', NULL, FALSE),
('Kevin Kitchen',   'kevin@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Workshops de culinária.', NULL, FALSE),
('Laura Lawyer',    'laura@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Debates e política.', NULL, FALSE),
('Mike Manager',    'mike@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Gestão de equipas.', NULL, FALSE),
('Nina Network',    'nina@example.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Social media expert.', NULL, FALSE),
('Oscar Online',    'oscar@example.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Digital nomad.', NULL, TRUE); -- USER BLOQUEADO PARA TESTE

-- 2. ROLES (Associar Users a Roles)
-- Assumindo: 1=User, 2=Admin (Verifica os IDs no teu thingy-seed.sql original se forem diferentes)
INSERT INTO UserRole (user_id, role_id) VALUES
(1, 2), -- Alice é Admin
(2, 1), -- O resto são users normais
(3, 1), (4, 1), (5, 1), (6, 1), (7, 1), (8, 1), (9, 1), (10, 1),
(11, 1), (12, 1), (13, 1), (14, 1), (15, 1);


-- 3. EVENTOS
-- Vamos criar uma mistura de datas futuras, passadas, eventos públicos e privados.

-- EVENTO 1: O "Mega Evento" para testar o Modal de Participantes (> 10 pessoas)
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Web Summit Gatherly 2025', 'A maior conferência de tecnologia organizada pela comunidade Gatherly. Vamos falar de Laravel, Docker e Inteligência Artificial.', 
 (NOW() + INTERVAL '1 month'), (NOW() + INTERVAL '1 month' + INTERVAL '3 days'), 'Altice Arena, Lisboa', 'public', 'scheduled', 2000, 50.00, 2);

-- Eventos Futuros (Públicos)
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Jazz no Parque', 'Uma tarde relaxante com bandas de jazz locais.', (NOW() + INTERVAL '3 days'), (NOW() + INTERVAL '3 days' + INTERVAL '4 hours'), 'Parque da Cidade, Porto', 'public', 'scheduled', 200, 0, 10),
('Workshop de React & Vue', 'Comparação prática entre frameworks de Frontend.', (NOW() + INTERVAL '1 week'), (NOW() + INTERVAL '1 week' + INTERVAL '6 hours'), 'FEUP, Sala B203', 'public', 'scheduled', 30, 5.00, 4),
('Caminhada no Gerês', 'Trilho de 15km pela natureza. Trazer água e calçado confortável.', (NOW() + INTERVAL '2 weeks'), (NOW() + INTERVAL '2 weeks' + INTERVAL '8 hours'), 'Gerês', 'public', 'scheduled', 20, 0, 8),
('Torneio de FIFA 25', 'Quem será o campeão deste ano? Prémios para o top 3.', (NOW() + INTERVAL '5 days'), (NOW() + INTERVAL '5 days' + INTERVAL '5 hours'), 'Online', 'public', 'scheduled', 64, 2.50, 7);

-- Eventos Privados (Para testar que NÃO aparecem na home se não estiver logado/convidado)
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Jantar de Aniversário do Bob', 'Jantar reservado para amigos próximos.', (NOW() + INTERVAL '2 days'), (NOW() + INTERVAL '2 days' + INTERVAL '4 hours'), 'Restaurante X', 'private', 'scheduled', 15, 20.00, 2),
('Reunião de Investidores', 'Apresentação de resultados trimestrais.', (NOW() + INTERVAL '10 days'), (NOW() + INTERVAL '10 days' + INTERVAL '2 hours'), 'Escritório Central', 'private', 'scheduled', 10, 0, 9);

-- Eventos Passados (Para testar histórico)
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Concerto de Ano Novo', 'Celebração da entrada em 2025.', '2025-01-01 22:00:00', '2025-01-02 04:00:00', 'Avenida dos Aliados', 'public', 'finished', 5000, 0, 3),
('Hackathon LBAW Passada', 'Onde tudo começou.', (NOW() - INTERVAL '2 months'), (NOW() - INTERVAL '2 months' + INTERVAL '48 hours'), 'FEUP', 'public', 'finished', 50, 0, 2);

-- Eventos Cancelados (Para testar status 'cancelled')
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Festival de Chuva', 'Cancelado devido a... demasiado sol.', (NOW() + INTERVAL '1 day'), (NOW() + INTERVAL '1 day' + INTERVAL '5 hours'), 'Jardim do Morro', 'public', 'cancelled', 100, 0, 5);

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Jazz no Parque7', 'Uma tarde relaxante com bandas de jazz locais.', (NOW() + INTERVAL '3 days'), (NOW() + INTERVAL '3 days' + INTERVAL '4 hours'), 'Parque da Cidade, Porto', 'public', 'scheduled', 200, 0, 10),
('Workshop de React & Vue', 'Comparação prática entre frameworks de Frontend.', (NOW() + INTERVAL '1 week'), (NOW() + INTERVAL '1 week' + INTERVAL '6 hours'), 'FEUP, Sala B203', 'public', 'scheduled', 30, 5.00, 4),
('Caminhada no Gerês', 'Trilho de 15km pela natureza. Trazer água e calçado confortável.', (NOW() + INTERVAL '2 weeks'), (NOW() + INTERVAL '2 weeks' + INTERVAL '8 hours'), 'Gerês', 'public', 'scheduled', 20, 0, 8),
('Torneio de FIFA 25', 'Quem será o campeão deste ano? Prémios para o top 3.', (NOW() + INTERVAL '5 days'), (NOW() + INTERVAL '5 days' + INTERVAL '5 hours'), 'Online', 'public', 'scheduled', 64, 2.50, 7);

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Jazz no Parque6', 'Uma tarde relaxante com bandas de jazz locais.', (NOW() + INTERVAL '3 days'), (NOW() + INTERVAL '3 days' + INTERVAL '4 hours'), 'Parque da Cidade, Porto', 'public', 'scheduled', 200, 0, 10),
('Workshop de React & Vue', 'Comparação prática entre frameworks de Frontend.', (NOW() + INTERVAL '1 week'), (NOW() + INTERVAL '1 week' + INTERVAL '6 hours'), 'FEUP, Sala B203', 'public', 'scheduled', 30, 5.00, 4),
('Caminhada no Gerês', 'Trilho de 15km pela natureza. Trazer água e calçado confortável.', (NOW() + INTERVAL '2 weeks'), (NOW() + INTERVAL '2 weeks' + INTERVAL '8 hours'), 'Gerês', 'public', 'scheduled', 20, 0, 8),
('Torneio de FIFA 25', 'Quem será o campeão deste ano? Prémios para o top 3.', (NOW() + INTERVAL '5 days'), (NOW() + INTERVAL '5 days' + INTERVAL '5 hours'), 'Online', 'public', 'scheduled', 64, 2.50, 7);

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Jazz no Parque5', 'Uma tarde relaxante com bandas de jazz locais.', (NOW() + INTERVAL '3 days'), (NOW() + INTERVAL '3 days' + INTERVAL '4 hours'), 'Parque da Cidade, Porto', 'public', 'scheduled', 200, 0, 10),
('Workshop de React & Vue', 'Comparação prática entre frameworks de Frontend.', (NOW() + INTERVAL '1 week'), (NOW() + INTERVAL '1 week' + INTERVAL '6 hours'), 'FEUP, Sala B203', 'public', 'scheduled', 30, 5.00, 4),
('Caminhada no Gerês', 'Trilho de 15km pela natureza. Trazer água e calçado confortável.', (NOW() + INTERVAL '2 weeks'), (NOW() + INTERVAL '2 weeks' + INTERVAL '8 hours'), 'Gerês', 'public', 'scheduled', 20, 0, 8),
('Torneio de FIFA 25', 'Quem será o campeão deste ano? Prémios para o top 3.', (NOW() + INTERVAL '5 days'), (NOW() + INTERVAL '5 days' + INTERVAL '5 hours'), 'Online', 'public', 'scheduled', 64, 2.50, 7);

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Jazz no Parque4', 'Uma tarde relaxante com bandas de jazz locais.', (NOW() + INTERVAL '3 days'), (NOW() + INTERVAL '3 days' + INTERVAL '4 hours'), 'Parque da Cidade, Porto', 'public', 'scheduled', 200, 0, 10),
('Workshop de React & Vue', 'Comparação prática entre frameworks de Frontend.', (NOW() + INTERVAL '1 week'), (NOW() + INTERVAL '1 week' + INTERVAL '6 hours'), 'FEUP, Sala B203', 'public', 'scheduled', 30, 5.00, 4),
('Caminhada no Gerês', 'Trilho de 15km pela natureza. Trazer água e calçado confortável.', (NOW() + INTERVAL '2 weeks'), (NOW() + INTERVAL '2 weeks' + INTERVAL '8 hours'), 'Gerês', 'public', 'scheduled', 20, 0, 8),
('Torneio de FIFA 25', 'Quem será o campeão deste ano? Prémios para o top 3.', (NOW() + INTERVAL '5 days'), (NOW() + INTERVAL '5 days' + INTERVAL '5 hours'), 'Online', 'public', 'scheduled', 64, 2.50, 7);

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Jazz no Parque2', 'Uma tarde relaxante com bandas de jazz locais.', (NOW() + INTERVAL '3 days'), (NOW() + INTERVAL '3 days' + INTERVAL '4 hours'), 'Parque da Cidade, Porto', 'public', 'scheduled', 200, 0, 10),
('Workshop de React & Vue', 'Comparação prática entre frameworks de Frontend.', (NOW() + INTERVAL '1 week'), (NOW() + INTERVAL '1 week' + INTERVAL '6 hours'), 'FEUP, Sala B203', 'public', 'scheduled', 30, 5.00, 4),
('Caminhada no Gerês', 'Trilho de 15km pela natureza. Trazer água e calçado confortável.', (NOW() + INTERVAL '2 weeks'), (NOW() + INTERVAL '2 weeks' + INTERVAL '8 hours'), 'Gerês', 'public', 'scheduled', 20, 0, 8),
('Torneio de FIFA 25', 'Quem será o campeão deste ano? Prémios para o top 3.', (NOW() + INTERVAL '5 days'), (NOW() + INTERVAL '5 days' + INTERVAL '5 hours'), 'Online', 'public', 'scheduled', 64, 2.50, 7);

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Jazz no Parque3', 'Uma tarde relaxante com bandas de jazz locais.', (NOW() + INTERVAL '3 days'), (NOW() + INTERVAL '3 days' + INTERVAL '4 hours'), 'Parque da Cidade, Porto', 'public', 'scheduled', 200, 0, 10),
('Workshop de React & Vue', 'Comparação prática entre frameworks de Frontend.', (NOW() + INTERVAL '1 week'), (NOW() + INTERVAL '1 week' + INTERVAL '6 hours'), 'FEUP, Sala B203', 'public', 'scheduled', 30, 5.00, 4),
('Caminhada no Gerês', 'Trilho de 15km pela natureza. Trazer água e calçado confortável.', (NOW() + INTERVAL '2 weeks'), (NOW() + INTERVAL '2 weeks' + INTERVAL '8 hours'), 'Gerês', 'public', 'scheduled', 20, 0, 8),
('Torneio de FIFA 25', 'Quem será o campeão deste ano? Prémios para o top 3.', (NOW() + INTERVAL '5 days'), (NOW() + INTERVAL '5 days' + INTERVAL '5 hours'), 'Online', 'public', 'scheduled', 64, 2.50, 7);

INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id) VALUES
('Jazz no Parque1', 'Uma tarde relaxante com bandas de jazz locais.', (NOW() + INTERVAL '3 days'), (NOW() + INTERVAL '3 days' + INTERVAL '4 hours'), 'Parque da Cidade, Porto', 'public', 'scheduled', 200, 0, 10),
('Workshop de React & Vue', 'Comparação prática entre frameworks de Frontend.', (NOW() + INTERVAL '1 week'), (NOW() + INTERVAL '1 week' + INTERVAL '6 hours'), 'FEUP, Sala B203', 'public', 'scheduled', 30, 5.00, 4),
('Caminhada no Gerês', 'Trilho de 15km pela natureza. Trazer água e calçado confortável.', (NOW() + INTERVAL '2 weeks'), (NOW() + INTERVAL '2 weeks' + INTERVAL '8 hours'), 'Gerês', 'public', 'scheduled', 20, 0, 8),
('Torneio de FIFA 25', 'Quem será o campeão deste ano? Prémios para o top 3.', (NOW() + INTERVAL '5 days'), (NOW() + INTERVAL '5 days' + INTERVAL '5 hours'), 'Online', 'public', 'scheduled', 64, 2.50, 7);
-- 4. CATEGORIAS (EventCategory)
-- Assumindo IDs: 1=Music, 2=Sports, 3=Tech, 4=Education, 9=Gaming, 10=Travel (ajusta conforme o teu create.sql)
INSERT INTO EventCategory (event_id, category_id) VALUES
(1, 3), (1, 4), -- Web Summit (Tech, Education)
(2, 1),         -- Jazz (Music)
(3, 3), (3, 4), -- Workshop React (Tech, Education)
(4, 2), (4, 10),-- Caminhada (Sports, Travel)
(5, 9),         -- FIFA (Gaming)
(6, 5),         -- Jantar (Food)
(8, 1);         -- Concerto (Music)


-- 5. PARTICIPANTES (UserEvent)
-- IMPORTANTE: Encher o Evento 1 com > 5 pessoas para testar o Modal.

-- Evento 1 (Web Summit): Bob é dono. Vamos adicionar 10 pessoas.
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(1, 2, 'confirmed', NOW()), -- <-- CORREÇÃO: O Bob (User 2) tem de ser participante para comentar!
(1, 3, 'confirmed', NOW()), -- Carol
(1, 4, 'confirmed', NOW()), -- Dave
(1, 5, 'confirmed', NOW()), -- Eve
(1, 6, 'confirmed', NOW()), -- Frank
(1, 7, 'confirmed', NOW()), -- Grace
(1, 8, 'confirmed', NOW()), -- Heidi
(1, 9, 'confirmed', NOW()), -- Ivan
(1, 10, 'confirmed', NOW()), -- Judy
(1, 11, 'confirmed', NOW()), -- Kevin
(1, 12, 'confirmed', NOW()); -- Laura

-- Evento 2 (Jazz): Vamos adicionar o Bob (para testar "Meus Eventos -> Vou Participar")
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(2, 2, 'confirmed', NOW()); -- Bob vai ao Jazz

-- Evento 6 (Jantar Privado): Só alguns convidados
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(6, 3, 'pending', NOW()), -- Carol convidada
(6, 4, 'confirmed', NOW()); -- Dave vai

-- Evento 10 (Cancelado): Adicionar a Carol para ela poder comentar "Que pena..."
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(10, 3, 'confirmed', NOW()); -- <-- CORREÇÃO: A Carol tem de estar inscrita no evento 10

-- 6. COMENTÁRIOS
INSERT INTO Comment (content, user_id, event_id, created_at) VALUES
('Mal posso esperar por este evento! Vai ser incrível.', 4, 1, NOW() - INTERVAL '2 hours'),
('Alguém sabe se há estacionamento perto?', 6, 1, NOW() - INTERVAL '1 hour'),
('Sim, o parque da arena é enorme.', 2, 1, NOW() - INTERVAL '30 minutes');

-- 7. POLLS e VOTOS
-- Poll no Evento 1 (Web Summit)
INSERT INTO Poll (content, event_id, is_open) VALUES
('Qual o tema que preferem para a keynote final?', 1, TRUE);

INSERT INTO PollOption (poll_id, option_text) VALUES
(1, 'Inteligência Artificial Generativa'),
(1, 'O Futuro do Laravel'),
(1, 'Cibersegurança');

-- Votos na Poll 1
INSERT INTO Vote (user_id, option_id, voted_at) VALUES
(3, 1, NOW()), -- Carol votou IA
(4, 1, NOW()), -- Dave votou IA
(5, 2, NOW()), -- Eve votou Laravel
(6, 3, NOW()); -- Frank votou Cibersegurança


-- 8. REPORTS DE EVENTOS

INSERT INTO Report (event_id, comment_id, reporter_user_id, reason, details, status) VALUES
(5, NULL, 12, 'spam', 'Este evento parece ser publicidade enganosa de apostas.', 'pending');

INSERT INTO Report (event_id, comment_id, reporter_user_id, reason, details, status) VALUES
(6, NULL, 11, 'fraud', 'Suspeita de fraude financeira associada ao evento.', 'pending');

INSERT INTO Report (event_id, comment_id, reporter_user_id, reason, details, status) VALUES
(7, NULL, 10, 'inappropriate', 'Conteúdo inapropriado para menores de idade.', 'pending');

INSERT INTO Report (event_id, comment_id, reporter_user_id, reason, details, status) VALUES
(8, NULL, 9, 'misleading', 'O título do evento induz em erro quanto ao conteúdo real.', 'pending');

INSERT INTO Report (event_id, comment_id, reporter_user_id, reason, details, status) VALUES
(9, NULL, 8, 'other', 'O evento apresenta outro tipo de problema não categorizado.', 'pending');


-- 9. REPORTS DE COMENTÁRIOS

INSERT INTO Report (event_id, comment_id, reporter_user_id, reason, details, status) VALUES
(1, 1, 7, 'spam', 'Comentário contém links de phishing.', 'pending');

-- Report ao Comentário 2 (Event 1): Fraude
INSERT INTO Report (event_id, comment_id, reporter_user_id, reason, details, status) VALUES
(1, 2, 6, 'fraud', 'Utilizador a tentar vender bilhetes falsos (simulando).', 'pending');

-- Report ao Comentário 3 (Event 1): Inapropriado
INSERT INTO Report (event_id, comment_id, reporter_user_id, reason, details, status) VALUES
(1, 3, 5, 'inappropriate', 'Linguagem abusiva e ofensiva.', 'action_taken');

-- FIM DO SCRIPT