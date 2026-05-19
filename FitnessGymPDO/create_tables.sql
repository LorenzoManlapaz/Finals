CREATE TABLE trainers(
    trainer_id INT AUTO_INCREMENT PRIMARY KEY,
    trainer_name VARCHAR(100),
    specialization VARCHAR(100)
);

CREATE TABLE clients(
    client_id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100),
    age INT,
    trainer_id INT,
    FOREIGN KEY(trainer_id)
    REFERENCES trainers(trainer_id)
);

CREATE TABLE users(
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);

CREATE TABLE activity_logs(
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    action TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);