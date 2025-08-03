CREATE TABLE games (
    id SERIAL PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    release_year INTEGER,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO games (title, description, price, image_url, release_year) VALUES
('Grand Theft Auto: San Andreas', 'Open-world action-adventure game set in the fictional state of San Andreas.', 29.99, 'images/gta_sa.jpg', 2004),
('Metal Gear Solid 3: Snake Eater', 'Tactical espionage action game set in a jungle environment.', 34.99, 'images/mgs3.jpg', 2004),
('Final Fantasy X', 'Role-playing game with an immersive story and turn-based combat.', 27.99, 'images/ffx.jpg', 2001),
('God of War', 'Action-adventure game based on Greek mythology.', 24.99, 'images/gow.jpg', 2005),
('Shadow of the Colossus', 'Action-adventure game about defeating giant creatures.', 31.99, 'images/sotc.jpg', 2005);

INSERT INTO users (username, password, email) VALUES
('admin', '$2y$10$H9BmKk3Z6zQ8V7q2n1YJ3eRjXpWvLwT4cD7fE6gH5iJkLmN', 'admin@example.com');