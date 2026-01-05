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
DROP TABLE IF EXISTS event_messages CASCADE;
DROP TABLE IF EXISTS group_messages CASCADE;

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
    'comment_vote',
    'event_cancelled',
    'event_message',
    'chat_message'
);

--Users
CREATE TABLE Users (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255),
    profile_picture TEXT,
    is_blocked BOOLEAN DEFAULT FALSE,
    bio VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    google_id VARCHAR(255) UNIQUE
);

CREATE TABLE password_reset_tokens (
    email VARCHAR(150) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL
);

CREATE TABLE Event (
    id INT PRIMARY KEY GENERATED ALWAYS AS IDENTITY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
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
    last_read_at TIMESTAMP WITHOUT TIME ZONE DEFAULT NOW(),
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
    mime_type VARCHAR(255)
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
        type IN ('event_update_request', 'event_approval_request', 'event_update_accepted', 'event_update_rejected', 'event_edited', 'participant_added', 'ticket_gift', 'file_uploaded', 'event_cancelled', 'event_message', 'chat_message')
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
    reporter_user_id INT REFERENCES Users(id) ON DELETE CASCADE,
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

CREATE TABLE event_messages (
    id BIGSERIAL PRIMARY KEY,
    event_id BIGINT NOT NULL REFERENCES Event(id) ON DELETE CASCADE,
    subject VARCHAR(255),
    content TEXT NOT NULL,
    created_at TIMESTAMP WITHOUT TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITHOUT TIME ZONE DEFAULT NOW()
);

CREATE TABLE group_messages (
    id SERIAL PRIMARY KEY,
    event_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP WITHOUT TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITHOUT TIME ZONE DEFAULT NOW(),
    
    CONSTRAINT fk_event_message FOREIGN KEY (event_id) REFERENCES event (id) ON DELETE CASCADE,
    CONSTRAINT fk_user_message FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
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

CREATE INDEX idx_group_messages_event_id ON group_messages(event_id);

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

    IF current_event_status = 'cancelled' THEN
        RAISE EXCEPTION 'Cannot comment on an event that is cancelled.';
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

    IF current_event_status = 'cancelled' THEN
        RAISE EXCEPTION 'Cannot vote in a poll for an event that is cancelled.';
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

CREATE OR REPLACE FUNCTION check_event_entry_allowed() RETURNS TRIGGER AS $$
DECLARE
    event_status event_status_enum;
BEGIN
    -- Obter estado do evento
    SELECT status INTO event_status
    FROM Event
    WHERE id = NEW.event_id;

    -- Se estiver terminado ou cancelado, BLOQUEAR nova entrada.
    -- Nota: Bloqueamos apenas INSERT. Updates (ex: mudar status) podem ser permitidos se necessário, 
    -- mas geralmente num evento finished ninguém deve mudar de estado.
    IF (event_status = 'finished' OR event_status = 'cancelled') THEN
        RAISE EXCEPTION 'Não é possível entrar num evento terminado ou cancelado.';
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trigger_block_finished_entry ON UserEvent;
CREATE TRIGGER trigger_block_finished_entry
    BEFORE INSERT ON UserEvent
    FOR EACH ROW
    EXECUTE PROCEDURE check_event_entry_allowed();

SET search_path TO lbaw25101;

SET search_path TO lbaw25101;

-- ================================================================================================
-- 1. CLEANUP
-- ================================================================================================
TRUNCATE TABLE Users RESTART IDENTITY CASCADE;
TRUNCATE TABLE Category RESTART IDENTITY CASCADE;

-- ================================================================================================
-- 2. USERS (20 Personas Reais)
-- ================================================================================================
INSERT INTO Users (name, email, password, bio, profile_picture, is_blocked) VALUES
('Alice Admin', 'alice@gatherly.app', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Community Manager. Keeping Gatherly safe & fun.', 'seed/users/user_01.png', FALSE),
('Bob Creator', 'bob@gatherly.app', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Tech Event Organizer. Python & AI enthusiast.', 'seed/users/user_02.png', FALSE),
('Tiago Silva', 'tiago@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Músico e produtor. Sempre na Casa da Música.', 'seed/users/user_03.png', FALSE),
('Sofia Martins', 'sofia@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Amante da natureza. Gerês é a minha segunda casa.', 'seed/users/user_04.png', FALSE),
('Miguel Costa', 'miguel@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Full-stack Dev @ Farfetch. React, Vue & Laravel.', 'seed/users/user_05.png', FALSE),
('Beatriz Ferreira', 'beatriz@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Digital Nomad atualmente no Porto. UX/UI Design.', 'seed/users/user_06.png', FALSE),
('Ricardo Gomes', 'ricardo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Foodie. Em busca da melhor Francesinha.', 'seed/users/user_07.png', FALSE),
('Catarina Dias', 'catarina@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Instrutora de Yoga e Mindfulness.', 'seed/users/user_08.png', FALSE),
('Diogo Almeida', 'diogo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Gamer competitivo. CS:GO & LoL.', 'seed/users/user_09.png', FALSE),
('Inês Santos', 'ines@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Estudante de Belas Artes. Teatro e Cinema.', 'seed/users/user_10.png', FALSE),
('João Pereira', 'joao@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Crypto & Blockchain.', NULL, FALSE),
('Ana Rodrigues', 'ana@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Arquiteta.', NULL, FALSE),
('Pedro Oliveira', 'pedro@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Surfista em Matosinhos.', NULL, FALSE),
('Mariana Silva', 'mariana@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Fotógrafa.', NULL, FALSE),
('Rui Neves', 'rui@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Spammer account.', NULL, TRUE), -- Blocked User
('Lara Croft', 'lara@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Exploradora.', NULL, FALSE),
('Mario Bros', 'mario@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Canalizador.', NULL, FALSE),
('Sonic Hedgehog', 'sonic@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Corredor.', NULL, FALSE),
('Gandalf Grey', 'gandalf@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Feiticeiro.', NULL, FALSE),
('Frodo Baggins', 'frodo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Portador do Anel.', NULL, FALSE);

-- ================================================================================================
-- 3. ROLES & CATEGORIES
-- ================================================================================================
INSERT INTO Role (name) VALUES ('user'), ('admin');
INSERT INTO UserRole (user_id, role_id) VALUES (1, 2); -- Alice Admin
INSERT INTO UserRole (user_id, role_id) SELECT id, 1 FROM Users WHERE id > 1;

INSERT INTO Category (name, description) VALUES
('Music', 'Live concerts and festivals'), ('Technology', 'Hackathons, talks, and workshops'),
('Sports', 'Tournaments and fitness'), ('Food', 'Culinary experiences'),
('Art', 'Exhibitions and theater'), ('Outdoors', 'Hiking and nature'),
('Gaming', 'Esports and board games'), ('Networking', 'Business meetups'),
('Health', 'Wellness and yoga'), ('Party', 'Nightlife and socials');

-- ================================================================================================
-- 4. EVENTS
-- ================================================================================================

-- 1. Tech Conference
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id, requires_approval, image_path, latitude, longitude) VALUES
('Porto Tech Hub 2025', 'A maior conferência de tecnologia do norte. 3 dias de código, networking e inovação na FEUP.', 
(NOW() + INTERVAL '20 days'), (NOW() + INTERVAL '23 days'), 'FEUP, Porto', 'public', 'scheduled', 500, 15.00, 2, FALSE, 'seed/events/event_01.png', 41.1780, -8.5980);

-- 2. Jazz
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id, requires_approval, image_path, latitude, longitude) VALUES
('Noite de Jazz e Vinho', 'Uma noite relaxante com artistas locais e prova de vinhos do Douro.', 
(NOW() + INTERVAL '5 days' + INTERVAL '19 hours'), (NOW() + INTERVAL '5 days' + INTERVAL '23 hours'), 'Casa da Música, Porto', 'public', 'scheduled', 200, 10.00, 2, FALSE, 'seed/events/event_02.png', 41.1589, -8.6307);

-- 3. Caminhada
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id, requires_approval, image_path, latitude, longitude) VALUES
('Trilho das Cascatas do Gerês', 'Caminhada de 15km a visitar as cascatas do Tahiti. Trazer botas e água.', 
(NOW() + INTERVAL '2 weeks' + INTERVAL '8 hours'), (NOW() + INTERVAL '2 weeks' + INTERVAL '16 hours'), 'Gerês, Braga', 'public', 'scheduled', 20, 0.00, 2, FALSE, 'seed/events/event_03.png', 41.7230, -8.1560);

-- 4. Sunset
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id, requires_approval, image_path, latitude, longitude) VALUES
('Ribeira Sunset Jam', 'Música ao vivo e cocktails junto ao rio Douro. Apareçam!', 
(NOW() - INTERVAL '1 hour'), (NOW() + INTERVAL '4 hours'), 'Ribeira, Porto', 'public', 'ongoing', 300, 0.00, 2, FALSE, 'seed/events/event_04.png', 41.1400, -8.6130);

-- 5. Jantar Exclusivo
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id, requires_approval, image_path, latitude, longitude) VALUES
('Jantar de Fundadores', 'Jantar de networking exclusivo para fundadores de startups.', 
(NOW() + INTERVAL '10 days' + INTERVAL '20 hours'), (NOW() + INTERVAL '10 days' + INTERVAL '23 hours'), 'Yeatman Hotel, Gaia', 'private', 'scheduled', 15, 50.00, 2, TRUE, 'seed/events/event_05.png', 41.1330, -8.6130);

-- 6. Cancelado (INSERIDO COMO SCHEDULED PRIMEIRO PARA PERMITIR INSCRITOS)
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id, requires_approval, image_path, latitude, longitude) VALUES
('Festival de Verão', 'Cancelado devido à previsão de tempestade.', 
(NOW() + INTERVAL '3 days'), (NOW() + INTERVAL '3 days' + INTERVAL '12 hours'), 'Praia de Matosinhos', 'public', 'scheduled', 1000, 20.00, 5, FALSE, 'seed/events/event_06.png', 41.1780, -8.6900);

-- 7. Histórico (INSERIDO COMO SCHEDULED PRIMEIRO)
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id, requires_approval, image_path, latitude, longitude) VALUES
('Passagem de Ano 2025', 'Festa nos Aliados.', 
'2027-01-01 00:00:00', '2027-01-01 06:00:00', 'Aliados, Porto', 'public', 'scheduled', 5000, 0.00, 2, FALSE, 'seed/events/event_07.png', 41.1470, -8.6110);

-- 8. Gaming
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id, requires_approval, image_path) VALUES
('Torneio LoL Online', '5v5 Summoners Rift. Prémios para o top 3.', 
(NOW() + INTERVAL '4 days'), (NOW() + INTERVAL '4 days' + INTERVAL '5 hours'), 'Online', 'public', 'scheduled', 100, 5.00, 9, FALSE, 'seed/events/event_08.png');

-- 9. Yoga
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id, requires_approval, image_path, latitude, longitude) VALUES
('Yoga ao Amanhecer', 'Começa o dia com energia positiva.', 
(NOW() + INTERVAL '1 day' + INTERVAL '8 hours'), (NOW() + INTERVAL '1 day' + INTERVAL '10 hours'), 'Parque da Cidade', 'public', 'scheduled', 30, 0.00, 2, TRUE, 'seed/events/event_09.png', 41.1680, -8.6790);

-- 10. Francesinha
INSERT INTO Event (title, description, start_date, end_date, location, visibility, status, capacity, price, creator_id, requires_approval, image_path) VALUES
('Tour da Francesinha', 'Vamos provar os melhores molhos da cidade.', 
(NOW() + INTERVAL '6 days'), (NOW() + INTERVAL '6 days' + INTERVAL '3 hours'), 'Santiago, Porto', 'public', 'scheduled', 10, 15.00, 2, TRUE, 'seed/events/event_10.png');

-- Categorias
INSERT INTO EventCategory (event_id, category_id) VALUES
(1, 2), (1, 8), (2, 1), (2, 5), (3, 6), (3, 3), (4, 10), (4, 1), 
(5, 8), (5, 4), (6, 1), (6, 10), (7, 10), (8, 7), (8, 2), (9, 9), (9, 6), (10, 4);

-- ================================================================================================
-- 5. ATTENDEES (MUITOS PARTICIPANTES)
-- ================================================================================================

-- Criadores
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(1, 2, 'confirmed', NOW()), (2, 3, 'confirmed', NOW()), (3, 4, 'confirmed', NOW()),
(4, 6, 'confirmed', NOW()), (5, 2, 'confirmed', NOW()), (6, 5, 'confirmed', NOW()),
(7, 2, 'confirmed', NOW()), (8, 9, 'confirmed', NOW()), (9, 8, 'confirmed', NOW()),
(10, 7, 'confirmed', NOW());

-- Evento 1 (Tech)
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(1, 5, 'confirmed', NOW()), (1, 6, 'confirmed', NOW()), (1, 9, 'confirmed', NOW()), 
(1, 11, 'confirmed', NOW()), (1, 12, 'pending', NOW()), (1, 13, 'confirmed', NOW()),
(1, 14, 'confirmed', NOW());

-- Evento 2 (Jazz)
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(2, 2, 'confirmed', NOW()), (2, 7, 'confirmed', NOW()), (2, 10, 'confirmed', NOW()), 
(2, 8, 'pending', NOW());

-- Evento 3 (Hike)
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(3, 13, 'confirmed', NOW()), (3, 14, 'confirmed', NOW()), (3, 16, 'confirmed', NOW()), 
(3, 2, 'confirmed', NOW());

-- Evento 4 (Sunset)
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(4, 3, 'confirmed', NOW()), (4, 5, 'confirmed', NOW()), (4, 7, 'confirmed', NOW()),
(4, 8, 'confirmed', NOW()), (4, 2, 'confirmed', NOW()),(4, 9, 'confirmed', NOW());

-- Evento 5 (Jantar Privado)
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(5, 6, 'awaiting_payment', NOW()), (5, 9, 'confirmed', NOW());

-- Evento 6 (Cancelado - Adicionamos participantes ANTES de cancelar)
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(6, 3, 'confirmed', NOW()), (6, 2, 'confirmed', NOW());

-- Evento 7 (Passado - Adicionamos participantes ANTES de finalizar)
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(7, 4, 'confirmed', NOW()), (7, 6, 'confirmed', NOW());

-- Evento 9 (Yoga)
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(9, 3, 'confirmed', NOW()), (9, 5, 'confirmed', NOW()), (9, 7, 'confirmed', NOW()),
(9, 2, 'confirmed', NOW()),(9, 9, 'confirmed', NOW());

-- Evento 10 (Francesinha)
INSERT INTO UserEvent (event_id, user_id, status, joined_at) VALUES
(10, 2, 'confirmed', NOW()), (10, 5, 'rejected', NOW());

-- ================================================================================================
-- 5.1 ATUALIZAÇÃO DE ESTADOS DOS EVENTOS (TIMETRAVEL)
-- Agora que os participantes estão inscritos, atualizamos os eventos para o estado real.
-- ================================================================================================
UPDATE Event SET status = 'cancelled' WHERE id = 6;
UPDATE Event SET status = 'finished' WHERE id = 7;

-- ================================================================================================
-- 6. BILHETES & TRANSAÇÕES
-- ================================================================================================
INSERT INTO Ticket (user_id, event_id, status, purchase_date) VALUES
(5, 1, 'valid', NOW()), (6, 1, 'valid', NOW()), (9, 1, 'valid', NOW()), (11, 1, 'valid', NOW()), 
(13, 1, 'valid', NOW()), (1, 1, 'valid', NOW()), (9, 5, 'valid', NOW()),
(1, 6, 'cancelled', NOW()); -- Bilhete do evento cancelado

INSERT INTO Transaction (ticket_id, payment_method, status) VALUES
(1, 'credit_card', 'completed'), (2, 'mbway', 'completed'), (3, 'paypal', 'completed'), 
(4, 'credit_card', 'completed'), (5, 'mbway', 'completed'), (6, 'paypal', 'completed'),
(7, 'credit_card', 'completed'), (8, 'mbway', 'cancelled');

-- ================================================================================================
-- 7. POLLS & VOTOS
-- ================================================================================================
-- Poll 1 (Tech)
INSERT INTO Poll (content, event_id, is_open) VALUES ('Que tópico te interessa mais?', 1, TRUE);
INSERT INTO PollOption (poll_id, option_text) VALUES (1, 'Laravel 11 & PHP'), (1, 'AI & Machine Learning'), (1, 'Cloud & DevOps');
INSERT INTO Vote (user_id, option_id) VALUES (5, 1), (6, 2), (9, 2), (11, 1), (2, 3), (13, 3);

-- Poll 2 (Tech)
INSERT INTO Poll (content, event_id, is_open) VALUES ('Local para o After-Party?', 1, TRUE);
INSERT INTO PollOption (poll_id, option_text) VALUES (2, 'Galerias de Paris'), (2, 'Ribeira'), (2, 'Maus Hábitos');
INSERT INTO Vote (user_id, option_id) VALUES (5, 4), (6, 4), (9, 5), (11, 6), (2, 4);

-- Poll 3 (Hike)
INSERT INTO Poll (content, event_id, is_open) VALUES ('Preferência de almoço?', 3, FALSE);
INSERT INTO PollOption (poll_id, option_text) VALUES (3, 'Sandes (Piquenique)'), (3, 'Restaurante Típico');
INSERT INTO Vote (user_id, option_id) VALUES (13, 7), (14, 7), (4, 8), (2, 8);

-- ================================================================================================
-- 8. FILES
-- ================================================================================================
INSERT INTO File (name, path, event_id, user_id, mime_type) VALUES
('Programa_Completo.pdf', 'events/1/files/schedule.pdf', 1, 2, 'application/pdf'),
('Mapa_do_Recinto.png', 'events/1/files/map.png', 1, 2, 'image/png'),
('Slides_Workshop_Laravel.pptx', 'events/1/files/slides.pptx', 1, 5, 'application/powerpoint'),
('Guia_do_Trilho.pdf', 'events/3/files/trail.pdf', 3, 4, 'application/pdf'),
('Menu_Jantar.jpg', 'events/5/files/menu.jpg', 5, 2, 'image/jpeg');

-- ================================================================================================
-- 9. COMENTÁRIOS E GOSTOS
-- ================================================================================================
INSERT INTO Comment (content, user_id, event_id, created_at) VALUES
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),
('Ansioso pelo workshop de Laravel! Alguém sabe se precisamos de levar portátil?', 5, 1, NOW() - INTERVAL '2 days'),

('Sim, o Bob disse que era "hands-on", por isso leva.', 6, 1, NOW() - INTERVAL '1 day'),
('Exato! Tragam portáteis carregados. Vai haver tomadas mas nunca se sabe.', 2, 1, NOW() - INTERVAL '20 hours'),
('Alguém vai de comboio desde Lisboa? Podíamos combinar.', 9, 1, NOW() - INTERVAL '5 hours'),
('A previsão diz chuva... mantemos?', 13, 3, NOW() - INTERVAL '1 day'),
('Não somos feitos de açúcar! Levem impermeável.', 4, 3, NOW() - INTERVAL '12 hours'),

('Sim, o Bob disse que era "hands-on", por isso leva.', 3, 4, NOW() - INTERVAL '1 day'),
('Não somos feitos de açúcar! Levem impermeável.', 5, 4, NOW() - INTERVAL '12 hours'),
('Alguém vai de comboio desde Lisboa? Podíamos combinar.', 7, 4, NOW() - INTERVAL '5 hours');

INSERT INTO comment_votes (user_id, comment_id, is_upvote) VALUES
(6, 1, TRUE), (2, 1, TRUE), (9, 1, TRUE), (11, 1, TRUE),
(5, 2, TRUE), (9, 2, TRUE),
(4, 5, FALSE), (14, 5, TRUE);

-- ================================================================================================
-- 10. NOTIFICAÇÕES
-- ================================================================================================
-- 1. Like
WITH new_notif AS (INSERT INTO Notification (user_id, is_read, priority) VALUES (2, FALSE, 'low') RETURNING id)
INSERT INTO UpdateNotification (notification_id, type, message, comment_id) SELECT id, 'comment_vote', 'Alice Admin gostou do teu comentário', 3 FROM new_notif;

-- 2. File
WITH new_notif AS (INSERT INTO Notification (user_id, is_read, priority) VALUES (5, FALSE, 'medium') RETURNING id)
INSERT INTO UpdateNotification (notification_id, type, message, event_id) SELECT id, 'file_uploaded', 'Bob Creator partilhou o ficheiro Programa_Completo.pdf', 1 FROM new_notif;

-- 3. Invite
INSERT INTO Invitation (sender_id, receiver_id, event_id, status) VALUES (2, 1, 2, 'pending');
WITH new_notif AS (INSERT INTO Notification (user_id, is_read, priority) VALUES (1, FALSE, 'high') RETURNING id)
INSERT INTO UpdateNotification (notification_id, type, message, invitation_id) SELECT id, 'invitation', 'Bob Creator convidou-te para Noite de Jazz e Vinho', 1 FROM new_notif;

-- 4. Request
WITH new_notif AS (INSERT INTO Notification (user_id, is_read, priority) VALUES (7, FALSE, 'medium') RETURNING id)
INSERT INTO UpdateNotification (notification_id, type, message, event_id) SELECT id, 'event_update_request', 'Bob Creator pediu para entrar em Tour da Francesinha', 10 FROM new_notif;

-- 5. Poll
WITH new_notif AS (INSERT INTO Notification (user_id, is_read, priority) VALUES (5, TRUE, 'low') RETURNING id)
INSERT INTO UpdateNotification (notification_id, type, message, poll_id) SELECT id, 'poll', 'Nova sondagem em Porto Tech Hub 2025', 1 FROM new_notif;

-- 6. Ticket
WITH new_notif AS (INSERT INTO Notification (user_id, is_read, priority) VALUES (6, FALSE, 'high') RETURNING id)
INSERT INTO UpdateNotification (notification_id, type, message, event_id) SELECT id, 'ticket_gift', 'Recebeste um bilhete para Porto Tech Hub 2025', 1 FROM new_notif;

-- ================================================================================================
-- 11. REPORTS
-- ================================================================================================
INSERT INTO Report (event_id, comment_id, reporter_user_id, reason, details, status) VALUES
(6, NULL, 3, 'fraud', 'Paguei bilhete e cancelaram. Quero reembolso e não respondem.', 'pending'),
(6, NULL, 7, 'misleading', 'Prometiam artistas internacionais que negaram vir.', 'pending'),
(6, NULL, 9, 'other', 'Não consigo contactar o organizador.', 'pending'),
(8, NULL, 12, 'other', 'O link do torneio não funciona.', 'rejected'),
(8, NULL, 13, 'misleading', 'O prémio anunciado não corresponde à realidade.', 'action_taken'),
(10, NULL, 8, 'misleading', 'Diz que há opções vegetarianas no título mas o menu é só carne.', 'pending'),
(1, 2, 15, 'spam', 'Pergunta repetida.', 'rejected'),
(1, 4, 16, 'other', 'Cliquei sem querer.', 'rejected'),
(3, 6, 13, 'inappropriate', 'Tom agressivo e desnecessário para com os outros participantes.', 'pending'),
(3, 6, 1, 'inappropriate', 'Hostilidade nos comentários.', 'action_taken'),
(4, NULL, 18, 'other', 'O barulho está a incomodar os moradores locais.', 'pending'),
(5, NULL, 19, 'fraud', 'Estão a pedir pagamento em criptomoedas por mensagem privada.', 'pending'),
(7, NULL, 20, 'spam', 'Evento antigo de teste.', 'action_taken'),
(2, NULL, 14, 'inappropriate', 'A imagem de capa contém nudez parcial.', 'pending');