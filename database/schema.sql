--Types
CREATE TYPE Priority_message AS ENUM ('normal', 'medium', 'high');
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
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    profile_picture VARCHAR(255),
    bio VARCHAR(40),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Event (
    id SERIAL PRIMARY KEY,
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
    id SERIAL PRIMARY KEY,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_id INT REFERENCES Users(id) ON DELETE CASCADE,
    event_id INT REFERENCES Event(id) ON DELETE CASCADE
);

CREATE TABLE Invitation (
    id SERIAL PRIMARY KEY,
    sender_id INT REFERENCES Users(id) ON DELETE CASCADE,
    receiver_id INT REFERENCES Users(id) ON DELETE CASCADE,
    event_id INT REFERENCES Event(id) ON DELETE CASCADE,
    status invitation_status_enum NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CHECK (sender_id != receiver_id)
);

--Role
CREATE TABLE Role (
    id SERIAL PRIMARY KEY,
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
    id SERIAL PRIMARY KEY,
    user_id INT REFERENCES Users(id) ON DELETE CASCADE,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    priority Priority_message DEFAULT 'normal'
);

--File
CREATE TABLE File (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    path TEXT NOT NULL UNIQUE,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    event_id INT REFERENCES Event(id) ON DELETE CASCADE
);

--Category
CREATE TABLE Category (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT
);

--EventCategory
-- AVISAR PARA ADICIONAR ESTA TABELA
CREATE TABLE EventCategory (
    event_id INT REFERENCES Event(id) ON DELETE CASCADE,
    category_id INT REFERENCES Category(id) ON DELETE CASCADE,
    PRIMARY KEY(event_id, category_id)
);

--Poll
CREATE TABLE Poll (
    id SERIAL PRIMARY KEY,
    content VARCHAR(1024) NOT NULL,
    is_open BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    event_id INT REFERENCES Event(id) ON DELETE CASCADE
);

--PollOption
CREATE TABLE PollOption (
    id SERIAL PRIMARY KEY,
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
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL REFERENCES Users(id) ON DELETE CASCADE,
    event_id INT NOT NULL REFERENCES Event(id) ON DELETE CASCADE,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ticket_status_enum NOT NULL
);

--Transaction
CREATE TABLE Transaction (
    id SERIAL PRIMARY KEY,
    ticket_id INT NOT NULL UNIQUE REFERENCES Ticket(id) ON DELETE CASCADE,
    payment_method payment_method_enum NOT NULL,
    status transaction_status_enum NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

--UpdateNotifications
CREATE TABLE UpdateNotification (
    id SERIAL PRIMARY KEY,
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
    id SERIAL PRIMARY KEY,
    event_id INT REFERENCES Event(id) ON DELETE SET NULL,
    reporter_user_id INT NOT NULL REFERENCES Users(id) ON DELETE CASCADE,
    reason report_reason_enum NOT NULL,
    details TEXT,
    status report_status_enum NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE(event_id, reporter_user_id)
);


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
