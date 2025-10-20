--Types
CREATE TYPE Priority_message AS ENUM ('normal', 'medium', 'high');
CREATE TYPE Role_type AS ENUM ('user', 'admin');
CREATE TYPE Notification_type AS ENUM ('comment', 'poll', 'eventupdate', 'invitation');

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

--PollOption
CREATE TABLE PollOption (
    id SERIAL PRIMARY KEY,
    poll_id INT NOT NULL REFERENCES Poll(id) ON DELETE CASCADE,
    option_text VARCHAR(255) NOT NULL
);

--Vote
CREATE TABLE Vote (
    user_id INT REFERENCES Users(id) ON DELETE CASCADE,
    option_if INT REFERENCES PollOption(id) ON DELETE CASCADE,
    voted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, option_id)
);

--Notification
CREATE TABLE Notification (
    id SERIAL PRIMARY KEY,
    user_id INT REFERENCES Users(id) ON DELETE CASCADE,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    priority Priority_message DEFAULT 'normal'
);

--UpdateNotifications
CREATE TABLE UpdateNotification (
    id SERIAL PRIMARY KEY,
    notification_id INT REFERENCES Notification(id) ON DELETE CASCADE,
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



