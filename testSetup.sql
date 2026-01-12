CREATE DATABASE testdb;
USE testdb;

CREATE TABLE cars (
    id INT auto_increment primary key,
    brand VARCHAR(64),
    model VARCHAR(64)
);

INSERT INTO cars VALUES (1, 'Toyota', 'Supra');