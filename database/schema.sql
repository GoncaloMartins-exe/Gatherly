CREATE SCHEMA lbaw25101;
SET search.path TO lbaw25101;

-- Enums
CREATE TYPE lbaw25101.visibility_enum AS ENUM ('public', 'private');
CREATE TYPE lbaw25101.event_status_enum AS ENUM ('scheduled', 'ongoing', 'finished', 'cancelled');
CREATE TYPE lbaw25101.user_event_status_enum AS ENUM ('scheduled', 'ongoing', 'finished', 'cancelled');
CREATE TYPE lbaw25101.invitation_status_enum AS ENUM ('accepted', 'rejected', 'pending');
CREATE TYPE lbaw25101.payment_method_enum AS ENUM ('credit_card', 'paypal');
CREATE TYPE lbaw25101.transaction_status_enum AS ENUM ('pending', 'completed', 'cancelled');
CREATE TYPE lbaw25101.ticket_status_enum AS ENUM ('used', 'expired');

CREATE TABLE lbaw25101.Event (
    id SERIAL PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    start_date TIMESTAMP NOT NULL,
    end_date TIMESTAMP NOT NULL,
    location VARCHAR(100) NOT NULL,
    visibility lbaw25101.visibility_enum NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status lbaw25101.event_status_enum NOT NULL,
    capacity INT NOT NULL,
    price FLOAT NOT NULL

    --keys
);

CREATE TABLE lbaw25101.UserEvent (
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    status lbaw25101.user_event_status_enum NOT NULL,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_approved BOOLEAN NOT NULL

    --keys
);

CREATE TABLE lbaw25101.Comment (
    id SERIAL PRIMARY KEY,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

    --keys
);

CREATE TABLE lbaw25101.Invitation (
    id SERIAL PRIMARY KEY,
    status lbaw25101.invitation_status_enum NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

    --keys

    --check (sender != receiver)
);

CREATE TABLE lbaw25101.File (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    path TEXT NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

    --keys
);

CREATE TABLE lbaw25101.Category (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT

    --keys
);

CREATE TABLE lbaw25101.Poll (
    id SERIAL PRIMARY KEY,
    content VARCHAR(1024) NOT NULL,
    is_open BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

    --keys
);

CREATE TABLE lbaw25101.Transaction (
    id SERIAL PRIMARY KEY,
    payment_method lbaw25101.payment_method_enum NOT NULL,
    status lbaw25101.transaction_status_enum NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

    --keys
);

CREATE TABLE lbaw25101.Ticket (
    id SERIAL PRIMARY KEY,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status lbaw25101.ticket_status_enum NOT NULL

    --keys
);

INSERT INTO lbaw25101.Category (name, description) VALUES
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
